<?php

namespace App\Livewire;

use App\Models\Produto;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class Home extends Component
{
    public string $busca = '';

    public function render()
    {
        $busca = trim($this->busca);

        $produtos = Produto::query()
            ->where('disponivel', true)
            ->with('categoria')
            ->when($busca !== '', function (Builder $query) use ($busca) {
                $query->where(function (Builder $query) use ($busca) {
                    $query->where('nome', 'like', "%{$busca}%")
                        ->orWhere('descricao', 'like', "%{$busca}%");
                });
            })
            ->orderBy('nome')
            ->get();

        return view('livewire.home', compact('produtos'));
    }
}
