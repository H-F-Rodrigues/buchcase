@if (!empty($book))
    <p>Book: {{ $book->name }} by User: {{ $book->user_id }}</p>
@endif