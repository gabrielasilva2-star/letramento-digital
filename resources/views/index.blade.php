<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Letramento Digital</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- CSS do projeto -->
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-roxo fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">Letramento Digital</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/atividades') }}">Atividades</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/materiais') }}">Materiais</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/equipe') }}">Equipe</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/certificados') }}">Certificados</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ url('/login') }}">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div style="height:72px"></div>

<header class="banner text-center">
    <div class="container container-small">
        <h1 class="display-5 fw-bold">Projeto Letramento Digital</h1>
        <p class="lead mt-3">
            Capacitação em competências digitais para estudantes das escolas públicas.
        </p>

        <div class="header-cta">
            <a href="{{ url('/atividades') }}" class="btn btn-light btn-lg me-2">
                Ver Oficinas
            </a>
            <a href="{{ url('/login') }}" class="btn btn-outline-light btn-lg">
                Área do Aluno
            </a>
        </div>
    </div>
</header>

<main class="container py-5">
    <section id="sobre" class="row g-4">
        <div class="col-md-6">
            <h2 style="color:var(--primary)">Sobre o Projeto</h2>
            <p>
                O projeto oferece oficinas, palestras e materiais para o desenvolvimento
                de competências digitais.
            </p>
            <ul>
                <li>Oficinas práticas e avaliações</li>
                <li>Capacitação com certificados</li>
                <li>Palestras sobre IA e ética digital</li>
            </ul>
        </div>

        <div class="col-md-6">
            <h2 style="color:var(--primary)">Destaques</h2>

            <div class="card card-rounded shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">Oficina: Ferramentas Online</h5>
                    <p class="card-text">
                        Produção colaborativa com Google Docs e apresentações.
                    </p>
                </div>
            </div>

            <div class="card card-rounded shadow-sm">
                <div class="card-body">
                    <h5 class="card-title">Palestra: Inteligência Artificial</h5>
                    <p class="card-text">
                        Impactos da IA na educação e práticas seguras.
                    </p>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="footer">
    <div class="container text-center">
        <small>© Projeto Letramento Digital - IF Sertão-PE</small>
    </div>
</footer>

<a class="help-btn" href="#" title="Ajuda">?</a>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS do projeto -->
<script src="{{ asset('js/main.js') }}"></script>

</body>
</html>

