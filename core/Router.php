<?php
class Router
{
    public function route($url)
    {
        //     URL: example.com/products/show/42
        //  └─┬────┘ └─┬──┘ └─┬┘ └┬┘
        //    │        │      │   └─── Parameter (42)
        //    │        │      └─────── Method (show)
        //    │        └────────────── Controller (products)
        //    └─────────────────────── Domain
        //clean the url removes slashes                         
        $url = rtrim($url, '/');
        // split the url into parts 
        // Example: products/show/42 → ['products', 'show', '42']
        //  Visual:
        // Array
        //(
        //[0] => products
        // [1] => show  
        //[2] => 42
        // )
        $url = explode('/', $url);
        //Determine the controller
        $controllerName = !empty($url[0]) ? ucfirst($url[0]) . 'Controller' : 'HomeController';

        $method = $url[1] ?? 'index';
        $params = array_slice($url, 2);

        // get the controller file from the url  using directory and add extension to the file to internally do the operations in files 
        $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';
        
        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerName();
            if (method_exists($controller, $method)) {
                call_user_func_array([$controller, $method], $params);
            } else {
                die("Method $method not found");
            }
        } else {
            die("Controller $controllerName not found");
        }

    }

    
}
