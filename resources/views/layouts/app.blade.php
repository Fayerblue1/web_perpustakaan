<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Web Perpustakaan')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
    <nav>
        <div class="nav-inner">
            <a href="{{ route('books.index') }}" class="nav-logo">
                <span>📚</span>
                <span>website perpustakaan</span>
            </a>
            <div class="nav-links">
                <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.index') ? 'active' : '' }}">Beranda</a>
                @auth
                    <a href="" class="{{ request()->routeIs('my-books.*') ? 'active' : '' }}">Buku Saya</a>
                    <div class="nav-user">
                        <span>{{ Auth::user()->name }}</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm btn-logout">Logout</button>
                    </form>
                    @else
                    <a href="{{ route('login') }}" class="{{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
                    <a href="{{ route('register') }}" class="{{ request()->routeIs('register') ? 'active' : '' }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main>
        @if (session('success'))
            <div class="alert alert-success"> 
               ✅ {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                ❌ {{ session('error') }}
            </div>
        @endif

        @yield('content')


            <footer>
                <strong>Website Library</strong> &mdash; Perpustakaan Digital &copy; {{ date('Y') }}
            </footer>
    </main>

</body>
</html>