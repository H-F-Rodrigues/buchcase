@if($users->isNotEmpty())
    @foreach ($users as $u)
        <p>User {{ $u->id }}: {{ $u->name }} </p>
    @endforeach
@else
    <p>No registred users</p>
@endif