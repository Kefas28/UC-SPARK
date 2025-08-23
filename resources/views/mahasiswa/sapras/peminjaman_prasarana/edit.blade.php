@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Peminjaman Prasarana</h6>
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Whoops!</strong> There were some problems with your input.<br><br>
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <form action="{{ route('mahasiswa.peminjaman.prasarana.update', $peminjaman->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" name="kode" class="form-control" value="{{ $peminjaman->kode }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="tgl_peminjaman" class="form-label">Tanggal Peminjaman</label>
                            <input type="date" name="tgl_peminjaman" class="form-control"
                                value="{{ $peminjaman->tgl_peminjaman }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                            <input type="text" name="nama_peminjam" class="form-control"
                                value="{{ $peminjaman->nama_peminjam }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="nim" class="form-label">NIM</label>
                            <input type="text" name="nim" class="form-control" value="{{ $peminjaman->nim }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="text" name="semester" class="form-control" value="{{ $peminjaman->semester }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="prodi" class="form-label">Prodi</label>
                            <input type="text" name="prodi" class="form-control" value="{{ $peminjaman->prodi }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="kontak" class="form-label">Kontak</label>
                            <input type="text" name="kontak" class="form-control" value="{{ $peminjaman->kontak }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="ruang_id" class="form-label">Ruang</label>
                            <select name="ruang_id" class="form-control" required>
                                @foreach ($ruangs as $ruang)
                                    <option value="{{ $ruang->id }}"
                                        {{ $peminjaman->ruang_id == $ruang->id ? 'selected' : '' }}>{{ $ruang->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="keterangan_kegiatan" class="form-label">Keterangan Kegiatan</label>
                            <textarea name="keterangan_kegiatan" class="form-control" required>{{ $peminjaman->keterangan_kegiatan }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label for="hari" class="form-label">Hari</label>
                            <input type="text" name="hari" class="form-control" value="{{ $peminjaman->hari }}"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="waktu_peminjaman" class="form-label">Waktu Peminjaman</label>
                            <input type="time" name="waktu_peminjaman" class="form-control"
                                value="{{ $peminjaman->waktu_peminjaman }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="waktu_pengembalian" class="form-label">Waktu Pengembalian</label>
                            <input type="time" name="waktu_pengembalian" class="form-control"
                                value="{{ $peminjaman->waktu_pengembalian }}" required>
                        </div>
                        <div class="mb-3">
                            <input type="hidden" name="status_verifikasi" value="{{ $peminjaman->status_verifikasi }}">
                            <input type="hidden" name="status_peminjaman" value="{{ $peminjaman->status_peminjaman }}">
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <a href="{{ route('peminjaman.prasarana.index') }}" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
