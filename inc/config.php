<?php
// Show errors (disable on production if needed)
error_reporting(E_ALL);
ini_set('display_errors', 1);

/*
|--------------------------------------------------------------------------
| ENVIRONMENT DETECTION
|--------------------------------------------------------------------------
*/
$ENV = ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1')
    ? 'local'
    : 'production';

/*
|--------------------------------------------------------------------------
| DATABASE & BASE URL CONFIG
|--------------------------------------------------------------------------
*/
if ($ENV === 'local') {

    // ===== LOCAL CONFIG =====
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'cloth-website');
    define('DB_USER', 'root');
    define('DB_PASS', '');

    define('BASE_URL', 'http://localhost/website/public');

} else {

    // ===== PRODUCTION CONFIG =====
    define('DB_HOST', 'localhost');
    define('DB_NAME', 'u825033790_rentalbaju');
    define('DB_USER', 'u825033790_rentalbaju');
    define('DB_PASS', '0@zb!;Tr=?fJ');

    define('BASE_URL', 'https://tan-meerkat-518216.hostingersite.com');
}
