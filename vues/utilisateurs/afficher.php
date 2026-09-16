<?php ob_start(); ?>

<h1><?= htmlspecialchars($utilisateur['nomUtilisateur'] ?? 'Utilisateur', ENT_QUOTES, 'UTF-8') ?></h1>

<article>
    <p><strong>Prénom :</strong> <?= htmlspecialchars($utilisateur['prenom'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Nom :</strong> <?= htmlspecialchars($utilisateur['nom'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Email :</strong> <?= htmlspecialchars($utilisateur['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Téléphone :</strong> <?= htmlspecialchars($utilisateur['telephone'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Rôle :</strong> <?= htmlspecialchars($utilisateur['role'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
</article>

<p>
    <a href="index.php?action=utilisateurs">Retour à la liste</a>
</p>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
