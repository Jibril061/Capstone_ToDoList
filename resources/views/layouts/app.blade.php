<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'To-Do List') — Capstone To-Do List</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('tasks.index') }}" class="navbar-brand">
                <span class="brand-icon" aria-hidden="true">
                    <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M9 11l3 3L22 4"></path>
                        <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path>
                    </svg>
                </span>
                <span>To-Do List</span>
            </a>

            <button
                type="button"
                class="navbar-toggle"
                id="navbarToggle"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                aria-controls="navbarMenu"
            >
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                    <line x1="3" y1="6" x2="21" y2="6"></line>
                    <line x1="3" y1="12" x2="21" y2="12"></line>
                    <line x1="3" y1="18" x2="21" y2="18"></line>
                </svg>
            </button>

            <nav class="navbar-menu" id="navbarMenu" aria-label="Navigasi utama">
                <div class="navbar-links">
                    <a href="{{ route('tasks.index') }}" class="nav-link {{ request()->routeIs('tasks.index', 'tasks.show', 'tasks.edit') ? 'active' : '' }}">
                        Daftar Tugas
                    </a>
                    <a href="{{ route('tasks.create') }}" class="nav-link {{ request()->routeIs('tasks.create') ? 'active' : '' }}">
                        Tambah Tugas
                    </a>
                    @if (auth()->check() && auth()->user()->role === 'admin')
                        <a href="{{ route('admin') }}" class="nav-link {{ request()->routeIs('admin') ? 'active' : '' }}">
                            Admin
                        </a>
                    @endif
                </div>

                @auth
                    <span class="navbar-divider" aria-hidden="true"></span>

                    <div class="navbar-user">
                        <span class="user-chip">
                            <span>{{ auth()->user()->name }}</span>
                            <span class="role-pill">{{ auth()->user()->role }}</span>
                        </span>

                        <form action="{{ route('logout') }}" method="POST" class="inline-form">
                            @csrf
                            <button type="submit" class="btn-logout">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                Logout
                            </button>
                        </form>
                    </div>
                @endauth
            </nav>
        </div>
    </header>

    <main class="main-content">
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <svg class="alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                    <polyline points="22 4 12 14.01 9 11.01"></polyline>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="app-footer">
        <p>Capstone To-Do List &middot; Praktikum Pemrograman Web</p>
    </footer>

    <script>
        (function () {
            var toggle = document.getElementById('navbarToggle');
            var menu = document.getElementById('navbarMenu');
            if (toggle && menu) {
                toggle.addEventListener('click', function () {
                    var isOpen = menu.classList.toggle('is-open');
                    toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }
        })();
    </script>
</body>
</html>
