@php
    $currentRoute = request()->routeIs('dashboard') ? 'dashboard' :
                   (request()->routeIs('estimations.*') ? 'estimations' :
                   (request()->routeIs('login') ? 'login' :
                   (request()->routeIs('register') ? 'register' : '')));
@endphp

<nav class="glass-navbar sticky top-0 z-50 py-4 px-6 mb-8">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
        <a href="{{ route('dashboard') }}" class="text-xl font-bold text-batik-blue flex items-center">
            <span>AnalytikBatik</span>
        </a>

        <nav class="hidden md:flex space-x-8">
            <a href="{{ route('dashboard') }}" class="text-batik-blue hover:text-batik-dark-brown font-medium transition duration-300 {{ $currentRoute === 'dashboard' ? 'text-batik-dark-brown font-bold' : '' }}">Dashboard</a>
            @auth
                <a href="{{ route('estimations.index') }}" class="text-batik-blue hover:text-batik-dark-brown font-medium transition duration-300 {{ $currentRoute === 'estimations' ? 'text-batik-dark-brown font-bold' : '' }}">Estimasi Saya</a>
                <a href="{{ route('estimations.create') }}" class="text-batik-blue hover:text-batik-dark-brown font-medium transition duration-300 {{ request()->routeIs('estimations.create') ? 'text-batik-dark-brown font-bold' : '' }}">Buat Estimasi</a>
                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="text-batik-blue hover:text-batik-dark-brown font-medium transition duration-300">Logout</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('login') }}" class="text-batik-blue hover:text-batik-dark-brown font-medium transition duration-300 {{ $currentRoute === 'login' ? 'text-batik-dark-brown font-bold' : '' }}">Login</a>
                <a href="{{ route('register') }}" class="text-batik-blue hover:text-batik-dark-brown font-medium transition duration-300 {{ $currentRoute === 'register' ? 'text-batik-dark-brown font-bold' : '' }}">Register</a>
            @endguest
        </nav>

        <!-- Mobile menu button -->
        <button class="md:hidden text-batik-blue focus:outline-none">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>
</nav>