<?php
declare(strict_types=1);

require_once __DIR__ . '/../modeles/utilisateurs-modele.php'; 

function afficherUtilisateur(PDO $pdo, int $idUtilisateur): void
{
    $utilisateur = obtenirUtilisateur($pdo, $idUtilisateur);
    if ($utilisateur === null) {
        afficherErreur('Utilisateur introuvable.', 404);
        return;
    }

    $titrePage = 'Utilisateur : ' . ($utilisateur['nomUtilisateur'] ?? '');
    require __DIR__ . '/../vues/utilisateurs/afficher.php'; 
}

function listerUtilisateurs(PDO $pdo): void
{
    $utilisateurs = obtenirUtilisateurs($pdo);
    $titrePage = 'Utilisateurs';
    require __DIR__ . '/../vues/utilisateurs/liste.php'; 
}
