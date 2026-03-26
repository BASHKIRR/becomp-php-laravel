<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>@yield('title', 'BECOMP')</title>

    <link rel="icon" type="image/png" href="public/assets/img/icon.png"/>

    <link rel="stylesheet" href="/public/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="/public/assets/css/bootstrap.css">
    <link rel="stylesheet" href="/public/assets/css/bootstrap-grid.css">
    <link rel="stylesheet" href="/public/assets/css/bootstrap-reboot.css">
    <link rel="stylesheet" href="/public/assets/css/style.css">

</head>
<body>

    <nav class="header1 navbar navbar-expand-lg navbar-light">
        <div class="container">

            <a class="navbar-brand" href="/home">
                <img src="/public/assets/img/logo.png" width="150px" alt="logo">
            </a>

            <button class="navbar-toggler" type="button" data-toggle = "collapse" data-target="#navbarContent"
                        aria-controls="navbarContent" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarContent">
                <div class="header1_items navbar-nav menu_nav ml-auto">

                    <a class="header1_item" href="/home">Главная</a>
                    <a class="header1_item" href="/products">Магазин</a>

                    @if(!(\Illuminate\Support\Facades\Auth::user()))
                        <a class="header1_item" href="{{ route('user.indexLogin') }}">Войти</a>
                    @endif

                    @if(\Illuminate\Support\Facades\Auth::user())
                        <a class="header1_item" href="{{ route('box.index', ['user' => \Illuminate\Support\Facades\Auth::user()]) }}">Корзина</a>
                        <!--
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('product.index', ['user' => \Illuminate\Support\Facades\Auth::user()]) }}">
                                <p>ЛИЧНЫЙ КАБИНЕТ</p>
                            </a>
                        </li>
                        -->
                        @if(\Illuminate\Support\Facades\Auth::user()->is_admin == 1)
                            <div class="header1_drop dropdown">
                                <a class="header1_item dropdown-toggle" href="#" role="button" id="navDrop" data-toggle="dropdown" aria-expanded="false">
                                    Управление сайтом
                                </a>
                                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="navDrop">
                                    <a class="dropdown-item" href="{{ route('products.create') }}">Добавить новый товар</a>
                                    <a class="dropdown-item" href="{{ route('category.index') }}">Управление категориями</a>
                                </ul>
                            </div>
                        @endif
                        <a class="header1_item text-danger" href="{{ route('user.logout') }}">Выйти</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>




    <main style="margin: 0; padding: 0; width: 100%; background: #f3f3f3;">
        @yield('content')
    </main>

    <main style="margin: 0; padding: 0; width: 100%; height: 100%">
        @yield('content2')
    </main>




<script src="/public/assets/js/jquery-3.2.1.min.js"></script>
<script src="/public/assets/js/bootstrap.bundle.js"></script>
<script src="/public/assets/js/bootstrap.js"></script>
<script src="/public/assets/js/main.js"></script>

</body>
</html>
