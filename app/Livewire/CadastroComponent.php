<?php

namespace App\Livewire;

use App\Models\Empresa;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class CadastroComponent extends Component
{
    public string $razao_social = '';

    public string $whatsapp = '';

    public string $nome = '';

    public string $email = '';

    public string $senha = '';

    public function cadastrar(): void
    {
        $dados = $this->validate([
            'razao_social' => ['required', 'string', 'max:255'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'nome' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'senha' => ['required', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($dados): void {
            $empresa = Empresa::create([
                'nome' => $dados['razao_social'],
                'razao_social' => $dados['razao_social'],
                'whatsapp' => $dados['whatsapp'],
                'email' => $dados['email'],
            ]);

            User::create([
                'name' => $dados['nome'],
                'email' => $dados['email'],
                'password' => $dados['senha'],
                'empresa_id' => $empresa->id,
                'papel' => 'admin',
                'ativo' => true,
            ]);
        });

        $this->reset(['razao_social', 'whatsapp', 'nome', 'email', 'senha']);
        session()->flash('message', 'Cadastro realizado com sucesso!');
    }

    public function render()
    {
        return view('livewire.cadastro-component');
    }
}
