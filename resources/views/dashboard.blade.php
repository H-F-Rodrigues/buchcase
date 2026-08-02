@extends('layouts.app')

@section('title', 'Dashboard')

@php
    $myBooks = auth()->user()->books;
@endphp

@section('content')
<div class="grid-toolbar">
    <h1 class="page-title" style="margin-bottom:0;"><i class="fa-solid fa-gauge"></i> Minha Estante</h1>
    <a href="/users/books/create" class="btn btn-gold add-book-fab">
        <i class="fa-solid fa-plus"></i> Adicionar Livro
    </a>
</div>

@if($myBooks->count())
    <div class="book-grid">
        @foreach($myBooks as $book)
            <div class="book-card">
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
                </div>

                <form id="deleteBookForm{{ $book->id }}" action="/users/books/delete/{{ $book->id }}" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>
            </div>
        @endforeach
    </div>
@else
    <div class="panel empty-state">
        <i class="fa-solid fa-book-open"></i>
        Sua estante está vazia. Que tal adicionar seu primeiro livro?
        <div style="margin-top:1.25rem;">
            <a href="/users/books/create" class="btn btn-gold">
                <i class="fa-solid fa-plus"></i> Adicionar Livro
            </a>
        </div>
    </div>
@endif
@endsection
