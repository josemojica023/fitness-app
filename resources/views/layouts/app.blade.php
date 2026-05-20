<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'FitFlow') — Move Every Hour</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --lime: #c8f135;
            --lime-dark: #a8cc1a;
            --dark: #0e0e0e;
            --dark2: #1a1a1a;
            --dark3: #252525;
            --dark4: #333333;
            --muted: #888888;
            --text: #f0f0f0;
            --text2: #c8c8c8;
            --red: #ff4444;
            --green: #22c55e;
            --orange: #f59e0b;
            --blue: #3b82f6;
            --purple: #8b5cf6;
            --teal: #14b8a6;
            --radius: 14px;
            --radius-sm: 8px;
            --shadow: 0 4px 24px rgba(0,0,0,0.4);
            --transition: 0.2s cubic-bezier(0.4,0,0.2,1);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--dark);
            color: var(--text);
            min-height: 100vh;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, .syne { font-family: 'Syne', sans-serif; }

        /* NAVBAR */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 100;
            background: rgba(14,14,14,0.92);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(200,241,53,0.1);
            padding: 0 1.5rem;
        }
        .navbar-inner {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            height: 64px;
            gap: 1rem;
        }
        .logo {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-shrink: 0;
        }
        .logo-dot { color: var(--lime); }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            margin-left: auto;
        }
        .nav-links a, .nav-links button {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text2);
            text-decoration: none;
            padding: 0.4rem 0.85rem;
            border-radius: var(--radius-sm);
            border: none;
            background: none;
            cursor: pointer;
            transition: color var(--transition), background var(--transition);
        }
        .nav-links a:hover, .nav-links button:hover {
            color: var(--text);
            background: var(--dark3);
        }
        .nav-links a.active {
            color: var(--lime);
            background: rgba(200,241,53,0.1);
        }
        .btn-lime {
            background: var(--lime) !important;
            color: var(--dark) !important;
            font-weight: 700 !important;
            border-radius: var(--radius-sm) !important;
        }
        .btn-lime:hover { background: var(--lime-dark) !important; }

        /* HAMBURGER */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 4px;
            background: none;
            border: none;
            margin-left: auto;
        }
        .hamburger span {
            display: block;
            width: 24px;
            height: 2px;
            background: var(--text);
            border-radius: 2px;
            transition: all 0.3s;
        }
        .mobile-menu {
            display: none;
            flex-direction: column;
            background: var(--dark2);
            border-top: 1px solid var(--dark4);
            padding: 1rem 1.5rem;
            gap: 0.5rem;
        }
        .mobile-menu a, .mobile-menu button {
            font-size: 1rem;
            color: var(--text2);
            text-decoration: none;
            padding: 0.6rem 0;
            border: none;
            background: none;
            text-align: left;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
        }
        .mobile-menu.open { display: flex; }

        @media (max-width: 768px) {
            .nav-links { display: none; }
            .hamburger { display: flex; }
        }

        /* CONTAINER */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        .container-sm {
            max-width: 760px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* PAGE */
        .page { padding: 2rem 0 4rem; }

        /* FLASH MESSAGES */
        .flash {
            padding: 1rem 1.5rem;
            border-radius: var(--radius-sm);
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }
        .flash-success { background: rgba(34,197,94,0.12); border: 1px solid rgba(34,197,94,0.3); color: #86efac; }
        .flash-error   { background: rgba(255,68,68,0.12);  border: 1px solid rgba(255,68,68,0.3);  color: #fca5a5; }

        /* CARD */
        .card {
            background: var(--dark2);
            border: 1px solid var(--dark4);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-body { padding: 1.5rem; }
        .card-header { padding: 1rem 1.5rem; border-bottom: 1px solid var(--dark4); }

        /* BUTTONS */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            border-radius: var(--radius-sm);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all var(--transition);
            border: none;
            text-decoration: none;
        }
        .btn-primary { background: var(--lime); color: var(--dark); }
        .btn-primary:hover { background: var(--lime-dark); transform: translateY(-1px); }
        .btn-secondary { background: var(--dark3); color: var(--text); border: 1px solid var(--dark4); }
        .btn-secondary:hover { background: var(--dark4); }
        .btn-danger { background: rgba(255,68,68,0.15); color: var(--red); border: 1px solid rgba(255,68,68,0.3); }
        .btn-danger:hover { background: rgba(255,68,68,0.25); }
        .btn-sm { padding: 0.4rem 0.85rem; font-size: 0.82rem; }
        .btn-lg { padding: 0.85rem 1.75rem; font-size: 1.05rem; }

        /* BADGES */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.2rem 0.65rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .badge-stretch   { background: rgba(16,185,129,0.15); color: #6ee7b7; }
        .badge-strength  { background: rgba(239,68,68,0.15);  color: #fca5a5; }
        .badge-cardio    { background: rgba(245,158,11,0.15);  color: #fcd34d; }
        .badge-yoga      { background: rgba(139,92,246,0.15);  color: #c4b5fd; }
        .badge-breathing { background: rgba(6,182,212,0.15);   color: #67e8f9; }
        .badge-posture   { background: rgba(236,72,153,0.15);  color: #f9a8d4; }
        .badge-easy      { background: rgba(34,197,94,0.15);   color: #86efac; }
        .badge-moderate  { background: rgba(245,158,11,0.15);  color: #fcd34d; }
        .badge-hard      { background: rgba(239,68,68,0.15);   color: #fca5a5; }

        /* FORMS */
        .form-group { margin-bottom: 1.25rem; }
        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text2);
            margin-bottom: 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .form-control {
            width: 100%;
            padding: 0.65rem 1rem;
            background: var(--dark3);
            border: 1px solid var(--dark4);
            border-radius: var(--radius-sm);
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 0.95rem;
            transition: border-color var(--transition);
        }
        .form-control:focus {
            outline: none;
            border-color: var(--lime);
            background: var(--dark2);
        }
        .form-control::placeholder { color: var(--muted); }
        select.form-control option { background: var(--dark3); }
        .form-error { color: #fca5a5; font-size: 0.8rem; margin-top: 0.25rem; }

        /* GRID */
        .grid-2 { display: grid; grid-template-columns: repeat(2, 1fr); gap: 1.25rem; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.25rem; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; }
        @media (max-width: 900px) {
            .grid-4 { grid-template-columns: repeat(2, 1fr); }
            .grid-3 { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 600px) {
            .grid-4, .grid-3, .grid-2 { grid-template-columns: 1fr; }
        }

        /* STAT CARD */
        .stat-card {
            background: var(--dark2);
            border: 1px solid var(--dark4);
            border-radius: var(--radius);
            padding: 1.25rem;
        }
        .stat-label { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--muted); font-weight: 600; margin-bottom: 0.3rem; }
        .stat-value { font-family: 'Syne', sans-serif; font-size: 2rem; font-weight: 800; color: var(--lime); }
        .stat-sub { font-size: 0.8rem; color: var(--muted); margin-top: 0.15rem; }

        /* TABLE */
        .table { width: 100%; border-collapse: collapse; }
        .table th { text-align: left; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.06em; color: var(--muted); padding: 0.75rem 1rem; border-bottom: 1px solid var(--dark4); font-weight: 600; }
        .table td { padding: 0.85rem 1rem; border-bottom: 1px solid rgba(255,255,255,0.04); font-size: 0.9rem; vertical-align: middle; }
        .table tr:last-child td { border-bottom: none; }
        .table tr:hover td { background: rgba(255,255,255,0.02); }

        /* SCROLLBAR */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: var(--dark2); }
        ::-webkit-scrollbar-thumb { background: var(--dark4); border-radius: 3px; }

        /* UTILITY */
        .text-muted { color: var(--muted); }
        .text-lime  { color: var(--lime); }
        .text-sm    { font-size: 0.85rem; }
        .flex       { display: flex; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .gap-1 { gap: 0.5rem; }
        .gap-2 { gap: 1rem; }
        .mt-1 { margin-top: 0.5rem; }
        .mt-2 { margin-top: 1rem; }
        .mt-3 { margin-top: 1.5rem; }
        .mt-4 { margin-top: 2rem; }
        .mb-1 { margin-bottom: 0.5rem; }
        .mb-2 { margin-bottom: 1rem; }
        .mb-3 { margin-bottom: 1.5rem; }
        .mb-4 { margin-bottom: 2rem; }
        .fw-bold { font-weight: 700; }
        .w-full { width: 100%; }

        /* NOTIFICATION BANNER */
        .notif-banner {
            position: fixed;
            top: 80px;
            right: 1.5rem;
            z-index: 999;
            background: var(--dark2);
            border: 1px solid var(--lime);
            border-radius: var(--radius);
            padding: 1rem 1.25rem;
            max-width: 340px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.5);
            transform: translateX(200%);
            transition: transform 0.4s cubic-bezier(0.4,0,0.2,1);
        }
        .notif-banner.show { transform: translateX(0); }
        .notif-banner-title { font-family: 'Syne', sans-serif; font-weight: 700; font-size: 1rem; color: var(--lime); margin-bottom: 0.35rem; }
        .notif-banner-text  { font-size: 0.85rem; color: var(--text2); margin-bottom: 0.75rem; }
        .notif-banner-actions { display: flex; gap: 0.5rem; flex-wrap: wrap; }

        @media (max-width: 480px) {
            .notif-banner { left: 1rem; right: 1rem; max-width: none; }
        }

        @yield('styles')
    </style>
    @yield('head')
</head>
<body>
    <nav class="navbar">
        <div class="navbar-inner">
            <a href="{{ route('home') }}" class="logo">
                <span class="logo-dot">●</span>FitFlow
            </a>
            <div class="nav-links">
                @auth
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
                    <a href="{{ route('trainings.index') }}" class="{{ request()->routeIs('trainings.*') ? 'active' : '' }}">Trainings</a>
                    <a href="{{ route('workout.history') }}" class="{{ request()->routeIs('workout.history') ? 'active' : '' }}">My History</a>
                    <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.*') ? 'active' : '' }}">Profile</a>
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" style="color: var(--lime);">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn-lime btn btn-sm">Sign Out</button>
                    </form>
                @else
                    <a href="{{ route('trainings.index') }}">Browse Trainings</a>
                    <a href="{{ route('login') }}">Sign In</a>
                    <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Get Started</a>
                @endauth
            </div>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
        <div class="mobile-menu" id="mobileMenu">
            @auth
                <a href="{{ route('dashboard') }}">Dashboard</a>
                <a href="{{ route('trainings.index') }}">Trainings</a>
                <a href="{{ route('workout.history') }}">My History</a>
                <a href="{{ route('profile.show') }}">Profile</a>
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" style="color: var(--lime);">Admin Panel</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" style="color: var(--red);">Sign Out</button>
                </form>
            @else
                <a href="{{ route('trainings.index') }}">Browse Trainings</a>
                <a href="{{ route('login') }}">Sign In</a>
                <a href="{{ route('register') }}" style="color: var(--lime); font-weight: 700;">Get Started →</a>
            @endauth
        </div>
    </nav>

    @if(session('success'))
        <div class="container mt-2">
            <div class="flash flash-success">✅ {{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="container mt-2">
            <div class="flash flash-error">❌ {{ session('error') }}</div>
        </div>
    @endif

    @yield('content')

    <!-- Hourly Notification Banner -->
    @auth
    @if(auth()->user()->hourly_notifications)
    <div class="notif-banner" id="notifBanner">
        <div class="notif-banner-title">⏰ Time to Move!</div>
        <div class="notif-banner-text">You've been sitting for an hour. Choose a quick exercise to refresh your body and mind.</div>
        <div class="notif-banner-actions">
            <a href="{{ route('trainings.index') }}" class="btn btn-primary btn-sm">Start Exercise</a>
            <button onclick="dismissNotif()" class="btn btn-secondary btn-sm">Remind Later</button>
        </div>
    </div>
    @endif
    @endauth

    <script>
        // Mobile menu toggle
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        if (hamburger) {
            hamburger.addEventListener('click', () => {
                mobileMenu.classList.toggle('open');
            });
        }

        // Hourly notification system
        @auth
        @if(auth()->user()->hourly_notifications)
        (function() {
            const NOTIF_KEY = 'fitflow_last_notif';
            const DISMISSED_KEY = 'fitflow_notif_dismissed_hour';
            const banner = document.getElementById('notifBanner');
            if (!banner) return;

            function checkAndShowNotif() {
                const now = new Date();
                const currentHour = now.getHours();
                const dismissedHour = parseInt(localStorage.getItem(DISMISSED_KEY) || '-1');
                if (dismissedHour === currentHour) return;

                const lastNotif = localStorage.getItem(NOTIF_KEY);
                if (!lastNotif) {
                    setTimeout(() => showNotif(), 5000);
                    return;
                }
                const diff = (now - new Date(lastNotif)) / 1000 / 60;
                if (diff >= 60) showNotif();
            }

            function showNotif() {
                banner.classList.add('show');
                localStorage.setItem(NOTIF_KEY, new Date().toISOString());
            }

            window.dismissNotif = function() {
                banner.classList.remove('show');
                const hour = new Date().getHours();
                localStorage.setItem('fitflow_notif_dismissed_hour', hour);
            };

            checkAndShowNotif();
            setInterval(checkAndShowNotif, 60000);
        })();
        @endif
        @endauth

        @yield('scripts')
    </script>
</body>
</html>
