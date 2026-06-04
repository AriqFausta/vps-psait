<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title', 'Admin') — MyCompany</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
    @yield('extra_css')
</head>
<body>
    <div class="overlay" id="overlay"></div>

    <!-- APP CONFIG - Inject environment variables -->
    <script>
      window.APP_CONFIG = {
        API_URL: '{{ env('VITE_API_URL', 'http://localhost:8001/api') }}',
        STORAGE_URL: '{{ env('VITE_STORAGE_URL', 'http://localhost:8001/storage') }}'
      };
      console.log('APP_CONFIG:', window.APP_CONFIG);
    </script>

    <!-- SIDEBAR -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <a href="{{ route('admin.dashboard') }}" class="logo-text">
                <img src="{{ asset('assets/navbar-logo.png') }}" alt="MyCompany Logo" class="navbar-logo" />
            </a>
            <div class="logo-sub">Admin Panel</div>
        </div>
        <nav class="sidebar-nav">
            <div class="nav-section-label">Overview</div>
            <a class="nav-item @if(request()->routeIs('admin.dashboard')) active @endif" href="{{ route('admin.dashboard') }}">
                <span class="nav-icon">◈</span> Dashboard
            </a>
            
            <div class="nav-section-label">Content</div>
            <a class="nav-item @if(request()->routeIs('admin.hero')) active @endif" href="{{ route('admin.hero') }}">
                <span class="nav-icon">◻</span> Hero
            </a>
            <a class="nav-item @if(request()->routeIs('admin.about')) active @endif" href="{{ route('admin.about') }}">
                <span class="nav-icon">◌</span> About
            </a>
            <a class="nav-item @if(request()->routeIs('admin.services')) active @endif" href="{{ route('admin.services') }}">
                <span class="nav-icon">◧</span> Services
            </a>
            <a class="nav-item @if(request()->routeIs('admin.technologies')) active @endif" href="{{ route('admin.technologies') }}">
                <span class="nav-icon">⚡</span> Technologies
            </a>
            <a class="nav-item @if(request()->routeIs('admin.portfolio')) active @endif" href="{{ route('admin.portfolio') }}">
                <span class="nav-icon">◱</span> Portfolio
            </a>
            <a class="nav-item @if(request()->routeIs('admin.contact')) active @endif" href="{{ route('admin.contact') }}">
                <span class="nav-icon">◎</span> Contact Info
            </a>
            
            <div class="nav-section-label">Inbox</div>
            <a class="nav-item @if(request()->routeIs('admin.messages')) active @endif" href="{{ route('admin.messages') }}">
                <span class="nav-icon">✦</span> Messages<span class="nav-badge">3</span>
            </a>
            
            <div class="nav-section-label">System</div>
            <a class="nav-item @if(request()->routeIs('admin.settings')) active @endif" href="{{ route('admin.settings') }}">
                <span class="nav-icon">◉</span> Settings
            </a>
        </nav>
        
        <div class="sidebar-footer">
            <div class="admin-profile">
                <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <div class="admin-info">
                    <div class="admin-name">{{ auth()->user()->name }}</div>
                    <div class="admin-role">Admin</div>
                </div>
            </div>
            <a href="{{ route('admin.edit-password') }}" class="profile-btn">
                🔒 Change Password
            </a>
            <form method="POST" action="{{ route('admin.logout') }}" style="margin-top: 0.5rem;">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN -->
    <main class="main">
        <div class="topbar">
            <div class="topbar-left">
                <button class="hamburger-btn" id="hamburgerBtn"><span></span><span></span><span></span></button>
                <div>
                    <div class="page-title">@yield('page_title', 'Dashboard')</div>
                    <div class="breadcrumb">Admin <span>/ @yield('breadcrumb', 'Dashboard')</span></div>
                </div>
            </div>
            <div class="topbar-right">
                <button class="topbar-btn" title="Notifications">🔔<span class="notif-dot"></span></button>
                <a href="{{ route('home') }}" class="view-site-btn">↗ View Site</a>
            </div>
        </div>

        <div class="content page-enter">
            @yield('content')
        </div>
    </main>

    <div class="toast-container" id="toastContainer"></div>

    <script type="module">
        import { initAdminPage } from "{{ asset('js/admin.js') }}";
        initAdminPage();
    </script>

    @yield('extra_js')
</body>
</html>
