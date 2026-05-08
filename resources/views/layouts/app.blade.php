<!DOCTYPE html>
<html lang="es-419">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mi Calendario - @yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales-all.global.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { background: #f6f8fb; color: #0f172a; font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif; }
        .navbar { align-items: center; background: rgba(255, 255, 255, .96); border-bottom: 1px solid #e5e7eb; box-shadow: 0 10px 24px rgba(15, 23, 42, .05); display: flex; justify-content: space-between; padding: 1rem 2rem; }
        .navbar-brand { align-items: center; color: #991b1b; display: inline-flex; font-size: 1.42rem; font-weight: 850; gap: .7rem; letter-spacing: 0; line-height: 1.15; text-decoration: none; text-transform: uppercase; }
        .navbar-brand::before { background: linear-gradient(180deg, #dc2626, #7f1d1d); border-radius: 4px; box-shadow: 0 0 0 4px rgba(153, 27, 27, .1); content: ""; flex: 0 0 12px; height: 36px; width: 12px; }
        .navbar-brand:hover { color: #7f1d1d; }
        .nav-links { align-items: center; display: flex; gap: .65rem; }
        .nav-link { align-items: center; background: #ffffff; border: 1px solid #d9e0ea; border-radius: 12px; box-shadow: 0 1px 3px rgba(15, 23, 42, .06); color: #334155; cursor: pointer; display: inline-flex; font: inherit; font-weight: 700; min-height: 40px; padding: .55rem 1rem; text-decoration: none; transition: background .2s, border-color .2s, box-shadow .2s, color .2s, transform .2s; }
        .nav-link:hover { background: #f8fafc; border-color: #cbd5e1; box-shadow: 0 6px 16px rgba(15, 23, 42, .09); color: #0f172a; transform: translateY(-1px); }
        .btn-logout { background: #fff7f7; border-color: #f2c5c5; color: #991b1b; }
        .btn-logout:hover { background: #fee2e2; border-color: #efb2b2; box-shadow: 0 6px 16px rgba(153, 27, 27, .12); color: #7f1d1d; }
        .container { margin: 2rem auto; max-width: 1400px; padding: 0 2rem; }
        .alert { border-radius: 6px; margin-bottom: 1rem; padding: 1rem; }
        .alert-success { background: #dcfce7; color: #166534; }
        .alert-error { background: #fee2e2; color: #991b1b; }
        @media (max-width: 768px) {
            .navbar { align-items: flex-start; flex-direction: column; gap: 1rem; padding: 1rem; }
            .nav-links { flex-wrap: wrap; gap: .35rem; }
            .container { margin: 1rem auto; padding: 0 1rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar">
        <a href="{{ route('calendar.index') }}" class="navbar-brand">Calendario Personal Institucional GADT</a>
        <div class="nav-links">
            <a href="{{ route('calendar.index') }}" class="nav-link">Calendario</a>
            <a href="{{ route('share.index') }}" class="nav-link">Compartir</a>
            @if(auth()->user()?->isAdministrador())
                <a href="{{ route('users.index') }}" class="nav-link">Usuarios</a>
                <a href="{{ route('telegram.index') }}" class="nav-link">Telegram</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="nav-link btn-logout">Cerrar sesión</button>
            </form>
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">{{ session('error') }}</div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
