<?php
/**
 * Gym Plan API (PHP 7.4+, MySQL via PDO).
 * POST (JSON): register, login, login_pin, logout, me, sync, set_pin, remove_pin, change_email, change_password, delete_account,
 *   reset_pin, reset_password (forgot PIN / password: email + new value, no verification; switch off with 'open_reset' => false)
 * GET: health  -> setup check
 *
 * Security notes:
 *  - passwords and PINs: password_hash()/password_verify()
 *  - session: random 256-bit token in an HttpOnly, SameSite=Lax cookie; only its SHA-256 is stored in MySQL
 *  - CSRF: POST needs header "X-GP: 1" and Content-Type: application/json (a cross-site page cannot send these)
 *  - every query uses prepared statements; sync keys/values are validated and size-limited
 *  - password login and register are rate limited per IP and per account; PIN login has no lock-out (a wrong PIN only waits a moment)
 */
declare(strict_types=1);

require __DIR__ . '/lib.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: no-referrer');

function out(int $code, array $data): void
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function fail(int $code, string $error, string $message): void
{
    out($code, ['error' => $error, 'message' => $message]);
}

// ---------------------------------------------------------------- config
$cfg = gp_config();
if ($cfg === null) {
    fail(503, 'config_missing', 'Server setup poora nahi hua (config.php nahi mili).');
}

$action = isset($_GET['action']) ? (string) $_GET['action'] : '';
$method = (string) ($_SERVER['REQUEST_METHOD'] ?? 'GET');

// ---------------------------------------------------------------- health check (GET)
if ($action === 'health') {
    if (($cfg['health'] ?? true) === false) {
        fail(404, 'off', 'Health check band hai.');
    }
    $res = [
        'ok'          => false,
        'php'         => PHP_VERSION,
        'php_ok'      => version_compare(PHP_VERSION, '7.4.0', '>='),
        'pdo_mysql'   => extension_loaded('pdo_mysql'),
        'https'       => gp_is_https(),
        'db'          => 'not_checked',
        'tables'      => [],
        'pin_columns' => false,
    ];
    if ($res['pdo_mysql']) {
        try {
            $p = gp_connect($cfg);
            gp_ensure_schema($p, $cfg);
            $res['db'] = 'ok';
            foreach (['users', 'sessions', 'user_kv', 'login_attempts'] as $t) {
                $st = $p->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
                $st->execute([$t]);
                $res['tables'][$t] = ((int) $st->fetchColumn()) > 0;
            }
            $st = $p->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name IN ('pin_hash', 'pin_fails')");
            $st->execute();
            $res['pin_columns'] = ((int) $st->fetchColumn()) === 2;
        } catch (Throwable $e) {
            error_log('gym-plan health: ' . $e->getMessage());
            $res['db'] = 'connect_failed';
            $res['db_error_code'] = gp_db_error_code($e);
        }
    }
    $res['ok'] = $res['php_ok'] && $res['pdo_mysql'] && $res['db'] === 'ok'
        && count($res['tables']) === 4 && !in_array(false, $res['tables'], true) && $res['pin_columns'];
    out(200, $res);
}

