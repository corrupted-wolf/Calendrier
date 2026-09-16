<?php ob_start(); ?>

<h1>Confirmer la suppression</h1>

<p>
    Voulez-vous supprimer l'utilisateur
    <strong><?= htmlspecialchars($utilisateur['nomUtilisateur'], ENT_QUOTES, 'UTF-8') ?></strong> ?
</p>

<ul>
    <li>Prénom : <?= htmlspecialchars($utilisateur['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
    <li>Nom : <?= htmlspecialchars($utilisateur['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
    <li>Email : <?= htmlspecialchars($utilisateur['email'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
    <li>Téléphone : <?= htmlspecialchars($utilisateur['telephone'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
    <li>Rôle : <?= htmlspecialchars($utilisateur['role'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
</ul>

<form action="index.php?action=utilisateur-supprimer" method="post">
    <input type="hidden" name="jeton_csrf"
           value="<?= htmlspecialchars(jetonCsrf(), ENT_QUOTES, 'UTF-8') ?>">
    <input type="hidden" name="id" value="<?= (int) $utilisateur['idUtilisateur'] ?>">
    <button type="submit">Confirmer la suppression</button>
    <a href="index.php?action=utilisateurs">Annuler</a>
</form>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
