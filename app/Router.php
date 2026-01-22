<?php 

class Router{
    public function run($url){
        // On enlève les éventuels "/" au début et à la fin
        $url = trim($url, "/"); // ex: /home/index/ -> home/index

        // Si l'utl est vide, on céé un tableau vide, sinon on découpe sur "/"
        $parts = $url === '' ? [] : explode('/', $url);  //home/index -> ['home' , 'index']
        // Exemple pour : ['home', 'index]
        // home = controller
        //index = méthode du controleur

        // On récupère le nom du controleur (première partie de l'URL) ou Home par défaut
        $controllerName = !empty($parts[0]) ? ucfirst($parts[0]) : 'Home'; // home -> Home

        // On récupère le nom de la méthode (deuxième partie de l'URL) ou 'index' par défaut
        $methodeName = $parts[1] ?? 'index'; // S'il n'y a pas de deuxième partie, on prend l'index par défaut

        // On récupère maintenant les éventuels paramètres après controller et méthode
        $params = array_slice($parts, 2); // ['home', 'lire', 'test'] -> ['test']

        // On va construire le chemin du fichier controleur correspondant
        $controllerFile = ROOT . 'controllers/' . $controllerName .'.php'; //exemple : /controllers/Home.php

        // Si le fichier n'existe pas, on renvoie une erreur 404
        if (!file_exists($controllerFile)) {
            http_response_code(404); //On envoie un code HTTP 404
            echo "Controleur introuvable : {$controllerName}";
            return; // On arrête l'exécution de la méthode
        }

        // On inclut le fichier du controleur
        require_once $controllerFile; // On charge le fichier PHP du controleur

        // On vérifie si la classe du controller existe
        if (!class_exists($controllerName)) {
            http_response_code(500); //On envoie un code HTTP 500
            echo "Classe du controleur inrouvable : {$controllerName}";
            return; // On arrête l'exécution de la méthode
        }

        // On instancie le controleur
        $controller = new $controllerName(); // ex: new Home() pour la page d'accueil

        // On vérifie si la méthode demandée existe bien dans ce controleur
        if (!method_exists($controller, $methodeName)) { // On teste la présence de la méthode 
             http_response_code(404); //On envoie un code HTTP 404
             echo "Méthode {$methodeName} introuvable dans le controleur {$controllerName}";
             return;
        }

        //Si tout est OK, on appelle dynamiquement l méthode du controleur avec les paramètres
        call_user_func_array([$controller, $methodeName], $params); //exemple : $controller->index() ou $controller->lire(string $slug)
        // params = ?page=1$sort_by=desc -> toute la partie arès '?' qui se siture à la fin de l'URL
        // ou = /controller/mathod/params/ -> params
    }
}