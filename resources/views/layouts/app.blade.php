<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SentinelLog') · SentinelLog</title>
    <link rel="stylesheet" href="{{ asset('css/sentinellog.css') }}">
</head>
<body>
@auth
    <header class="topbar">
        <div class="brand">
            <span class="logo">&#9670;</span> SentinelLog
            <span class="tagline">Security Incident Register</span>
        </div>
        <nav>
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ route('incidents.index') }}" class="{{ request()->routeIs('incidents.index', 'incidents.show', 'incidents.edit') ? 'active' : '' }}">Incidents</a>
            <a href="{{ route('incidents.create') }}" class="{{ request()->routeIs('incidents.create') ? 'active' : '' }}">+ Record Incident</a>
        </nav>
        <div class="user">
            <span>{{ auth()->user()->name }}</span>
            <span class="role">{{ auth()->user()->isLead() ? 'IT Team Lead' : 'IT Staff' }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn btn-link">Log out</button>
            </form>
        </div>
    </header>
@endauth

<main class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('warning'))
        <div class="alert alert-danger"><strong>&#9888;</strong> {{ session('warning') }}</div>
    @endif

    @yield('content')
</main>

<footer class="footer">SentinelLog &middot; BICS 2306 Software Engineering Project</footer>
</body>
</html>
