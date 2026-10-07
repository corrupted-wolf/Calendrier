<?php

declare(strict_types=1);

require_once __DIR__ . '/../modeles/utilisateurs-modele.php';
require_once __DIR__ . '/../modeles/utilisateur.php';
require_once __DIR__ . '/../Services/Authentification.php';
require_once __DIR__ . '/../vues/vue.php';

class ControleurUtilisateur
{
    private Utilisateur $utilisateurs;
    private Authentification $authentification;
    private Vue $vue;

    public function __construct(
        Utilisateur $utilisateurs,
        Authentification $authentification,
        Vue $vue
    ) {
        $this->utilisateurs = $utilisateurs;
        $this->authentification = $authentification;
        $this->vue = $vue;
    }

    public function connexion(?string $erreur = null, string $identifiant = ''): void
    {
        if ($this->authentification->utilisateur() !== null) {
            header('Location: liste');
            exit;
        }

        $this->vue->afficher(
            'utilisateurs/connexion',
            compact('erreur', 'identifiant'),
            'Connexion'
        );
    }

    public function authentifier(array $donnees): void
    {
        $identifiant = trim((string) ($donnees['identifiant'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $utilisateur = $this->utilisateurs->trouverParIdentifiant($identifiant);

        if ($utilisateur === null
            || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
            $this->connexion('Identifiant ou mot de passe invalide.', $identifiant);
            return;
        }

        $this->authentification->connecter($utilisateur);
        header('Location: liste');
        exit;
    }

    public function deconnecter(): void
    {
        $this->authentification->deconnecter();
        header('Location: liste');
        exit;
    }

    public function inscription(?string $erreur = null, string $identifiant = ''): void
    {
        if ($this->authentification->utilisateur() !== null) {
            header('Location: liste');
            exit;
        }

        $this->vue->afficher(
            'utilisateurs/inscription',
            compact('erreur', 'identifiant'),
            'Inscription'
        );
    }

    public function inscrire(array $donnees): void
    {
        if ($this->authentification->utilisateur() !== null) {
            header('Location: liste');
            exit;
        }

        $nom = trim((string) ($donnees['nom'] ?? ''));
        $identifiant = trim((string) ($donnees['identifiant'] ?? ''));
        $motDePasse = (string) ($donnees['mot_de_passe'] ?? '');
        $confirmationMotDePasse = (string) ($donnees['confirmation_mot_de_passe'] ?? '');
        $erreur = null;

        if ($nom === '' || strlen($nom) > 50) {
            $erreur = 'Le nom est obligatoire et ne doit pas dépasser 50 caractères.';
        } elseif ($identifiant === '' || strlen($identifiant) > 50) {
            $erreur = 'L’identifiant est obligatoire et ne doit pas dépasser 50 caractères.';
        } elseif ($motDePasse === '' || strlen($motDePasse) > 255) {
            $erreur = 'Le mot de passe est obligatoire et ne doit pas dépasser 255 caractères.';
        } elseif ($motDePasse !== $confirmationMotDePasse) {
            $erreur = 'La confirmation du mot de passe ne correspond pas.';
        } elseif ($this->utilisateurs->identifiantExiste($identifiant)) {
            $erreur = 'Cet identifiant est déjà utilisé.';
        }

        if ($erreur !== null) {
            $this->vue->afficher(
                'utilisateurs/inscription',
                compact('erreur', 'nom', 'identifiant'),
                'Inscription'
            );
            return;
        }

        $id = $this->utilisateurs->ajouterUtilisateur(
            $identifiant,
            $motDePasse,
            null,
            $nom,
            null,
            null,
            'client'
        );
        $utilisateur = $this->utilisateurs->obtenirUtilisateur($id);

        if ($utilisateur === null) {
            throw new RuntimeException('Impossible de charger le compte créé.');
        }

        $this->authentification->connecter([
            'id' => $utilisateur['idUtilisateur'],
            'nom' => $utilisateur['nom'],
            'identifiant' => $utilisateur['nomUtilisateur'],
        ]);
        header('Location: liste');
        exit;
    }

    public function afficher(int $idUtilisateur, ?int $idEvenement = null): void
    {
        $utilisateur = $this->utilisateurs->obtenirUtilisateur($idUtilisateur);

        if ($utilisateur === null) {
            throw new RuntimeException('Utilisateur introuvable.', 404);
        }

        $this->vue->afficher(
            'utilisateurs/afficher',
            ['utilisateur' => $utilisateur, 'idEvenement' => $idEvenement],
            'Utilisateur : ' . ($utilisateur['nomUtilisateur'] ?? '')
        );
    }

    public function afficherFormulaireAjouter(): void
    {
        $this->vue->afficher(
            'utilisateurs/ajouter',
            ['erreurs' => [], 'valeurs' => []],
            'Ajouter un utilisateur'
        );
    }

    public function traiterAjout(): void
    {
        $valeurs = [
            'nomUtilisateur' => trim((string) ($_POST['nomUtilisateur'] ?? '')),
            'password' => (string) ($_POST['password'] ?? ''),
            'prenom' => trim((string) ($_POST['prenom'] ?? '')),
            'nom' => trim((string) ($_POST['nom'] ?? '')),
            'email' => trim((string) ($_POST['email'] ?? '')),
            'telephone' => trim((string) ($_POST['telephone'] ?? '')),
            'role' => (string) ($_POST['role'] ?? 'client'),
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
            $this->vue->afficher(
                'utilisateurs/ajouter',
                ['erreurs' => $erreurs, 'valeurs' => $valeurs],
                'Ajouter un utilisateur'
            );
            return;
        }

        $this->utilisateurs->ajouterUtilisateur(
            $valeurs['nomUtilisateur'],
            $valeurs['password'],
            $valeurs['prenom'] !== '' ? $valeurs['prenom'] : null,
            $valeurs['nom'] !== '' ? $valeurs['nom'] : null,
            $valeurs['email'] !== '' ? $valeurs['email'] : null,
            $valeurs['telephone'] !== '' ? $valeurs['telephone'] : null,
            $valeurs['role']
        );

        header('Location: liste');
        exit;
    }

    public function confirmerSuppression(int $idUtilisateur): void
    {
        $utilisateur = $this->utilisateurs->obtenirUtilisateur($idUtilisateur);

        if ($utilisateur === null) {
            throw new RuntimeException('Utilisateur introuvable.', 404);
        }

        $this->vue->afficher(
            'utilisateurs/confirmer-suppression',
            ['utilisateur' => $utilisateur],
            'Confirmer la suppression'
        );
    }

    public function supprimer(int $idUtilisateur): void
    {
        $utilisateur = $this->utilisateurs->obtenirUtilisateur($idUtilisateur);

        if ($utilisateur === null) {
            throw new RuntimeException('Utilisateur introuvable.', 404);
        }

        $totalEvenements = $this->utilisateurs->compterEvenementsCrees($idUtilisateur);

        if ($totalEvenements > 0) {
            throw new RuntimeException(
                "Impossible de supprimer l’utilisateur. Il a créé $totalEvenements événement(s).",
                409
            );
        }

        $this->utilisateurs->supprimerUtilisateur($idUtilisateur);

        header('Location: liste');
        exit;
    }
}
