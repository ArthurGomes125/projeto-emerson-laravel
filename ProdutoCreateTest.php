<?php

namespace Tests\Feature;

use App\Livewire\ProdutoCreate;
use App\Models\Categoria;
use App\Models\Empresa;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProdutoCreateTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_a_product_for_their_company(): void
    {
        $empresa = Empresa::create([
            'nome' => 'Restaurante Teste',
            'razao_social' => 'Restaurante Teste Ltda.',
        ]);
        $user = User::factory()->create(['empresa_id' => $empresa->id]);
        $categoria = Categoria::create([
            'empresa_id' => $empresa->id,
            'nome' => 'Lanches',
        ]);

        $this->actingAs($user);

        Livewire::test(ProdutoCreate::class)
            ->set('nome', 'Hambúrguer da casa')
            ->set('descricao', 'Pão, carne e queijo')
            ->set('valor', '29.90')
            ->set('imagem', 'images/produtos/item.jpg')
            ->set('categoria_id', (string) $categoria->id)
            ->set('destaque', true)
            ->set('disponivel', true)
            ->call('salvar')
            ->assertHasNoErrors()
            ->assertSee('Produto cadastrado com sucesso.')
            ->assertSee('Hambúrguer da casa');

        $produto = Produto::where('nome', 'Hambúrguer da casa')->firstOrFail();
        $this->assertSame($empresa->id, $produto->empresa_id);
        $this->assertSame($categoria->id, $produto->categoria_id);
        $this->assertSame('29.90', $produto->valor);
        $this->assertSame('images/produtos/item.jpg', $produto->imagem);
        $this->assertTrue($produto->destaque);
        $this->assertTrue($produto->disponivel);
    }

    public function test_user_cannot_assign_a_category_owned_by_another_company(): void
    {
        $empresa = Empresa::create([
            'nome' => 'Minha Empresa',
            'razao_social' => 'Minha Empresa Ltda.',
        ]);
        $outraEmpresa = Empresa::create([
            'nome' => 'Outra Empresa',
            'razao_social' => 'Outra Empresa Ltda.',
        ]);
        $user = User::factory()->create(['empresa_id' => $empresa->id]);
        $categoria = Categoria::create([
            'empresa_id' => $outraEmpresa->id,
            'nome' => 'Categoria privada',
        ]);

        $this->actingAs($user);

        Livewire::test(ProdutoCreate::class)
            ->set('nome', 'Produto inválido')
            ->set('valor', '10.00')
            ->set('categoria_id', (string) $categoria->id)
            ->call('salvar')
            ->assertHasErrors(['categoria_id']);

        $this->assertDatabaseCount('produtos', 0);
    }

    public function test_product_registration_requires_authentication(): void
    {
        $this->get(route('produtos.index'))
            ->assertRedirect(route('login'));
    }
}
