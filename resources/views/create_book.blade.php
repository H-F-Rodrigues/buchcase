<!DOCTYPE html>
<html>
<head>
    <title>Create New Book</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 500px; margin: 50px auto; }
        div { margin-bottom: 15px; }
        label { display: inline-block; width: 120px; vertical-align: top; }
        input, select, textarea { width: 250px; padding: 5px; }
        textarea { height: 80px; resize: vertical; }
        .error { color: red; font-size: 14px; margin-top: 5px; }
        ul { color: red; list-style: none; padding: 0; }
        button { padding: 8px 20px; background: #4CAF50; color: white; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Create New Book</h1>

    {{-- Exibe erros de validação --}}
    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORMULÁRIO COM enctype para upload de arquivos --}}
    <form action="/users/books" method="POST" enctype="multipart/form-data">
        @csrf

        <div>
            <label for="name">Name *:</label>
            <input type="text" name="name" id="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label for="synopsis">Synopsis:</label>
            <textarea name="synopsis" id="synopsis" placeholder="Brief summary of the book">{{ old('synopsis') }}</textarea>
        </div>

        <div>
            <label for="passage">Passage:</label>
            <textarea name="passage" id="passage" placeholder="A notable excerpt">{{ old('passage') }}</textarea>
        </div>

        <div>
            <label for="review">Review:</label>
            <textarea name="review" id="review" placeholder="Your personal review">{{ old('review') }}</textarea>
        </div>

        <div>
            <label for="rating">Rating:</label>
            <select name="rating" id="rating">
                @foreach (['0.5', '1.0', '1.5', '2.0', '2.5', '3.0', '3.5', '4.0', '4.5', '5.0'] as $value)
                    <option value="{{ $value }}" {{ old('rating') == $value ? 'selected' : '' }}>
                        {{ $value }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="cover">Cover Image:</label>
            <input type="file" name="cover" id="cover" accept="image/*">
            <small style="display:block; margin-left:120px; color:#666;">Accepted formats: JPG, PNG, GIF (max 2MB)</small>
        </div>

        <button type="submit">Create Book</button>
    </form>
</body>
</html>