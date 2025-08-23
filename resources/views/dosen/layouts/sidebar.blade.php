<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <a href="#" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary"></i>UC-SPARK</h3>
        </a>
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle" src="{{ asset('assets_admin/img/user.jpg') }}" alt=""
                    style="width: 40px; height: 40px;">
                <div
                    class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                </div>
            </div>
            <div class="ms-3">
                <!-- Display user name if needed -->
                <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                <span>{{ Auth::user()->role }}</span>
            </div>
        </div>
        <div class="navbar-nav w-100">
            <a href="{{ route('dosen.penilaian') }}"
                class="nav-item nav-link {{ Request::is('dosen/penilaian') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i>Quisioner
            </a>
            <a href="{{ route('dosen.jadwal_perkuliahan') }}"
                class="nav-item nav-link {{ Request::is('dosen/jadwal_perkuliahan') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i>Jadwal
            </a>
            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ Request::is('dosen/peminjaman/*') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-book me-2"></i>Peminjaman
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="{{ url('dosen/peminjaman/prasarana') }}"
                        class="dropdown-item {{ Request::is('dosen/peminjaman/prasarana') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Peminjaman Prasarana
                    </a>
                    <a href="{{ url('dosen/peminjaman/sarana') }}"
                        class="dropdown-item {{ Request::is('dosen/peminjaman/sarana') ? 'active' : '' }}">
                        <i class="fas fa-tools me-2"></i>Peminjaman Sarana
                    </a>
                </div>
            </div>

            {{-- Menu Saran --}}
            <a href="{{ route('saran-dosen.index') }}"
                class="nav-item nav-link {{ Request::is('dosen/saran') ? 'active' : '' }}">
                <i class="fas fa-comment-dots me-2"></i>Saran
            </a>

            {{-- Menu Pengaduan --}}
            <a href="{{ route('pengaduan-dosen.index') }}"
                class="nav-item nav-link {{ Request::is('dosen/pengaduan') ? 'active' : '' }}">
                <i class="fas fa-exclamation-triangle me-2"></i>Pengaduan
            </a>
        </div>

        <div class="navbar-nav w-100">
            <a href="{{ url('/logout') }}" class="nav-item nav-link">
                <i class="fa fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </nav>
</div>
