<?php
require_once 'app/Model.php';
class Article extends Model{

 public function __construct()
    {
        parent::__construct();      // récupère $this->db
        $this->table = 'articles';  // nom de la table
    }
   
}