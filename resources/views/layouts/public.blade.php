<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />

        <title>
            {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
        </title>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="purecipe-body">
        <header class="public-header">
            <div class="wrapper">
                <nav>
                    <div class="left-nav">
                        <div class="logo">
                            <a href="{{ route('home') }}">
                                <img src="{{ asset('media/images/logo.svg') }}" alt="Purecipe logo">
                            </a>
                        </div>
                        <div class="nav-search">
                            <form method="get" action="{{ route('search') }}" class="find-form">
                                <input type="text" name="q" placeholder="Поиск">
                                <button type="submit" class="find-button">
                                    <img src="{{ asset('media/images/find-image.svg') }}" alt="Поиск">
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="right-nav">
                        @auth
                            <a href="{{ route('recipes.create') }}" class="long-link">Добавить рецепты</a>
                            <div class="user-menu">
                                <button type="button" class="login-link user-menu-toggle" onclick="this.closest('.user-menu').classList.toggle('open')">
                                    <div class="login-image">
                                        <img src="{{ auth()->user()?->avatar?->url ?? asset('media/images/user-avatar.png') }}" alt="profile">
                                    </div>
                                    {{ auth()->user()->name }}
                                    <span class="user-menu-caret">&#9662;</span>
                                </button>
                                <div class="user-menu-list">
                                    <a href="{{ route('user.profile', auth()->user()->getKey()) }}" class="user-menu-item">Профиль</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="user-menu-item">Выход</button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a href="{{ route('recipes.create') }}" class="long-link">Добавить рецепты</a>
                            <a href="{{ route('login') }}" class="login-link">
                                <div class="login-image">
                                    <img src="{{ asset('media/images/login-image.svg') }}" alt="login">
                                </div>
                                Войти
                            </a>
                        @endauth
                    </div>
                </nav>
            </div>
        </header>

        <main>
            {{ $slot }}
        </main>

        <footer class="public-footer">
            <div class="wrapper flex-div footer-div">
                <div class="logo-image-footer">
                    <a href="{{ route('home') }}">
                        <img src="{{ asset('media/images/logo.svg') }}" alt="Purecipe">
                    </a>
                </div>
                <div class="footer-social-links">
                    <a href="#" class="social-link-telegram">
                        <div class="social-link-image">
                            <img src="{{ asset('media/images/social-link.svg') }}" alt="Telegram">
                        </div>
                    </a>
                    <a href="#" class="social-link-youtube">
                        <div class="social-link-image">
                            <img src="{{ asset('media/images/social-link-second.svg') }}" alt="YouTube">
                        </div>
                    </a>
                </div>
            </div>
            <span class="copyright-text">Сайт для защиты курсового проекта Purecipe.</span>
        </footer>

        <script>
            document.addEventListener('click', function (event) {
                document.querySelectorAll('.user-menu.open, .profile-menu-wrap.open').forEach(function (menu) {
                    if (!menu.contains(event.target)) {
                        menu.classList.remove('open');
                    }
                });
            });

            window.addEventListener('profile-saved', function () {
                var modal = document.getElementById('profile-edit-modal');
                if (modal) {
                    modal.classList.remove('open');
                }
            });
        </script>

        @fluxScripts
    </body>
</html>