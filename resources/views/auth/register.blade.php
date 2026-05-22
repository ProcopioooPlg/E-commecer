<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
</head>
<body>
<main>
    
    <div class="form">
       
        <form method="POST" action="/register">
            <h1>Olá, seja bem-vindo!</h1>
            @csrf
            <input name="name" placeholder="Nome">
            <input type="email" name="email" placeholder="Email">
            <input type="password" name="password" placeholder="Senha">
            <button type="submit">Cadastrar</button>
        </form>
        @if ($errors->any())
    @foreach ($errors->all() as $erro)
        <p>{{ $erro }}</p>
    @endforeach
@endif
    </div>
</main>
</body>
</html>