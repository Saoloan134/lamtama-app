<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Lamtama')</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional Styles -->
    @stack('styles')
    <style>
        :root {
            --primary-dark: #284240;
            --primary-light: #3a5c5a;
            --light-bg: #f7f7f7;
            --text-dark: #333333;
            --text-light: #555555;
            --white: #ffffff;
            --border-color: #e0e0e0;
            --input-bg: #f0f0f0;
        }
        /* Reset list markers in sidebar */
        .sidebar-nav ul { list-style: none; padding: 0; margin: 0; }
        .sidebar-nav li { margin: 0; }
        .sidebar-nav a { color: var(--white); text-decoration: none; display: block; padding: 12px 20px; }

        body { font-family: 'Inter', sans-serif; margin: 0; background: var(--light-bg); color: var(--text-dark); }

        /* Sidebar */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            bottom: 0;
            width: 250px;
            background: var(--primary-dark);
            color: var(--white);
            padding: 20px 0;
            box-sizing: border-box;
            border-right: 1px solid rgba(0,0,0,0.06);
        }
        .sidebar-header { padding: 0 20px 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.06); }
        .sidebar-header h2 { margin: 0; font-size: 1.2rem; color: var(--white); padding-left: 6px; font-weight:700; }
        .sidebar-nav a { display:flex; align-items:center; gap:12px; }
        /* remove any unexpected markers or pseudo-elements */
        .sidebar-nav a::before, .sidebar-nav a::marker { display:none !important; }
        /* active/highlight */
        .sidebar-nav a.active, .sidebar-nav a:hover { background: rgba(255,255,255,0.05); }

        /* Main content to the right of sidebar */
        .main-content {
            margin-left: 250px;
            padding: 28px;
            min-height: 100vh;
            box-sizing: border-box;
            color: var(--text-dark);
        }

        /* page wrapper - constrain content width for better reading */
        .page {
            max-width: 1100px;
            margin: 0 auto;
        }

        h1, h2 { color: var(--text-dark); }
        h1 { font-size: 1.75rem; margin: 0 0 16px 0; }
        h2 { font-size: 1.25rem; margin: 20px 0; }

        .logout-button { background: transparent; border: none; color: var(--white); padding: 12px 20px; text-align: left; cursor: pointer; }

        /* Small screens */
        @media (max-width: 768px) {
            .sidebar { position: relative; width: 100%; height: auto; }
            .main-content { margin-left: 0; padding: 16px; }
        }
    </style>
</head>
    <body>
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Lamtama Admin</h2>
            </div>
            <nav class="sidebar-nav">
                <ul>
                    <li><a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Orders</a></li>
                    <li><a href="{{ route('admin.customers.index') }}" class="{{ request()->routeIs('admin.customers.*') ? 'active' : '' }}">Customers</a></li>
                    <li><a href="{{ route('admin.packages.index') }}" class="{{ request()->routeIs('admin.packages.*') ? 'active' : '' }}">Packages</a></li>
                    <li><a href="{{ route('admin.coffins.index') }}" class="{{ request()->routeIs('admin.coffins.*') ? 'active' : '' }}">Coffins</a></li>
                    <li><a href="{{ route('admin.funerals.index') }}" class="{{ request()->routeIs('admin.funerals.*') ? 'active' : '' }}">Funeral Services</a></li>
                    <li><a href="{{ route('admin.ambulances.index') }}" class="{{ request()->routeIs('admin.ambulances.*') ? 'active' : '' }}">Ambulances</a></li>
                    <li><a href="{{ route('admin.teams.index') }}" class="{{ request()->routeIs('admin.teams.*') ? 'active' : '' }}">Teams</a></li>
                    <li><a href="{{ route('admin.contacts.index') }}" class="{{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}">Contact</a></li>
                    <li><a href="{{ route('admin.consultations.index') }}" class="{{ request()->routeIs('admin.consultations.*') ? 'active' : '' }}">Requests</a></li>
                    <li><a href="{{ route('admin.testimonials.index') }}" class="{{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}">Testimonials</a></li>
                    <li><a href="{{ route('admin.faqs.index') }}" class="{{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}">FAQs</a></li>
                </ul>
            </nav>
            <form class="logout-form" method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-button">Logout</button>
            </form>
        </div>
        <main class="main-content">
            @yield('content')
        </main>
        @stack('scripts')
    </body>
</html>