<?php
// Define routes array
$routes = [
    // ==================== PUBLIC ROUTES ====================
    ''                    => ['controller' => 'HomeController', 'method' => 'index'],
    'auth/login'         => ['controller' => 'AuthController', 'method' => 'login'],
    'auth/logout'        => ['controller' => 'AuthController', 'method' => 'logout'],
    
    // ==================== PROTECTED ROUTES ====================
    'dashboard'          => ['controller' => 'HomeController', 'method' => 'index'],
    'home'               => ['controller' => 'HomeController', 'method' => 'index'],
    
    // Add your routes here:
    // 'users'              => ['controller' => 'UserController', 'method' => 'index'],
    // 'user/create'        => ['controller' => 'UserController', 'method' => 'create'],
    // 'user/edit/(\d+)'    => ['controller' => 'UserController', 'method' => 'edit'],
    // 'page/view/(\w+)'    => ['controller' => 'PageController', 'method' => 'view'],
];

// Define public routes that don't need authentication
$GLOBALS['publicRoutes'] = ['', 'auth/login', 'auth/logout'];

// Return routes array
return $routes;