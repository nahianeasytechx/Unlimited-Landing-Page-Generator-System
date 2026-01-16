<?php

class HomeController extends Controller
{
    public function index()
    {
        protectPage();


        $this->render('home',  $data = [
            'title' => 'Dashboard ',
         
        ]);
  
    }
}
