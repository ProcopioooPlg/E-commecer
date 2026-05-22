<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    
</head>

<body>
   
    <nav>
        <div class="textAviso">
            <p>Frete gratis acima de 300R$</p>
        </div>
        <div class="textAviso">
            <p>devolução grátis em até 30 dias</p>
        </div>
        <div class="textAviso">
            <p>Desconto para novos usuarios</p>
        </div>
    </nav>
    <div class="categoria"> 
        <a href="/categoria/feminino">Feminino</a>
        <a href="/categoria/masculino">Masculino</a>
        <a href="/categoria/calcados">Calçados</a>
        <a href="/categoria/vestido">vestido</a>
        <a href="/categoria/blusa">Blusa</a>
        <a href="/">Todos</a>
    </div>
    <main>
            <div class="navMain">
                <div class="logo">
                    <h1>e-commecer</h1>
                </div>
            <form action="/buscar" method="GET" class="search">
                <div class="search">
                    <input type="text" name="buscar" placeholder="Pesquisar...">
                    <button type="submit"><img src="{{ asset('img/procurar.png') }}" alt=""></button>
                </div>
            </form>

                <div class="userActions">
                     @auth
                        <div id="p">
                            <form action="/logout" method="post">
                            @csrf
                            <button><p>{{ auth()->user()->name }}</p></button>
                            </form> 
                            
                </div>
                        
                    @endauth
                    @if(Auth::check() && Auth::user()->role === 'admin')

    <a href="{{ route('admin.dashboard') }}">
        Dashboard
    </a>

@endif
                    @guest
                        <a href="/login">Login</a>
                        <a href="/register">Cadastrar</a>
                    @endguest
                    <a href="/carrinho"><img src="{{ asset('img/carrinho-carrinho.png') }}" alt="">Carrinho</a>
                </div>
            </div>
            <div class="mainCard">
                @foreach($produtos as $produto)
        <div class="produto">
            <img src="{{ asset('imagens/' . $produto->imagem) }}"
     width="200">
            <h3>{{ $produto->nome }}</h3>
            <p>R$ {{ $produto->preco }}</p>
            <button>Adicionar ao Carrinho</button>
        </div>
        
        
    @endforeach
   
    @foreach($produtos as $produto)
        @if($produto->categoria == 'feminino') 
            <div class="produto">
              <img src="{{ asset('imagens/' . $produto->imagem) }}"
     width="200">
                <h3>{{ $produto->nome }}</h3>
                <p>R$ {{ $produto->preco }}</p>
                <button>Adicionar ao Carrinho</button>
                <span class="categoria">{{ $produto->categoria }}</span>
            </div>
        @endif
    @endforeach


                
            </div>
    </main>
</body>
</html>