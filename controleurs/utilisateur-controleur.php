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

function afficherFormulaireAjouterUtilisateur(): void
{
    $titrePage = 'Ajouter un utilisateur';
    $erreurs = [];
    $valeurs = [];

    require __DIR__ . '/../vues/utilisateurs/ajouter.php';
}

function traiterAjoutUtilisateur(PDO $pdo): void
{
    $valeurs = [
        'nomUtilisateur' => trim((string)($_POST['nomUtilisateur'] ?? '')),
        'password' => (string)($_POST['password'] ?? ''),
        'prenom' => trim((string)($_POST['prenom'] ?? '')),
        'nom' => trim((string)($_POST['nom'] ?? '')),
        'email' => trim((string)($_POST['email'] ?? '')),
        'telephone' => trim((string)($_POST['telephone'] ?? '')),
        'role' => (string)($_POST['role'] ?? 'client'),
    ];

    $erreurs = [];

    if ($valeurs['nomUtilisateur'] === '') {
        $erreurs['nomUtilisateur'] = 'Le nom d’utilisateur est obligatoire.';
    }

    if (strlen($valeurs['nomUtilisateur']) > 50) {
        $erreurs['nomUtilisateur'] = 'Le nom d’utilisateur ne doit pas dépasser 50 caractères.';
    }

    if ($valeurs['password'] === '') {
        $erreurs['password'] = 'Le mot de passe est obligatoire.';
    }

    if (strlen($valeurs['password']) > 255) {
        $erreurs['password'] = 'Le mot de passe ne doit pas dépasser 255 caractères.';
    }

    if ($valeurs['email'] !== '' && !filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs['email'] = 'L’email est invalide.';
    }

    if (!in_array($valeurs['role'], ['client', 'employe', 'administrateur'], true)) {
        $erreurs['role'] = 'Rôle invalide.';
    }

    if ($erreurs !== []) {
        $titrePage = 'Ajouter un utilisateur';
        require __DIR__ . '/../vues/utilisateurs/ajouter.php';
        return;
    }

    ajouterUtilisateur(
        $pdo,
        $valeurs['nomUtilisateur'],
        $valeurs['password'],
        $valeurs['prenom'] !== '' ? $valeurs['prenom'] : null,
        $valeurs['nom'] !== '' ? $valeurs['nom'] : null,
        $valeurs['email'] !== '' ? $valeurs['email'] : null,
        $valeurs['telephone'] !== '' ? $valeurs['telephone'] : null,
        $valeurs['role']
    );

    header('Location: index.php?action=utilisateurs');
    exit;
}

function supprimerUtilisateur(PDO $pdo, int $idUtilisateur): bool
{
    $requete = $pdo->prepare(
        'DELETE FROM Utilisateurs WHERE idUtilisateur = :idUtilisateur'
    );
    $requete->execute(['idUtilisateur' => $idUtilisateur]);

    return $requete->rowCount() === 1;
}

function confirmerSuppressionUtilisateur(PDO $pdo, int $idUtilisateur): void
{
    $utilisateur = obtenirUtilisateur($pdo, $idUtilisateur);

    if ($utilisateur === null) {
        afficherErreur('Utilisateur introuvable.', 404);
        return;
    }

    $titrePage = 'Confirmer la suppression';
    require __DIR__ . '/../vues/utilisateurs/confirmer-suppression.php';
}

function supprimerUtilisateurAction(PDO $pdo, int $idUtilisateur): void
{
    $utilisateur = obtenirUtilisateur($pdo, $idUtilisateur);

    if ($utilisateur === null) {
        afficherErreur('Utilisateur introuvable.', 404);
        return;
    }

    $requete = $pdo->prepare('SELECT COUNT(*) FROM Evenements WHERE creePar = :idUtilisateur');
    $requete->execute(['idUtilisateur' => $idUtilisateur]);
    $totalEvenements = (int) $requete->fetchColumn();

    if ($totalEvenements > 0) {
        http_response_code(409);
        $titrePage = 'Erreur';
        $messageErreur = "Impossible de supprimer l’utilisateur. Il a créé $totalEvenements événement(s).";
        require __DIR__ . '/../vues/erreur.php';
        return;
    }

    supprimerUtilisateur($pdo, $idUtilisateur);

    header('Location: index.php?action=utilisateurs');
    exit;
}
