// Enable Error Reporting for Debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database Credentials
// We check if we are on localhost OR if the Hostinger domain is NOT being used (fallback)
$isLocal = ($_SERVER['HTTP_HOST'] === 'localhost' || $_SERVER['HTTP_HOST'] === '127.0.0.1');

if ($isLocal) {
// LOCALHOST CONFIGURATION
define('DB_HOST', 'localhost');
define('DB_NAME', 'cloth-website');
define('DB_USER', 'root');
define('DB_PASS', '');
define('BASE_URL', 'http://localhost/website/public');
} else {
// PRODUCTION / WEB SERVER CONFIGURATION (Hostinger)
define('DB_HOST', 'localhost');
define('DB_NAME', 'u825033790_rentalbaju');
define('DB_USER', 'u825033790_rentalbaju');
define('DB_PASS', '0@zb!;Tr=?fJ');

// Auto-detect URL or use fixed
define('BASE_URL', 'https://tan-meerkat-518216.hostingersite.com');
}