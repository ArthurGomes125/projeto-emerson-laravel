<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Empresa;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.database', ':memory:');
    }

    public function test_dashboard_only_shows_data_for_the_authenticated_users_company(): void
    {
        $empresa = Empresa::create([
            'nome' => 'Empresa do Usuário',
            'razao_social' => 'Empresa do Usuário Ltda.',
        ]);
        $outraEmpresa = Empresa::create([
            'nome' => 'Outra Empresa',
            'razao_social' => 'Outra Empresa Ltda.',
        ]);
        $user = User::factory()->create(['empresa_id' => $empresa->id]);

        $categoria = Categoria::create([
            'empresa_id' => $empresa->id,
            'nome' => 'Bebidas',
        ]);
        Produto::create([
            'empresa_id' => $empresa->id,
            'categoria_id' => $categoria->id,
            'nome' => 'Suco da casa',
            'valor' => 12.50,
            'disponivel' => true,
            'destaque' => true,
        ]);
        Produto::create([
            'empresa_id' => $outraEmpresa->id,
            'nome' => 'Produto de outra empresa',
            'valor' => 99.90,
            'disponivel' => true,
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Empresa do Usuário')
            ->assertSee('Suco da casa')
            ->assertDontSee('Produto de outra empresa')
            ->assertSee('Bebidas');
    }

    public function test_dashboard_rejects_users_without_a_company(): void
    {
        $user = User::factory()->create(['empresa_id' => null]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }
}
