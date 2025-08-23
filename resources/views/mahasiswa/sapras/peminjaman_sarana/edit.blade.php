@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Peminjaman Sarana</h6>
                    <form action="{{ route('peminjaman.sarana.update', $peminjaman_sarana->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="kode" name="kode" value="{{ old('kode', $peminjaman_sarana->kode) }}">
                        </div>
                        <div class="mb-3">
                            <label for="tgl_peminjaman" class="form-label">Tanggal Peminjaman</label>
                            <input type="date" class="form-control" id="tgl_peminjaman" name="tgl_peminjaman" value="{{ old('tgl_peminjaman', $peminjaman_sarana->tgl_peminjaman) }}">
                        </div>
                        <div class="mb-3">
                            <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                            <input type="text" class="form-control" id="nama_peminjam" name="nama_peminjam" value="{{ old('nama_peminjam', $peminjaman_sarana->nama_peminjam) }}">
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" class="form-control" id="nim" name="nim" value="{{ old('nim', $peminjaman_sarana->nim) }}">
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="text" class="form-control" id="semester" name="semester" value="{{ old('semester', $peminjaman_sarana->semester) }}">
                        </div>
                        <div class="mb-3">
                            <label for="prodi" class="form-label">Program Studi</label>
                            <input type="text" class="form-control" id="prodi" name="prodi" value="{{ old('prodi', $peminjaman_sarana->prodi) }}">
                        </div>
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Kontak</label>
                            <input type="text" class="form-control" id="kontak" name="kontak" value="{{ old('kontak', $peminjaman_sarana->kontak) }}">
                        </div>
                        <div class="mb-3">
                            <label for="sarana_id" class="form-label">Sarana</label>
                            <select class="form-control" id="sarana_id" name="sarana_id">
                                @foreach($saranas as $sarana)
                                    <option value="{{ $sarana->id }}" {{ $sarana->id == $peminjaman_sarana->sarana_id ? 'selected' : '' }}>{{ $sarana->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan_kegiatan" class="form-label">Keterangan Kegiatan</label>
                            <textarea class="form-control" id="keterangan_kegiatan" name="keterangan_kegiatan">{{ old('keterangan_kegiatan', $peminjaman_sarana->keterangan_kegiatan) }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="waktu_peminjaman" class="form-label">Waktu Peminjaman</label>
                            <input type="time" class="form-control" id="waktu_peminjaman" name="waktu_peminjaman" value="{{ old('waktu_peminjaman', $peminjaman_sarana->waktu_peminjaman) }}">
                        </div>
                        <div class="mb-3">
                            <label for="waktu_pengembalian" class="form-label">Waktu Pengembalian</label>
                            <input type="time" class="form-control" id="waktu_pengembalian" name="waktu_pengembalian" value="{{ old('waktu_pengembalian', $peminjaman_sarana->waktu_pengembalian) }}">
                        </div>
                        <div class="mb-3">
                            <label for="status_verifikasi" class="form-label">Status Verifikasi</label>
                            <select class="form-control" id="status_verifikasi" name="status_verifikasi">
                                <option value="pending" {{ $peminjaman_sarana->status_verifikasi == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="disetujui" {{ $peminjaman_sarana->status_verifikasi == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                                <option value="ditolak" {{ $peminjaman_sarana->status_verifikasi == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status_peminjaman" class="form-label">Status Peminjaman</label>
                            <select class="form-control" id="status_peminjaman" name="status_peminjaman">
                                <option value="pending" {{ $peminjaman_sarana->status_peminjaman == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="berlangsung" {{ $peminjaman_sarana->status_peminjaman == 'berlangsung' ? 'selected' : '' }}>Berlangsung</option>
                                <option value="selesai" {{ $peminjaman_sarana->status_peminjaman == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
