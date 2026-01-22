<?php // Déclarer le début du code PHP

// Définir une constante ROOT qui va définir le chemin absolu du projet
define('ROOT', __DIR__ . DIRECTORY_SEPARATOR); 
// __DIR__ = dossier courant (creationMVC) 
// DIRECTORY_SEPARATOR = / ou \ selon l'os

// On inclut le fichier du router qui va générer les URLs
require ROOT . 'app/Router.php'; // On charge la class Rooter définie sur app/Router.php

require ROOT . 'app/Controller.php';

// On récupère l'URL de la requête (ex: index.php?url=home/index)
$url = $_GET['url'] ?? ''; // si l'URL n'existe pas dans la requête, on prend une chaîne vide

// On créé une instance de Router
$router = new Router(); 

// On demande au router d'exécuter la bonne page en fonction de l'URL
$router->run($url); // On appelle la méthode run() du router en lui passant l'URL

// faire fonctionner le code en changeant les termes français en anglais dans les views
// faire un crud pour User (name, password, email, phone)
// faire le html (views) pour toys , user, product
// faire la bdd simple

//BONUS : ajouter les vérifications