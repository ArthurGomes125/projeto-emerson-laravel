@extends('layouts.welcome')

@section('title', 'Login')

@section('conteudo')
    <main class="py-4">
        <h2>Login</h2>
        <p>A autenticação ainda não está configurada.</p>
        <a href="{{ route('cadastro') }}">Ir para cadastro</a>
    </main>
@endsection
