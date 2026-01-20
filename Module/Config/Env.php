<?php
// CRITICAL FIX: Start output buffering to prevent headers already sent errors
if (!ob_get_level()) {
    ob_start();
}

// Set environment (production/development)
if (!defined('ENVIRONMENT')) {
    // MANUAL CONFIGURATION (uncomment salah satu):
    // define('ENVIRONMENT', 'production');  // Force production mode
    // define('ENVIRONMENT', 'development'); // Force development mode
    
    // AUTO-DETECT (jika manual config di-comment):
    $isLocal = (
        (isset($_SERVER['HTTP_HOST']) && (strpos($_SERVER['HTTP_HOST'], 'localhost') !== false || strpos($_SERVER['HTTP_HOST'], '127.0.0.1') !== false)) ||
        (isset($_SERVER['DOCUMENT_ROOT']) && strpos($_SERVER['DOCUMENT_ROOT'], 'xampp') !== false)
    );
    define('ENVIRONMENT', $isLocal ? 'development' : 'production');
}

// Error reporting based on environment
if (ENVIRONMENT === 'production') {
    error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', __DIR__ . '/../../Logs/php_errors.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
}

date_default_timezone_set('Asia/Jakarta');
require_once "SqlInjeksi.php";

// Load security configuration (jika tidak sudah di-load sebelumnya)
if (!class_exists('SecurityHeaders')) {
    require_once __DIR__ . "/../Security/Security.php";
}

$host = "localhost";
// $username = "sipemdes_pemde5ag4lek";
// $password = "eH(s_gOj+vz&";
$username = "root";
$password = "";
$database = "sipemdes_dbpemd3sa";


$db = mysqli_connect($host, $username, $password, $database);

if (!$db) {
  die("Koneksi database gagal: " . mysqli_connect_error());
}

$val = new cek_sql_injeksi;

function sql_injeksi($data)
{
  global $db;
  $firewall = mysqli_real_escape_string($db, stripslashes(strip_tags(htmlspecialchars($data, ENT_QUOTES))));
  return $firewall;
}

function sql_url($url)
{
  global $db;
  $firewall_url = mysqli_real_escape_string($db, stripslashes(strip_tags(htmlspecialchars(preg_replace('/[^A-Za-z0-9]/', ' ', $url), ENT_QUOTES))));
  return $firewall_url;
}
