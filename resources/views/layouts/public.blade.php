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
                            @if(auth()->user()?->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="long-link admin-panel-link">Открыть административную панель</a>
                            @else
                                <a href="{{ route('recipes.create') }}" class="long-link">Добавить рецепты</a>
                            @endif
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

        <div class="lightbox" id="image-lightbox" aria-hidden="true">
            <div class="lightbox-backdrop" onclick="Purecipe.closeLightbox()"></div>
            <div class="lightbox-inner">
                <button type="button" class="lightbox-close" onclick="Purecipe.closeLightbox()" aria-label="Закрыть">&times;</button>
                <button type="button" class="lightbox-nav lightbox-prev" onclick="Purecipe.prevLightbox()" aria-label="Назад">&#8249;</button>
                <img id="lightbox-image" class="lightbox-image" src="" alt="image">
                <button type="button" class="lightbox-nav lightbox-next" onclick="Purecipe.nextLightbox()" aria-label="Вперёд">&#8250;</button>
            </div>
        </div>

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

            window.addEventListener('open-report', function () {
                var modal = document.getElementById('report-form-modal');
                if (modal) {
                    modal.classList.add('open');
                }
            });

            window.addEventListener('report-sent', function () {
                var modal = document.getElementById('report-form-modal');
                if (modal) {
                    modal.classList.remove('open');
                }

                var toast = document.getElementById('report-success-toast');

                if (toast) {
                    setTimeout(function () { toast.classList.add('is-hidden'); }, 4000);
                    setTimeout(function () {
                        if (toast.parentNode) {
                            toast.parentNode.removeChild(toast);
                        }
                    }, 4400);
                }
            });

            window.Purecipe = window.Purecipe || {};
            (function () {
                var images = [];
                var index = 0;

                function overlay() { return document.getElementById('image-lightbox'); }

                function render() {
                    var box = overlay();
                    if (!box) return;

                    var img = document.getElementById('lightbox-image');
                    if (img) {
                        img.src = images[index] || '';
                    }

                    var multi = images.length > 1;
                    box.querySelectorAll('.lightbox-nav').forEach(function (btn) {
                        btn.style.display = multi ? 'flex' : 'none';
                    });
                }

                window.Purecipe.openLightbox = function (urls, i) {
                    images = Array.isArray(urls) ? urls.slice() : [urls];
                    index = typeof i === 'number' ? i : 0;

                    var box = overlay();
                    if (!box) return;

                    box.classList.add('open');
                    document.body.style.overflow = 'hidden';
                    render();
                };

                window.Purecipe.closeLightbox = function () {
                    var box = overlay();
                    if (box) {
                        box.classList.remove('open');
                    }
                    document.body.style.overflow = '';
                };

                window.Purecipe.prevLightbox = function () {
                    if (images.length < 2) return;
                    index = (index - 1 + images.length) % images.length;
                    render();
                };

                window.Purecipe.nextLightbox = function () {
                    if (images.length < 2) return;
                    index = (index + 1) % images.length;
                    render();
                };

                window.Purecipe.stepServings = function (button, delta) {
                    var wrap = button.closest('.servings-wrapper-detail');
                    if (!wrap) return;

                    var input = wrap.querySelector('input[type="number"]');
                    if (!input) return;

                    var value = Math.max(1, (parseInt(input.value) || 1) + delta);
                    input.value = value;
                    input.dispatchEvent(new Event('input', { bubbles: true }));
                };

                var INGREDIENT_UNIT_GRAMS = {
                    'гр.': 1, 'гр': 1, 'мл.': 1, 'мл': 1,
                    'кг.': 1000, 'кг': 1000, 'л.': 1000, 'л': 1000,
                    'шт.': 50, 'шт': 50,
                    'ст.л.': 20, 'ч.л.': 7,
                    'щепотка': 2, 'по вкусу': 0
                };

                window.Purecipe.ingredientGrams = function (unit, amount) {
                    var factor = INGREDIENT_UNIT_GRAMS[(unit || '').toLowerCase()];

                    return (factor === undefined ? 1 : factor) * amount;
                };

                window.Purecipe.updateIngredientRow = function (input) {
                    var row = input.closest('.ingredient-item');
                    if (!row) return;

                    var data = window.PurecipeIngredients || {};
                    var info = data[input.value.trim()];
                    var unit = row.querySelector('.ingredient-unit');

                    if (unit) {
                        unit.textContent = info ? info.unit : '—';
                    }

                    window.Purecipe.updateRecipeTotals();
                };

                window.Purecipe.updateRecipeTotals = function () {
                    var data = window.PurecipeIngredients || {};
                    var total = 0;

                    document.querySelectorAll('.ingredient-item').forEach(function (row) {
                        var nameInput = row.querySelector('.ingredient-name-input');
                        var amountInput = row.querySelector('.ingredient-amount-input');

                        if (!nameInput || !amountInput) return;

                        var info = data[nameInput.value.trim()];
                        if (!info) return;

                        var amount = parseFloat(amountInput.value) || 0;
                        var grams = window.Purecipe.ingredientGrams(info.unit, amount);

                        total += (info.calories || 0) * grams / 100;
                    });

                    var output = document.getElementById('recipe-total-kcal');
                    if (output) output.textContent = Math.round(total);
                };

                document.addEventListener('keydown', function (event) {
                    var box = overlay();
                    if (!box || !box.classList.contains('open')) return;

                    if (event.key === 'Escape') window.Purecipe.closeLightbox();
                    else if (event.key === 'ArrowLeft') window.Purecipe.prevLightbox();
                    else if (event.key === 'ArrowRight') window.Purecipe.nextLightbox();
                });
            })();
        </script>

        @fluxScripts
    </body>
</html>