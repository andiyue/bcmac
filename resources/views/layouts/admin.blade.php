<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') - BCMAC Church</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/logo-removebg-preview.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-removebg-preview.png') }}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body>
    <!-- Fast Loading Screen - Black, Yellow, White -->
    <div class="page-loader" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: #000000; display: flex; justify-content: center; align-items: center; z-index: 99999; transition: opacity 0.2s ease;">
    <div style="text-align: center; color: white;">
        <div class="loader-logo">
                <img src="{{ asset('images/logo-removebg-preview.png') }}" 
                    alt="BCMAC Logo"
                    style="width: 60px; height: auto; filter: brightness(0);">
        </div>
        <h2 style="font-size: 1.2rem; font-weight: 600; margin-bottom: 1rem;">Loading Dashboard...</h2>
        <div style="width: 50px; height: 50px; border: 4px solid rgba(244,208,63,0.3); border-top: 4px solid #F4D03F; border-radius: 50%; animation: spin 1s linear infinite; margin: 0 auto;"></div>
    </div>
</div>
    <div class="admin-layout" style="opacity: 0;">
        <!-- Sidebar -->
        <aside class="admin-sidebar">
            <div style="padding: 2rem; text-align: center; border-bottom: 1px solid rgba(244,208,63,0.2);">
                <!-- Logo -->
                <img src="{{ asset('images/logo-removebg-preview.png') }}" alt="BCMAC Logo" style="height: 60px; margin-bottom: 1rem; filter: brightness(0) invert(1);">
                <!-- Admin Text -->
                <h2 style="color: #F4D03F; font-size: 1.5rem; font-weight: 700;">BCMAC Admin</h2>
            </div>
            <ul>
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.sermons.index') }}" class="{{ request()->routeIs('admin.sermons.*') ? 'active' : '' }}">
                        <i class="fas fa-microphone-alt"></i> Sermons
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.events.index') }}" class="{{ request()->routeIs('admin.events.*') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt"></i> Events
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.ministries.index') }}" class="{{ request()->routeIs('admin.ministries.*') ? 'active' : '' }}">
                        <i class="fas fa-users"></i> Ministries
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.devotionals.index') }}" class="{{ request()->routeIs('admin.devotionals.*') ? 'active' : '' }}">
                        <i class="fas fa-book-open"></i> Devotionals
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.leaders.index') }}" class="{{ request()->routeIs('admin.leaders.*') ? 'active' : '' }}">
                        <i class="fas fa-user-tie"></i> Leaders
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.giving.index') }}" class="{{ request()->routeIs('admin.giving.*') ? 'active' : '' }}">
                        <i class="fas fa-heart"></i> Giving
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.settings') }}" class="{{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
                        <i class="fas fa-cog"></i> Settings
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.messages') }}" class="{{ request()->routeIs('admin.messages*') ? 'active' : '' }}">
                        <i class="fas fa-envelope"></i> Messages
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.prayer-requests') }}" class="{{ request()->routeIs('admin.prayer-requests') ? 'active' : '' }}">
                        <i class="fas fa-pray"></i> Prayer Requests
                    </a>
                </li>
                <li>
                    <a href="{{ route('home') }}">
                        <i class="fas fa-home"></i> View Site
                    </a>
                </li>
                <li>
                    <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" style="background: none; border: none; color: white; width: 100%; text-align: left; padding: 1rem 2rem; cursor: pointer;">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="admin-content">


            @yield('content')
        </main>
    </div>

    <script src="{{ asset('js/main.js') }}"></script>
    @stack('scripts')
</body>
</html>
