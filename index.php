<?php

declare(strict_types=1);

require_once __DIR__ . '/config/securite.php';
demarrerSession();

require_once __DIR__ . '/controleurs/erreur-controleur.php';

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/modeles/ressources-modele.php';
    require_once __DIR__ . '/modeles/utilisateurs-modele.php';
    require_once __DIR__ . '/controleurs/ressources-controleur.php';
    require_once __DIR__ . '/controleurs/utilisateur-controleur.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        afficherErreur('Méthode HTTP non autorisée.', 405);
        return;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
            afficherErreur('Requête refusée.', 403);
            return;
        }
    }

    $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $actionsPermises = [
        'liste',
        'ressource',
        'utilisateurs',
        'utilisateur',
        'utilisateur-ajouter',
        'confirmer-suppression',
        'utilisateur-supprimer',
    ];

    if ($action === null || !in_array($action, $actionsPermises, true)) {
        afficherErreur('Action inconnue.', 404);
        return;
    }

    switch ($action) {
        case 'liste':
            afficherEvenements($pdo);
            break;

        case 'ressource':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if ($id === false || $id === null || $id < 1) {
                afficherErreur('Identifiant invalide.', 400);
                return;
            }
            afficherEvenement($pdo, $id);
            break;

        case 'utilisateurs':
            listerUtilisateurs($pdo);
            break;

        case 'utilisateur':
            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if ($id === false || $id === null || $id < 1) {
                afficherErreur('Identifiant invalide.', 400);
                return;
            }
            afficherUtilisateur($pdo, $id);
            break;
            
        case 'utilisateur-ajouter':
            if ($_SERVER['REQUEST_METHOD'] === 'GET') {
                afficherFormulaireAjouterUtilisateur();
                break;
            }

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            traiterAjoutUtilisateur($pdo);
            break;

        case 'confirmer-suppression':
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
            if ($id === false || $id === null || $id < 1) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            confirmerSuppressionUtilisateur($pdo, $id);
            break;

        case 'utilisateur-supprimer':
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                afficherErreur('Méthode non permise.', 405);
                break;
            }

            if (!verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
                afficherErreur('Requête refusée.', 403);
                break;
            }

            $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
            if ($id === false || $id === null || $id < 1) {
                afficherErreur('Identifiant invalide.', 400);
                break;
            }

            supprimerUtilisateurAction($pdo, $id);
            break;
    }

} catch (Throwable $exception) {
    error_log($exception->getMessage());
    afficherErreur('Une erreur est survenue lors du traitement de votre requête.', 500);
}
