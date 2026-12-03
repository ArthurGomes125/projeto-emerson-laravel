<div class="dashboard">
    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-eyebrow">VISÃO GERAL</span>
            <h1>Olá, {{ auth()->user()->name }} <span aria-hidden="true">👋</span></h1>
            <p>Acompanhe o catálogo da <strong>{{ $empresa->nome }}</strong> em um só lugar.</p>
        </div>
        <div class="company-status">
            <span class="status-dot"></span>
            <span>Empresa ativa</span>
        </div>
    </section>

    <section class="stats-grid" aria-label="Resumo do catálogo">
        <article class="stat-card">
            <div class="stat-icon stat-icon-green">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9"/></svg>
            </div>
            <div class="stat-copy"><span>Produtos cadastrados</span><strong>{{ $estatisticas['produtos'] }}</strong></div>
            <span class="stat-caption">No seu catálogo</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon stat-icon-blue">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h16"/><circle cx="8" cy="5" r="2"/><circle cx="16" cy="12" r="2"/><circle cx="10" cy="19" r="2"/></svg>
            </div>
            <div class="stat-copy"><span>Categorias</span><strong>{{ $estatisticas['categorias'] }}</strong></div>
            <span class="stat-caption">Organizando seus itens</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon stat-icon-orange">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
            </div>
            <div class="stat-copy"><span>Disponíveis</span><strong>{{ $estatisticas['disponiveis'] }}</strong></div>
            <span class="stat-caption">Prontos para aparecer</span>
        </article>
        <article class="stat-card">
            <div class="stat-icon stat-icon-purple">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.7 5.5 6.1.9-4.4 4.3 1 6.1-5.4-2.9-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/></svg>
            </div>
            <div class="stat-copy"><span>Em destaque</span><strong>{{ $estatisticas['destaques'] }}</strong></div>
            <span class="stat-caption">Produtos destacados</span>
        </article>
    </section>

    <section class="dashboard-panel">
        <div class="panel-heading">
            <div>
                <h2>Produtos recentes</h2>
                <p>Os últimos itens adicionados ao seu catálogo.</p>
            </div>
            <span class="panel-count">{{ $ultimosProdutos->count() }} {{ $ultimosProdutos->count() === 1 ? 'item' : 'itens' }}</span>
        </div>

        @if ($ultimosProdutos->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9"/></svg>
                </div>
                <strong>Seu catálogo está começando</strong>
                <span>Quando seus produtos forem cadastrados, eles aparecerão aqui.</span>
            </div>
        @else
            <div class="product-list">
                @foreach ($ultimosProdutos as $produto)
                    <article class="product-row" wire:key="dashboard-product-{{ $produto->id }}">
                        <div class="product-avatar">
                            @if ($produto->imagem)
                            <img src="{{ \Illuminate\Support\Str::startsWith($produto->imagem, 'images/') ? asset($produto->imagem) : asset('storage/' . $produto->imagem) }}" alt="Imagem de {{ $produto->nome }}">
                            @else
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3"/></svg>
                            @endif
                        </div>
                        <div class="product-info">
                            <strong>{{ $produto->nome }}</strong>
                            <span>{{ $produto->categoria?->nome ?? 'Sem categoria' }}</span>
                        </div>
                        <strong class="product-price">R$ {{ number_format((float) $produto->valor, 2, ',', '.') }}</strong>
                        <span class="product-status {{ $produto->disponivel ? 'is-available' : 'is-unavailable' }}">
                            {{ $produto->disponivel ? 'Disponível' : 'Indisponível' }}
                        </span>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
