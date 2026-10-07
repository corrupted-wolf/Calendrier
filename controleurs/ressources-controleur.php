<?php

declare(strict_types=1);

require_once __DIR__ . '/../modeles/ressources-modele.php';
require_once __DIR__ . '/../modeles/utilisateurs-modele.php';
require_once __DIR__ . '/../vues/vue.php';
require_once __DIR__ . '/erreur-controleur.php';

class ControleurRessources
{
    private RessourcesModele $ressources;
    private UtilisateursModele $utilisateurs;
    private Vue $vue;
    private ControleurErreur $erreurs;

    public function __construct(
        RessourcesModele $ressources,
        UtilisateursModele $utilisateurs,
        Vue $vue,
        ControleurErreur $erreurs
    ) {
        $this->ressources = $ressources;
        $this->utilisateurs = $utilisateurs;
        $this->vue = $vue;
        $this->erreurs = $erreurs;
    }

    public function index(): void
    {
        $this->vue->afficher(
            'ressources/evenements',
            ['evenements' => $this->ressources->obtenirRessources()],
            'Événements'
        );
    }

    public function afficher(int $idEvenement): void
    {
        $evenement = $this->ressources->obtenirRessource($idEvenement);

        if ($evenement === null) {
            $this->erreurs->afficher('Événement introuvable.', 404);
            return;
        }

        $this->vue->afficher(
            'ressources/afficher',
            [
                'evenement' => $evenement,
                'utilisateurs' => $this->utilisateurs->obtenirUtilisateursParEvenement($idEvenement),
            ],
            $evenement['titre'] ?? 'Événement'
        );
    }
}
