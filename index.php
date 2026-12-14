<?php
/**
 * Gym Plan: the only page of the site. Nothing of the plan or of the tracking is sent to anyone who is not logged in.
 *  - not logged in  -> private/login.php (login form only)
 *  - logged in      -> private/app.php (the whole app) + the user's own saved data
 */
declare(strict_types=1);

define('GP_APP', 1);
require __DIR__ . '/api/lib.php';

header('Content-Type: text/html; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store, private');
header('Vary: Cookie');

$nonce = base64_encode(random_bytes(16));
header("Content-Security-Policy: default-src 'self'; script-src 'self' 'nonce-{$nonce}'; style-src 'self' 'unsafe-inline' https://fonts.googleapis.com; font-src https://fonts.gstatic.com; img-src 'self' data:; connect-src 'self'; manifest-src 'self'; worker-src 'self'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");

function gp_notice(int $code, string $title, string $text): void
{
    http_response_code($code);
    echo '<!DOCTYPE html><html lang="hi-Latn"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">'
        . '<title>Gym Plan</title><style>body{font:17px/1.5 -apple-system,BlinkMacSystemFont,"Segoe UI",Roboto,sans-serif;background:#f5f5f7;color:#1d1d1f;margin:0;display:grid;place-items:center;min-height:100vh;padding:24px}'
        . 'main{max-width:420px;background:#fff;border-radius:20px;padding:28px}h1{margin:0 0 8px;font-size:1.5rem}p{margin:0;color:#6e6e73}'
        . '@media(prefers-color-scheme:dark){body{background:#000;color:#f5f5f7}main{background:#1c1c1e}p{color:#98989d}}</style></head><body><main><h1>'
        . htmlspecialchars($title, ENT_QUOTES) . '</h1><p>' . htmlspecialchars($text, ENT_QUOTES) . '</p></main></body></html>';
    exit;
}

$cfg = gp_config();
if ($cfg === null) {
    gp_notice(503, 'Site abhi taiyar nahi hai', 'Setup poora hone ke baad yahan login aayega.');
}

try {
    $pdo = gp_connect($cfg);
    gp_ensure_schema($pdo, $cfg);
    $user = gp_current_user($pdo);
} catch (Throwable $e) {
    error_log('gym-plan index: ' . $e->getMessage());
    $code = gp_db_error_code($e);
    $hints = [
        '1045' => 'Database ka password ya user galat hai (api/config.php mein check karein).',
        '1049' => 'Database ka naam galat hai ya wo bana nahi hai.',
        '1044' => 'Database user ko is database par ALL PRIVILEGES nahi mile (cPanel > MySQL Databases > Add User To Database).',
        '1142' => 'Database user ko tables banane ki permission nahi hai (ALL PRIVILEGES dein).',
        '2002' => 'Database host/port galat hai (aam taur par localhost).',
        '2006' => 'MySQL server ne connection band kar diya, thodi der baad try karein.',
    ];
    gp_notice(503, 'Abhi connect nahi ho paya', 'Database se connection nahi ban raha (code ' . $code . '). ' . ($hints[$code] ?? 'api/api.php?action=health kholkar detail dekhein.'));
}

if (!$user) {
    $loginCfg = [
        'register' => !empty($cfg['allow_register']),
        'code'     => ((string) ($cfg['register_code'] ?? '')) !== '',
    ];
    require __DIR__ . '/private/login.php';
    exit;
}

// ---- logged in: the page, with this user's saved data attached (a new device shows it immediately) ----
$st = $pdo->prepare('SELECT k, v, ts FROM user_kv WHERE user_id = ? AND deleted = 0 ORDER BY k LIMIT 4000');
$st->execute([$user['id']]);
$data = [];
foreach ($st->fetchAll() as $r) {
    if ($r['v'] !== null) {
        $data[] = ['k' => $r['k'], 'v' => $r['v'], 'ts' => (int) $r['ts']];
    }
}
$st = $pdo->prepare('SELECT COALESCE(MAX(srv), 0) FROM user_kv WHERE user_id = ?');
$st->execute([$user['id']]);
$boot = [
    'user'   => ['id' => $user['id'], 'email' => $user['email'], 'has_pin' => $user['has_pin'], 'created_at' => $user['created_at'], 'last_login' => $user['last_login']],
    'cursor' => (int) $st->fetchColumn(),
    'now'    => gp_now_ms(),
    'data'   => $data,
];
$bootTag = '<script nonce="' . $nonce . '">window.__GP_BOOT=' . json_encode($boot, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . ';</script>';

header('X-GP-Auth: 1');
require __DIR__ . '/private/app.php';
