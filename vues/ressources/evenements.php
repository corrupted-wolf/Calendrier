<?php ob_start(); ?>

<h1><?= htmlspecialchars($titrePage, ENT_QUOTES, 'UTF-8') ?></h1>

<?php if ($evenements === []): ?>
    <p>Aucun événement n'est disponible.</p>
<?php else: ?>
    <?php foreach ($evenements as $evenement): ?>
        <article>
            <h2>
                <a href="index.php?action=ressource&id=<?= (int)($evenement['idEvenement'] ?? 0) ?>">
                    <?= htmlspecialchars($evenement['titre'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            </h2>
            <?php if (!empty($evenement['description'])): ?>
                <p><strong><?= htmlspecialchars($evenement['description'], ENT_QUOTES, 'UTF-8') ?></strong></p>
            <?php endif; ?>
            <p><strong>Lieu :</strong> <?= htmlspecialchars($evenement['lieu'], ENT_QUOTES, 'UTF-8') ?></p>
            <p><strong>Date de début :</strong> <?= htmlspecialchars($evenement['dateDebut'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php if (!empty($evenement['dateFin'])): ?>
                <p><strong>Date de fin :</strong> <?= htmlspecialchars($evenement['dateFin'], ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <small>
                Statut : <?= htmlspecialchars($evenement['statut'], ENT_QUOTES, 'UTF-8') ?>
            </small>
        </article>
    <?php endforeach; ?>
<?php endif; ?>

<?php
$contenu = ob_get_clean();
require __DIR__ . '/../gabarit.php';
