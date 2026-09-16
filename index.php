<?php

declare(strict_types=1);

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/modeles/ressources-modele.php';
    require_once __DIR__ . '/modeles/utilisateurs-modele.php';
    require_once __DIR__ . '/controleurs/ressources-controleur.php';
    require_once __DIR__ . '/controleurs/utilisateur-controleur.php';

    $action = $_GET['action'] ?? 'liste';

    $actionsPermises = [
        'liste',            
        'ressource',        
        'utilisateurs',     
        'utilisateur',      
    ];

    if (!in_array($action, $actionsPermises, true)) {
        $action = 'liste';
    }

    switch ($action) {
        case 'liste':
            afficherEvenements($pdo);
            break;

        case 'ressource':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($id > 0) {
                afficherEvenement($pdo, $id);
            } else {
                afficherEvenements($pdo);
            }
            break;

        case 'utilisateurs':
            listerUtilisateurs($pdo);
            break;

        case 'utilisateur':
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            if ($id > 0) {
                afficherUtilisateur($pdo, $id);
            } else {
                listerUtilisateurs($pdo);
            }
            break;

        default:
            afficherEvenements($pdo);
            break;
    }

} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Une erreur est survenue lors du traitement de votre requête.';
    require __DIR__ . '/vues/erreur.php';
}
