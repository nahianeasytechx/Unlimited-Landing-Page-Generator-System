<?php
define('BASE_URL', '/landing-system/');

// auto loading core files 
require_once __DIR__ . '/core/Protect.php';
spl_autoload_register(function($class) {
    $paths = [
        __DIR__ . '/core/' . $class . '.php',
        __DIR__ . '/app/controllers/' . $class . '.php',  // Fixed: Added missing slash
        __DIR__ . '/app/models/' . $class . '.php'
    ];
    
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

// All requests go through index.php — clean URL ready. 
$url = $_GET['url'] ?? '';
$router = new Router();
$router->route($url);
