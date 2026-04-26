<!DOCTYPE html>
<html>
<head>
    <title>Crea Tag</title>
    <style>
        body { font-family: sans-serif; background: #f4f4f4; margin: 0; }
        .container { max-width: 500px; margin: 50px auto; background: white; padding: 30px; border-radius: 8px; }
        input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #27ae60; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
    </style>
</head>
<body>
    <x-navbar />
    <div class="container">
        <h2>Crea un nuovo Tag</h2>
        <form action="{{ route('tags.store') }}" method="POST">
            @csrf
            <input type="text" name="name" placeholder="Nome del tag (es. Sport)" required>
            <button type="submit">Salva Tag</button>
        </form>
    </div>
</body>
</html>