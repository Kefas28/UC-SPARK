<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <a href="#" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary">UC-SPARK</h3>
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
            <a href="/admin/dashboard" class="nav-item nav-link {{ Request::is('admin/dashboard') ? 'active' : '' }}">
                <i class="fas fa-home me-2"></i>Dashboard
            </a>

            <div class="sidebar-section-title">Data Master</div>
            <hr class="sidebar-divider">

            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ Request::is('admin/kampus', 'admin/gedung', 'admin/ruang') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-building me-2"></i>Prasarana
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/admin/kampus" class="dropdown-item {{ Request::is('admin/kampus') ? 'active' : '' }}"><i
                            class="fas fa-university me-2"></i>Kampus</a>
                    <a href="/admin/gedung" class="dropdown-item {{ Request::is('admin/gedung') ? 'active' : '' }}"><i
                            class="fas fa-warehouse me-2"></i>Gedung</a>
                    <a href="/admin/ruang" class="dropdown-item {{ Request::is('admin/ruang') ? 'active' : '' }}"><i
                            class="fas fa-door-open me-2"></i>Ruang</a>
                </div>
            </div>
            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ Request::is('admin/sarana*', 'admin/kategori*', 'admin/jenis_sarana*', 'admin/qr-sarana*') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-building me-2"></i>Sarana
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/admin/kategori"
                        class="dropdown-item {{ Request::is('admin/kategori*') ? 'active' : '' }}">
                        <i class="fas fa-tags me-2"></i>Kategori Sarana
                    </a>
                    <a href="/admin/jenis_sarana"
                        class="dropdown-item {{ Request::is('admin/jenis_sarana*') ? 'active' : '' }}">
                        <i class="fas fa-list-alt me-2"></i>Jenis Sarana
                    </a>
                    <a href="/admin/sarana"
                        class="dropdown-item {{ Request::is('admin/sarana*') && !Request::is('admin/sarana/*/qr*') ? 'active' : '' }}">
                        <i class="fas fa-tools me-2"></i>Daftar Sarana
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('sarana.qr.manager') }}" class="dropdown-item">Manajemen QR Code</a>
                    <a href="{{ route('sarana.scan') }}" class="dropdown-item">Scan QR Code</a>
                </div>
            </div>
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ Request::is('admin/user') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-user me-2"></i>User
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="/admin/user" class="dropdown-item {{ Request::is('admin/user') ? 'active' : '' }}"><i
                            class="fas fa-users me-2"></i>Data User</a>
                </div>
            </div>
            <div class="nav-item">
                <a href="/admin/periode" class="nav-link {{ Request::is('admin/periode') ? 'active' : '' }}">
                    <i class="fas fa-calendar me-2"></i>Periode
                </a>
            </div>
            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ Request::is('admin/category', 'admin/pertanyaan', 'admin/pertanyaan_atasan', 'admin/pertanyaan_mahasiswa') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-question-circle me-2"></i>Pertanyaan
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="{{ route('category.index') }}"
                        class="dropdown-item {{ Request::is('admin/category') ? 'active' : '' }}"><i
                            class="fas fa-question me-2"></i>Data Pertanyaan</a>
                </div>
            </div>

            <div class="sidebar-section-title mt-3">Hasil</div>
            <hr class="sidebar-divider">

            <a href="{{ route('admin.hasil_penilaian') }}"
                class="nav-item nav-link {{ Request::is('admin/hasil_penilaian') ? 'active' : '' }}">
                <i class="fas fa-poll me-2"></i>Kuesioner
            </a>
            <a href="{{ route('analysis.analyze') }}"
                class="nav-item nav-link {{ Request::is('admin/analisis-kepuasan') ? 'active' : '' }}">
                <i class="fas fa-poll me-2"></i>Analisis
            </a>

            <div class="sidebar-section-title mt-3">Inventaris</div>

            <hr class="sidebar-divider">

            <div class="navbar-nav w-100">
                <a href="{{ url('admin/inventarisir/ruangan') }}"
                    class="nav-item nav-link {{ Request::is('admin/inventarisir/ruangan') ? 'active' : '' }}">
                    <i class="fas fa-warehouse me-2"></i>Inventarisir
                </a>
                <a href="{{ url('admin/sapras-maintenance') }}"
                    class="nav-item nav-link {{ Request::is('admin/sapras-maintenance') ? 'active' : '' }}">
                    <i class="fas fa-tools me-2"></i>Maintenance
                </a>
                <a href="{{ url('admin/sapras-hilang') }}"
                    class="nav-item nav-link {{ Request::is('admin/sapras-hilang') ? 'active' : '' }}">
                    <i class="fas fa-search me-2"></i>Hilang
                </a>
                <a href="{{ url('admin/sapras-tidak-dapat-digunakan') }}"
                    class="nav-item nav-link {{ Request::is('admin/sapras-tidak-dapat-digunakan') ? 'active' : '' }}">
                    <i class="fas fa-trash me-2"></i>Rusak
                </a>
            </div>
        </div>

        <div class="sidebar-section-title mt-3">Laporan Penggunaan</div>

        <hr class="sidebar-divider">

        <div class="navbar-nav w-100">
            <a href="{{ url('admin/laporan-sarana') }}"
                class="nav-item nav-link {{ Request::is('admin/laporan-sarana') ? 'active' : '' }}">
                <i class="fas fa-file-alt me-2"></i>Sarana
            </a>

            <a href="{{ url('admin/laporan-prasarana') }}"
                class="nav-item nav-link {{ Request::is('admin/laporan-prasarana') ? 'active' : '' }}">
                <i class="fas fa-file-alt me-2"></i>Prasarana
            </a>

        </div>

        <div class="navbar-nav w-100">
            <a href="{{ url('/logout') }}" class="nav-item nav-link">
                <i class="fa fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </nav>
</div>


<style>
    .sidebar .nav-link:hover,
    .sidebar .dropdown-item:hover {
        background: #f0f4fa;
        color: #0d6efd;
    }

    .sidebar-divider {
        border: none;
        border-top: 1.5px solid #e0e4ea;
        margin: 0.7rem 0 0.7rem 0.5rem;
        width: 85%;
        opacity: 0.7;
    }

    .sidebar-section-title {
        font-size: 0.85rem;
        color: #6c757d;
        font-weight: 600;
        letter-spacing: 1px;
        margin-left: 0.7rem;
        margin-top: 1.2rem;
        margin-bottom: 0.2rem;
        text-transform: uppercase;
    }

    /* Pastikan sidebar tetap rapi */
    .sidebar {
        width: 250px;
        /* Sesuaikan ukuran sidebar */
        overflow-x: hidden;
        /* Mencegah konten keluar */
    }

    /* Membatasi panjang teks agar tidak melebar */
    .sidebar .nav-item a {
        white-space: nowrap;
        /* Tidak turun ke baris baru */
        overflow: hidden;
        /* Sembunyikan teks yang panjang */
        text-overflow: ellipsis;
        /* Tambahkan "..." jika terlalu panjang */
        display: block;
        width: 90%;
    }

    /* Mengatasi dropdown yang panjang */
    .dropdown-menu {
        max-width: 200px;
        /* Sesuaikan agar tidak terlalu lebar */
    }
</style>
