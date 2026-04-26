<nav class="navbar">
    <div class="nav-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('articles.index') }}">Tutti gli Articoli</a>
        <a href="{{ route('tags.create') }}">Gestisci Tag</a>
    </div>
    <div class="nav-actions">
        <a href="{{ route('articles.create') }}" class="btn-create">+ Nuovo Articolo</a>
    </div>
</nav>

<style>
    .navbar { 
        background: #2c3e50; 
        color: white; 
        padding: 0 50px; 
        height: 70px; 
        display: flex; 
        justify-content: space-between; 
        align-items: center; 
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .nav-links a { 
        color: #ecf0f1; 
        text-decoration: none; 
        margin-right: 25px; 
        font-weight: 500;
        transition: color 0.3s;
    }
    .nav-links a:hover {
        color: #3498db;
    }
    .btn-create { 
        background: #27ae60; 
        color: white; 
        padding: 10px 20px; 
        border-radius: 5px; 
        text-decoration: none; 
        font-weight: bold;
        transition: background 0.3s;
    }
    .btn-create:hover {
        background: #2ecc71;
    }
</style>