@extends('landing.layouts.main')

@section('content-landing')
    @php
        use Illuminate\Support\Facades\DB;
        use Carbon\Carbon;

        // Ambil tanggal yang dipilih dari input atau default hari ini
        $selectedDate = request('tanggal') ?? date('Y-m-d');

        // Daftar time slot
        $time_slots = [
            ['07:30', '09:30'],
            ['09:30', '11:30'],
            ['11:30', '12:30'],
            ['12:30', '14:30'],
            ['14:30', '16:30'],
        ];

        // Ambil semua ruangan
        $ruangs = DB::table('ruangs')->select('id', 'nama')->orderBy('nama')->get();

        // Ambil semua peminjaman untuk tanggal yang dipilih
        $peminjamans = DB::table('peminjaman_prasaranas')
            ->where('tgl_peminjaman', $selectedDate)
            ->where('status_verifikasi', 'diterima')
            ->get()
            ->groupBy('ruang_id');
    @endphp

    <br><br>

    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h1 class="fw-bold text mb-3">Jadwal Pemakaian Ruangan</h1>
                    <p class="lead text-muted">Sistem pemantauan dan manajemen penggunaan ruangan kampus</p>
                </div>
            </div>

            <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-dark text-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Kalender Peminjaman</h5>
                        <div class="d-flex align-items-center">
                            <div class="me-3">
                                <span class="badge bg-success me-1">●</span>
                                <small>Tersedia</small>
                            </div>
                            <div>
                                <span class="badge bg-warning me-1">●</span>
                                <small>Dipinjam</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">

                    <!-- Filter berdasarkan Tanggal -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="filterTanggal" class="form-label fw-bold">Pilih Tanggal:</label>
                            <input type="date" id="filterTanggal" class="form-control" placeholder="Pilih tanggal">
                        </div>
                    </div>

                    <!-- Schedule Table -->
                    <div class="table-responsive rounded">
                        <table class="table table-bordered table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="200" class="text-center">Ruangan</th>
                                    @foreach ($time_slots as $slot)
                                        <th class="text-center">
                                            <div class="d-flex flex-column">
                                                <span class="fw-semibold">{{ $slot[0] }} - {{ $slot[1] }}</span>
                                                <small class="text-muted">{{ hitungDurasi($slot[0], $slot[1]) }} jam</small>
                                            </div>
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($ruangs as $ruang)
                                    <tr>
                                        <td class="fw-semibold">
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-door-open text-primary me-2"></i>
                                                {{ $ruang->nama }}
                                            </div>
                                        </td>
                                        @foreach ($time_slots as $slot)
                                            @php
                                                $bookings = $peminjamans[$ruang->id] ?? [];
                                                $adaPeminjaman = false;

                                                foreach ($bookings as $booking) {
                                                    if (
                                                        waktuOverlap(
                                                            $booking->waktu_peminjaman,
                                                            $booking->waktu_pengembalian,
                                                            $slot[0],
                                                            $slot[1],
                                                        )
                                                    ) {
                                                        $adaPeminjaman = true;
                                                        $currentBooking = $booking;
                                                        break;
                                                    }
                                                }
                                            @endphp

                                            <td class="p-1">
                                                @if ($adaPeminjaman)
                                                    <div
                                                        class="booking-slot bg-warning bg-opacity-10 border border-warning rounded p-2 mb-2">
                                                        <div class="d-flex justify-content-between align-items-start">
                                                            <div>
                                                                <span
                                                                    class="badge bg-warning text-dark mb-1">{{ $currentBooking->kode }}</span>
                                                                <p class="mb-1 fw-semibold small">
                                                                    {{ $currentBooking->nama_peminjam }}</p>
                                                                <p class="mb-0 small text-muted">
                                                                    {{ $currentBooking->keterangan_kegiatan }}</p>
                                                            </div>
                                                            <button
                                                                class="btn btn-sm btn-outline-primary rounded-circle p-0"
                                                                style="width:24px;height:24px;"
                                                                onclick="showBookingDetail(
                                                                        '{{ $currentBooking->kode }}',
                                                                        '{{ $currentBooking->nama_peminjam }}',
                                                                        '{{ $currentBooking->nim }}',
                                                                        '{{ $ruang->nama }}',
                                                                        '{{ $currentBooking->keterangan_kegiatan }}',
                                                                        '{{ Carbon::parse($currentBooking->tgl_peminjaman)->translatedFormat('l, d F Y') }}',
                                                                        '{{ $currentBooking->waktu_peminjaman }}',
                                                                        '{{ $currentBooking->waktu_pengembalian }}',
                                                                        '{{ $currentBooking->status_verifikasi }}',
                                                                        '{{ $currentBooking->status_peminjaman }}'
                                                                    )">
                                                                <i class="fas fa-info"></i>
                                                            </button>
                                                        </div>
                                                        <div class="d-flex justify-content-between mt-1">
                                                            <small
                                                                class="text-muted">{{ $currentBooking->waktu_peminjaman }}</small>
                                                            <small
                                                                class="text-muted">{{ $currentBooking->waktu_pengembalian }}</small>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div
                                                        class="booking-slot bg-success bg-opacity-10 border border-success rounded p-2 text-center">
                                                        <small class="text-success fw-semibold">Tersedia</small>
                                                    </div>
                                                @endif
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Booking Detail Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="fas fa-calendar-check me-2"></i>Detail Peminjaman</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Kode Peminjaman</small>
                                <p class="mb-0 fw-semibold" id="modalKode"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Tanggal</small>
                                <p class="mb-0 fw-semibold" id="modalTanggal"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Nama Peminjam</small>
                                <p class="mb-0 fw-semibold" id="modalNama"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">NIM</small>
                                <p class="mb-0 fw-semibold" id="modalNim"></p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Ruangan</small>
                                <p class="mb-0 fw-semibold" id="modalRuangan"></p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Kegiatan</small>
                                <p class="mb-0 fw-semibold" id="modalKegiatan"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Waktu Mulai</small>
                                <p class="mb-0 fw-semibold" id="modalWaktuMulai"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Waktu Selesai</small>
                                <p class="mb-0 fw-semibold" id="modalWaktuSelesai"></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Status Verifikasi</small>
                                <p class="mb-0"><span class="badge" id="modalStatusVerifikasi"></span></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border-bottom pb-2 mb-2">
                                <small class="text-muted">Status Peminjaman</small>
                                <p class="mb-0"><span class="badge" id="modalStatusPeminjaman"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <style>
            .card {
                border: none;
                box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.08);
            }

            .table th {
                font-weight: 600;
                font-size: 0.8rem;
                color: #6c757d;
                border-bottom-width: 1px;
                vertical-align: middle;
            }

            .booking-slot {
                transition: all 0.2s ease;
                cursor: pointer;
            }

            .booking-slot:hover {
                transform: translateY(-2px);
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            }

            .modal-content {
                border-radius: 0.5rem;
            }

            @media (max-width: 768px) {
                .table-responsive {
                    border: none;
                }

                .table th,
                .table td {
                    padding: 0.5rem;
                    font-size: 0.8rem;
                }
            }
        </style>
    @endpush

    @push('scripts')
        <!-- Tambahkan Library Flatpickr -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
        <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Inisialisasi Datepicker
                flatpickr("#filterTanggal", {
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "d M Y",
                    allowInput: true
                });

                const filterTanggal = document.getElementById("filterTanggal");
                const tableRows = document.querySelectorAll("#jadwalTable tbody tr");

                filterTanggal.addEventListener("change", function() {
                    const selectedTanggal = this.value;
                    let visibleRows = 0;

                    tableRows.forEach(row => {
                        const rowTanggal = row.getAttribute("data-tanggal");

                        if (selectedTanggal === "" || rowTanggal === selectedTanggal) {
                            row.style.display = "";
                            visibleRows++;
                        } else {
                            row.style.display = "none";
                        }
                    });

                    if (visibleRows === 0) {
                        document.querySelector("#jadwalTable tbody").innerHTML =
                            '<tr><td colspan="6" class="text-center text-muted">Tidak ada peminjaman pada tanggal ini</td></tr>';
                    }
                });
            });

            function showBookingDetail(kode, nama, nim, ruangan, kegiatan, tanggal, waktuMulai, waktuSelesai, statusVerifikasi,
                statusPeminjaman) {
                document.getElementById('modalKode').textContent = kode;
                document.getElementById('modalNama').textContent = nama;
                document.getElementById('modalNim').textContent = nim;
                document.getElementById('modalRuangan').textContent = ruangan;
                document.getElementById('modalKegiatan').textContent = kegiatan;
                document.getElementById('modalTanggal').textContent = tanggal;
                document.getElementById('modalWaktuMulai').textContent = waktuMulai;
                document.getElementById('modalWaktuSelesai').textContent = waktuSelesai;

                // Set status badges
                setStatusBadge('modalStatusVerifikasi', statusVerifikasi);
                setStatusBadge('modalStatusPeminjaman', statusPeminjaman);

                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('bookingModal'));
                modal.show();
            }

            function setStatusBadge(elementId, status) {
                const element = document.getElementById(elementId);
                let badgeClass = 'bg-secondary';
                let statusText = status;

                switch (status) {
                    case 'diterima':
                        badgeClass = 'bg-success';
                        statusText = 'Disetujui';
                        break;
                    case 'diproses':
                        badgeClass = 'bg-warning text-dark';
                        statusText = 'Diproses';
                        break;
                    case 'ditolak':
                        badgeClass = 'bg-danger';
                        statusText = 'Ditolak';
                        break;
                }

                element.className = `badge ${badgeClass}`;
                element.textContent = statusText;
            }
        </script>
    @endpush
@endsection

@php
    // Helper function untuk menghitung durasi dalam jam
    function hitungDurasi($start, $end)
    {
        $start = new DateTime($start);
        $end = new DateTime($end);
        $diff = $start->diff($end);
        return $diff->h + $diff->i / 60;
    }

    // Helper function untuk cek overlap waktu
    function waktuOverlap($bookingStart, $bookingEnd, $slotStart, $slotEnd)
    {
        $bookingStart = strtotime($bookingStart);
        $bookingEnd = strtotime($bookingEnd);
        $slotStart = strtotime($slotStart);
        $slotEnd = strtotime($slotEnd);

        return $bookingStart < $slotEnd && $bookingEnd > $slotStart;
    }
@endphp
