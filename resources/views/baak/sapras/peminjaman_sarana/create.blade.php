@extends('baak.layouts.main')

@section('content-baak')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Tambah Peminjaman Sarana Baru</h6>
                    <form action="{{ route('baak.peminjaman.sarana.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label>Periode</label>
                            <input type="hidden" name="periode_id" value="{{ $activePeriode ? $activePeriode->id : '' }}">
                            <input type="text" class="form-control"
                                value="{{ $activePeriode ? $activePeriode->tahun_akademik : 'No Active Academic Year' }}"
                                disabled>
                        </div>

                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="kode" name="kode"
                                value="{{ old('kode') }}">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_peminjaman" class="form-label">Tanggal Peminjaman</label>
                            <input type="date" class="form-control" id="tgl_peminjaman" name="tgl_peminjaman"
                                value="{{ old('tgl_peminjaman') }}">
                        </div>
                        <div class="mb-3">
                            <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                            <input type="text" class="form-control" id="nama_peminjam" name="nama_peminjam"
                                value="{{ old('nama_peminjam') }}">
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim"
                                value="{{ old('nim') }}">
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="text" class="form-control" id="semester" name="semester"
                                value="{{ old('semester') }}">
                        </div>
                        <div class="mb-3">
                            <label for="prodi" class="form-label">Prodi</label>
                            <input type="text" class="form-control" id="prodi" name="prodi"
                                value="{{ old('prodi') }}">
                        </div>
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Kontak</label>
                            <input type="text" class="form-control" id="kontak" name="kontak"
                                value="{{ old('kontak') }}">
                        </div>
                        <div class="mb-3">
                            <label for="sarana_id" class="form-label">Sarana</label>
                            <select class="form-select" id="sarana_id" name="sarana_id" required>
                                @foreach ($saranas as $sarana)
                                    <option value="{{ $sarana->id }}">{{ $sarana->jenisSarana->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan_kegiatan" class="form-label">Keterangan Kegiatan</label>
                            <textarea class="form-control" id="keterangan_kegiatan" name="keterangan_kegiatan">{{ old('keterangan_kegiatan') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="waktu_peminjaman" class="form-label">Waktu Peminjaman</label>
                            <input type="time" class="form-control" id="waktu_peminjaman" name="waktu_peminjaman"
                                value="{{ old('waktu_peminjaman') }}">
                        </div>
                        <div class="mb-3">
                            <label for="waktu_pengembalian" class="form-label">Waktu Pengembalian</label>
                            <input type="time" class="form-control" id="waktu_pengembalian" name="waktu_pengembalian"
                                value="{{ old('waktu_pengembalian') }}">
                        </div>
                        <div class="mb-3">
                            <label for="status_verifikasi" class="form-label">Status Verifikasi</label>
                            <select class="form-select" id="status_verifikasi" name="status_verifikasi">
                                <option value="pending" {{ old('status_verifikasi') == 'pending' ? 'selected' : '' }}>
                                    Pending</option>
                                <option value="disetujui" {{ old('status_verifikasi') == 'disetujui' ? 'selected' : '' }}>
                                    Disetujui</option>
                                <option value="ditolak" {{ old('status_verifikasi') == 'ditolak' ? 'selected' : '' }}>
                                    Ditolak</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
