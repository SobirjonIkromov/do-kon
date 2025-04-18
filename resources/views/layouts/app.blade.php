<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Vite CSS va JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Fonts -->


    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome kutubxonasini qo'shish -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <script src="https://js.pusher.com/7.2/pusher.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script> {{-- bu Laravel Echo --}}
    @stack('scripts')
    <style>
        #notification-count:empty {
            display: none;
        }
    </style>
</head>

<body>

    <div id="app">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">
                    <i class="bi bi-shop"></i> Admin Panel
                </a>
                @auth
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="mr-auto navbar-nav">

                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('home') }}">
                                    <i class="bi bi-house-door"></i> Bosh sahifa
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.products.index') }}">
                                    <i class="bi bi-box"></i> Mahsulotlar
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('admin.products.create') }}">
                                    <i class="bi bi-plus-circle"></i> Mahsulot qo'shish
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="">
                                    <i class="bi bi-bar-chart"></i> Monitoring
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="#">
                                    <i class="bi bi-geo-alt"></i> Filiallar
                                </a>
                            </li>
                            @php
                                $newCount = \App\Models\Message::where('is_read', false)->count();
                            @endphp

                            <li class="nav-item">
                                <a class="nav-link position-relative d-inline-block" href="{{ route('admin.notifications') }}">
                                    <i class="bi bi-bell"></i>
                                    @if ($newCount > 0)
                                        <span
                                            class="top-0 position-absolute start-100 translate-middle badge rounded-pill bg-danger">
                                            {{ $newCount }}
                                        </span>
                                    @endif
                                    Bildirishnomalar
                                </a>
                            </li>

                        </ul>
                        <form class="my-2 form-inline my-lg-0" action="{{ secure_url('/logout') }}" method="POST">
                            @csrf
                            <button class="my-2 btn btn-danger btn-sm my-sm-0" type="submit">
                                <i class="bi bi-box-arrow-right"></i> Chiqish
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>
    </div>


    <!-- Bootstrap Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
</body>

</html>
