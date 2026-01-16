<?php
// adding the databas to the model to executed sqls and making changes 
require_once __DIR__ . '/Database.php';

class Model
{
    protected $db;

    //__construct() = Constructor - automatically runs when object is created
    // Creates a Database instance and stores connection in $this->db
    public function __construct() {
      $database=new Database(); //initialized objects
      $this->db=$database->connect();  
    }
}
