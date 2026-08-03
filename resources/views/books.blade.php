@extends('layouts.app')

@section('title', 'Livros')

@section('content')
<div class="grid-toolbar">
    <h1 class="page-title" style="margin-bottom:0;"><i class="fa-solid fa-layer-group"></i> Livros</h1>

    <div style="display:flex; gap:0.75rem; align-items:center; flex:1; justify-content:flex-end; flex-wrap:wrap;" class="search-and-count">
        <span class="count-badge"><i class="fa-solid fa-book"></i> {{ $books->count() }} {{ $books->count() === 1 ? 'livro' : 'livros' }}</span>

        <div class="search-bar-wrap">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" id="bookSearchInput" placeholder="Buscar por título ou autor...">
            <button type="button" class="clear-search" aria-label="Limpar busca"><i class="fa-solid fa-xmark"></i></button>
        </div>

        <a href="/users/books/create" class="btn btn-gold add-book-fab">
            <i class="fa-solid fa-plus"></i> Adicionar Livro
        </a>
    </div>
</div>

@if($books->count())
    <div class="book-grid" id="bookList">
        @foreach($books as $book)
            <div class="book-card" data-search="{{ strtolower($book->name . ' ' . ($book->user->name ?? '')) }}">
                <a href="/users/books/{{ $book->id }}" class="book-cover-link">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->name }}" class="book-cover">
                    @else
                        <div class="book-cover-placeholder"><i class="fa-solid fa-book"></i></div>
                    @endif
                </a>
                <div class="book-info">
                    <p class="book-title">{{ $book->name }}</p>
                    <p class="book-author">{{ $book->user->name ?? 'Desconhecido' }}</p>
                    <div class="book-meta-icons">
                        <i class="fa-solid fa-align-left {{ $book->synopsis ? 'meta-active' : '' }}" title="Sinopse{{ $book->synopsis ? '' : ' (ausente)' }}"></i>
                        <i class="fa-solid fa-quote-right {{ $book->passage ? 'meta-active' : '' }}" title="Passagem{{ $book->passage ? '' : ' (ausente)' }}"></i>
                        <i class="fa-solid fa-pen-nib {{ $book->review ? 'meta-active' : '' }}" title="Review{{ $book->review ? '' : ' (ausente)' }}"></i>
                        @if((float) $book->rating > 0)
                            <i class="fa-solid fa-star meta-rating" title="Avaliação: {{ number_format((float) $book->rating, 1) }}"></i>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="panel empty-state no-results" id="bookSearchEmpty">
        <i class="fa-solid fa-magnifying-glass"></i>
        Nenhum livro encontrado para essa busca.
    </div>
@else
    <div class="panel empty-state big-illustration">
        <i class="fa-solid fa-book-open"></i>
        <h3>Nenhum livro por aqui ainda</h3>
        <p>Que tal ser o primeiro a adicionar um livro à estante?</p>
        <div style="margin-top:1.25rem;">
            <a href="/users/books/create" class="btn btn-gold">
                <i class="fa-solid fa-plus"></i> Adicionar Livro
            </a>
        </div>
    </div>
@endif

@push('scripts')
<script>
    initListFilter('bookSearchInput', '#bookList > .book-card', 'bookSearchEmpty');
</script>
@endpush
@endsection
