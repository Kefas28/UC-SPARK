@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <h4 class="mb-4">Detail Peminjaman Sarana</h4>

            <div class="mb-3">
                <label class="form-label fw-bold">Kode:</label>
                <p>{{ $peminjaman->kode }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Tanggal Peminjaman:</label>
                <p>{{ \Carbon\Carbon::parse($peminjaman->tgl_peminjaman)->translatedFormat('d F Y') }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Nama Peminjam:</label>
                <p>{{ $peminjaman->nama_peminjam }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">NIM:</label>
                <p>{{ $peminjaman->nim }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Semester:</label>
                <p>{{ $peminjaman->semester }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Program Studi:</label>
                <p>{{ $peminjaman->prodi }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Kontak:</label>
                <p>{{ $peminjaman->kontak }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Sarana Dipinjam:</label>
                <p>{{ $peminjaman->sarana->jenisSarana->nama ?? '-' }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Keterangan Kegiatan:</label>
                <p>{{ $peminjaman->keterangan_kegiatan ?? '-' }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Waktu Peminjaman:</label>
                <p>{{ $peminjaman->waktu_peminjaman }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Waktu Pengembalian:</label>
                <p>{{ $peminjaman->waktu_pengembalian }}</p>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Status Verifikasi:</label>
                <span
                    class="badge bg-{{ $peminjaman->status_verifikasi === 'disetujui'
                        ? 'success'
                        : ($peminjaman->status_verifikasi === 'ditolak'
                            ? 'danger'
                            : 'warning') }}">
                    {{ ucfirst($peminjaman->status_verifikasi) }}
                </span>
            </div>

            <div class="mb-3">
                <label class="form-label fw-bold">Status Peminjaman:</label>
                <span>{{ ucfirst($peminjaman->status_peminjaman ?? '-') }}</span>
            </div>

            <a href="{{ route('peminjaman.sarana.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
