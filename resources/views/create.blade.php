<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 400px; margin: 50px auto; }
        div { margin-bottom: 15px; }
        label { display: inline-block; width: 120px; }
        input { width: 200px; padding: 5px; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        ul { color: red; list-style: none; padding: 0; }
        button { padding: 8px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Create New User</h1>

    {{-- Exibe os erros de validação, se houver --}}
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulário de cadastro --}}
    <form action="/users" method="POST">
        @csrf {{-- TOKEN CSRF OBRIGATÓRIO --}}

        <div>
            <label for="name">Name:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
        </div>

        <div>
            <label for="password_confirmation">Confirm Password:</label>
            <input type="password" name="password_confirmation" id="password_confirmation" required>
        </div>

        <button type="submit">Create</button>
    </form>
    <a href="http://127.0.0.1:8000/login">Login</a>
</body>
</html>