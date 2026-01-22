<h1>Créer un utilisateur</h1> <!-- Titre de la page -->

<p><a href="/users">← Retour à la liste</a></p> <!-- Lien pour revenir à la liste -->

<?php if (!empty($erreur)): ?> <!-- Si une variable $erreur existe et n'est pas vide -->
    <p style="color:red;"><?= htmlspecialchars($erreur) ?></p> <!-- On affiche le message d'erreur en rouge -->
<?php endif; ?>

<form action="/users/save" method="post"> <!-- Formulaire qui envoie les données en POST vers /articles/enregistrer -->
    <p>
        <label for="name">Nom</label><br> <!-- Label du champ titre -->
        <input type="text" name="name" id="name"
               value="<?= isset($name) ? htmlspecialchars($name) : '' ?>" required> <!-- Champ texte pour le titre, pré-rempli si $titre existe -->
    </p>

    <p>
        <label for="password">Mot de passe</label><br> <!-- Label du champ titre -->
        <input type="password" name="password" id="password"
               value="<?= isset($password) ? htmlspecialchars($password) : '' ?>" required> <!-- Champ texte pour le titre, pré-rempli si $titre existe -->
    </p>
    <p>
        <label for="email">Email</label><br> <!-- Label du champ titre -->
        <input type="email" name="email" id="email"
               value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required> <!-- Champ texte pour le titre, pré-rempli si $titre existe -->
    </p>
    <p>
        <label for="phone">Numéro de téléphone</label><br> <!-- Label du champ titre -->
        <input type="text" name="phone" id="phone"
               value="<?= isset($phone) ? htmlspecialchars($phone) : '' ?>" required> <!-- Champ texte pour le titre, pré-rempli si $titre existe -->
    </p>

    <p>
        <button type="submit">Enregistrer</button> <!-- Bouton pour envoyer le formulaire -->
    </p>
</form>
