<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Мій сайт')</title>
    {{--STILE--}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/weather.css') }}">
</head>
<body>
<div class="page-wrapper">

    <header class="site-header">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="logo">WeatherSite</h1>
            <nav>
                <a href="/">Главная</a>
                <a href="/weather">Погода</a>
            </nav>
        </div>
    </header>

    <main class="site-content container">
        @yield('content')
    </main>


</div>
</body>
</html>
</body>
</html>
