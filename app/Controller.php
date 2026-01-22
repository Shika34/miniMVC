<?php

abstract class Controller {
    public function render(string $fileName, array $data = []) {
        extract($data, EXTR_SKIP); // ['articles'=> 'Francis'] -> $article = "Francis"
        
        ob_start(); // Pour que le echo soit mis en mémoire du serveur , pas sur le navigateur

        $controllerDir = strtolower(get_class($this)); // class Home -> home

        $viewPath = ROOT . 'views/' . $controllerDir . '/' . $fileName . '.php';

        if (!file_exists($viewPath)) {
            $viewPath = ROOT . "views/404.php"; 
            
        //OU

        $errorFile = ROOT . 'views/' . $controllerDir . '/404.php';

        if (!file_exists($errorFile)) {
            throw new RuntimeException("Vue introuvable");
        }
    }

        require $viewPath;

        $content = ob_get_clean(); // Récupère le HTML chargé dans le view path

        require ROOT . 'views/Layout/default.php';
    }

    public function loadModel(string $model){
        $modelPath = ROOT . 'models/' . $model . '.php';

        if (!file_exists($modelPath)) {
            throw new RuntimeException("Modèle introuvable");
        }
        require_once $modelPath;

        if (!class_exists($model)) {
            throw new RuntimeException("La class est introuvable");
        }

        $this->$model = new $model();
    }
}