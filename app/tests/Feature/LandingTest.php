<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LandingTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lista_todos_os_modulos_com_precos_reais(): void
    {
        DB::table('module_prices')->insert(['module' => 'fat', 'price' => 25000]);
        $r = $this->get('/')->assertOk()->assertSee('Faturação')->assertSee('25.000 Kz/mês')->assertSee('Sob consulta');
        $this->assertSame(15, substr_count($r->getContent(), 'class="mcard reveal"'));
        $r->assertSee('/modulos/fat', false)->assertSee('/app/?register=1', false);
        $this->assertStringNotContainsString('<script>', $r->getContent()); // CSP: sem scripts inline
    }

    public function test_pagina_do_modulo_tem_funcionalidades_e_botao_de_compra(): void
    {
        DB::table('module_prices')->insert(['module' => 'fat', 'price' => 25000]);
        $this->get('/modulos/fat')->assertOk()->assertSee('10 tipos de documento')->assertSee('Comprar este módulo')->assertSee('/app/?buy=fat', false);
        // sem preço definido não há compra: pede informação
        $this->get('/modulos/crm')->assertOk()->assertSee('Pedir informação')->assertDontSee('/app/?buy=crm', false);
        $this->get('/modulos/inexistente')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertSee('/modulos/cont', false);
    }

    public function test_o_erp_continua_acessivel_e_catchall_nao_apanha_a_landing(): void
    {
        $this->get('/api/status')->assertOk();
        $this->get('/superadmin/login')->assertOk();
    }
}
