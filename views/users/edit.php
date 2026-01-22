<h1>Éditer un utilisateur</h1> <!-- Titre de la page d'édition -->

<p><a href="/users">← Retour à la liste</a></p> <!-- Lien pour revenir à la liste -->

<?php if (!empty($erreur)): ?> <!-- Si une erreur existe -->
    <p style="color:red;"><?= htmlspecialchars($erreur) ?></p> <!-- Affichage du message d'erreur -->
<?php endif; ?>

<form action="/users/update/<?= (int)$user['id'] ?>" method="post"> <!-- Formulaire d'édition, envoi vers /users/update/ID -->
    <p>
        <label for="name">Nom</label><br> <!-- Label du champ titre -->
        <input type="text" name="name" id="name"
               value="<?= htmlspecialchars($user['name']) ?>" required> <!-- Champ texte pré-rempli avec le titre existant -->
    </p>

     <p>
        <label for="password">Mot de passe</label><br> <!-- Label du champ titre -->
        <input type="password" name="password" id="password"
               value="<?= htmlspecialchars($user['password'])  ?>" required> <!-- Champ texte pour le titre, pré-rempli si $titre existe -->
    </p>
    <p>
        <label for="email">Email</label><br> <!-- Label du champ titre -->
        <input type="email" name="email" id="email"
               value="<?= htmlspecialchars($user['email']) ?>" required> <!-- Champ texte pour le titre, pré-rempli si $titre existe -->
    </p>
    <p>
        <label for="phone">Numéro de téléphone</label><br> <!-- Label du champ titre -->
        <input type="text" name="phone" id="phone"
               value="<?= htmlspecialchars($user['phone']) ?>" required> <!-- Champ texte pour le titre, pré-rempli si $titre existe -->
    </p>

    <p>
        <button type="submit">Mettre à jour</button> <!-- Bouton pour soumettre les modifications -->
    </p>
</form>
