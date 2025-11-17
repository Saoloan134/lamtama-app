<?php
/**
 * Flexible public index for shared hosting (cPanel) deployments.
 * Tries multiple locations for vendor/autoload.php & bootstrap/app.php
 * depending on whether the whole project is inside public_html or the
 * framework core is placed one level above in a dedicated folder.
 */

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Maintenance mode check
if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

// Candidate root directories to probe
$candidateRoots = [
    // Standard structure (project root is one level above public/)
    realpath(__DIR__.'/..'),
    // If everything was placed directly inside public_html (no parent root)
    realpath(__DIR__),
    // Custom folder name variants commonly used when separating core outside public_html
    realpath(__DIR__.'/../lamtama-app'),
    realpath(__DIR__.'/../lamtama'),
];

$root = null;
foreach ($candidateRoots as $path) {
    if ($path && file_exists($path.'/vendor/autoload.php') && file_exists($path.'/bootstrap/app.php')) {
        $root = $path;
        break;
    }
}

if (!$root) {
    header('HTTP/1.1 500 Internal Server Error');
    echo "Composer autoload or bootstrap app.php tidak ditemukan.\n";
    echo "Cek struktur: pastikan folder 'vendor' dan 'bootstrap/app.php' sudah ter-upload atau jalankan 'composer install'.\n";
    echo "Lokasi dicek: \n";
    foreach ($candidateRoots as $p) {
        echo "- ".($p ?: 'NULL')."\n";
    }
    exit; // Stop here; cannot continue.
}

// Register Composer autoloader
require $root.'/vendor/autoload.php';

// Bootstrap Laravel
/** @var Application $app */
$app = require_once $root.'/bootstrap/app.php';

// Handle request
$app->handleRequest(Request::capture());
