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
            ->assertSee('Grupo de Hotéis e Pousadas de Ubatuba')
            ->assertSee('Fale com a nossa equipe')
            ->assertSee('Acesso dos colaboradores')
            ->assertSee('https://sistema.ghpu.com.br')
            ->assertSee('logomarca-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png')
            ->assertSee('metaimg-ghpu-grupo-de-hoteis-e-pousadas-de-ubatuba.png');
    }
}
