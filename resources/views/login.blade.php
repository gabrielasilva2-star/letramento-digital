@extends('layouts.app')

@section('title', 'Login')

@section('content')
<h2>Login</h2>
<p>Faça login para acessar áreas restritas do projeto:</p>

<form method="POST" action="/login" class="w-50">
    @csrf
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" required>
    </div>
    <div class="mb-3">
        <label for="password" class="form-label">Senha</label>
        <input type="password" class="form-control" id="password" name="password" required>
    </div>
    <button type="submit" class="btn btn-primary">Entrar</button>
</form>
@endsection
