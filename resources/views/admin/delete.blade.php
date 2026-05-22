<!-- resources/views/admin/delete.blade.php -->
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deletar Produto</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 50px;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .form-group {
            margin-bottom: 15px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        input {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #dc3545;
            color: white;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        button:hover {
            background-color: #c82333;
        }
        .cancel {
            background-color: #6c757d;
            margin-left: 10px;
            text-decoration: none;
            color: white;
            padding: 10px 15px;
            border-radius: 4px;
            display: inline-block;
        }
        .alert {
            padding: 10px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert-danger {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Deletar Produto</h2>
        
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form action="" method="POST" id="deleteForm">
            @csrf
            @method('DELETE')
            
            <div class="form-group">
                <label for="produto_id">Digite o ID do produto para deletar:</label>
                <input 
                    type="number" 
                    id="produto_id" 
                    name="produto_id" 
                    placeholder="Ex: 1, 2, 3..."
                    required
                >
            </div>
            
            <div class="form-group">
                <button type="submit">Deletar Produto</button>
                <a href="{{ route('admin.dashboard') }}" class="cancel">Cancelar</a>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('deleteForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const produtoId = document.getElementById('produto_id').value;
            
            if (!produtoId) {
                alert('Por favor, digite um ID válido');
                return;
            }
            
            if (confirm(`Tem certeza que deseja deletar o produto ID: ${produtoId}? Esta ação não pode ser desfeita.`)) {
                this.action = `/products/${produtoId}`;
                this.submit();
            }
        });
    </script>
</body>
</html>