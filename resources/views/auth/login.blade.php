<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<main>

@if(session('error'))
    <p>{{ session('error') }}</p>
@endif




<form method="POST" action="/login">
    <h1>Login</h1>
    @csrf
    <input type="email" name="email" placeholder="Email">
    <input type="password" name="password" placeholder="Senha">
    <button>Entrar</button>
</form>
</main>
</body>
</html>