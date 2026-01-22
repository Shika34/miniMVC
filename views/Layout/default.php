<!DOCTYPE html> <!-- Déclaration du type de document HTML -->
<html lang="fr"> <!-- Début du HTML, langue = français -->
<head> <!-- En-tête du document -->
    <meta charset="UTF-8"> <!-- Encodage des caractères en UTF-8 -->
    <title>Mini MVC pédagogique</title> <!-- Titre de l'onglet du navigateur -->
    <link rel="stylesheet" href="/public/css/style.css">

</head>
<body> <!-- Corps de la page -->

<header> <!-- En-tête du site -->
    <h1>Mini MVC - Formation</h1> <!-- Titre principal du site -->
    <nav> <!-- Menu de navigation -->
        <a href="/home">Accueil</a> <!-- Lien vers le contrôleur Home -->
        |
        <a href="/articles">Articles</a> <!-- Lien vers le contrôleur Articles -->
        |
        <a href="/users">Utilisateur</a> <!-- Lien vers le contrôleur Users -->
    </nav>
</header>

<main> <!-- Contenu principal de la page -->
    <?= $content ?> <!-- On insère ici le contenu généré par la vue spécifique -->
</main>

<footer> <!-- Pied de page du site -->
    <p> Mini MVC - Projet pédagogique</p> <!-- Texte du footer -->
</footer>

</body>
</html>
