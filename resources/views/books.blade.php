@if($books->isNotEmpty())
    @foreach ($books as $b)
        <p>Book {{ $b->id }}: {{ $b->name }} by User: {{ $b->user_id }}</p>
    @endforeach
@else
    <p>No registred books</p>
@endif