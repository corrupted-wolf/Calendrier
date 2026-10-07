<?php

declare(strict_types=1);

require_once __DIR__ . '/../Services/Authentification.php';

class Vue
{
    private Authentification $authentification;

    public function __construct(Authentification $authentification)
    {
        $this->authentification = $authentification;
    }

    public function afficher(string $fichier, array $donnees = [], string $titrePage = ''): void
    {
        $chemin = __DIR__ . '/' . $fichier . '.php';

        if (!is_file($chemin)) {
            throw new RuntimeException('Vue introuvable.');
        }

        extract($donnees, EXTR_SKIP);
        $utilisateurCourant = $this->authentification->utilisateur();
        ob_start();
        require $chemin;
        $contenu = ob_get_clean();

        require __DIR__ . '/gabarit.php';
    }
}
