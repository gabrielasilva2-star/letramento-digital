@extends('layouts.app')

@section('content')
<header class="banner text-center">
    <div class="container container-small">
        <h1 class="display-5 fw-bold">Projeto Letramento Digital</h1>
        <p class="lead mt-3">
            Capacitação em competências digitais para estudantes das escolas públicas
        </p>

        <div class="mt-4">
            <a href="/atividades" class="btn btn-light btn-lg me-2">Ver Oficinas</a>
            <a href="/login" class="btn btn-outline-light btn-lg">Área do Aluno</a>
        </div>
    </div>
</header>

<main class="container py-5">
    <section class="row g-4">
        <div class="col-md-6">
            <h2>Sobre o Projeto</h2>
            <p>
                O projeto oferece oficinas, palestras e materiais para o desenvolvimento
                de competências digitais.
            </p>
            <ul>
                <li>Oficinas práticas</li>
                <li>Certificação</li>
                <li>Palestras sobre IA</li>
            </ul>
        </div>

        <div class="col-md-6">
            <h2>Destaques</h2>

            <div class="card mb-3 shadow-sm">
                <div class="card-body">
                    <h5>Oficina: Ferramentas Online</h5>
                    <p>Produção colaborativa com Google Docs</p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-body">
                    <h5>Palestra: Inteligência Artificial</h5>
                    <p>Impactos da IA na educação</p>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
