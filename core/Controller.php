<?php
class Controller
{

    public function model($model){
        require_once __DIR__ . '/../app/models/' . $model.'.php';
        return new $model();
    }
    // for view files 
       protected function render($view, $data = []) {

        // make variables like $title available
        extract($data);

        // capture page HTML
        ob_start();
        require __DIR__ . '/../app/views/' . $view . '.php';
        $content = ob_get_clean();

        // load main layout
        require __DIR__ . '/../app/views/layouts/main-layout.php';
    } 
}
