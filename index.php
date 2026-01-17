<?php
// ==================== CONFIGURATION ====================
define('BASE_URL', '/sites/landing-system/');

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Enable debug
error_reporting(E_ALL);
ini_set('display_errors', 1);

// ==================== AUTOLOADER ====================
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/core/' . $class . '.php',
        __DIR__ . '/app/controllers/' . $class . '.php',
        __DIR__ . '/app/models/' . $class . '.php'
    ];
    
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// Load core files
require_once __DIR__ . '/core/Protect.php';

// ==================== ROUTING ====================
// Get URL from .htaccess
$url = $_GET['url'] ?? '';

// Clean URL
$url = trim($url, '/');

// Initialize and run router
$router = new Router();
$router->handle($url);