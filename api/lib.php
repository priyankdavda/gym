<?php
/**
 * Shared helpers for index.php and api/api.php (PHP 7.1+, MySQL via PDO).
 * This file only defines functions. Opening it in a browser shows nothing.
 */
declare(strict_types=1);

if (isset($_SERVER['SCRIPT_FILENAME']) && realpath((string) $_SERVER['SCRIPT_FILENAME']) === __FILE__) {
    http_response_code(403);
    exit;
}

date_default_timezone_set('UTC');

function gp_now_ms(): int
{
    return (int) round(microtime(true) * 1000);
}

function gp_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

/** config.php as array, or null when it is missing. */
function gp_config(): ?array
{
    $f = __DIR__ . '/config.php';
    if (!is_file($f)) {
        return null;
    }
    $c = require $f;
    return is_array($c) ? $c : null;
}

function gp_connect(array $cfg): PDO
{
    $dsn = 'mysql:host=' . ($cfg['db_host'] ?? 'localhost')
         . ';port=' . (int) ($cfg['db_port'] ?? 3306)
         . ';dbname=' . ($cfg['db_name'] ?? '') . ';charset=utf8mb4';
    return new PDO($dsn, (string) ($cfg['db_user'] ?? ''), (string) ($cfg['db_pass'] ?? ''), [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);
}

/** MySQL error number of a failed connection/query (1045 wrong password, 1049 unknown database, 2002 host, 1142 no privilege ...). */
function gp_db_error_code(Throwable $e): string
{
    if ($e instanceof PDOException && isset($e->errorInfo[1])) {
        return (string) $e->errorInfo[1];
    }
    return (string) $e->getCode();
}

function gp_client_ip(array $cfg): string
{
    $h = (string) ($cfg['ip_header'] ?? '');
    $ip = ($h !== '' && !empty($_SERVER[$h]))
        ? trim(explode(',', (string) $_SERVER[$h])[0])
        : (string) ($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

/** setcookie() that also works on PHP older than 7.3 (no options array there). */
function gp_setcookie(string $name, string $value, int $expires, string $path): void
{
    $secure = gp_is_https();
    if (PHP_VERSION_ID >= 70300) {
        setcookie($name, $value, ['expires' => $expires, 'path' => $path, 'secure' => $secure, 'httponly' => true, 'samesite' => 'Lax']);
    } else {
        setcookie($name, $value, $expires, $path . '; samesite=Lax', '', $secure, true);
    }
}

function gp_set_cookie(string $token, int $expires): void
{
    // an older version used the cookie path of the api folder: expire that one so only one cookie remains
    $dir = rtrim(str_replace(chr(92), '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
    if ($dir !== '' && $dir !== '/') {
        gp_setcookie('gp_sess', '', time() - 3600, $dir);
    }
    gp_setcookie('gp_sess', $token, $expires, '/');
}

/** All session tokens the browser sent (the same cookie name can arrive twice if an old one exists on another path). */
function gp_session_tokens(): array
{
    $out = [];
    if (preg_match_all('/(?:^|;\s*)gp_sess=([a-f0-9]{64})(?=;|$)/', (string) ($_SERVER['HTTP_COOKIE'] ?? ''), $m)) {
        foreach (array_slice($m[1], 0, 5) as $t) {
            $out[$t] = true;
        }
    }
    return array_keys($out);
}

/** Logged-in user from the session cookie, or null. */
function gp_current_user(PDO $pdo): ?array
{
    $st = $pdo->prepare('SELECT u.id, u.email, u.created_at, u.last_login, (u.pin_hash IS NOT NULL) AS has_pin FROM sessions s JOIN users u ON u.id = s.user_id WHERE s.token_hash = ? AND s.expires_at > ?');
    foreach (gp_session_tokens() as $t) {
        $st->execute([hash('sha256', $t), time()]);
        $r = $st->fetch();
        if ($r) {
            return [
                'id'         => (int) $r['id'],
                'email'      => (string) $r['email'],
                'has_pin'    => (bool) $r['has_pin'],
                'created_at' => (int) $r['created_at'],
                'last_login' => $r['last_login'] === null ? null : (int) $r['last_login'],
            ];
        }
    }
    return null;
}

function gp_create_session(PDO $pdo, int $uid): void
{
    $token = bin2hex(random_bytes(32));
    $exp = time() + 90 * 86400;
    $ua = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);
    $st = $pdo->prepare('INSERT INTO sessions (user_id, token_hash, created_at, expires_at, ua) VALUES (?, ?, ?, ?, ?)');
    $st->execute([$uid, hash('sha256', $token), time(), $exp, $ua]);
    gp_set_cookie($token, $exp);
}

/** Failed password checks of one account in the last $window seconds (used when a logged-in user confirms a change). */
function gp_failed_for(PDO $pdo, string $idHash, int $window): int
{
    $st = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ts > ? AND email_hash = ?");
    $st->execute([time() - $window, $idHash]);
    return (int) $st->fetchColumn();
}

/** Failed login/PIN tries in the last $window seconds for this IP or this identity (registrations are counted separately). */
function gp_failed_recently(PDO $pdo, string $ip, string $idHash, int $window): int
{
    $st = $pdo->prepare("SELECT COUNT(*) FROM login_attempts WHERE ts > ? AND email_hash NOT IN ('register', 'reset') AND (ip = ? OR email_hash = ?)");
    $st->execute([time() - $window, $ip, $idHash]);
    return (int) $st->fetchColumn();
}

function gp_record_attempt(PDO $pdo, string $ip, string $idHash): void
{
    $st = $pdo->prepare('INSERT INTO login_attempts (ip, email_hash, ts) VALUES (?, ?, ?)');
    $st->execute([$ip, $idHash, time()]);
}

function gp_clean_email($v): string
{
    return strtolower(trim((string) $v));
}

function gp_valid_email(string $e): bool
{
    return strlen($e) <= 190 && filter_var($e, FILTER_VALIDATE_EMAIL) !== false;
}

function gp_dummy_hash(): string
{
    static $h = null;
    if ($h === null) {
        $h = password_hash('dummy-password-for-timing', PASSWORD_DEFAULT);
    }
    return $h;
}

/** PIN: 4 to 8 digits, not all the same digit and not a straight run like 1234 / 4321. */
function gp_pin_problem(string $pin): ?string
{
    if (!preg_match('/^\d{6,8}$/', $pin)) {
        return 'PIN 6 se 8 ank ka hona chahiye (sirf ank).';
    }
    if (preg_match('/^(\d)\1+$/', $pin)) {
        return 'PIN mein sabhi ank ek jaise na rakhein.';
    }
    $up = true;
    $down = true;
    for ($i = 1, $n = strlen($pin); $i < $n; $i++) {
        $d = (int) $pin[$i] - (int) $pin[$i - 1];
        $up = $up && $d === 1;
        $down = $down && $d === -1;
    }
    if ($up || $down) {
        return 'PIN 1234 ya 4321 jaisa seedha na rakhein.';
    }
    return null;
}

/** Statements of schema.sql (split on ";" at line ends). */
function gp_schema_statements(): array
{
    $f = __DIR__ . '/schema.sql';
    if (!is_file($f)) {
        return [];
    }
    $sql = preg_replace('/^\s*--.*$/m', '', (string) file_get_contents($f));
    $out = [];
    foreach (preg_split('/;\s*[\r\n]+/', (string) $sql) as $s) {
        $s = trim($s);
        if ($s !== '') {
            $out[] = $s;
        }
    }
    return $out;
}

/** Create the tables (and add the PIN columns to an older users table). Safe to run again. */
function gp_install(PDO $pdo): void
{
    $stmts = gp_schema_statements();
    if (!$stmts) {
        throw new RuntimeException('api/schema.sql nahi mili.');
    }
    foreach ($stmts as $sql) {
        $pdo->exec($sql);
    }
    $st = $pdo->prepare("SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'users' AND column_name = 'pin_hash'");
    $st->execute();
    if ((int) $st->fetchColumn() === 0) {
        $pdo->exec('ALTER TABLE users ADD COLUMN pin_hash VARCHAR(255) NULL AFTER pass_hash, ADD COLUMN pin_fails SMALLINT UNSIGNED NOT NULL DEFAULT 0 AFTER pin_hash');
    }
}

/**
 * First visit: if the tables are missing they are created, and if there is no user yet the first account is made from
 * admin_email / admin_password (/ admin_pin) of config.php. The initial password is then removed from config.php.
 */
function gp_ensure_schema(PDO $pdo, array $cfg): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;
    try {
        $pdo->query('SELECT pin_hash, pin_fails, created_at, last_login FROM users LIMIT 1');
    } catch (Throwable $e) {
        gp_install($pdo);
    }
    $email = gp_clean_email($cfg['admin_email'] ?? '');
    $pw = (string) ($cfg['admin_password'] ?? '');
    if ($email === '' || $pw === '' || !gp_valid_email($email)) {
        return;
    }
    if ((int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn() > 0) {
        return;
    }
    $pin = (string) ($cfg['admin_pin'] ?? '');
    $pinHash = ($pin !== '' && gp_pin_problem($pin) === null) ? password_hash($pin, PASSWORD_DEFAULT) : null;
    try {
        $st = $pdo->prepare('INSERT INTO users (email, pass_hash, pin_hash, created_at, last_login) VALUES (?, ?, ?, ?, NULL)');
        $st->execute([$email, password_hash($pw, PASSWORD_DEFAULT), $pinHash, time()]);
    } catch (Throwable $e) {
        return; // another request created it first
    }
    // do not keep the initial password lying in config.php
    $f = __DIR__ . '/config.php';
    $txt = is_file($f) ? (string) file_get_contents($f) : '';
    if ($txt !== '' && is_writable($f)) {
        $new = preg_replace('/^\s*\'admin_(password|pin)\'.*$/m', '    // (initial password was removed after the first account was created)', $txt);
        if (is_string($new)) {
            @file_put_contents($f, $new, LOCK_EX);
        }
    }
}
