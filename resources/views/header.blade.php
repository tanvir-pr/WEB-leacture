{{-- AUTHENTICATION chapter menu logic (Auth::check + roles), extended for homework menus --}}
<div class="header-inner">
    <a href="{{ route('home') }}" class="brand">Pizza Palace</a>

    <nav class="nav">
        <a href="{{ route('home') }}">Mainpage</a>
        <a href="{{ route('introduction') }}">Introduction</a>
        <a href="{{ route('database') }}">Database</a>
        <a href="{{ route('contact') }}">Contact</a>
        <a href="{{ route('graph') }}">Graph</a>

        @if (Auth::check())
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('user') }}">User</a>
            <a href="{{ route('messages') }}">Messages</a>

            @if (Auth::user()->role === 'admin')
                <a href="{{ route('admin') }}">Admin</a>
                <a href="{{ route('crud.index') }}">CRUD</a>
            @endif

            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button type="submit" class="nav-btn">Logout</button>
            </form>
        @else
            <a href="{{ url('/login') }}">Login</a>
            <a href="{{ url('/register') }}" class="btn-primary">Register</a>
        @endif
    </nav>
</div>
