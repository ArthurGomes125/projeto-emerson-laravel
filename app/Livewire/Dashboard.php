<?php

namespace App\Livewire;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        $empresa = $user?->empresa;

        abort_unless($empresa, 403, 'Este usuário não possui uma empresa vinculada.');

        $produtos = Produto::query()
            ->where('empresa_id', $empresa->id);

        $estatisticas = [
            'produtos' => (clone $produtos)->count(),
            'disponiveis' => (clone $produtos)->where('disponivel', true)->count(),
            'categorias' => Categoria::query()->where('empresa_id', $empresa->id)->count(),
            'destaques' => (clone $produtos)->where('destaque', true)->count(),
        ];

        $ultimosProdutos = (clone $produtos)
            ->with('categoria')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard', compact('empresa', 'estatisticas', 'ultimosProdutos'));
    }
}
