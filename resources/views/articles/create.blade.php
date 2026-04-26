<!DOCTYPE html>
<html>
<head>
    <title>Nuovo Articolo</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .tags-section { margin: 20px 0; padding: 10px; border: 1px dashed #ccc; }
        button { background: #3498db; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <x-navbar />
    <div class="container">
        <h2>Crea Articolo</h2>
        <form action="{{ route('articles.store') }}" method="POST">
            @csrf
            <input type="text" name="title" placeholder="Titolo" required>
            <textarea name="content" rows="5" placeholder="Contenuto" required></textarea>
            
            <div class="tags-section">
                <h4>Seleziona i Tag:</h4>
                @foreach($tags as $tag)
                    <label>
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}"> {{ $tag->name }}
                    </label><br>
                @endforeach
            </div>

            <button type="submit">Pubblica Articolo</button>
        </form>
    </div>
</body>
</html>