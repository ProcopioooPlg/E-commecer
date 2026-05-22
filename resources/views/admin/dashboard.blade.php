<!-- resources/views/admin/dashboard.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    
</head>
<body>
    <nav>
             <h1>Dashboard Admin</h1>
    </nav>
   

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="divBnt">
        <a href="{{ route('products.create') }}">
            <button>Criar Produto</button>
        </a>
        <a href="{{ route('products.index') }}">
            <button>Ver Produtos (Loja)</button>
        </a>
        <a href="{{ route('products.delete.form') }}">
            <button>
                Deletar Produto por ID
            </button>
        </a>
    </div>

   
</body>
</html>