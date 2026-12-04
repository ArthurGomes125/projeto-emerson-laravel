<div>
    <section class="py-4" aria-label="Produtos disponíveis">
        <div class="d-flex justify-content-end mb-4">
            <label class="w-100" style="max-width: 24rem;">
                <span class="visually-hidden">Buscar produtos</span>
                <input
                    type="search"
                    class="form-control"
                    placeholder="Digite o nome ou a descrição"
                    wire:model.live.debounce.300ms="busca"
                >
            </label>
        </div>

        @if ($produtos->isEmpty())
            @if ($busca)
                <p class="alert alert-light text-dark mb-0">Nenhum produto encontrado.</p>
            @endif
        @else
            <div class="row g-3">
                @foreach ($produtos as $produto)
                    <div class="col-12 col-md-6 col-lg-4" wire:key="produto-{{ $produto->id }}">
                        <article class="card h-100 text-dark">
                            <div class="card-body">
                                @if ($produto->categoria)
                                    <p class="small text-muted mb-2">{{ $produto->categoria->nome }}</p>
                                @endif
                                <h3 class="h5 card-title">{{ $produto->nome }}</h3>
                                @if ($produto->descricao)
                                    <p class="card-text">{{ $produto->descricao }}</p>
                                @endif
                                <p class="card-text fw-bold mb-0">
                                    R$ {{ number_format((float) $produto->valor, 2, ',', '.') }}
                                </p>
                            </div>
                        </article>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
