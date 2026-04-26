<!DOCTYPE html>
<html>
<head>
    <title>Modifica Articolo</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .container { max-width: 600px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; }
        input, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        .tags-section { margin: 20px 0; padding: 15px; border: 1px dashed #3498db; border-radius: 5px; }
        .btn-save { background: #2ecc71; color: white; border: none; padding: 12px 25px; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <x-navbar />
    <div class="container">
        <h2>Modifica: {{ $article->title }}</h2>
        <form action="{{ route('articles.update', $article) }}" method="POST">
            @csrf
            @method('PUT')
            
            <input type="text" name="title" value="{{ $article->title }}" required>
            <textarea name="content" rows="8" required>{{ $article->content }}</textarea>
            
            <div class="tags-section">
                <h4>Aggiorna i Tag:</h4>
                @foreach($tags as $tag)
                    <label>
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" 
                            {{ $article->tags->contains($tag->id) ? 'checked' : '' }}> 
                        {{ $tag->name }}
                    </label><br>
                @endforeach
            </div>

            <button type="submit" class="btn-save">Salva Modifiche</button>
        </form>
    </div>
</body>
</html>