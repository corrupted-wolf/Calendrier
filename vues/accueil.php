<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title><?= htmlspecialchars($nomProjet, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <h1>Projet : <?= htmlspecialchars($nomProjet, ENT_QUOTES, 'UTF-8') ?></h1>
    <p>Auteur : <?= htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8') ?></p>
    <p>Version PHP : <?= htmlspecialchars($versionPhp, ENT_QUOTES, 'UTF-8') ?></p>
</body>
</html>
