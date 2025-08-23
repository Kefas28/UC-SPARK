@extends('landing.layouts.main')

@section('content-landing')
    @php
        use Illuminate\Support\Facades\DB;

        // Ambil daftar tanggal yang memiliki jadwal perkuliahan
        $tanggalList = DB::select(
            'SELECT DISTINCT tgl_peminjaman FROM peminjaman_prasaranas ORDER BY tgl_peminjaman DESC',
        );

        // Ambil semua jadwal perkuliahan dengan join ke ruang dan kampus
        $jadwalList = DB::select("SELECT p.kode, p.tgl_peminjaman, p.nama_peminjam, p.nim,
           r.nama AS nama_ruang, r.kode AS kode_ruang,
           p.keterangan_kegiatan, p.waktu_peminjaman, p.waktu_pengembalian,
           p.status_verifikasi, p.status_peminjaman
    FROM peminjaman_prasaranas p
    JOIN ruangs r ON p.ruang_id = r.id
    ORDER BY p.tgl_peminjaman DESC");
    @endphp

    <br><br>

    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h1 class="fw-bold text mb-3">Peminjaman Sarana</h1>
                    <p class="lead text-muted">Manajemen dan pemantauan peminjaman fasilitas kampus</p>
                </div>
            </div>

            <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Daftar Peminjaman</h5>
                </div>

                <div class="card-body p-4">
                    <!-- Filter berdasarkan Tanggal -->
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label for="filterTanggal" class="form-label fw-bold">Pilih Tanggal:</label>
                            <input type="date" id="filterTanggal" class="form-control" placeholder="Pilih tanggal">
                        </div>
                    </div>

                    <!-- Table Section -->
                    <div class="table-responsive rounded">
                        <table id="jadwalTable" class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th width="50" class="text-center">No</th>
                                    <th class="text-nowrap">Tanggal</th>
                                    <th>Peminjam</th>
                                    <th>Ruang</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($jadwalList as $index => $jadwal)
                                    <tr data-tanggal="{{ $jadwal->tgl_peminjaman }}">
                                        <td class="text-center fw-semibold">{{ $index + 1 }}</td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-semibold">
                                                    {{ \Carbon\Carbon::parse($jadwal->tgl_peminjaman)->translatedFormat('d M Y') }}
                                                </span>
                                                <small class="text-muted">
                                                    {{ $jadwal->waktu_peminjaman }} - {{ $jadwal->waktu_pengembalian }}
                                                </small>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <span class="fw-semibold">{{ $jadwal->nama_peminjam }}</span>
                                                <small class="text-muted">{{ $jadwal->nim }}</small>
                                            </div>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-primary bg-opacity-10 text-primary py-2 px-3 rounded-pill">
                                                {{ $jadwal->nama_ruang }} ({{ $jadwal->kode_ruang }})
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <span
                                                class="badge
                    @if ($jadwal->status_verifikasi === 'diterima') bg-success
                    @elseif($jadwal->status_verifikasi === 'diproses') bg-warning text-dark
                    @elseif($jadwal->status_verifikasi === 'ditolak') bg-danger
                    @else bg-secondary @endif">
                                                {{ ucfirst($jadwal->status_verifikasi) }}
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-primary detail-btn rounded-pill px-3"
                                                data-bs-toggle="modal" data-bs-target="#detailModal"
                                                data-kode="{{ $jadwal->kode }}" data-nama="{{ $jadwal->nama_peminjam }}"
                                                data-nim="{{ $jadwal->nim }}"
                                                data-ruang="{{ $jadwal->nama_ruang }} ({{ $jadwal->kode_ruang }})"
                                                data-kegiatan="{{ $jadwal->keterangan_kegiatan }}"
                                                data-waktu-pinjam="{{ $jadwal->waktu_peminjaman }}"
                                                data-waktu-kembali="{{ $jadwal->waktu_pengembalian }}"
                                                data-verifikasi="{{ $jadwal->status_verifikasi }}"
                                                data-peminjaman="{{ $jadwal->status_peminjaman }}">
                                                <i class="fas fa-eye me-1"></i> Detail
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-2"></i>
                                            <p class="mb-0">Tidak ada data peminjaman</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tambahkan Library Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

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

            // Modal Detail
            document.querySelectorAll('.detail-btn').forEach(button => {
                button.addEventListener('click', function() {
                    document.getElementById('modalKode').innerText = this.dataset.kode;
                    document.getElementById('modalNama').innerText = this.dataset.nama;
                    document.getElementById('modalNIM').innerText = this.dataset.nim;
                    document.getElementById('modalRuang').innerText = this.dataset.ruang;
                    document.getElementById('modalKegiatan').innerText = this.dataset.kegiatan;
                    document.getElementById('modalWaktuPinjam').innerText = this.dataset
                        .waktuPinjam;
                    document.getElementById('modalWaktuKembali').innerText = this.dataset
                        .waktuKembali;
                    document.getElementById('modalVerifikasi').innerText = this.dataset.verifikasi;
                    document.getElementById('modalPeminjaman').innerText = this.dataset.peminjaman;
                });
            });
        });
    </script>
@endsection
