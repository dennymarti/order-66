<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <link rel="icon" href="/favicon.ico">
    <link rel="stylesheet" type="text/css" href="/assets/css/style.css">
    <link href="https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css" rel="stylesheet">

    <title>@yield('title') | Order 66</title>
</head>
<body>
    <header class="header">
        <nav class="nav">
            <a class="nav-title" href="/">Order 66</a>

            <div class="nav-list">
                <a class="nav-link" href="/order">Order</a>
                <a class="nav-link" href="/user">Account</a>

                @auth
                    <a class="nav-link nav-button" href="/auth/logout">Logout</a>
                @else
                    <a class="nav-link nav-button" href="/auth/login">Login</a>
                @endauth
            </div>
        </nav>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">&copy; {{ date('Y') }}</footer>

    <script src="/assets/js/validator.js"></script>
</body>
</html>
