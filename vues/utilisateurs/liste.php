<?php
?>

<section>
    <h2>Utilisateurs liés</h2>

    <p>
    <a href="utilisateur-ajouter">
        Ajouter un utilisateur
    </a>
    </p>
    <?php if (empty($utilisateurs)): ?>
        <p>Aucun utilisateur lié à cet événement.</p>
    <?php else: ?>
        <?php foreach ($utilisateurs as $utilisateur): ?>
            <article>
                <h3>
                    <a href="utilisateur/<?= (int) ($utilisateur['idUtilisateur'] ?? 0) ?>?evenement=<?= (int) ($evenement['idEvenement'] ?? 0) ?>">
                        <?= htmlspecialchars($utilisateur['nomUtilisateur'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                    </a>
                </h3>

                <p>
                    <?= htmlspecialchars(trim(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? '')), ENT_QUOTES, 'UTF-8') ?>
                </p>

                <?php if (!empty($utilisateur['email'])): ?>
                    <p>Email : <?= htmlspecialchars($utilisateur['email'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <?php if (!empty($utilisateur['telephone'])): ?>
                    <p>Téléphone : <?= htmlspecialchars($utilisateur['telephone'], ENT_QUOTES, 'UTF-8') ?></p>
                <?php endif; ?>

                <p>
                    <a href="confirmer-suppression/<?= (int) ($utilisateur['idUtilisateur'] ?? 0) ?>">
                        Supprimer
                    </a>
                </p>
            </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
