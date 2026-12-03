<div class="dashboard">
    <section class="dashboard-welcome">
        <div>
            <span class="dashboard-eyebrow">CATÁLOGO</span>
            <h1>Produtos</h1>
            <p>Cadastre e acompanhe os produtos de <strong>{{ $empresa->nome }}</strong>.</p>
        </div>
        <a class="back-to-dashboard" href="{{ route('dashboard') }}">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 12H5m7 7-7-7 7-7"/></svg>
            Voltar ao painel
        </a>
    </section>

    <section class="dashboard-panel product-form-panel">
        <div class="panel-heading">
            <div>
                <h2>Cadastrar produto</h2>
                <p>Preencha as informações que serão usadas no seu catálogo.</p>
            </div>
        </div>

        <div class="product-form-content">
            @if (session()->has('success'))
                <div class="product-feedback" role="status">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form wire:submit.prevent="salvar" novalidate>
                <div class="product-form-grid">
                    <div class="product-form-field">
                        <label for="produto-nome">Nome do produto <span>*</span></label>
                        <input id="produto-nome" type="text" wire:model.defer="nome" maxlength="100" placeholder="Ex.: Hambúrguer da casa" autocomplete="off">
                        @error('nome') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="product-form-field">
                        <label for="produto-valor">Preço (R$) <span>*</span></label>
                        <input id="produto-valor" type="number" wire:model.defer="valor" min="0.01" max="99999999.99" step="0.01" placeholder="0,00" inputmode="decimal">
                        @error('valor') <span class="field-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="product-form-field">
                        <label for="produto-categoria">Categoria <span class="optional-label">opcional</span></label>
                        <select id="produto-categoria" wire:model.defer="categoria_id">
                            <option value="">Sem categoria</option>
                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>
                            @endforeach
                        </select>
                        @error('categoria_id') <span class="field-error">{{ $message }}</span> @enderror
                        @if ($categorias->isEmpty())
                            <span class="field-hint">Nenhuma categoria cadastrada; você pode salvar sem categoria.</span>
                        @endif
                    </div>

                    <div class="product-form-field">
                        <label for="produto-imagem">Imagem <span class="optional-label">opcional</span></label>
                        <select id="produto-imagem" wire:model.live="imagem">
                            <option value="">Sem imagem</option>
                            <option value="images/produtos/item.jpg">Hambúrguer da casa</option>
                        </select>
                        @error('imagem') <span class="field-error">{{ $message }}</span> @enderror
                        @if ($imagem)
                            <img class="product-image-preview" src="{{ asset($imagem) }}" alt="Prévia da imagem do produto">
                        @endif
                    </div>

                    <div class="product-form-field product-description-field">
                        <label for="produto-descricao">Descrição <span class="optional-label">opcional</span></label>
                        <textarea id="produto-descricao" wire:model.defer="descricao" rows="4" maxlength="5000" placeholder="Descreva os ingredientes ou detalhes do produto"></textarea>
                        @error('descricao') <span class="field-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="product-options">
                    <label class="product-toggle">
                        <input type="checkbox" wire:model.defer="disponivel">
                        <span class="toggle-indicator"></span>
                        <span><strong>Disponível</strong><small>O produto pode aparecer como disponível no catálogo.</small></span>
                    </label>
                    <label class="product-toggle">
                        <input type="checkbox" wire:model.defer="destaque">
                        <span class="toggle-indicator"></span>
                        <span><strong>Produto em destaque</strong><small>Marque para destacar este produto.</small></span>
                    </label>
                </div>

                <div class="product-form-actions">
                    <span class="required-hint">* Campos obrigatórios</span>
                    <button class="auth-button product-submit" type="submit" wire:loading.attr="disabled">
                        <span wire:loading.remove>Cadastrar produto</span>
                        <span wire:loading>Salvando...</span>
                        <svg wire:loading.remove viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
                    </button>
                </div>
            </form>
        </div>
    </section>

    <section class="dashboard-panel product-recent-panel">
        <div class="panel-heading">
            <div>
                <h2>Produtos cadastrados</h2>
                <p>Seus 10 produtos adicionados mais recentemente.</p>
            </div>
            <span class="panel-count">{{ $produtos->count() }} {{ $produtos->count() === 1 ? 'produto' : 'produtos' }}</span>
        </div>

        @if ($produtos->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9"/></svg>
                </div>
                <strong>Nenhum produto cadastrado ainda</strong>
                <span>Use o formulário acima para adicionar o primeiro produto da empresa.</span>
            </div>
        @else
            <div class="product-list">
                @foreach ($produtos as $produto)
                    <article class="product-row" wire:key="registered-product-{{ $produto->id }}">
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
