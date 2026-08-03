@extends('layouts.app')

@section('title', 'Adicionar Livro')

@section('content')
<div class="panel" style="max-width:560px; margin:0 auto;">
    <h1 class="page-title"><i class="fa-solid fa-book-medical"></i> Adicionar Livro</h1>

    @if ($errors->any())
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/users/books" method="POST" enctype="multipart/form-data" novalidate class="js-validate">
        @csrf

        <div class="form-group">
            <label for="name">Título <span style="color:var(--color-danger);">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Nome do livro" required>
        </div>

        <div class="form-group">
            <label>Capa</label>
            <div class="image-preview-row">
                <div class="image-preview-box">
                    <span>Pré-visualização</span>
                    <img id="coverPreview" src="" alt="Pré-visualização" style="display:none;">
                    <div class="no-image" id="coverPreviewPlaceholder"><i class="fa-solid fa-image"></i></div>
                </div>
            </div>
            <label for="cover" class="file-input-label">
                <i class="fa-solid fa-upload"></i> Escolher capa
            </label>
            <input type="file" name="cover" id="cover" accept="image/png, image/jpeg, image/gif" data-max-size-mb="2"
                   onchange="previewImageFile(this, 'coverPreview', 'coverPreviewPlaceholder')">
        </div>

        <div class="form-group">
            <label>Avaliação</label>
            <div id="ratingStars" class="stars-input">
                <i></i><i></i><i></i><i></i><i></i>
                <span class="rating-value-label" id="ratingStarsLabel">0.0</span>
            </div>
            <input type="hidden" name="rating" id="rating" value="{{ old('rating', 0) }}">
        </div>

        <div class="form-group">
            <label for="synopsis">Sinopse</label>
            <textarea name="synopsis" id="synopsis" placeholder="Do que se trata o livro?">{{ old('synopsis') }}</textarea>
        </div>

        <div class="form-group">
            <label for="passage">Passagem marcante</label>
            <textarea name="passage" id="passage" placeholder="Um trecho que marcou você">{{ old('passage') }}</textarea>
        </div>

        <div class="form-group">
            <label for="review">Review</label>
            <textarea name="review" id="review" placeholder="Sua opinião sobre o livro">{{ old('review') }}</textarea>
        </div>

        <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
            <button type="submit" class="btn btn-primary" style="flex:1;">
                <i class="fa-solid fa-floppy-disk"></i> Salvar Livro
            </button>
            <a href="/users/dashboard" class="btn btn-outline">Cancelar</a>
        </div>
    </form>
</div>

@push('scripts')
<script>
    initStarInput('ratingStars', 'rating', {{ (float) old('rating', 0) }});
</script>
@endpush
@endsection
