<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Cardápio Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    @vite(['resources/css/app.css','resources/js/app.js',])
</head>
<body class="auth-page">
    <main class="auth-shell">
        <aside class="auth-brand" aria-label="Apresentação do Cardápio Digital">
            <div class="brand-orb brand-orb-one"></div>
            <div class="brand-orb brand-orb-two"></div>
            <a class="brand-logo" href="{{ route('login') }}" aria-label="Ir para a tela de login">
                <img src="{{ asset('images/logo.jpg') }}" alt="">
                <span>Cardápio Digital</span>
            </a>
            <div class="brand-copy">
                <span class="brand-kicker">Seu negócio, no digital</span>
                <h1>Gerencie seu cardápio com muito mais facilidade.</h1>
                <p>Organize produtos, categorias e pedidos em um só lugar.</p>
            </div>
        </aside>

        <section class="auth-content">
            @yield('conteudo')
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>