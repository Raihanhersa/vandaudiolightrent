<!-- Start Header/Navigation -->
<nav class="custom-navbar navbar navbar-expand-md navbar-dark bg-dark" aria-label="VandRent navigation bar">
    <div class="container">

        <a class="navbar-brand d-flex align-items-center" href="{{ route('beranda') }}">
            <img src="{{ asset('assets-user/images/vand.png') }}" alt="Vand Audio Light Rent" style="height:40px">
            <strong class="ms-2" style="font-size:26px">VandRent</strong>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarsVandRent" aria-controls="navbarsVandRent"
                aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarsVandRent">
            <ul class="custom-navbar-nav navbar-nav ms-auto mb-2 mb-md-0">

                <li class="nav-item {{ request()->routeIs('beranda') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('beranda') }}">Home</a>
                </li>
                <li class="nav-item {{ request()->routeIs('acara') ? 'active' : '' }}">
                    <a class="nav-link" href="{{ route('acara') }}">Acara</a>
                </li>

                @guest
                    <li class="nav-item {{ request()->routeIs('login') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item {{ request()->routeIs('register') ? 'active' : '' }}">
                        <a class="nav-link" href="{{ route('register') }}">Register</a>
                    </li>
                @endguest

                @auth
    <li class="nav-item {{ request()->routeIs('pemesanan.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('pemesanan.index') }}">Pesanan Saya</a>
    </li>
    @if (Auth::user()->role === 'admin')
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">Panel Admin</a>
        </li>
    @endif
    <li class="nav-item">
        <a class="nav-link" href="{{ route('profil.edit') }}" style="opacity:1">
            <img src="{{ Auth::user()->foto_url }}" alt="Foto profil" class="rounded-circle me-1"
                 style="width:28px;height:28px;object-fit:cover">
            {{ Auth::user()->name }}
            <span class="badge bg-warning text-dark">{{ ucfirst(Auth::user()->role) }}</span>
        </a>
    </li>
    <li class="nav-item ms-md-2">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-secondary btn-sm">Logout</button>
        </form>
    </li>
@endauth

            </ul>
        </div>

    </div>
</nav>
<!-- End Header/Navigation -->
