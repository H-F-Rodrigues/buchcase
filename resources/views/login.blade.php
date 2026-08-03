@extends('layouts.app')

@section('title', 'Entrar')

@section('content')
<div class="auth-panel panel">
    <h1 class="page-title"><i class="fa-solid fa-right-to-bracket"></i> Entrar</h1>

    @if ($errors->any())
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/login" method="POST" novalidate class="js-validate">
        @csrf

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="seu@email.com" required autofocus>
        </div>

        <div class="form-group">
            <label for="password">Senha</label>
            <div class="password-wrap">
                <input type="password" name="password" id="password" placeholder="Sua senha" required>
                <button type="button" class="toggle-eye" onclick="togglePasswordVisibility('password', this)">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <i class="fa-solid fa-right-to-bracket"></i> Entrar
        </button>
    </form>

    <p class="form-footer-link">
        Ainda não tem uma conta? <a href="/users/create">Criar conta</a>
    </p>
</div>
@endsection
