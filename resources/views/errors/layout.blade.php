<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('code') — @yield('title') · Islamic School Center</title>
    @vite(['resources/css/app.css'])
</head>
<body class="error-body">
    <main class="error-card">
        <p class="error-code">@yield('code')</p>

        <h1>@yield('title')</h1>

        <p class="error-text">@yield('message')</p>

        <div class="error-actions">
            @yield('actions')

            <a class="btn btn-muted" href="{{ url('/') }}">Ke beranda</a>
        </div>
    </main>
</body>
</html>
