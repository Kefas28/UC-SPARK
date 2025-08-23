<nav class="navbar navbar-expand-lg navbar-light bg-light fixed-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('beranda') }}">
            <img src="{{ asset('assets/img/logo.png') }}" alt="Logo UC-SPARK" class="logo-img"><span
                class="text-warning"></span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('beranda') ? 'active' : '' }}"
                        href="{{ route('beranda') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('profil') ? 'active' : '' }}"
                        href="{{ route('profil') }}">Profil</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle
                        {{ request()->routeIs('sarana') || request()->routeIs('prasarana') || request()->routeIs('kepuasan') || request()->routeIs('denah') ? 'active' : '' }}"
                        href="#" id="navbarDropdownSapras" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">SAPRAS</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item {{ request()->routeIs('sarana') ? 'active' : '' }}"
                                href="{{ route('sarana') }}">Sarana</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('prasarana') ? 'active' : '' }}"
                                href="{{ route('prasarana') }}">Prasarana</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('kepuasan') ? 'active' : '' }}"
                                href="{{ route('kepuasan') }}">Kepuasan Pengguna</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('denah') ? 'active' : '' }}"
                                href="{{ route('denah') }}">Denah</a></li>
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('pemakaian_sarana') || request()->routeIs('pemakaian_prasarana') ? 'active' : '' }}"
                        href="#" id="navbarDropdownPemakaian" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Pemakaian</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item {{ request()->routeIs('pemakaian_sarana') ? 'active' : '' }}"
                                href="{{ route('pemakaian_sarana') }}">Pemakaian Sarana</a></li>
                        <li><a class="dropdown-item {{ request()->routeIs('pemakaian_prasarana') ? 'active' : '' }}"
                                href="{{ route('pemakaian_prasarana') }}">Pemakaian Prasarana</a></li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link login-btn" href="{{ url('login') }}">Login</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
