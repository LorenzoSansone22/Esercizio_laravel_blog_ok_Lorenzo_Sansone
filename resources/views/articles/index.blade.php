<!DOCTYPE html>
<html>
<head>
    <title>Tutti gli Articoli</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .container { max-width: 1000px; margin: 30px auto; display: grid; grid-template-columns: 1fr 1fr; gap: 20px; padding: 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
        .tag-badge { background: #e0e0e0; padding: 3px 8px; border-radius: 12px; font-size: 0.8rem; margin-right: 5px; }
        .btn-view { color: #3498db; text-decoration: none; font-weight: bold; }
    </style>
</head>
<body>
    <x-navbar />
    <div class="container">
        @foreach($articles as $article)
            <div class="card">
                <h3>{{ $article->title }}</h3>
                <p>{{ Str::limit($article->content, 100) }}</p>
                <div>
                    @foreach($article->tags as $tag)
                        <span class="tag-badge">#{{ $tag->name }}</span>
                    @endforeach
                </div>
                <br>
                <a href="{{ route('articles.show', $article) }}" class="btn-view">Leggi tutto →</a>
            </div>
        @endforeach
    </div>
</body>
</html>