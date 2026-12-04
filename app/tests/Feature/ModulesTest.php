<?php

namespace Tests\Feature;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModulesTest extends TestCase
{
    use RefreshDatabase;

    public function test_cliente_so_com_faturacao_e_super_admin_adiciona_e_bloqueia_modulos(): void
    {
        $this->artisan('superadmin:create', ['email' => 'dono@marksuite.test', '--password' => 'SenhaForte2026x'])->assertSuccessful();
        $reg = $this->postJson('/api/auth/register', ['companyName' => 'So Fatura', 'name' => 'Ana', 'email' => 'ana@f.test', 'password' => 'Segura12345x', 'modules' => ['fat']])->assertCreated();
        $h = ['Authorization' => 'Bearer ' . $reg->json('token')];
        $mods = $reg->json('user.tenant.modules');
        $this->assertContains('fat', $mods);
        $this->assertContains('cc', $mods);
        $this->assertNotContains('crm', $mods);

        // módulo não contratado: escrita 403, leitura vazia; contratado funciona
        $this->postJson('/api/opportunities', ['title' => 'X'], $h)->assertStatus(403)->assertJson(['code' => 'MODULE_LOCKED']);
        $this->getJson('/api/projects', $h)->assertOk()->assertExactJson([]);
        $this->getJson('/api/documents', $h)->assertOk();
        $this->getJson('/api/dashboard', $h)->assertOk();

        // super admin insere o CRM
        $t = Tenant::first();
        $this->post('/superadmin/login', ['email' => 'dono@marksuite.test', 'password' => 'SenhaForte2026x']);
        $this->post("/superadmin/empresas/{$t->id}/modulos", ['action' => 'add', 'module' => 'crm'])->assertRedirect();
        $this->assertContains('crm', Tenant::first()->modules);
        $this->app['auth']->forgetGuards();
        $this->assertContains('crm', $this->getJson('/api/auth/me', $h)->json('tenant.modules'));
        $this->get("/superadmin/empresas/{$t->id}")->assertOk()->assertSee('Bloquear módulo');

        // e bloqueia a faturação
        $this->post("/superadmin/empresas/{$t->id}/modulos", ['action' => 'remove', 'module' => 'fat'])->assertRedirect();
        $this->app['auth']->forgetGuards();
        $this->assertNotContains('fat', $this->getJson('/api/auth/me', $h)->json('tenant.modules'));
        $this->postJson('/api/documents', [], $h)->assertStatus(403)->assertJson(['code' => 'MODULE_LOCKED']);
        $this->get('/superadmin/empresas')->assertOk();
    }
}
