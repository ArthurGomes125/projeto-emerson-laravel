<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Painel') - Cardápio Digital</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-page">
    <div class="dashboard-shell">
        <aside class="dashboard-sidebar">
            <a class="dashboard-brand" href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo.jpg') }}" alt="">
                <span>Cardápio<span class="brand-light">Digital</span></span>
            </a>
            <span class="sidebar-label">MENU</span>
            <a class="sidebar-link {{ request()->routeIs('dashboard', 'cardapio') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
                Visão geral
            </a>
            <a class="sidebar-link {{ request()->routeIs('produtos.*') ? 'active' : '' }}" href="{{ route('produtos.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9"/></svg>
                Produtos
            </a>
            <a class="sidebar-link {{ request()->routeIs('categorias.*') ? 'active' : '' }}" href="{{ route('categorias.index') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5h16M4 12h16M4 19h16"/><circle cx="8" cy="5" r="2"/><circle cx="16" cy="12" r="2"/><circle cx="10" cy="19" r="2"/></svg>
                Categorias
            </a>
            <div class="sidebar-note">
                <span class="sidebar-note-icon">✦</span>
                <strong>Feito para a sua lanchonete</strong>
                <span>Organize cada sabor, combo e porção do seu cardápio.</span>
            </div>
        </aside>

        <div class="dashboard-main">
            <header class="dashboard-topbar">
                <div class="topbar-context">
                    <span class="topbar-label">PAINEL ADMINISTRATIVO</span>
                    <span>Área da sua empresa</span>
                </div>
                @auth
                    <div class="topbar-user">
                        <div class="user-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</div>
                        <div class="user-details">
                            <strong>{{ auth()->user()->name }}</strong>
                            <span>{{ auth()->user()->email }}</span>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="logout-button" aria-label="Sair da conta" title="Sair">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3"/><path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                            </button>
                        </form>
                    </div>
                @endauth
            </header>

            <main class="dashboard-content">
                @yield('conteudo')
            </main>
        </div>
    </div>
</body>
</html>
