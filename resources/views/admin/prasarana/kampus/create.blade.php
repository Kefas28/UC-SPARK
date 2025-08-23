@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Buat Kampus Baru</h6>
                    <form action="{{ route('kampus.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode Kampus</label>
                            <input type="text" class="form-control" id="kode" name="kode" required>
                        </div>
                        <div class="mb-3">
                            <label for="lokasi" class="form-label">Lokasi Kampus</label>
                            <input type="text" class="form-control" id="lokasi" name="lokasi" required>
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Kampus</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" required>
                        </div>
                        <div class="mb-3">
                            <label for="luas_tanah" class="form-label">Luas Tanah (m²)</label>
                            <input type="number" class="form-control" id="luas_tanah" name="luas_tanah" required>
                        </div>
                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Kampus</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                        </div>
                        <div class="mb-3">
                            <label for="status_kondisi" class="form-label">Status Kondisi</label>
                            <select class="form-select" id="status_kondisi" name="status_kondisi" required>
                                <option value="baik">Baik</option>
                                <option value="maintenance">Maintenance</option>
                                <option value="tidak baik">Tidak Baik</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status_mahasiswa" class="form-label">Status Mahasiswa</label>
                            <select class="form-select" id="status_mahasiswa" name="status_mahasiswa" required>
                                <option value="bisa dipakai">Bisa Dipakai</option>
                                <option value="pending">Pending</option>
                                <option value="tidak bisa dipakai">Tidak Bisa Dipakai</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="status_dosen" class="form-label">Status Dosen</label>
                            <select class="form-select" id="status_dosen" name="status_dosen" required>
                                <option value="bisa dipakai">Bisa Dipakai</option>
                                <option value="pending">Pending</option>
                                <option value="tidak bisa dipakai">Tidak Bisa Dipakai</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Tambah Kampus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
