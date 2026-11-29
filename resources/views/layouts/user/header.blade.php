@guest
    <li class="nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('login') }}">Login</a>
    </li>
    <li class="nav-item {{ request()->routeIs('register') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('register') }}">Register</a>
    </li>
@endguest

@auth
    @if (Auth::user()->role === 'admin')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">Panel Admin</a>
        </li>
    @endif
    <li class="nav-item">
        <span class="nav-link text-white">Halo, {{ Auth::user()->name }}</span>
    </li>
    <li class="nav-item ms-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
        </form>
    </li>
@endauth
