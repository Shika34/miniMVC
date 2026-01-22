<h1>Liste des utilisateurs</h1> <!-- Titre de la page de liste -->

<p>
    <a href="/users/create" class="button">Créer un nouvel utilisateur</a>
</p> <!-- Lien vers le formulaire de création -->

<?php if (empty($users)): ?> <!-- Si le tableau $articles est vide -->
    <p>Aucun utilisateur pour le moment.</p> <!-- Message s'il n'y a aucun article -->
<?php else: ?> <!-- Sinon, il y a des articles -->
    <ul> <!-- On commence une liste HTML -->
      <ul>
    <?php foreach ($users as $user): ?>
        <li>
            <a href="/users/details/<?= htmlspecialchars($user['id']) ?>">
                <?= htmlspecialchars($user['name']) ?>
            </a>
            |
            <a href="/users/edit/<?= (int)$user['id'] ?>">Éditer</a>
            |
            <a href="/users/delete/<?= (int)$user['id'] ?>"
               onclick="return confirm('Supprimer cet utilisateur ?');">
                Supprimer
            </a>
        </li>
    <?php endforeach; ?>
</ul>

    </ul> <!-- Fin de la liste -->
<?php endif; ?> <!-- Fin du if -->
