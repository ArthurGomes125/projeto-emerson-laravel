<?php

namespace App\Livewire;

use App\Models\Categoria;
use App\Models\Empresa;
use App\Models\Produto;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ProdutoCreate extends Component
{
    public string $nome = '';

    public string $descricao = '';

    public string $valor = '';

    public string $imagem = '';

    public string $categoria_id = '';

    public bool $destaque = false;

    public bool $disponivel = true;

    public function salvar(): void
    {
        $empresa = $this->empresaAtual();

        $dados = $this->validate([
            'nome' => ['required', 'string', 'max:100'],
            'descricao' => ['nullable', 'string', 'max:5000'],
            'valor' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'imagem' => ['nullable', 'string', Rule::in(['images/produtos/item.jpg'])],
            'categoria_id' => [
                'nullable',
                'integer',
                Rule::exists('categorias', 'id')->where('empresa_id', $empresa->id),
            ],
            'destaque' => ['required', 'boolean'],
            'disponivel' => ['required', 'boolean'],
        ]);

        Produto::create([
            'empresa_id' => $empresa->id,
            'categoria_id' => $dados['categoria_id'] ?: null,
            'nome' => $dados['nome'],
            'descricao' => $dados['descricao'] ?: null,
            'valor' => $dados['valor'],
            'imagem' => $dados['imagem'] ?: null,
            'destaque' => $dados['destaque'],
            'disponivel' => $dados['disponivel'],
        ]);

        $this->reset(['nome', 'descricao', 'valor', 'imagem', 'categoria_id', 'destaque']);
        $this->disponivel = true;
        session()->flash('success', 'Produto cadastrado com sucesso.');
    }

    public function render()
    {
        $empresa = $this->empresaAtual();
        $categorias = Categoria::query()
            ->where('empresa_id', $empresa->id)
            ->orderBy('nome')
            ->get(['id', 'nome']);
        $produtos = Produto::query()
            ->where('empresa_id', $empresa->id)
            ->with('categoria')
            ->latest()
            ->take(10)
            ->get();

        return view('livewire.produto-create', compact('empresa', 'categorias', 'produtos'));
    }

    private function empresaAtual(): Empresa
    {
        $empresa = Auth::user()?->empresa;

        abort_unless($empresa instanceof Empresa, 403, 'Este usuário não possui uma empresa vinculada.');

        return $empresa;
    }
}
