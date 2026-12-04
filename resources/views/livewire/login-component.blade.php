<div class="auth-card">
    <div class="auth-heading">
        <span class="auth-eyebrow">Bem-vindo de volta</span>
        <h2>Entre na sua conta</h2>
        <p>Informe seus dados para acessar o sistema.</p>
    </div>

    @if ($errors->has('login'))
        <div class="auth-alert auth-alert-error" role="alert">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z"/></svg>
            {{ $errors->first('login') }}
        </div>
    @endif

    <form wire:submit.prevent="login" novalidate>
        <div class="auth-field">
            <label for="email">E-mail</label>
            <div class="input-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 4h16v16H4z"/><path d="m4 6 8 7 8-7"/></svg>
                <input type="email" id="email" wire:model.defer="email" autocomplete="email" placeholder="seuemail@exemplo.com">
            </div>
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="auth-field">
            <label for="password">Senha</label>
            <div class="input-wrap">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                <input type="password" id="password" wire:model.defer="password" autocomplete="current-password" placeholder="Digite sua senha">
            </div>
            @error('password') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <label class="auth-check">
            <input type="checkbox" wire:model.defer="remember">
            <span>Manter conectado</span>
        </label>

        <button type="submit" class="auth-button" wire:loading.attr="disabled">
            <span wire:loading.remove>Entrar</span>
            <span wire:loading>Entrando...</span>
            <svg wire:loading.remove viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14m-5-5 5 5-5 5"/></svg>
        </button>
    </form>

    <p class="auth-switch">Ainda não tem uma conta? <a href="{{ route('cadastro') }}">Criar conta</a></p>
</div>
