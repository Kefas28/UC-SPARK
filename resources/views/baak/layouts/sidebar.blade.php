<div class="sidebar pe-4 pb-3">
    <nav class="navbar bg-light navbar-light">
        <!-- Brand -->
        <a href="index.html" class="navbar-brand mx-4 mb-3">
            <h3 class="text-primary">UC-SPARK</h3>
        </a>

        <!-- User Profile -->
        <div class="d-flex align-items-center ms-4 mb-4">
            <div class="position-relative">
                <img class="rounded-circle" src="{{ asset('assets_admin/img/user.jpg') }}" alt="User Image"
                    style="width: 40px; height: 40px;">
                <div
                    class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1">
                </div>
            </div>
            <div class="ms-3">
                <h6 class="mb-0">{{ Auth::user()->name }}</h6>
                <span>{{ Auth::user()->role }}</span>
            </div>
        </div>

        <style>
            /* Dropdown menu posisi */
            #notificationsDropdown+.dropdown-menu {
                transform: translateX(10px) !important;
                border-radius: 10px;
            }

            /* Scroll pada list notif */
            .notifications-list {
                max-height: 400px;
                overflow-y: auto;
            }

            /* Tombol notif rapi */
            #notificationsDropdown {
                padding-left: 12px;
                padding-right: 12px;
            }

            #notificationsDropdown::after {
                margin-left: 8px;
            }
        </style>

        <div class="dropdown w-100 mb-4">
            <button class="btn btn-primary w-100 d-flex align-items-center justify-content-between"
                style="margin-left: 10px; width: calc(100% - 10px);" type="button" id="notificationsDropdown"
                data-bs-toggle="dropdown" aria-expanded="false">

                <!-- Kiri -->
                <div class="d-flex align-items-center">
                    <i class="fas fa-bell me-2"></i>
                    Notifikasi
                </div>

                <!-- Kanan -->
                <div class="d-flex align-items-center">
                    @php
                        $unreadCount =
                            auth()->user()->role === 'baak'
                                ? auth()->user()->unreadNotifications->count()
                                : auth()
                                    ->user()
                                    ->unreadNotifications()
                                    ->where(function ($query) {
                                        $query
                                            ->where('data->type', 'peminjaman_status')
                                            ->orWhere('data->type', 'pengaduan_status')
                                            ->orWhere('data->type', 'saran_respon');
                                    })
                                    ->count();
                    @endphp

                    @if ($unreadCount > 0)
                        <span class="badge bg-danger rounded-pill me-2">
                            {{ $unreadCount }}
                        </span>
                    @endif
                    <i class="fas fa-chevron-down"></i>
                </div>
            </button>

            <ul class="dropdown-menu shadow dropdown-menu-end w-100" aria-labelledby="notificationsDropdown">
                <li>
                    <h6 class="dropdown-header">Notifikasi</h6>
                </li>

                <div class="notifications-list">
                    @php
                        $notifications =
                            auth()->user()->role === 'baak'
                                ? auth()->user()->unreadNotifications
                                : auth()
                                    ->user()
                                    ->unreadNotifications()
                                    ->where(function ($query) {
                                        $query
                                            ->where('data->type', 'peminjaman_status')
                                            ->orWhere('data->type', 'pengaduan_status')
                                            ->orWhere('data->type', 'saran_respon');
                                    })
                                    ->get();
                    @endphp

                    @forelse($notifications as $notification)
                        <li>
                            <a class="dropdown-item d-flex align-items-center gap-3 py-2"
                                href="{{ $notification->data['action_url'] ?? '#' }}"
                                onclick="markAsRead('{{ $notification->id }}')">

                                <div class="bg-{{ $notification->data['color'] ?? 'primary' }}
                            rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 36px; height: 36px;">
                                    <i class="fas fa-{{ $notification->data['icon'] ?? 'bell' }} text-white"></i>
                                </div>

                                <div class="flex-grow-1">
                                    <p class="mb-0 small fw-semibold">{{ $notification->data['message'] }}</p>
                                    <span
                                        class="text-muted small">{{ $notification->created_at->diffForHumans() }}</span>
                                </div>
                            </a>
                        </li>
                    @empty
                        <li class="text-center py-3">
                            <i class="fas fa-bell-slash fa-2x text-muted mb-2"></i>
                            <p class="mb-0 small">Tidak ada notifikasi baru</p>
                        </li>
                    @endforelse
                </div>

                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <a class="dropdown-item text-center fw-semibold" href="{{ route('notifications.index') }}">
                        Lihat Semua Notifikasi
                    </a>
                </li>
            </ul>
        </div>

        @push('scripts')
            <script>
                function markAsRead(notificationId) {
                    fetch(`/notifications/${notificationId}/mark-as-read`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        }
                    });
                }
            </script>
        @endpush

        <!-- Menu -->
        <div class="navbar-nav w-100">
            <a href="{{ route('baak.jadwal_perkuliahan') }}"
                class="nav-item nav-link {{ Request::is('baak/jadwal_perkuliahan_baak') ? 'active' : '' }}">
                <i class="fa fa-tachometer-alt me-2"></i>Jadwal
            </a>

            <!-- Peminjaman -->
            <div class="nav-item dropdown">
                <a href="#"
                    class="nav-link dropdown-toggle {{ Request::is('baak/peminjaman/*') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-book me-2"></i>Peminjaman
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="{{ url('baak/peminjaman/prasarana') }}"
                        class="dropdown-item {{ Request::is('baak/peminjaman/prasarana') ? 'active' : '' }}">
                        <i class="fas fa-chalkboard-teacher me-2"></i>Peminjaman Prasarana
                    </a>
                    <a href="{{ url('baak/peminjaman/sarana') }}"
                        class="dropdown-item {{ Request::is('baak/peminjaman/sarana') ? 'active' : '' }}">
                        <i class="fas fa-tools me-2"></i>Peminjaman Sarana
                    </a>
                </div>
            </div>

            <!-- Jadwal Kuliah -->
            <div class="nav-item dropdown">
                <a href="#" class="nav-link dropdown-toggle {{ Request::is('baak/jadwal*') ? 'active' : '' }}"
                    data-bs-toggle="dropdown">
                    <i class="fas fa-calendar-alt me-2"></i>Jadwal Kuliah
                </a>
                <div class="dropdown-menu bg-transparent border-0">
                    <a href="{{ route('jadwal.index') }}"
                        class="dropdown-item {{ Request::is('baak/jadwal') ? 'active' : '' }}">
                        <i class="fas fa-calendar-alt me-2"></i>Lihat Jadwal
                    </a>
                    <a href="{{ route('jadwal.create') }}"
                        class="dropdown-item {{ Request::is('baak/jadwal/create') ? 'active' : '' }}">
                        <i class="fas fa-calendar-plus me-2"></i>Tambah Jadwal
                    </a>
                </div>
            </div>
        </div>

        <!-- Logout -->
        <div class="navbar-nav w-100">
            <a href="{{ url('/logout') }}" class="nav-item nav-link">
                <i class="fa fa-sign-out-alt me-2"></i>Logout
            </a>
        </div>
    </nav>
</div>
