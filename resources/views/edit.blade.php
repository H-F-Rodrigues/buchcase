@extends('layouts.app')

@section('title', 'Editar Perfil')

@section('content')
<div class="panel" style="max-width:520px; margin:0 auto;">
    <h1 class="page-title"><i class="fa-solid fa-user-pen"></i> Editar Perfil</h1>

    @if ($errors->any())
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/users/edit/{{ $user->id }}" method="POST" enctype="multipart/form-data" novalidate class="js-validate">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Foto de perfil</label>
            <div class="image-preview-row">
                <div class="image-preview-box">
                    <span>Atual</span>
                    @if($user->photo)
                        <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto atual">
                    @else
                        <div class="no-image"><i class="fa-solid fa-user"></i></div>
                    @endif
                </div>
                <div class="image-preview-box">
                    <span>Nova (pré-visualização)</span>
                    <img id="photoPreview" src="" alt="Pré-visualização" style="display:none;">
                    <div class="no-image" id="photoPreviewPlaceholder"><i class="fa-solid fa-image"></i></div>
                </div>
            </div>
            <label for="photo" class="file-input-label">
                <i class="fa-solid fa-upload"></i> Escolher nova foto
            </label>
            <input type="file" name="photo" id="photo" accept="image/png, image/jpeg" data-max-size-mb="2"
                   onchange="previewImageFile(this, 'photoPreview', 'photoPreviewPlaceholder')">
        </div>

        <div class="form-group">
            <label for="name">Nome</label>
            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-group">
            <label for="email">E-mail</label>
            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div class="form-group">
            <label for="password">Nova senha <span style="font-weight:400;">(opcional)</span></label>
            <div class="password-wrap">
                <input type="password" name="password" id="password" placeholder="Deixe em branco para manter a atual" minlength="8">
                <button type="button" class="toggle-eye" onclick="togglePasswordVisibility('password', this)">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirmation">Confirmar nova senha</label>
            <div class="password-wrap">
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Repita a nova senha" minlength="8" data-match="password">
                <button type="button" class="toggle-eye" onclick="togglePasswordVisibility('password_confirmation', this)">
                    <i class="fa-solid fa-eye"></i>
                </button>
            </div>
        </div>

        <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
            <button type="submit" class="btn btn-primary" style="flex:1;">
                <i class="fa-solid fa-floppy-disk"></i> Salvar alterações
            </button>
            <a href="/users/dashboard" class="btn btn-outline">Cancelar</a>
        </div>
    </form>

    <hr style="border:none; border-top:1px solid var(--color-border); margin:1.75rem 0;">

    <form id="deleteAccountForm" action="/users/delete/{{ $user->id }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <button type="button" class="btn btn-danger btn-block"
            onclick="openDeleteModal('deleteAccountForm', 'Excluir conta', 'Tem certeza que deseja excluir sua conta permanentemente? Todos os seus livros também serão perdidos.')">
        <i class="fa-solid fa-trash"></i> Excluir minha conta
    </button>
</div>
@endsection
