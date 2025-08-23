@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Ruang</h6>
                    <form action="{{ route('ruang.update', $ruang->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>

                                <input id="kode" type="text" class="form-control" name="kode"
                                    value="{{ $ruang->kode }}" required autofocus>

                        </div>

                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Ruang</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                value="{{ $ruang->nama }}">
                        </div>
                        <div class="mb-3">
                            <label for="gedung_id" class="form-label">Gedung</label>
                            <select class="form-select" id="gedung_id" name="gedung_id">
                                @foreach ($gedungs as $gedung)
                                    <option value="{{ $gedung->id }}"
                                        {{ $ruang->gedung_id == $gedung->id ? 'selected' : '' }}>{{ $gedung->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="kampus_id" class="form-label">Kampus</label>
                            <select class="form-select" id="kampus_id" name="kampus_id">
                                @foreach ($kampus as $k)
                                    <option value="{{ $k->id }}" {{ $ruang->kampus_id == $k->id ? 'selected' : '' }}>
                                        {{ $k->lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi"
                                value="{{ $ruang->lokasi }}">
                        </div>
                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas</label>
                            <input type="number" class="form-control" id="kapasitas" name="kapasitas"
                                value="{{ $ruang->kapasitas }}">
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Ruang</label>
                            <input type="file" class="form-control" id="gambar" name="gambar">
                        </div>

                        <div class="mb-3">
                            <label for="status_kondisi" class="form-label">Status
                                Kondisi</label>

                                <select class="form-select" id="status_kondisi" name="status_kondisi">
                                    <option value="baik" {{ $ruang->status_kondisi == 'baik' ? 'selected' : '' }}>
                                        Baik</option>
                                    <option value="maintenance"
                                        {{ $ruang->status_kondisi == 'maintenance' ? 'selected' : '' }}>Maintenance
                                    </option>
                                    <option value="tidak baik"
                                        {{ $ruang->status_kondisi == 'tidak baik' ? 'selected' : '' }}>Tidak Baik
                                    </option>
                                </select>

                        </div>

                        <div class="mb-3">
                            <label for="status_mahasiswa" class="form-label">Status
                                Mahasiswa</label>

                                <select class="form-select" id="status_mahasiswa" name="status_mahasiswa">
                                    <option value="bisa dipakai"
                                        {{ $ruang->status_mahasiswa == 'bisa dipakai' ? 'selected' : '' }}>Bisa Dipakai
                                    </option>
                                    <option value="pending" {{ $ruang->status_mahasiswa == 'pending' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="tidak bisa dipakai"
                                        {{ $ruang->status_mahasiswa == 'tidak bisa dipakai' ? 'selected' : '' }}>Tidak
                                        Bisa Dipakai</option>
                                </select>

                        </div>

                        <div class="mb-3">
                            <label for="status_dosen" class="form-label">Status Dosen</label>

                                <select class="form-select" id="status_dosen" name="status_dosen">
                                    <option value="bisa dipakai"
                                        {{ $ruang->status_dosen == 'bisa dipakai' ? 'selected' : '' }}>Bisa Dipakai
                                    </option>
                                    <option value="pending" {{ $ruang->status_dosen == 'pending' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="tidak bisa dipakai"
                                        {{ $ruang->status_dosen == 'tidak bisa dipakai' ? 'selected' : '' }}>Tidak
                                        Bisa Dipakai</option>
                                </select>
                        
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
