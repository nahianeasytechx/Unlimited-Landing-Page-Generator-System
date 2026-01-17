<?php
class Router
{
    private $routes = [];
    private $publicRoutes = [];

    public function __construct()
    {
        // Load routes from config file
        $routesConfig = require __DIR__ . '/../config/routes.php';
        $this->routes = $routesConfig;
        
        // Public routes are defined in the same file or separately
        $this->publicRoutes = $GLOBALS['publicRoutes'] ?? ['', 'auth/login', 'auth/logout'];
    }

    public function handle($url)
    {
        // Clean the URL
        $url = trim($url, '/');

        // Check authentication for protected routes
        if (!in_array($url, $this->publicRoutes)) {
            $this->checkAuthentication();
        }

        // Find matching route
        $matchedRoute = $this->matchRoute($url);

        if (!$matchedRoute) {
            $this->handle404($url);
            return;
        }

        // Execute the matched controller and method
        $this->execute($matchedRoute['controller'], $matchedRoute['method'], $matchedRoute['params']);
    }

    private function matchRoute($url)
    {
        foreach ($this->routes as $pattern => $routeInfo) {
            // Convert pattern to regex for matching
            $regexPattern = '#^' . str_replace('/', '\/', $pattern) . '$#';
            
            if (preg_match($regexPattern, $url, $matches)) {
                return [
                    'controller' => $routeInfo['controller'],
                    'method' => $routeInfo['method'],
                    'params' => array_slice($matches, 1) // Get captured parameters
                ];
            }
        }
        
        return null;
    }

    private function execute($controllerName, $methodName, $params = [])
    {
        try {
            // Check if controller class exists
            if (!class_exists($controllerName)) {
                throw new Exception("Controller '$controllerName' not found");
            }
            
            // Instantiate controller
            $controller = new $controllerName();
            
            // Check if method exists
            if (!method_exists($controller, $methodName)) {
                throw new Exception("Method '$methodName' not found in controller '$controllerName'");
            }
            
            // Call the controller method with parameters
            call_user_func_array([$controller, $methodName], $params);
            
        } catch (Exception $e) {
            $this->handle500($e);
        }
    }

    private function checkAuthentication()
    {
        // Use the existing protectPage function
        if (function_exists('protectPage')) {
            protectPage();
        } else {
            // Fallback if protectPage is not loaded
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            if (!isset($_SESSION['user_id'])) {
                header('Location: ' . BASE_URL . 'auth/login');
                exit;
            }
        }
    }

    private function handle404($url)
    {
        http_response_code(404);
        
        // Try to load custom 404 page
        $errorPage = __DIR__ . '/../app/views/errors/404.php';
        if (file_exists($errorPage)) {
            require $errorPage;
        } else {
            // Default 404 page
            echo '<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>404 - Page Not Found</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        background-color: #f4f4f4;
                        margin: 0;
                        padding: 0;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        text-align: center;
                    }
                    .error-container {
                        background: white;
                        padding: 40px;
                        border-radius: 10px;
                        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                    }
                    h1 {
                        color: #d32f2f;
                        font-size: 48px;
                        margin: 0;
                    }
                    p {
                        color: #666;
                        font-size: 18px;
                        margin: 20px 0;
                    }
                    a {
                        display: inline-block;
                        padding: 10px 20px;
                        background: #2196F3;
                        color: white;
                        text-decoration: none;
                        border-radius: 5px;
                        transition: background 0.3s;
                    }
                    a:hover {
                        background: #1976D2;
                    }
                </style>
            </head>
            <body>
                <div class="error-container">
                    <h1>404</h1>
                    <p><strong>Page Not Found</strong></p>
                    <p>The requested URL <code>' . htmlspecialchars(BASE_URL . $url) . '</code> was not found.</p>
                    <a href="' . BASE_URL . '">Go to Homepage</a>
                </div>
            </body>
            </html>';
        }
        exit;
    }

    private function handle500($exception)
    {
        http_response_code(500);
        
        // Try to load custom 500 page
        $errorPage = __DIR__ . '/../app/views/errors/500.php';
        if (file_exists($errorPage)) {
            require $errorPage;
        } else {
            // Default 500 page
            echo '<!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>500 - Server Error</title>
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        background-color: #f4f4f4;
                        margin: 0;
                        padding: 0;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 100vh;
                        text-align: center;
                    }
                    .error-container {
                        background: white;
                        padding: 40px;
                        border-radius: 10px;
                        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
                        max-width: 600px;
                    }
                    h1 {
                        color: #d32f2f;
                        font-size: 48px;
                        margin: 0;
                    }
                    p {
                        color: #666;
                        font-size: 16px;
                        margin: 20px 0;
                    }
                    .error-details {
                        background: #f8f8f8;
                        padding: 15px;
                        border-radius: 5px;
                        text-align: left;
                        font-family: monospace;
                        font-size: 14px;
                        margin: 20px 0;
                    }
                    a {
                        display: inline-block;
                        padding: 10px 20px;
                        background: #2196F3;
                        color: white;
                        text-decoration: none;
                        border-radius: 5px;
                        transition: background 0.3s;
                    }
                    a:hover {
                        background: #1976D2;
                    }
                </style>
            </head>
            <body>
                <div class="error-container">
                    <h1>500</h1>
                    <p><strong>Server Error</strong></p>
                    <div class="error-details">
                        ' . htmlspecialchars($exception->getMessage()) . '
                    </div>
                    <a href="' . BASE_URL . '">Go to Homepage</a>
                </div>
            </body>
            </html>';
        }
        
        // Log error for debugging
        error_log("Router Error: " . $exception->getMessage() . " in " . $exception->getFile() . ":" . $exception->getLine());
        exit;
    }

    // Optional: Helper method to add routes dynamically
    public function addRoute($pattern, $controller, $method, $isPublic = false)
    {
        $this->routes[$pattern] = ['controller' => $controller, 'method' => $method];
        
        if ($isPublic) {
            $this->publicRoutes[] = trim($pattern, '/');
            $this->publicRoutes = array_unique($this->publicRoutes);
        }
        
        return $this; // For method chaining
    }

    // Optional: Get all routes (for debugging or admin panel)
    public function getRoutes()
    {
        return [
            'routes' => $this->routes,
            'publicRoutes' => $this->publicRoutes
        ];
    }

    // Optional: Check if a route exists
    public function routeExists($url)
    {
        return $this->matchRoute($url) !== null;
    }
}