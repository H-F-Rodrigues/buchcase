@extends('layouts.app')

@section('title', $book->name)

@section('content')
<div class="panel">
    <div class="book-detail">
        <div class="book-detail-cover">
            @if($book->cover)
                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->name }}">
            @else
                <div class="book-cover-placeholder" style="width:240px; aspect-ratio:2/3; border-radius:12px;">
                    <i class="fa-solid fa-book" style="font-size:3rem;"></i>
                </div>
            @endif
        </div>

        <div class="book-detail-body">
            <h1>{{ $book->name }}</h1>

            <p class="book-detail-author">
                <i class="fa-solid fa-feather"></i> por
                @if($book->user)
                    <a href="/users/{{ $book->user->id }}">{{ $book->user->name }}</a>
                @else
                    Autor desconhecido
                @endif
            </p>

            @php $rating = (float) $book->rating; @endphp
            <div class="stars-display">
                @for ($i = 1; $i <= 5; $i++)
                    @if ($rating >= $i)
                        <i class="fa-solid fa-star"></i>
                    @elseif ($rating >= $i - 0.5)
                        <i class="fa-solid fa-star-half-stroke"></i>
                    @else
                        <i class="fa-regular fa-star"></i>
                    @endif
                @endfor
                <span class="rating-value-label">{{ number_format($rating, 1) }}</span>
            </div>

            @if($book->synopsis)
                <div class="book-section">
                    <h3>Sinopse</h3>
                    <p>{{ $book->synopsis }}</p>
                </div>
            @endif

            @if($book->passage)
                <div class="book-section">
                    <h3>Passagem marcante</h3>
                    <p style="font-style:italic;">&ldquo;{{ $book->passage }}&rdquo;</p>
                </div>
            @endif

            @if($book->review)
                <div class="book-section">
                    <h3>Review</h3>
                    <p>{{ $book->review }}</p>
                </div>
            @endif

            @auth
                @if(auth()->id() === $book->user_id)
                    <div class="book-actions">
                        <a href="/users/books/edit/{{ $book->id }}" class="btn btn-outline">
                            <i class="fa-solid fa-pen"></i> Editar
                        </a>

                        <form id="deleteBookForm{{ $book->id }}" action="/users/books/delete/{{ $book->id }}" method="POST" style="display:none;">
                            @csrf
                            @method('DELETE')
                        </form>
                        <button type="button" class="btn btn-danger"
                                onclick="openDeleteModal('deleteBookForm{{ $book->id }}', 'Excluir livro', 'Tem certeza que deseja excluir &quot;{{ $book->name }}&quot;? Essa ação não pode ser desfeita.')">
                            <i class="fa-solid fa-trash"></i> Excluir
                        </button>
                    </div>
                @endif
            @endauth
        </div>
    </div>
</div>
@endsection
