<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Borcelle POS')</title>

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>

<body>

    @auth
        <nav class="navbar">
            <div class="wrap navbar-inner">

                <a href="{{ route('home') }}" class="navbar-brand">
                    <span class="brand-icon">☕</span>

                    <div>
                        <span class="brand-name">Borcelle</span>
                        <span class="brand-subtitle">Coffee Shop</span>
                    </div>
                </a>

                <div class="navbar-menu">

                    <a href="{{ route('home') }}"
                       class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">
                        Home
                    </a>

                    <a href="{{ route('menu.index') }}"
                       class="nav-link {{ request()->routeIs('menu.*') ? 'active' : '' }}">
                        Menu
                    </a>

                    <a href="{{ route('pelanggan.index') }}"
                       class="nav-link {{ request()->routeIs('pelanggan.*') ? 'active' : '' }}">
                        Pelanggan
                    </a>

                    <a href="{{ route('orders.history') }}"
                       class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}">
                        Riwayat
                    </a>

                    @if (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}">
                            Dashboard
                        </a>
                    @endif

                </div>

                <div class="navbar-user">

                    <div class="user-info">
                        <span class="user-name">
                            {{ auth()->user()->fullname ?? auth()->user()->name }}
                        </span>

                        <span class="user-role">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <button type="submit" class="logout-btn">
                            Logout
                        </button>
                    </form>

                </div>

            </div>
        </nav>
    @endauth


    @if (session('success'))
        <div class="wrap alert-container">
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        </div>
    @endif


    @if (session('error'))
        <div class="wrap alert-container">
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        </div>
    @endif


    <main>
        @yield('content')
    </main>


    @stack('scripts')

</body>

</html>