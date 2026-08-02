@extends('layouts.app')

@section('title', 'Livros')

@section('content')
<div class="grid-toolbar">
    <h1 class="page-title" style="margin-bottom:0;"><i class="fa-solid fa-layer-group"></i> Livros</h1>
    <a href="/users/books/create" class="btn btn-gold add-book-fab">
        <i class="fa-solid fa-plus"></i> Adicionar Livro
    </a>
</div>

@if($books->count())
    <div class="book-grid">
        @foreach($books as $book)
            <div class="book-card">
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
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="panel empty-state">
        <i class="fa-solid fa-book-open"></i>
        Nenhum livro cadastrado ainda.
        <div style="margin-top:1.25rem;">
            <a href="/users/books/create" class="btn btn-gold">
                <i class="fa-solid fa-plus"></i> Adicionar Livro
            </a>
        </div>
    </div>
@endif
@endsection
