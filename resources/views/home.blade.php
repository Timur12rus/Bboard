<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} — доска объявлений</title>
    <style>
        /* Временные стили в один файл. Позже подключим нормальный CSS. */
        body { font-family: system-ui, sans-serif; margin: 0; color: #1f2937; }
        header { display: flex; justify-content: space-between; align-items: center;
            padding: 1rem 2rem; border-bottom: 1px solid #e5e7eb; }
        .logo { font-size: 1.5rem; font-weight: 700; color: #2563eb; text-decoration: none;
        }
        nav a { margin-left: 1rem; color: #374151; text-decoration: none; }
        main { max-width: 60rem; margin: 2rem auto; padding: 0 1rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(14rem,
        1fr)); gap: 1rem; }
        .card { border: 1px solid #e5e7eb; border-radius: .5rem; padding: 1rem; }
        .price { font-weight: 700; }
        .city { color: #6b7280; font-size: .875rem; }
    </style>
</head>
<body>
<header>
    <a href="{{ route('home') }}" class="logo">{{ config('app.name') }}</a>
    <nav>
        <a href="{{ route('about') }}">О проекте</a>
        <a href="#">Войти</a>
        <a href="#">Разместить объявление</a>

    </nav>
</header>
<main>
    <h1>Свежие объявления</h1>
    <div class="grid">
        @foreach ($featuredListings as $listing)
            <article class="card">
                <h3>{{ $listing['title'] }}</h3>
                <p class="price">{{ number_format($listing['price'],
thousands_separator: ' ') }} ₽</p>
                <p class="city">{{ $listing['city'] }}</p>
            </article>
        @endforeach
    </div>
</main>
</body>
</html>
