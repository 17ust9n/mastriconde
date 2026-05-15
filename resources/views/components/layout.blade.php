<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ url('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ url('css/style.css') }}">
    <title>{{ $title ?? '' }} :: Proyecto ACT3AP</title>
    <link rel="stylesheet" href="public/css/style.css">
    <style>

    /**
     * Colorear el título
     */
    main{
    width: 85%;
    margin: auto;
    background-color: paleturquoise;
    }

    body{
    width: 85%;
    margin: auto;
    background-color: mistyrose;
    }

    .footer {
    background-color: black;
    }

    li{
    text-align: inline;
    display: inline-block;
    }

    .g1{
    display: inline-block;
    list-style: none;
    }

    .g1 figure{
        padding: 20px;
        background-color:  #FFFDD0;
    }

    .g1 figure:hover{
        background-color: rgb(20, 22, 135);
    }

    .g1 figcaption{
    color: black;
    text-align: center;
    background-color: coral;
    }


    .pagination .page-link svg {
        display: none;
    }

    </style>
</head>

<body>
    <div id=”app”>
        <nav class="navbar navbar-expand-lg bg-body-tertiary">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Proyecto Da Vinci</a>
                <button class="navbar-toggler" type="button" data-bstoggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" arialabel="Alternar menú de navegación">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <x-nav-link route="home">Inicio</x-nav-link>
                        </li>
                        <li class="nav-item">
                            <x-nav-link route="about">Quienes Somos</x-nav-link>
                        </li>
                        <li class="nav-item">
                            <x-nav-link route="news.index">Novedades</x-nav-link>
                        </li>
                        <li class="nav-item">
                            <x-nav-link route="shoes.index">Modelos</x-nav-link>
                        </li>
                        
                        @auth
                        <li class="nav-item">
                            <x-nav-link route="userprofiles.index">Usuarios</x-nav-link>
                        </li>
                        <li class="nav-item">
                            <form action="{{ route('auth.logout') }}" method="post">
                                @csrf
                                <button type="submit" class="nav-link">
                                    {{ auth()->user()->email }}  (Cerrar Sesion)
                                </button>
                            </form>
                        </li>

                        @else
                        
                        <a href="{{ route('shopcart.index') }}" class="btn btn-primary">
                        🛒 Carrito ({{ $totalCarrito }})
                        </a>

                        <li class="nav-item">
                            <x-nav-link route="auth.login">
                                Iniciar Sesión
                            </x-nav-link>
                        </li>
                        <li>
                            <x-nav-link route="auth.register.form">
                                Registrarme
                            </x-nav-link>
                        </li>

                        @endauth

                    </ul>
                </div>
            </div>
        </nav>
        <main class="p-4">
        @if (session()->has('feedback.message'))
            <div class="alert alert-{{ session()->get('feedback.type', 'success') }}">
                {!! session()->get('feedback.message') !!}
            </div>
        @endif
            {{ $slot }}
        </main>
        <footer class="footer text-bg-dark text-center">
            <p>Copyright &copy; Da Vinci 2024</p>
        </footer>
    </div>

    <script src="{{ url('js/bootstrap.bundle.min.js') }}"></script>
</body>

</html>
