<!-- create.blade.php -->

@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Buat Gedung Baru</h6>
                    <form action="{{ route('gedung.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="kode" name="kode">
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Gedung</label>
                            <input type="text" class="form-control" id="nama" name="nama">
                        </div>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Gedung</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi">
                        </div>
                        <div class="mb-3">
                            <label for="kampus_id" class="form-label">Lokasi Kampus</label>
                            <select class="form-select" id="kampus_id" name="kampus_id">
                                @foreach ($kampus as $k)
                                    <option value="{{ $k->id }}">{{ $k->lokasi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="lantai" class="form-label">Jumlah Lantai</label>
                            <input type="number" class="form-control" id="lantai" name="lantai">
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Gedung</label>
                            <input type="file" class="form-control" id="gambar" name="gambar">
                        </div>
                        <div class="mb-3">
                            <label for="status_kondisi" class="form-label">Status Kondisi</label>
                            <select class="form-select" id="status_kondisi" name="status_kondisi">
                                <option value="baik">Baik</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="tidak baik">Tidak Baik</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status_mahasiswa" class="form-label">Status Mahasiswa</label>
                            <select class="form-select" id="status_mahasiswa" name="status_mahasiswa">
                                <option value="bisa dipakai">Bisa Dipakai</option>
                                <option value="pending">Pending</option>
                                <option value="tidak bisa dipakai">Tidak Bisa Dipakai</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status_dosen" class="form-label">Status Dosen</label>
                            <select class="form-select" id="status_dosen" name="status_dosen">
                                <option value="bisa dipakai">Bisa Dipakai</option>
                                <option value="pending">Pending</option>
                                <option value="tidak bisa dipakai">Tidak Bisa Dipakai</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Tambah Gedung</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
