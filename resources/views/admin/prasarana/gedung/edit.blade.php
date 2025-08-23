@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Gedung</h6>
                    <form action="{{ route('gedung.update', $gedung->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="kode" name="kode"
                                value="{{ $gedung->kode }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Gedung</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                value="{{ $gedung->nama }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="kampus_id" class="form-label">Kampus</label>
                            <select class="form-select" id="kampus_id" name="kampus_id" required>
                                @foreach ($kampus as $k)
                                    <option value="{{ $k->id }}"
                                        {{ $gedung->kampus_id == $k->id ? 'selected' : '' }}>{{ $k->lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Kampus</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi"
                                value="{{ $gedung->lokasi }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="lantai" class="form-label">Jumlah Lantai</label>
                            <input type="number" class="form-control" id="lantai" name="lantai"
                                value="{{ $gedung->lantai }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Gedung</label>
                            <input type="file" class="form-control" id="gambar" name="gambar">
                            @if ($gedung->gambar)
                                <img src="{{ asset($gedung->gambar) }}" alt="Gambar Gedung" class="img-fluid mt-2"
                                    width="150">
                            @endif
                        </div>
                                <div class="mb-3 row">
                                <label for="status_kondisi" class="form-label">Status
                                    Kondisi</label>

                                    <select class="form-select" id="status_kondisi" name="status_kondisi">
                                        <option value="baik" {{ $gedung->status_kondisi == 'baik' ? 'selected' : '' }}>
                                            Baik</option>
                                        <option value="maintenance"
                                            {{ $gedung->status_kondisi == 'maintenance' ? 'selected' : '' }}>Maintenance
                                        </option>
                                        <option value="tidak baik"
                                            {{ $gedung->status_kondisi == 'tidak baik' ? 'selected' : '' }}>Tidak Baik
                                        </option>
                                    </select>

                            </div>

                            <div class="mb-3 row">
                                <label for="status_mahasiswa" class="form-label">Status
                                    Mahasiswa</label>

                                    <select class="form-select" id="status_mahasiswa" name="status_mahasiswa">
                                        <option value="bisa dipakai"
                                            {{ $gedung->status_mahasiswa == 'bisa dipakai' ? 'selected' : '' }}>Bisa Dipakai
                                        </option>
                                        <option value="pending"
                                            {{ $gedung->status_mahasiswa == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="tidak bisa dipakai"
                                            {{ $gedung->status_mahasiswa == 'tidak bisa dipakai' ? 'selected' : '' }}>Tidak
                                            Bisa Dipakai</option>
                                    </select>

                            </div>

                            <div class="mb-3 row">
                                <label for="status_dosen" class="form-label">Status Dosen</label>

                                    <select class="form-select" id="status_dosen" name="status_dosen">
                                        <option value="bisa dipakai"
                                            {{ $gedung->status_dosen == 'bisa dipakai' ? 'selected' : '' }}>Bisa Dipakai
                                        </option>
                                        <option value="pending" {{ $gedung->status_dosen == 'pending' ? 'selected' : '' }}>
                                            Pending</option>
                                        <option value="tidak bisa dipakai"
                                            {{ $gedung->status_dosen == 'tidak bisa dipakai' ? 'selected' : '' }}>Tidak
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
