<!doctype html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Barbearia</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f5f5f5; color:#111 }
        .container { max-width:800px; margin:40px auto; background:#fff; padding:20px; box-shadow:0 2px 6px rgba(0,0,0,.1) }
        .nav { display:flex; justify-content:space-between; gap:10px }
        a { color:#222; text-decoration:none }
        .btn { background:#111; color:#fff; padding:8px 12px; border-radius:4px }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <div><a href="/">Barbearia</a></div>
            <div>
                @auth
                    <form style="display:inline" method="POST" action="{{ route('logout') }}">@csrf<button class="btn">Sair</button></form>
                @else
                    <a class="btn" href="{{ route('login') }}">Entrar</a>
                    <a href="{{ route('register') }}">Criar conta</a>
                @endauth
            </div>
        </div>

        <hr>
        @yield('content')
    </div>
</body>
</html>
