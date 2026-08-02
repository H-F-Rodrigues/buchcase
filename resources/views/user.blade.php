@extends('layouts.app')

@section('title', $user->name)

@section('content')
<div class="panel" style="margin-bottom:2rem;">
    <div style="display:flex; align-items:center; gap:1.5rem; flex-wrap:wrap;">
        @if($user->photo)
            <img src="{{ asset('storage/' . $user->photo) }}" alt="{{ $user->name }}"
                 style="width:100px;height:100px;border-radius:50%;object-fit:cover;border:3px solid var(--color-gold);box-shadow:var(--shadow);">
        @else
            <span style="width:100px;height:100px;border-radius:50%;background:linear-gradient(135deg, var(--color-primary), var(--color-primary-light));color:var(--color-gold-light);display:flex;align-items:center;justify-content:center;font-size:2.2rem;">
                <i class="fa-solid fa-user"></i>
            </span>
        @endif
        <div>
            <h1 class="page-title" style="margin-bottom:0.25rem;">{{ $user->name }}</h1>
            <p style="color:var(--color-text-muted); margin:0;"><i class="fa-solid fa-envelope"></i> {{ $user->email }}</p>
        </div>

        @auth
            @if(auth()->id() === $user->id)
                <a href="/users/edit/{{ $user->id }}" class="btn btn-outline" style="margin-left:auto;">
                    <i class="fa-solid fa-pen"></i> Editar perfil
                </a>
            @endif
        @endauth
    </div>
</div>

<h2 class="page-title" style="font-size:1.3rem;"><i class="fa-solid fa-book"></i> Livros de {{ $user->name }}</h2>

@if($user->books->count())
    <div class="book-grid">
        @foreach($user->books as $book)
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
                    <p class="book-author">{{ $user->name }}</p>
                </div>
            </div>
        @endforeach
    </div>
@else
    <div class="panel empty-state">
        <i class="fa-solid fa-book-open"></i>
        Este usuário ainda não adicionou nenhum livro.
    </div>
@endif
@endsection
