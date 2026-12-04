<div class="auth-card auth-card-register">
    <div class="auth-heading">
        <span class="auth-eyebrow">Comece agora</span>
        <h2>Crie sua conta</h2>
        <p>Cadastre sua empresa e comece a usar o cardápio digital.</p>
    </div>

    @if (session()->has('message'))
        <div class="auth-alert auth-alert-success" role="alert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="cadastrar" novalidate>
        <div class="auth-grid">
            <div class="auth-field">
                <label for="razao_social">Nome da empresa</label>
                <input type="text" id="razao_social" wire:model.defer="razao_social" autocomplete="organization" placeholder="Razão social ou nome fantasia">
                @error('razao_social') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="auth-field">
                <label for="whatsapp">WhatsApp</label>
                <input type="tel" id="whatsapp" wire:model.defer="whatsapp" autocomplete="tel" placeholder="(00) 00000-0000">
                @error('whatsapp') <span class="field-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="auth-field">
            <label for="nome">Seu nome</label>
            <input type="text" id="nome" wire:model.defer="nome" autocomplete="name" placeholder="Nome completo">
            @error('nome') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-grid">
            <div class="auth-field">
                <label for="cadastro-email">E-mail</label>
                <input type="email" id="cadastro-email" wire:model.defer="email" autocomplete="email" placeholder="seuemail@exemplo.com">
                @error('email') <span class="field-error">{{ $message }}</span> @enderror
            </div>

            <div class="auth-field">
                <label for="cadastro-senha">Senha</label>
                <input type="password" id="cadastro-senha" wire:model.defer="senha" autocomplete="new-password" placeholder="Mínimo 8 caracteres">
                @error('senha') <span class="field-error">{{ $message }}</span> @enderror
            </div>
        </div>

        <button type="submit" class="auth-button" wire:loading.attr="disabled">
            <span wire:loading.remove>Criar conta</span>
            <span wire:loading>Criando conta...</span>
            <svg wire:loading.remove viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
        </button>
    </form>

    <p class="auth-switch">Já possui uma conta? <a href="{{ route('login') }}">Entrar</a></p>
</div>
