<?php

declare(strict_types=1);

require_once __DIR__ . '/../controleurs/ressources-controleur.php';
require_once __DIR__ . '/../controleurs/utilisateur-controleur.php';
require_once __DIR__ . '/../controleurs/erreur-controleur.php';

class Routeur
{
    private ControleurRessources $controleurRessources;
    private ControleurUtilisateur $controleurUtilisateur;
    private ControleurErreur $controleurErreur;

    public function __construct(
        ControleurRessources $controleurRessources,
        ControleurUtilisateur $controleurUtilisateur,
        ControleurErreur $controleurErreur
    ) {
        $this->controleurRessources = $controleurRessources;
        $this->controleurUtilisateur = $controleurUtilisateur;
        $this->controleurErreur = $controleurErreur;
    }

    public function router(): void
    {
        $methode = $_SERVER['REQUEST_METHOD'] ?? '';

        if ($methode !== 'GET' && $methode !== 'POST') {
            throw new RuntimeException('Méthode HTTP non autorisée.', 405);
        }

        if ($methode === 'POST' && !verifierJetonCsrf($_POST['jeton_csrf'] ?? null)) {
            throw new RuntimeException('Requête refusée.', 403);
        }

        $action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_FULL_SPECIAL_CHARS);

        switch ($action) {
            case 'liste':
                $this->controleurRessources->index();
                break;

            case 'ressource':
                $this->controleurRessources->afficher($this->lireIdGet());
                break;

            case 'utilisateur':
                $this->controleurUtilisateur->afficher(
                    $this->lireIdGet(),
                    $this->lireEvenementGet()
                );
                break;

            case 'utilisateur-ajouter':
                if ($methode === 'GET') {
                    $this->controleurUtilisateur->afficherFormulaireAjouter();
                    break;
                }

                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->traiterAjout();
                break;

            case 'confirmer-suppression':
                $this->exigerLecture();
                $this->controleurUtilisateur->confirmerSuppression($this->lireIdGet());
                break;

            case 'utilisateur-supprimer':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->supprimer($this->lireIdPost());
                break;

            case 'connexion':
                $this->exigerLecture();
                $this->controleurUtilisateur->connexion();
                break;

            case 'authentifier':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->authentifier($_POST);
                break;

            case 'deconnexion':
                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->deconnecter();
                break;

            case 'inscription':
                if ($methode === 'GET') {
                    $this->controleurUtilisateur->inscription();
                    break;
                }

                $this->exigerEcriture($_POST['jeton_csrf'] ?? null);
                $this->controleurUtilisateur->inscrire($_POST);
                break;

            default:
                throw new RuntimeException('Action inconnue.', 404);
        }
    }

    private function lireIdGet(): int
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id < 1) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    private function lireIdPost(): int
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        if ($id === false || $id === null || $id < 1) {
            throw new InvalidArgumentException('Identifiant invalide.', 400);
        }

        return $id;
    }

    private function lireEvenementGet(): ?int
    {
        $id = filter_input(INPUT_GET, 'evenement', FILTER_VALIDATE_INT);

        if ($id === null) {
            return null;
        }

        if ($id === false || $id < 1) {
            throw new InvalidArgumentException('Identifiant d’événement invalide.', 400);
        }

        return $id;
    }

    private function exigerLecture(): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
            throw new RuntimeException('Méthode non permise.', 405);
        }
    }

    private function exigerEcriture($jeton): void
    {
        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
            throw new RuntimeException('Méthode non permise.', 405);
        }

        if (!verifierJetonCsrf($jeton)) {
            throw new RuntimeException('Requête refusée.', 403);
        }
    }
}
