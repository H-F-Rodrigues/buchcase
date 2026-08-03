@extends('layouts.app')

@section('title', 'Criar Conta')

@section('content')
<div class="auth-panel panel">
    <h1 class="page-title"><i class="fa-solid fa-user-plus"></i> Criar Conta</h1>

    @if ($errors->any())
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/users" method="POST" novalidate class="js-validate">
        @csrf

        <div class="form-group">
            <label for="name">Nome</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Seu nome completo" required autofocus>
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="seu@email.com" required>
        </div>

        <div class="form-group">
            <label for="password">Senha</label>
            <div class="password-wrap">
                <input type="password" name="password" id="password" placeholder="Mínimo 8 caracteres" required minlength="8">
                <button type="button" class="toggle-eye" onclick="togglePasswordVisibility('password', this)">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmar Senha</label>
            <div class="password-wrap">
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repita a senha" required minlength="8" data-match="password">
                <button type="button" class="toggle-eye" onclick="togglePasswordVisibility('password_confirmation', this)">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            <i class="fa-solid fa-user-plus"></i> Criar Conta
        </button>
    </form>

    <p class="form-footer-link">
        Já tem uma conta? <a href="/login">Entrar</a>
    </p>
</div>
@endsection
