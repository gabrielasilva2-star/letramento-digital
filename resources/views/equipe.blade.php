@extends('layouts.app')

@section('title', 'Equipe')

@section('content')
<h2>Conheça nossa equipe</h2>
<p>Profissionais envolvidos no projeto:</p>

<div class="d-flex overflow-auto py-3">
    <div class="card me-3" style="min-width: 200px;">
        <img src="{{ asset('images/joao.jpg') }}" class="card-img-top" alt="João Silva">
        <div class="card-body">
            <h5 class="card-title">Augusto Coimbra</h5>
            <p class="card-text">Coordenador do projeto.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 200px;">
        <img src="{{ asset('images/maria.jpg') }}" class="card-img-top" alt="Maria Souza">
        <div class="card-body">
            <h5 class="card-title">Gabriela Lima</h5>
            <p class="card-text">Instrutora e palestrante.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 200px;">
        <img src="{{ asset('images/carlos.jpg') }}" class="card-img-top" alt="Carlos Lima">
        <div class="card-body">
            <h5 class="card-title">Ednaldo Gomes</h5>
            <p class="card-text">Suporte Técnico.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 200px;">
        <img src="{{ asset('images/maria.jpg') }}" class="card-img-top" alt="Maria>
        <div class="card-body">
            <h5 class="card-title">Fabrício Silva</h5>
            <p class="card-text">Instrutor e palestrante.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 200px;">
        <img src="{{ asset('images/maria.jpg') }}" class="card-img-top" alt="Maria>
        <div class="card-body">
            <h5 class="card-title">Kauã José</h5>
            <p class="card-text">Instrutor.</p>
        </div>
    </div>
    <div class="card me-3" style="min-width: 200px;">
        <img src="{{ asset('images/maria.jpg') }}" class="card-img-top" alt="Maria>
        <div class="card-body">
            <h5 class="card-title">Matheus Lucas</h5>
            <p class="card-text">Instrutor e palestrante.</p>
        </div>
    </div>



</div>
@endsection
