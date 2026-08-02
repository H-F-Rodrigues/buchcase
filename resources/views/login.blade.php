<form action="/login" method="post">
    @csrf {{-- TOKEN OBRIGATÓRIO --}}

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li style="color: red;">{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="Email" required>
    <input type="password" name="password" id="password" placeholder="Password" required>

    <input type="submit" value="Login">
</form>

<a href="/users/create">Create Account</a>