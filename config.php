<?php
ob_start();

// Over HTTPS the session cookie is SameSite=None; Secure so the tablet also works when it is
// embedded in the game. Browsers drop Secure cookies on plain HTTP, which would make every
// login bounce back to the login page, so plain HTTP falls back to a normal Lax cookie.
$is_https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
    || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $is_https,
        'httponly' => true,
        'samesite' => $is_https ? 'None' : 'Lax',
    ]);
    session_start();
}
header('Content-Type: text/html; charset=utf-8');

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'username');
define('DB_PASSWORD', 'password');
define('DB_NAME', 'name');
define('STEAM_API_KEY', 'key');

// Optional Discord webhook for login / lookup logging. Leave empty to turn logging off.
define('DISCORD_WEBHOOK_URL', '');

$link = mysqli_connect(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);
 
if($link === false){
    die("ERROR: Could not connect. " . mysqli_connect_error());
}

if (!mysqli_set_charset($link, "utf8")) {
    printf("Error loading character set utf8: %s\n", mysqli_error($link));
    exit();
}

require_once 'vendor/autoload.php';
require_once $_SERVER['DOCUMENT_ROOT'] . '/init.php';

$departments = [
    'ledelse' => 'Rigspolitiet',
    'east' => 'Østkredsen',
    'west' => 'Vestkredsen',
    'north' => 'Nordkredsen',
    'none' => 'Udenfor Kategori',
];
?>
