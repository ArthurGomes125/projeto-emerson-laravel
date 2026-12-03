<?php

namespace App\Livewire;

use App\Models\Categoria;
use App\Models\Empresa;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

class CategoriaManager extends Component
{
    private const SUGESTOES = [
        ['nome' => 'Hambúrgueres', 'icone' => '🍔'],
        ['nome' => 'Combos', 'icone' => '🍟'],
        ['nome' => 'Batatas e porções', 'icone' => '🍟'],
        ['nome' => 'Bebidas', 'icone' => '🥤'],
        ['nome' => 'Cachorro-quente', 'icone' => '🌭'],
        ['nome' => 'Sanduíches', 'icone' => '🥪'],
        ['nome' => 'Sobremesas', 'icone' => '🍰'],
        ['nome' => 'Molhos', 'icone' => '🥫'],
    ];

    public string $nome = '';

    public string $icone = '🍔';

    public function salvar(): void
    {
        $empresa = $this->empresaAtual();
        $this->nome = trim($this->nome);

        $dados = $this->validate([
            'nome' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categorias', 'nome')
                    ->where('empresa_id', $empresa->id)
                    ->whereNull('deleted_at'),
            ],
            'icone' => ['nullable', 'string', 'max:20'],
        ]);

        Categoria::create([
            'empresa_id' => $empresa->id,
            'nome' => trim($dados['nome']),
            'icone' => $dados['icone'] ?: null,
        ]);

        $this->reset('nome');
        session()->flash('success', 'Categoria cadastrada com sucesso.');
    }

    public function adicionarSugestoes(): void
    {
        $empresa = $this->empresaAtual();

        $quantidade = DB::transaction(function () use ($empresa): int {
            $existentes = Categoria::query()
                ->where('empresa_id', $empresa->id)
                ->whereIn('nome', array_column(self::SUGESTOES, 'nome'))
                ->pluck('nome')
                ->all();

            $novasCategorias = array_values(array_filter(
                self::SUGESTOES,
                fn (array $categoria): bool => ! in_array($categoria['nome'], $existentes, true)
            ));

            foreach ($novasCategorias as $categoria) {
                Categoria::create([
                    'empresa_id' => $empresa->id,
                    'nome' => $categoria['nome'],
                    'icone' => $categoria['icone'],
                ]);
            }

            return count($novasCategorias);
        });

        session()->flash(
            'success',
            $quantidade > 0
                ? "{$quantidade} categorias sugeridas adicionadas."
                : 'As categorias sugeridas já estão cadastradas.'
        );
    }

    public function render()
    {
        $empresa = $this->empresaAtual();
        $categorias = Categoria::query()
            ->where('empresa_id', $empresa->id)
            ->withCount(['produtos' => fn ($query) => $query->where('empresa_id', $empresa->id)])
            ->orderBy('nome')
            ->get();

        return view('livewire.categoria-manager', compact('empresa', 'categorias'));
    }

    private function empresaAtual(): Empresa
    {
        $empresa = Auth::user()?->empresa;

        abort_unless($empresa instanceof Empresa, 403, 'Este usuário não possui uma empresa vinculada.');

        return $empresa;
    }
}
