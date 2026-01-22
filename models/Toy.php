<?php
require_once 'app/Model.php';
class Toy extends Model{

 public function __construct()
    {
        parent::__construct();      // récupère $this->db
        $this->table = 'toys';  // nom de la table
    }
   
}