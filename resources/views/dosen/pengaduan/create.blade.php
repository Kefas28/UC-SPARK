@extends('dosen.layouts.main')

@section('content-dosen')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Buat Pengaduan Baru</h6>
                    <form action="{{ route('pengaduan-dosen.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Pengaduan</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="kerusakan">Kerusakan</option>
                                <option value="kebersihan">Kebersihan</option>
                                <option value="keamanan">Keamanan</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="5" required></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="foto" class="form-label">Foto (Opsional)</label>
                            <input class="form-control" type="file" id="foto" name="foto" accept="image/*">
                            <small class="text-muted">Format: jpeg, png, jpg, gif (max: 2MB)</small>
                        </div>

                        <button type="submit" class="btn btn-primary">Kirim Pengaduan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
