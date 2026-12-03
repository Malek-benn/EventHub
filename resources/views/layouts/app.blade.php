<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EventHub')</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f5f5fa;
            color: #333;
        }

        nav {
            background-color: #24104f;
            padding: 20px 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            color: white;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-weight: bold;
        }

        nav a:hover {
            color: #c4a5ff;
        }

        nav .nav-links {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav .nav-links a {
            margin-left: 0;
        }

        nav .welcome {
            color: white;
            font-weight: bold;
        }

        nav .logout-btn {
            background-color: #6c3ac7;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }

        nav .logout-btn:hover {
            background-color: #5125a0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 40px auto;
        }

        .btn {
            display: inline-block;
            background-color: #6c3ac7;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #5125a0;
        }
    </style>
</head>

<body>

    <nav>
        <h2>EventHub</h2>

        <div class="nav-links">

            <a href="{{ route('home') }}">Accueil</a>

            <a href="{{ route('evenements.index') }}">Événements</a>

            @guest
                <a href="{{ route('login') }}">Se connecter</a>

                <a href="{{ route('register') }}">S'inscrire</a>
            @endguest

            @auth

                @if(Auth::user()->role === 'membre')
                    <a href="{{ route('favoris.index') }}">♡ Mes favoris</a>
                @endif

                @if(Auth::user()->role === 'organisateur')

                    <a href="{{ route('organisateur.dashboard') }}">
                        Dashboard
                    </a>

                    <a href="{{ route('organisateur.evenements.index') }}">
                        Gérer mes événements
                    </a>

                @endif

                <span class="welcome">
                    Bonjour, {{ Auth::user()->name }}
                </span>

                <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                    @csrf

                    <button type="submit" class="logout-btn">
                        Déconnexion
                    </button>
                </form>

            @endauth

        </div>
    </nav>

    <main class="container">

        @if(session('success'))
            <div style="background:#e5ffe9; color:#176b2c; padding:15px; border-radius:8px; margin-bottom:20px;">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>

</body>
</html>