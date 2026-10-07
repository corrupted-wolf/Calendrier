<?php

declare(strict_types=1);

require_once __DIR__ . '/../vues/vue.php';

class ControleurAccueil
{
    private Vue $vue;

    public function __construct(Vue $vue)
    {
        $this->vue = $vue;
    }

    public function afficher(): void
    {
        $this->vue->afficher('accueil', [
            'nomProjet' => 'Calendrier',
            'auteur' => 'Charles Daigle',
            'versionPhp' => '8.4',
        ], 'Calendrier');
    }
}
