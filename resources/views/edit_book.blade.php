@extends('layouts.app')

@section('title', 'Editar Livro')

@section('content')
<div class="panel" style="max-width:560px; margin:0 auto;">
    <h1 class="page-title"><i class="fa-solid fa-book-bookmark"></i> Editar Livro</h1>

    @if ($errors->any())
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/users/books/edit/{{ $book->id }}" method="POST" enctype="multipart/form-data" novalidate class="js-validate">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="name">Título <span style="color:var(--color-danger);">*</span></label>
            <input type="text" name="name" id="name" value="{{ old('name', $book->name) }}" required>
        </div>

        <div class="form-group">
            <label>Capa</label>
            <div class="image-preview-row">
                <div class="image-preview-box">
                    <span>Atual</span>
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="Capa atual">
                    @else
                        <div class="no-image"><i class="fa-solid fa-book"></i></div>
                    @endif
                </div>
                <div class="image-preview-box">
                    <span>Nova (pré-visualização)</span>
                    <img id="coverPreview" src="" alt="Pré-visualização" style="display:none;">
                    <div class="no-image" id="coverPreviewPlaceholder"><i class="fa-solid fa-image"></i></div>
                </div>
            </div>
            <label for="cover" class="file-input-label">
                <i class="fa-solid fa-upload"></i> Escolher nova capa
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
            <input type="hidden" name="rating" id="rating" value="{{ old('rating', $book->rating) }}">
        </div>

        <div class="form-group">
            <label for="synopsis">Sinopse</label>
            <textarea name="synopsis" id="synopsis">{{ old('synopsis', $book->synopsis) }}</textarea>
        </div>

        <div class="form-group">
            <label for="passage">Passagem marcante</label>
            <textarea name="passage" id="passage">{{ old('passage', $book->passage) }}</textarea>
        </div>

        <div class="form-group">
            <label for="review">Review</label>
            <textarea name="review" id="review">{{ old('review', $book->review) }}</textarea>
        </div>

        <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
            <button type="submit" class="btn btn-primary" style="flex:1;">
                <i class="fa-solid fa-floppy-disk"></i> Salvar alterações
            </button>
            <a href="/users/books/{{ $book->id }}" class="btn btn-outline">Cancelar</a>
        </div>
    </form>

    <hr style="border:none; border-top:1px solid var(--color-border); margin:1.75rem 0;">

    <form id="deleteBookForm{{ $book->id }}" action="/users/books/delete/{{ $book->id }}" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <button type="button" class="btn btn-danger btn-block"
            onclick="openDeleteModal('deleteBookForm{{ $book->id }}', 'Excluir livro', 'Tem certeza que deseja excluir &quot;{{ $book->name }}&quot;? Essa ação não pode ser desfeita.')">
        <i class="fa-solid fa-trash"></i> Excluir este livro
    </button>
</div>

@push('scripts')
<script>
    initStarInput('ratingStars', 'rating', {{ (float) old('rating', $book->rating) }});
</script>
@endpush
@endsection
