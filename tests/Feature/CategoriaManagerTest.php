<?php

namespace Tests\Feature;

use App\Livewire\CategoriaManager;
use App\Models\Categoria;
use App\Models\Empresa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CategoriaManagerTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_add_suggested_categories_without_duplicates(): void
    {
        $empresa = Empresa::create([
            'nome' => 'Lanchonete Teste',
            'razao_social' => 'Lanchonete Teste Ltda.',
        ]);
        $user = User::factory()->create(['empresa_id' => $empresa->id]);
        Categoria::create([
            'empresa_id' => $empresa->id,
            'nome' => 'Hambúrgueres',
            'icone' => '🍔',
        ]);
        $outraEmpresa = Empresa::create([
            'nome' => 'Outra Lanchonete',
            'razao_social' => 'Outra Lanchonete Ltda.',
        ]);
        Categoria::create([
            'empresa_id' => $outraEmpresa->id,
            'nome' => 'Categoria privada',
        ]);

        $this->actingAs($user);

        Livewire::test(CategoriaManager::class)
            ->assertSee('Hambúrgueres')
            ->assertDontSee('Categoria privada')
            ->call('adicionarSugestoes')
            ->assertSee('7 categorias sugeridas adicionadas.')
            ->call('adicionarSugestoes')
            ->assertSee('As categorias sugeridas já estão cadastradas.');

        $this->assertSame(8, Categoria::where('empresa_id', $empresa->id)->count());
        $this->assertSame(1, Categoria::where('empresa_id', $outraEmpresa->id)->count());
    }

    public function test_user_can_create_a_custom_category_but_not_a_duplicate_for_their_company(): void
    {
        $empresa = Empresa::create([
            'nome' => 'Lanchonete Personalizada',
            'razao_social' => 'Lanchonete Personalizada Ltda.',
        ]);
        $user = User::factory()->create(['empresa_id' => $empresa->id]);

        $this->actingAs($user);

        Livewire::test(CategoriaManager::class)
            ->set('nome', '  Milk-shakes  ')
            ->set('icone', '🥤')
            ->call('salvar')
            ->assertHasNoErrors()
            ->assertSee('Milk-shakes')
            ->set('nome', 'Milk-shakes')
            ->call('salvar')
            ->assertHasErrors(['nome']);

        $this->assertDatabaseHas('categorias', [
            'empresa_id' => $empresa->id,
            'nome' => 'Milk-shakes',
            'icone' => '🥤',
        ]);
        $this->assertSame(1, Categoria::where('empresa_id', $empresa->id)->count());
    }
}
