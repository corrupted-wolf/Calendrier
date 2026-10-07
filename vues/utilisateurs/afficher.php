<h1><?= htmlspecialchars($utilisateur['nomUtilisateur'] ?? 'Utilisateur', ENT_QUOTES, 'UTF-8') ?></h1>

<article>
    <p><strong>Prénom :</strong> <?= htmlspecialchars($utilisateur['prenom'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Nom :</strong> <?= htmlspecialchars($utilisateur['nom'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Email :</strong> <?= htmlspecialchars($utilisateur['email'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Téléphone :</strong> <?= htmlspecialchars($utilisateur['telephone'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
    <p><strong>Rôle :</strong> <?= htmlspecialchars($utilisateur['role'] ?? '—', ENT_QUOTES, 'UTF-8') ?></p>
</article>

<p>
    <?php if ($idEvenement !== null): ?>
        <a href="ressource/<?= (int) $idEvenement ?>">Retour à la liste</a>
    <?php else: ?>
        <a href="liste">Retour à la liste</a>
    <?php endif; ?>
</p>
