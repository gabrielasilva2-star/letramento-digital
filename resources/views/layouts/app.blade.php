<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>@yield('title') - Letramento Digital</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS do projeto --}}
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>

{{-- MENU --}}
<nav class="navbar navbar-expand-lg navbar-dark bg-roxo fixed-top">
    <div class="container">
        <a class="navbar-brand" href="/">Letramento Digital</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="/atividades">Atividades</a></li>
                <li class="nav-item"><a class="nav-link" href="/materiais">Materiais</a></li>
                <li class="nav-item"><a class="nav-link" href="/equipe">Equipe</a></li>
                <li class="nav-item"><a class="nav-link" href="/certificados">Certificados</a></li>
                <li class="nav-item"><a class="nav-link" href="/contato">Contato</a></li>
                <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
            </ul>
        </div>
    </div>
</nav>

<div style="height:72px"></div>

{{-- CARROSSEL --}}
<div id="carouselExampleIndicators" class="carousel slide mt-4" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="{{ asset('images/slide1.jpg') }}" class="d-block w-100" alt="Slide 1">
      <div class="carousel-caption d-none d-md-block">
        <h5>Bem-vindo ao Projeto Letramento Digital</h5>
        <p>Explore nossas atividades e materiais.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/slide2.jpg') }}" class="d-block w-100" alt="Slide 2">
      <div class="carousel-caption d-none d-md-block">
        <h5>Oficinas e Palestras</h5>
        <p>Aprenda sobre TICs e tecnologias digitais.</p>
      </div>
    </div>
    <div class="carousel-item">
      <img src="{{ asset('images/slide3.jpg') }}" class="d-block w-100" alt="Slide 3">
      <div class="carousel-caption d-none d-md-block">
        <h5>Materiais Didáticos</h5>
        <p>Acesse apostilas, slides e links úteis.</p>
      </div>
    </div>
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Anterior</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Próximo</span>
  </button>
</div>

{{-- CONTEÚDO DAS PÁGINAS --}}
<div class="container my-4">
    @yield('content')
</div>

{{-- RODAPÉ --}}
<footer class="footer mt-5 py-3 bg-light">
    <div class="container text-center">
        <small>© Projeto Letramento Digital - IF Sertão-PE</small>
    </div>
</footer>

<a class="help-btn" href="#" title="Ajuda">?</a>

{{-- Scripts --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/main.js') }}"></script>
</body>
</html>
