@extends('layouts.app')

@section('title', 'Atividades')

@section('content')
<h2>Atividades do Projeto</h2>
<p>Confira as atividades que oferecemos aos participantes:</p>

<div class="d-flex overflow-auto py-3">
    <div class="card me-3" style="min-width: 250px;">
        <img src="{{ asset('images/atividade1.jpg') }}" class="card-img-top" alt="Atividade 1">
        <div class="card-body">
            <h5 class="card-title">Oficina de Computação</h5>
            <p class="card-text">Aprenda os fundamentos do uso de computadores e internet.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 250px;">
        <img src="{{ asset('images/atividade2.jpg') }}" class="card-img-top" alt="Atividade 2">
        <div class="card-body">
            <h5 class="card-title">Palestra sobre TICs</h5>
            <p class="card-text">Descubra como as tecnologias digitais podem ajudar na educação.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 250px;">
        <img src="{{ asset('images/atividade3.jpg') }}" class="card-img-top" alt="Atividade 3">
        <div class="card-body">
            <h5 class="card-title">Atividade Prática</h5>
            <p class="card-text">Pratique o que aprendeu em atividades guiadas.</p>
        </div>
    </div>
</div>
@endsection
