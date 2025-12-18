@extends('layouts.app')

@section('title', 'Certificados')

@section('content')
<h2>Seus Certificados</h2>
<p>Baixe ou visualize seus certificados:</p>

<div class="d-flex overflow-auto py-3">
    <div class="card me-3" style="min-width: 250px;">
        <img src="{{ asset('images/certificado1.jpg') }}" class="card-img-top" alt="Certificado 1">
        <div class="card-body">
            <h5 class="card-title">Palestra de Introdução</h5>
            <p class="card-text">Certificado de participação.</p>
        </div>
    </div>

    <div class="card me-3" style="min-width: 250px;">
        <img src="{{ asset('images/certificado2.jpg') }}" class="card-img-top" alt="Certificado 2">
        <div class="card-body">
            <h5 class="card-title">Oficina de TICs</h5>
            <p class="card-text">Certificado de conclusão.</p>
        </div>
    </div>
</div>
@endsection
