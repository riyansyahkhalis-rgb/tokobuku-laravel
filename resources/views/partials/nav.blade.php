<nav>
    <a href="{{ route('home') }}" class="logo-nav">KitaBuku</a>
    
    <div class="nav-links d-flex align-items-center">
        @guest
            <a href="{{ route('login') }}">Login</a>
            <a href="{{ route('register') }}" class="btn-nav-titip ms-3">Daftar</a>
        @endguest
        @auth
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}" class="d-inline ms-3">
                @csrf
                <button type="submit" class="btn-nav-titip" style="border-color: #ff4444; color: #ff4444;">Logout</button>
            </form>
        @endauth
    </div>
</nav>