// ---------------------------------------------------------------- request checks
if ($method !== 'POST') {
    fail(405, 'method', 'Sirf POST chalega.');
}
if (($_SERVER['HTTP_X_GP'] ?? '') !== '1') {
    fail(403, 'csrf', 'Request sahi jagah se nahi aayi.');
}
if (stripos((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') !== 0) {
    fail(415, 'content_type', 'JSON bhejna zaroori hai.');
}
if ((int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 3 * 1024 * 1024) {
    fail(413, 'too_big', 'Request bahut badi hai.');
}
$raw = (string) file_get_contents('php://input', false, null, 0, 3 * 1024 * 1024 + 1);
if (strlen($raw) > 3 * 1024 * 1024) {
    fail(413, 'too_big', 'Request bahut badi hai.');
}
$body = $raw === '' ? [] : json_decode($raw, true);
if (!is_array($body)) {
    fail(400, 'bad_json', 'Data sahi format mein nahi hai.');
}

try {
    $pdo = gp_connect($cfg);
    gp_ensure_schema($pdo, $cfg);
} catch (Throwable $e) {
    error_log('gym-plan db connect: ' . $e->getMessage());
    fail(503, 'db_error', 'Database se connect nahi ho paya (code ' . gp_db_error_code($e) . ').');
}

// opportunistic cleanup (about 1 in 50 requests)
try {
    if (random_int(1, 50) === 1) {
        $pdo->prepare('DELETE FROM sessions WHERE expires_at < ?')->execute([time()]);
        $pdo->prepare('DELETE FROM login_attempts WHERE ts < ?')->execute([time() - 86400]);
    }
} catch (Throwable $e) {
    // ignore cleanup errors
}

$ip = gp_client_ip($cfg);
$maxFail = (int) ($cfg['max_failed_logins'] ?? 10);

/** Logged-in user or stop with 401. */
function need_user(PDO $pdo): array
{
    $u = gp_current_user($pdo);
    if (!$u) {
        fail(401, 'auth', 'Pehle login karein.');
    }
    return $u;
}

/** Check the current password of a logged-in user, with the same throttling as login. */
function check_password(PDO $pdo, array $u, string $pw, string $ip, int $maxFail): void
{
    $eh = hash('sha256', $u['email']);
    if (gp_failed_for($pdo, $eh, 900) >= $maxFail * 3) {
        fail(429, 'rate_limit', 'Bahut zyada galat password. 15 minute baad try karein.');
    }
    $st = $pdo->prepare('SELECT pass_hash FROM users WHERE id = ?');
    $st->execute([$u['id']]);
    if (strlen($pw) > 200 || !password_verify($pw, (string) $st->fetchColumn())) {
        gp_record_attempt($pdo, $ip, $eh);
        fail(401, 'bad_login', 'Password galat hai.');
    }
}

/** Proof that the logged-in person is the owner: the account password, or the current PIN. */
function verify_owner(PDO $pdo, array $u, array $body, string $ip, int $maxFail): void
{
    $pw = (string) ($body['password'] ?? '');
    $cur = (string) ($body['current_pin'] ?? '');
    if ($pw === '' && $cur !== '') {
        $st = $pdo->prepare('SELECT pin_hash FROM users WHERE id = ?');
        $st->execute([$u['id']]);
        $h = $st->fetchColumn();
        if ($h && preg_match('/^\d{4,8}$/', $cur) && password_verify($cur, (string) $h)) {
            return;
        }
        usleep(350000);
        fail(401, 'bad_login', 'Abhi ka PIN galat hai.');
    }
    check_password($pdo, $u, $pw, $ip, $maxFail);
}

try {
    switch ($action) {
        // ------------------------------------------------------------ me
        case 'me':
            $u = gp_current_user($pdo);
            out(200, ['user' => $u ? ['id' => $u['id'], 'email' => $u['email'], 'has_pin' => $u['has_pin'], 'created_at' => $u['created_at'], 'last_login' => $u['last_login']] : null]);

        // ------------------------------------------------------------ register
        case 'register':
            if (empty($cfg['allow_register'])) {
                fail(403, 'register_closed', 'Naye account abhi band hain.');
            }
            $code = (string) ($cfg['register_code'] ?? '');
            if ($code !== '' && !hash_equals($code, (string) ($body['code'] ?? ''))) {
                fail(403, 'bad_code', 'Invite code galat hai.');
            }
            $email = gp_clean_email($body['email'] ?? '');
            $pw = (string) ($body['password'] ?? '');
            if (!gp_valid_email($email)) {
                fail(400, 'bad_email', 'Email sahi nahi lag raha.');
            }
            if (strlen($pw) < 8 || strlen($pw) > 200) {
                fail(400, 'bad_password', 'Password kam se kam 8 akshar ka rakhein.');
            }
            $maxReg = (int) ($cfg['max_registrations_per_hour'] ?? 5);
            $st = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ip = ? AND email_hash = 'register' AND ts > ?");
            $st->execute([$ip, time() - 3600]);
            if ((int) $st->fetchColumn() >= $maxReg) {
                fail(429, 'rate_limit', 'Bahut zyada koshish. Thodi der baad try karein.');
            }
            gp_record_attempt($pdo, $ip, 'register');
            try {
                $st = $pdo->prepare('INSERT INTO users (email, pass_hash, created_at, last_login) VALUES (?, ?, ?, ?)');
                $st->execute([$email, password_hash($pw, PASSWORD_DEFAULT), time(), time()]);
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    fail(409, 'exists', 'Is email se account pehle se hai. Login karein.');
                }
                throw $e;
            }
            gp_create_session($pdo, (int) $pdo->lastInsertId());
            out(200, ['user' => ['email' => $email, 'has_pin' => false]]);

        // ------------------------------------------------------------ login (email + password)
        case 'login':
            $email = gp_clean_email($body['email'] ?? '');
            $pw = (string) ($body['password'] ?? '');
            $eh = hash('sha256', $email);
            if (gp_failed_recently($pdo, $ip, $eh, 900) >= $maxFail) {
                fail(429, 'rate_limit', 'Bahut zyada galat koshish. 15 minute baad try karein.');
            }
            $st = $pdo->prepare('SELECT id, email, pass_hash, (pin_hash IS NOT NULL) AS has_pin FROM users WHERE email = ?');
            $st->execute([$email]);
            $u = $st->fetch();
            $ok = password_verify($pw, $u ? (string) $u['pass_hash'] : gp_dummy_hash());
            if (!$u || !$ok || strlen($pw) > 200) {
                gp_record_attempt($pdo, $ip, $eh);
                fail(401, 'bad_login', 'Email ya password galat hai.');
            }
            if (password_needs_rehash((string) $u['pass_hash'], PASSWORD_DEFAULT)) {
                $pdo->prepare('UPDATE users SET pass_hash = ? WHERE id = ?')->execute([password_hash($pw, PASSWORD_DEFAULT), (int) $u['id']]);
            }
            $pdo->prepare('UPDATE users SET last_login = ?, pin_fails = 0 WHERE id = ?')->execute([time(), (int) $u['id']]);
            gp_create_session($pdo, (int) $u['id']);
            out(200, ['user' => ['email' => (string) $u['email'], 'has_pin' => (bool) $u['has_pin']]]);

        // ------------------------------------------------------------ login with PIN only (no email, no lock-out)
        case 'login_pin':
            $pin = (string) ($body['pin'] ?? '');
            $okPin = (bool) preg_match('/^\d{4,8}$/', $pin);
            $found = null;
            if ($okPin) {
                $rows = $pdo->query('SELECT id, email, pin_hash FROM users WHERE pin_hash IS NOT NULL')->fetchAll();
                foreach ($rows as $r) {
                    if (password_verify($pin, (string) $r['pin_hash'])) {
                        $found = $r;
                        break;
                    }
                }
            } else {
                password_verify('-', gp_dummy_hash());
            }
            if (!$found) {
                usleep(350000); // a wrong PIN only slows down, it never locks anything
                fail(401, 'bad_pin', 'PIN galat hai.');
            }
            $pdo->prepare('UPDATE users SET last_login = ? WHERE id = ?')->execute([time(), (int) $found['id']]);
            gp_create_session($pdo, (int) $found['id']);
            out(200, ['user' => ['email' => (string) $found['email'], 'has_pin' => true]]);

        // ------------------------------------------------------------ forgot PIN / password (owner's choice: no extra verification)
        case 'reset_pin':
        case 'reset_password':
            if (($cfg['open_reset'] ?? true) === false) {
                fail(403, 'reset_closed', 'Reset band hai. Admin se sampark karein.');
            }
            $st = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ts > ? AND ip = ? AND email_hash = 'reset'");
            $st->execute([time() - 3600, $ip]);
            if ((int) $st->fetchColumn() >= 12) {
                fail(429, 'rate_limit', 'Bahut zyada reset koshishein. Ek ghante baad try karein.');
            }
            gp_record_attempt($pdo, $ip, 'reset');
            $email = gp_clean_email($body['email'] ?? '');
            $st = $pdo->prepare('SELECT id, email FROM users WHERE email = ?');
            $st->execute([$email]);
            $ru = $st->fetch();
            if (!$ru) {
                usleep(300000);
                fail(404, 'no_account', 'Is email ka account nahi mila.');
            }
            if ($action === 'reset_pin') {
                $pin = (string) ($body['pin'] ?? '');
                $why = gp_pin_problem($pin);
                if ($why !== null) {
                    fail(400, 'bad_pin_format', $why);
                }
                foreach ($pdo->query('SELECT id, pin_hash FROM users WHERE pin_hash IS NOT NULL')->fetchAll() as $r) {
                    if ((int) $r['id'] !== (int) $ru['id'] && password_verify($pin, (string) $r['pin_hash'])) {
                        fail(400, 'pin_taken', 'Ye PIN pehle se kisi aur account mein hai. Doosra PIN rakhein.');
                    }
                }
                $pdo->prepare('UPDATE users SET pin_hash = ?, pin_fails = 0 WHERE id = ?')->execute([password_hash($pin, PASSWORD_DEFAULT), $ru['id']]);
            } else {
                $new = (string) ($body['password'] ?? '');
                if (strlen($new) < 8 || strlen($new) > 200) {
                    fail(400, 'bad_password', 'Naya password kam se kam 8 akshar ka rakhein.');
                }
                $pdo->prepare('UPDATE users SET pass_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $ru['id']]);
            }
            $pdo->prepare('DELETE FROM sessions WHERE user_id = ?')->execute([$ru['id']]);   // every old login ends
            out(200, ['ok' => true, 'what' => $action === 'reset_pin' ? 'pin' : 'password']);

        // ------------------------------------------------------------ logout
        case 'logout':
            foreach (gp_session_tokens() as $t) {
                $pdo->prepare('DELETE FROM sessions WHERE token_hash = ?')->execute([hash('sha256', $t)]);
            }
            gp_set_cookie('', time() - 3600);
            out(200, ['ok' => true]);

        // ------------------------------------------------------------ set_pin / remove_pin
        case 'set_pin':
            $u = need_user($pdo);
            verify_owner($pdo, $u, $body, $ip, $maxFail);
            $pin = (string) ($body['pin'] ?? '');
            $why = gp_pin_problem($pin);
            if ($why !== null) {
                fail(400, 'bad_pin_format', $why);
            }
            foreach ($pdo->query('SELECT id, pin_hash FROM users WHERE pin_hash IS NOT NULL')->fetchAll() as $r) {
                if ((int) $r['id'] !== (int) $u['id'] && password_verify($pin, (string) $r['pin_hash'])) {
                    fail(400, 'pin_taken', 'Ye PIN pehle se kisi aur account mein hai. Doosra PIN rakhein.');
                }
            }
            $pdo->prepare('UPDATE users SET pin_hash = ?, pin_fails = 0 WHERE id = ?')->execute([password_hash($pin, PASSWORD_DEFAULT), $u['id']]);
            out(200, ['ok' => true, 'has_pin' => true]);

        case 'remove_pin':
            $u = need_user($pdo);
            verify_owner($pdo, $u, $body, $ip, $maxFail);
            $pdo->prepare('UPDATE users SET pin_hash = NULL, pin_fails = 0 WHERE id = ?')->execute([$u['id']]);
            out(200, ['ok' => true, 'has_pin' => false]);

        // ------------------------------------------------------------ change_email
        case 'change_email':
            $u = need_user($pdo);
            $new = gp_clean_email($body['email'] ?? '');
            if (!gp_valid_email($new)) {
                fail(400, 'bad_email', 'Email sahi nahi lag raha.');
            }
            check_password($pdo, $u, (string) ($body['password'] ?? ''), $ip, $maxFail);
            try {
                $pdo->prepare('UPDATE users SET email = ? WHERE id = ?')->execute([$new, $u['id']]);
            } catch (PDOException $e) {
                if ($e->getCode() === '23000') {
                    fail(409, 'exists', 'Ye email kisi aur account mein pehle se hai.');
                }
                throw $e;
            }
            out(200, ['ok' => true, 'email' => $new]);

        // ------------------------------------------------------------ change_password
        case 'change_password':
            $u = need_user($pdo);
            $old = (string) ($body['old'] ?? '');
            $new = (string) ($body['new'] ?? '');
            if (strlen($new) < 8 || strlen($new) > 200) {
                fail(400, 'bad_password', 'Naya password kam se kam 8 akshar ka rakhein.');
            }
            check_password($pdo, $u, $old, $ip, $maxFail);
            $pdo->prepare('UPDATE users SET pass_hash = ? WHERE id = ?')->execute([password_hash($new, PASSWORD_DEFAULT), $u['id']]);
            // purane devices ko logout karo, is device ka session rakho
            $keep = array_map(function ($t) { return hash('sha256', $t); }, gp_session_tokens());
            $in = $keep ? implode(',', array_fill(0, count($keep), '?')) : "''";
            $pdo->prepare('DELETE FROM sessions WHERE user_id = ? AND token_hash NOT IN (' . $in . ')')->execute(array_merge([$u['id']], $keep));
            out(200, ['ok' => true]);

        // ------------------------------------------------------------ delete_account
        case 'delete_account':
            $u = need_user($pdo);
            check_password($pdo, $u, (string) ($body['password'] ?? ''), $ip, $maxFail);
            $pdo->prepare('DELETE FROM users WHERE id = ?')->execute([$u['id']]); // sessions + data cascade
            gp_set_cookie('', time() - 3600);
            out(200, ['ok' => true]);

        // ------------------------------------------------------------ sync
        case 'sync':
            $u = need_user($pdo);
            $uid = $u['id'];
            $since = max(0, (int) ($body['since'] ?? 0));
            $changes = $body['changes'] ?? [];
            if (!is_array($changes) || count($changes) > 800) {
                fail(400, 'too_many', 'Ek baar mein bahut zyada badlav.');
            }
            $now = gp_now_ms();
            $clean = [];
            foreach ($changes as $c) {
                if (!is_array($c)) {
                    continue;
                }
                $k = $c['k'] ?? null;
                if (!is_string($k) || !preg_match('/^gp-[A-Za-z0-9_.:\-]{1,100}$/', $k) || strpos($k, 'gp-_') === 0) {
                    continue;
                }
                $t = isset($c['ts']) ? (int) $c['ts'] : 0;
                if ($t <= 0) {
                    $t = 1;
                }
                if ($t > $now + 86400000) {
                    $t = $now;
                }
                $del = !empty($c['del']);
                $v = null;
                if (!$del) {
                    if (!isset($c['v']) || !is_string($c['v']) || strlen($c['v']) > 100000) {
                        continue;
                    }
                    $v = $c['v'];
                }
                $clean[$k] = ['v' => $v, 'ts' => $t, 'del' => $del ? 1 : 0];
            }

            $maxKeys = 4000;
            $limit = 2000;
            $pdo->beginTransaction();
            try {
                $pdo->prepare('SELECT id FROM users WHERE id = ? FOR UPDATE')->execute([$uid]); // serialise syncs of one user
                $st = $pdo->prepare('SELECT COALESCE(MAX(srv), 0) FROM user_kv WHERE user_id = ?');
                $st->execute([$uid]);
                $cursor = max($now, (int) $st->fetchColumn());
                $st = $pdo->prepare('SELECT COUNT(*) FROM user_kv WHERE user_id = ?');
                $st->execute([$uid]);
                $count = (int) $st->fetchColumn();

                $sel = $pdo->prepare('SELECT ts, srv FROM user_kv WHERE user_id = ? AND k = ?');
                $up = $pdo->prepare('INSERT INTO user_kv (user_id, k, v, ts, srv, deleted) VALUES (?, ?, ?, ?, ?, ?)
                                     ON DUPLICATE KEY UPDATE v = VALUES(v), ts = VALUES(ts), srv = VALUES(srv), deleted = VALUES(deleted)');
                $accepted = [];
                $rejected = [];
                foreach ($clean as $k => $c) {
                    $sel->execute([$uid, $k]);
                    $row = $sel->fetch();
                    // Refuse when the server copy is newer, or was changed (by another device) after this client's last sync.
                    // The client then merges the server copy and sends its change again.
                    if ($row && ((int) $row['srv'] > $since || (int) $row['ts'] >= $c['ts'])) {
                        $rejected[] = $k;
                        continue;
                    }
                    if (!$row) {
                        if ($count >= $maxKeys) {
                            continue;
                        }
                        $count++;
                    }
                    $cursor++;
                    $up->execute([$uid, $k, $c['v'], $c['ts'], $cursor, $c['del']]);
                    $accepted[$k] = true;
                }

                $st = $pdo->prepare('SELECT k, v, ts, deleted, srv FROM user_kv WHERE user_id = ? AND srv > ? ORDER BY srv ASC LIMIT ' . ($limit + 1));
                $st->execute([$uid, $since]);
                $rows = $st->fetchAll();
                $more = count($rows) > $limit;
                if ($more) {
                    $rows = array_slice($rows, 0, $limit);
                }
                $outRows = [];
                $seen = [];
                $lastSrv = $since;
                foreach ($rows as $r) {
                    $lastSrv = (int) $r['srv'];
                    if (isset($accepted[$r['k']])) {
                        continue; // client just sent this one
                    }
                    $seen[$r['k']] = true;
                    $outRows[] = ['k' => $r['k'], 'v' => $r['v'], 'ts' => (int) $r['ts'], 'del' => (int) $r['deleted']];
                }
                foreach ($rejected as $k) {
                    if (isset($seen[$k])) {
                        continue;
                    }
                    $sel2 = $pdo->prepare('SELECT k, v, ts, deleted FROM user_kv WHERE user_id = ? AND k = ?');
                    $sel2->execute([$uid, $k]);
                    $r = $sel2->fetch();
                    if ($r) {
                        $outRows[] = ['k' => $r['k'], 'v' => $r['v'], 'ts' => (int) $r['ts'], 'del' => (int) $r['deleted']];
                    }
                }
                $pdo->commit();
            } catch (Throwable $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                throw $e;
            }
            out(200, [
                'now'      => $now,
                'cursor'   => $more ? $lastSrv : $cursor,
                'more'     => $more,
                'changes'  => $outRows,
                'accepted' => array_keys($accepted),
            ]);

        default:
            fail(404, 'unknown_action', 'Ye action maujood nahi hai.');
    }
} catch (Throwable $e) {
    error_log('gym-plan api [' . $action . ']: ' . $e->getMessage());
    fail(500, 'server_error', 'Server par kuch gadbad hui. Thodi der baad try karein.');
}
