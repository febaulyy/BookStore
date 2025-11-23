<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Bookstore</title>

    <!-- Fonts -->
    <link href="https://fonts.bunny.net/css?family=Nunito:400,600,700" rel="stylesheet" />

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #ffffff; /* putih */
            color: #343a40; /* teks abu tua / hitam */
            margin: 0;
        }
        .navbar {
            background-color: #ffffff; /* navbar putih */
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .navbar a {
            color: #343a40 !important;
            font-weight: 600;
        }
        .hero {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            min-height: calc(100vh - 70px);
            padding: 0 20px;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.25rem;
            margin-bottom: 40px;
            max-width: 600px;
        }
        .hero .btn-group {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            justify-content: center;
        }
        .btn-primary {
            background-color: #007bff;
            color: #fff;
            border: none;
            min-width: 140px;
        }
        .btn-primary:hover {
            background-color: #0069d9;
        }
        .btn-outline-primary {
            color: #007bff;
            border-color: #007bff;
            min-width: 140px;
        }
        .btn-outline-primary:hover {
            background-color: #e7f1ff;
        }
        .btn-success {
            background-color: #28a745;
            color: #fff;
            border: none;
            min-width: 140px;
        }
        .btn-success:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-md shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                Laravel Bookstore
            </a>
            <div class="collapse navbar-collapse justify-content-end">
                <ul class="navbar-nav">
                    @auth
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/home') }}">Dashboard</a>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Login</a>
                        </li>
                        @if (Route::has('register'))
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('register') }}">Register</a>
                            </li>
                        @endif
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <div class="hero">
        <h1>Selamat Datang</h1>
        <p>Temukan dan beli buku favoritmu dengan mudah, cepat, dan nyaman langsung dari browsermu.</p>
        <div class="btn-group">
            @guest
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register</a>
                @endif
            @else
                <a href="{{ url('/home') }}" class="btn btn-success btn-lg">Masuk ke Dashboard</a>
            @endguest
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
