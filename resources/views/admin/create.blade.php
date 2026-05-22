<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/create.css') }}">
</head>
<body>
    <main>
    <h1>Criar Produto</h1>
   <form action="{{ route('products.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <input type="text" name="nome" placeholder="Nome">

    <input type="number" step="0.01" name="preco" placeholder="Preço">
    
    <input type="text" name="categoria" placeholder="Categoria">

    <input type="file" name="imagem" class="inputImg">

    <button type="submit">
        Salvar
    </button>

</form>
</main>
</body>
</html>