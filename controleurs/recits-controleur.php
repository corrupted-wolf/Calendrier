<?php

declare(strict_types=1);

require_once __DIR__ . '/../vues/vue.php';

class ControleurRecits
{
    private Vue $vue;

    public function __construct(Vue $vue)
    {
        $this->vue = $vue;
    }

    public function afficher(): void
    {
        $this->vue->afficher('recits', [], 'Récits utilisateurs');
    }
}
