<?php
require_once 'app/Model.php';
class User extends Model{

 public function __construct()
    {
        parent::__construct();      // récupère $this->db
        $this->table = 'users';  // nom de la table
    }
   
}