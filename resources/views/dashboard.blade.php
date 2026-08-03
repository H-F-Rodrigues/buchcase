@extends('layouts.app')

@section('title', 'Dashboard')

@php
    $myBooks = auth()->user()->books;
@endphp

@section('content')
<div class="grid-toolbar">
    <h1 class="page-title" style="margin-bottom:0;"><i class="fa-solid fa-gauge"></i> Minha Estante</h1>

    <div style="display:flex; gap:0.75rem; align-items:center; flex:1; justify-content:flex-end; flex-wrap:wrap;" class="search-and-count">
        <span class="count-badge"><i class="fa-solid fa-book"></i> {{ $myBooks->count() }} {{ $myBooks->count() === 1 ? 'livro' : 'livros' }}</span>

        @if($myBooks->count())
            <div class="search-bar-wrap">
                <i class="fa-solid fa-magnifying-glass search-icon"></i>
                <input type="text" id="myBookSearchInput" placeholder="Buscar na minha estante...">
                <button type="button" class="clear-search" aria-label="Limpar busca"><i class="fa-solid fa-xmark"></i></button>
            </div>
        @endif

        <a href="/users/books/create" class="btn btn-gold add-book-fab">
            <i class="fa-solid fa-plus"></i> Adicionar Livro
        </a>
    </div>
</div>

@if($myBooks->count())
    <div class="book-grid" id="myBookList">
        @foreach($myBooks as $book)
            <div class="book-card" data-search="{{ strtolower($book->name) }}">
                <div class="card-menu-wrap">
                    <button type="button" class="card-menu-btn" aria-label="Mais opções">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>
                    <div class="card-dropdown">
                        <a href="/users/books/edit/{{ $book->id }}">
                            <i class="fa-solid fa-pen"></i> Editar
                        </a>
                        <button type="button" class="danger"
                                onclick="openDeleteModal('deleteBookForm{{ $book->id }}', 'Excluir livro', 'Tem certeza que deseja excluir &quot;{{ $book->name }}&quot;? Essa ação não pode ser desfeita.')">
                            <i class="fa-solid fa-trash"></i> Excluir
                        </button>
                    </div>
                </div>

                <a href="/users/books/{{ $book->id }}" class="book-cover-link">
                    @if($book->cover)
                        <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->name }}" class="book-cover">
                    @else
                        <div class="book-cover-placeholder"><i class="fa-solid fa-book"></i></div>
                    @endif
                </a>
                <div class="book-info">
                    <p class="book-title">{{ $book->name }}</p>
                    <div class="book-meta-icons">
                        <i class="fa-solid fa-align-left {{ $book->synopsis ? 'meta-active' : '' }}" title="Sinopse{{ $book->synopsis ? '' : ' (ausente)' }}"></i>
                        <i class="fa-solid fa-quote-right {{ $book->passage ? 'meta-active' : '' }}" title="Passagem{{ $book->passage ? '' : ' (ausente)' }}"></i>
                        <i class="fa-solid fa-pen-nib {{ $book->review ? 'meta-active' : '' }}" title="Review{{ $book->review ? '' : ' (ausente)' }}"></i>
                        @if((float) $book->rating > 0)
                            <i class="fa-solid fa-star meta-rating" title="Avaliação: {{ number_format((float) $book->rating, 1) }}"></i>
                        @endif
                    </div>
                </div>

                <form id="deleteBookForm{{ $book->id }}" action="/users/books/delete/{{ $book->id }}" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        @endforeach
    </div>

    <div class="panel empty-state no-results" id="myBookSearchEmpty">
        <i class="fa-solid fa-magnifying-glass"></i>
        Nenhum livro encontrado para essa busca.
    </div>
@else
    <div class="panel empty-state big-illustration">
        <i class="fa-solid fa-book-open"></i>
        <h3>Sua estante está vazia</h3>
        <p>Que tal adicionar seu primeiro livro e começar sua coleção?</p>
        <div style="margin-top:1.25rem;">
            <a href="/users/books/create" class="btn btn-gold">
                <i class="fa-solid fa-plus"></i> Adicionar Livro
            </a>
        </div>
    </div>
@endif

@push('scripts')
<script>
    initListFilter('myBookSearchInput', '#myBookList > .book-card', 'myBookSearchEmpty');
</script>
@endpush
@endsection
