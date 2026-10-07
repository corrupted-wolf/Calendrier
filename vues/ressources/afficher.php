<p><a href="liste">Retour aux événements</a></p>

<article>
    <h2>
        <a href="ressource/<?= (int) $evenement['idEvenement'] ?>">
           <?= htmlspecialchars($evenement['titre'], ENT_QUOTES, 'UTF-8') ?>
        </a>
    </h2>

    <?php if (!empty($evenement['description'])): ?>
        <p><?= nl2br(htmlspecialchars($evenement['description'], ENT_QUOTES, 'UTF-8')) ?></p>
    <?php endif; ?>

    <ul>
        <li><strong>Lieu :</strong> <?= htmlspecialchars($evenement['lieu'] ?? '—', ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Date début :</strong> <?= htmlspecialchars($evenement['dateDebut'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Date fin :</strong> <?= htmlspecialchars($evenement['dateFin'] ?? '—', ENT_QUOTES, 'UTF-8') ?></li>
        <li><strong>Statut :</strong> <?= htmlspecialchars($evenement['statut'] ?? '', ENT_QUOTES, 'UTF-8') ?></li>
    </ul>
</article>

<?php

require __DIR__ . '/../utilisateurs/liste.php';
