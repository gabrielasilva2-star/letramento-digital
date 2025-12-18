@extends('layouts.app')

@section('title', 'Materiais')

@section('content')
<h2>Materiais Didáticos</h2>
<p>Aqui estão disponíveis nossos materiais de apoio:</p>

<div class="d-flex overflow-auto py-3">
    <div class="card me-3" style="min-width: 250px;">
        <img src="{{ asset('images/apostila.jpg') }}" class="card-img-top" alt="Apostila">
        <div class="card-body">
            <h5 class="card-title">Apostilas</h5>
            <p class="card-text">Materiais em PDF para estudo offline.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 250px;">
        <img src="{{ asset('images/slides.jpg') }}" class="card-img-top" alt="Slides">
        <div class="card-body">
            <h5 class="card-title">Slides das Palestras</h5>
            <p class="card-text">Apresentações utilizadas nas oficinas e palestras.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 250px;">
        <img src="{{ asset('images/links.jpg') }}" class="card-img-top" alt="Links úteis">
        <div class="card-body">
            <h5 class="card-title">Links Úteis</h5>
            <p class="card-text">Recursos online para aprofundamento nos temas.</p>
        </div>
    </div>
</div>
@endsection
