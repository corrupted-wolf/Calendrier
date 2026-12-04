<?php

namespace Tests\Feature;

use Tests\TestCase;

class ReactCalendarTest extends TestCase
{
    // Laravel doit servir le conteneur React pour les routes de liste et de détail.
    public function test_react_calendar_serves_the_spa_shell_for_list_and_detail_routes(): void
    {
        $this->get('/app')
            ->assertOk()
            ->assertSee('id="react-calendar-app"', false)
            ->assertSee('/build/assets/react-calendar-', false);

        $this->get('/app/evenements/42')
            ->assertOk()
            ->assertSee('id="react-calendar-app"', false)
            ->assertSee('/build/assets/react-calendar-', false);
    }
}
