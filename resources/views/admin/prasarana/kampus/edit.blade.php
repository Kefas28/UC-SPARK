@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Kampus</h6>
                    <form method="POST" action="{{ route('kampus.update', $kampus->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                                <input id="kode" type="text" class="form-control" name="kode"
                                    value="{{ $kampus->kode }}" required autofocus>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>

                                <input id="alamat" type="text" class="form-control" name="alamat"
                                    value="{{ $kampus->alamat }}" required>

                        </div>

                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi</label>

                                <input id="lokasi" type="text" class="form-control" name="lokasi"
                                    value="{{ $kampus->lokasi }}" required>

                        </div>

                        <div class="mb-3">
                            <label for="luas_tanah" class="form-label">Luas Tanah</label>

                                <input id="luas_tanah" type="number" class="form-control" name="luas_tanah"
                                    value="{{ $kampus->luas_tanah }}" required>

                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar</label>

                                <input id="gambar" type="file" class="form-control" name="gambar">
                                @if ($kampus->gambar)
                                    <img src="{{ asset('storage/' . $kampus->gambar) }}" alt="Gambar Kampus"
                                        class="img-thumbnail mt-2" width="150">
                                @endif

                        </div>

                        <div class="mb-3">
                            <label for="status_kondisi" class="form-label">Status Kondisi</label>

                                <select class="form-select" id="status_kondisi" name="status_kondisi">
                                    <option value="baik" {{ $kampus->status_kondisi == 'baik' ? 'selected' : '' }}>Baik
                                    </option>
                                    <option value="maintenance"
                                        {{ $kampus->status_kondisi == 'maintenance' ? 'selected' : '' }}>Maintenance
                                    </option>
                                    <option value="tidak baik"
                                        {{ $kampus->status_kondisi == 'tidak baik' ? 'selected' : '' }}>Tidak Baik</option>
                                </select>

                        </div>

                        <div class="mb-3">
                            <label for="status_mahasiswa" class="form-label">Status
                                Mahasiswa</label>

                                <select class="form-select" id="status_mahasiswa" name="status_mahasiswa">
                                    <option value="bisa dipakai"
                                        {{ $kampus->status_mahasiswa == 'bisa dipakai' ? 'selected' : '' }}>Bisa Dipakai
                                    </option>
                                    <option value="pending" {{ $kampus->status_mahasiswa == 'pending' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="tidak bisa dipakai"
                                        {{ $kampus->status_mahasiswa == 'tidak bisa dipakai' ? 'selected' : '' }}>Tidak
                                        Bisa Dipakai</option>
                                </select>

                        </div>

                        <div class="mb-3">
                            <label for="status_dosen" class="form-label">Status Dosen</label>

                                <select class="form-select" id="status_dosen" name="status_dosen">
                                    <option value="bisa dipakai"
                                        {{ $kampus->status_dosen == 'bisa dipakai' ? 'selected' : '' }}>Bisa Dipakai
                                    </option>
                                    <option value="pending" {{ $kampus->status_dosen == 'pending' ? 'selected' : '' }}>
                                        Pending</option>
                                    <option value="tidak bisa dipakai"
                                        {{ $kampus->status_dosen == 'tidak bisa dipakai' ? 'selected' : '' }}>Tidak Bisa
                                        Dipakai</option>
                                </select>

                        </div>

                        <div class="mb-3">

                                <button type="submit" class="btn btn-primary">Update</button>
        
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
