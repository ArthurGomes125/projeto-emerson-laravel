<?php

namespace Tests\Feature;

use App\Livewire\CadastroComponent;
use App\Livewire\LoginComponent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class CadastroComponentTest extends TestCase
{
    use RefreshDatabase;

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite.database', ':memory:');
    }

    public function test_it_creates_a_company_and_its_user(): void
    {
        Livewire::test(CadastroComponent::class)
            ->set('razao_social', 'Empresa Exemplo Ltda.')
            ->set('whatsapp', '11999999999')
            ->set('nome', 'Pessoa Responsável')
            ->set('email', 'responsavel@example.com')
            ->set('senha', 'senha-segura-123')
            ->call('cadastrar')
            ->assertHasNoErrors()
            ->assertSee('Cadastro realizado com sucesso!');

        $this->assertDatabaseHas('empresas', [
            'nome' => 'Empresa Exemplo Ltda.',
            'razao_social' => 'Empresa Exemplo Ltda.',
            'email' => 'responsavel@example.com',
        ]);

        $user = User::where('email', 'responsavel@example.com')->firstOrFail();
        $this->assertSame('Pessoa Responsável', $user->name);
        $this->assertSame('admin', $user->papel);
        $this->assertTrue(Hash::check('senha-segura-123', $user->password));
    }

    public function test_a_registered_user_can_log_in_with_the_same_credentials(): void
    {
        Livewire::test(CadastroComponent::class)
            ->set('razao_social', 'Empresa para Login Ltda.')
            ->set('whatsapp', '11999999999')
            ->set('nome', 'Pessoa Cadastrada')
            ->set('email', 'login@example.com')
            ->set('senha', 'senha-segura-123')
            ->call('cadastrar')
            ->assertHasNoErrors();

        Livewire::test(LoginComponent::class)
            ->set('email', 'login@example.com')
            ->set('password', 'senha-segura-123')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertTrue(Auth::check());
        $this->assertSame('login@example.com', Auth::user()->email);
    }

    public function test_it_rejects_an_email_already_in_use(): void
    {
        User::factory()->create(['email' => 'responsavel@example.com']);

        Livewire::test(CadastroComponent::class)
            ->set('razao_social', 'Empresa Exemplo Ltda.')
            ->set('whatsapp', '11999999999')
            ->set('nome', 'Pessoa Responsável')
            ->set('email', 'responsavel@example.com')
            ->set('senha', 'senha-segura-123')
            ->call('cadastrar')
            ->assertHasErrors(['email' => 'unique']);

        $this->assertDatabaseCount('empresas', 0);
    }

    public function test_validation_errors_are_displayed_in_brazilian_portuguese(): void
    {
        Livewire::test(CadastroComponent::class)
            ->call('cadastrar')
            ->assertHasErrors(['razao_social' => 'required'])
            ->assertSee('O campo razão social é obrigatório.');
    }

    public function test_it_logins_with_valid_credentials(): void
    {
        User::factory()->create([
            'email' => 'responsavel@example.com',
            'password' => Hash::make('senha-segura-123'),
            'ativo' => true,
        ]);

        Livewire::test(LoginComponent::class)
            ->set('email', 'responsavel@example.com')
            ->set('password', 'senha-segura-123')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertTrue(Auth::check());
    }

    public function test_it_rejects_invalid_login_credentials(): void
    {
        User::factory()->create([
            'email' => 'responsavel@example.com',
            'password' => Hash::make('senha-correta-123'),
            'ativo' => true,
        ]);

        Livewire::test(LoginComponent::class)
            ->set('email', 'responsavel@example.com')
            ->set('password', 'senha-errada-123')
            ->call('login')
            ->assertHasErrors(['login']);
    }

    public function test_forms_disable_native_browser_validation(): void
    {
        Livewire::test(CadastroComponent::class)->assertSee('novalidate');
        Livewire::test(LoginComponent::class)->assertSee('novalidate');
    }
}
