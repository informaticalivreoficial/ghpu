<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_renders_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('GHPU')
            ->assertSee('Fale com a nossa equipe')
            ->assertSee('Solicitar atendimento');
    }
}
