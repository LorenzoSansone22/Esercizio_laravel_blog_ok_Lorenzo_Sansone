<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $article->title }}</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .container { max-width: 800px; margin: 50px auto; background: white; padding: 40px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .tag-badge { background: #3498db; color: white; padding: 5px 12px; border-radius: 15px; font-size: 0.9rem; margin-right: 5px; display: inline-block; }
        .content { line-height: 1.6; font-size: 1.1rem; color: #333; margin: 20px 0; white-space: pre-wrap; }
        .actions { margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; display: flex; align-items: center; gap: 15px; }
        .btn-edit { background: #f1c40f; color: black; padding: 10px 20px; text-decoration: none; border-radius: 5px; font-weight: bold; }
        .btn-delete { background: #e74c3c; color: white; border: none; padding: 10px 20px; border-radius: 5px; font-weight: bold; cursor: pointer; }
        .btn-back { color: #7f8c8d; text-decoration: none; }
    </style>
</head>
<body>

    <x-navbar />

    <div class="container">
        <h1>{{ $article->title }}</h1>
        
        <div class="tags">
            @foreach($article->tags as $tag)
                <span class="tag-badge">#{{ $tag->name }}</span>
            @endforeach
        </div>

        <div class="content">{{ $article->content }}</div>

        <div class="actions">
            <a href="{{ route('articles.edit', $article) }}" class="btn-edit">Modifica Articolo</a>

            <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Sei sicuro di voler eliminare definitivamente questo articolo?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-delete">Elimina Articolo</button>
            </form>

            <a href="{{ route('articles.index') }}" class="btn-back">← Torna alla lista</a>
        </div>
    </div>

</body>
</html>