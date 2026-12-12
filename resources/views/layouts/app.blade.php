<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Добро рядом')</title>
    @if (request()->routeIs('password.*')) <meta name="referrer" content="no-referrer"> @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
@yield('content')
</body>
</html>
