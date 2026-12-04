<div class="dashboard">
    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-eyebrow">CARDÁPIO DA LANCHONETE</span>
            <h1>Suas categorias</h1>
            <p>Organize os sabores e opções da <strong>{{ $empresa->nome }}</strong>.</p>
        </div>
        <a class="back-to-dashboard" href="{{ route('dashboard') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg>
            Voltar ao painel
        </a>
    </section>

    <section class="category-hero">
        <div class="category-hero-icon" aria-hidden="true">🍔</div>
        <div>
            <span>UM CARDÁPIO COM A SUA CARA</span>
            <h2>Separe cada delícia por categoria</h2>
            <p>Crie quantas categorias precisar e depois escolha uma ao cadastrar cada produto.</p>
        </div>
        <button class="suggestion-button" type="button" wire:click="adicionarSugestoes" wire:loading.attr="disabled">
            <span wire:loading.remove wire:target="adicionarSugestoes">Adicionar sugestões</span>
            <span wire:loading wire:target="adicionarSugestoes">Adicionando...</span>
        </button>
    </section>

    @if (session()->has('success'))
        <div class="product-feedback" role="status">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="category-layout">
        <section class="dashboard-panel category-form-panel">
            <div class="panel-heading">
                <div>
                    <h2>Nova categoria</h2>
                    <p>Dê um nome e escolha um ícone para identificar.</p>
                </div>
            </div>

            <form class="category-form" wire:submit.prevent="salvar" novalidate>
                <div class="category-icon-preview" aria-hidden="true">{{ $icone ?: '🍔' }}</div>
                <div class="product-form-field">
                    <label for="categoria-nome">Nome da categoria <span>*</span></label>
                    <input id="categoria-nome" type="text" wire:model.defer="nome" maxlength="100" placeholder="Ex.: Hambúrgueres">
                    @error('nome') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <div class="product-form-field">
                    <label for="categoria-icone">Ícone</label>
                    <select id="categoria-icone" wire:model.live="icone">
                        <option value="🍔">🍔 Hambúrguer</option>
                        <option value="🍟">🍟 Batata frita</option>
                        <option value="🥤">🥤 Bebida</option>
                        <option value="🌭">🌭 Cachorro-quente</option>
                        <option value="🥪">🥪 Sanduíche</option>
                        <option value="🍕">🍕 Pizza</option>
                        <option value="🍗">🍗 Frango</option>
                        <option value="🍰">🍰 Sobremesa</option>
                        <option value="🥫">🥫 Molho</option>
                        <option value="">Sem ícone</option>
                    </select>
                    @error('icone') <span class="field-error">{{ $message }}</span> @enderror
                </div>

                <button class="auth-button category-submit" type="submit" wire:loading.attr="disabled" wire:target="salvar">
                    <span wire:loading.remove wire:target="salvar">Adicionar categoria</span>
                    <span wire:loading wire:target="salvar">Salvando...</span>
                </button>
            </form>
        </section>

        <section class="dashboard-panel category-list-panel">
            <div class="panel-heading">
                <div>
                    <h2>Categorias cadastradas</h2>
                    <p>As categorias ficam disponíveis para os produtos da sua empresa.</p>
                </div>
                <span class="panel-count">{{ $categorias->count() }}</span>
            </div>

            @if ($categorias->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon category-empty-icon" aria-hidden="true">🍟</div>
                    <strong>Seu cardápio ainda não tem categorias</strong>
                    <span>Adicione categorias sugeridas ou crie uma personalizada.</span>
                </div>
            @else
                <div class="category-list">
                    @foreach ($categorias as $categoria)
                        <article class="category-row" wire:key="category-{{ $categoria->id }}">
                            <span class="category-row-icon" aria-hidden="true">{{ $categoria->icone ?: '🍽️' }}</span>
                            <div class="category-row-info">
                                <strong>{{ $categoria->nome }}</strong>
                                <span>{{ $categoria->produtos_count }} {{ $categoria->produtos_count === 1 ? 'produto' : 'produtos' }}</span>
                            </div>
                            <span class="category-row-arrow" aria-hidden="true">›</span>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</div>
