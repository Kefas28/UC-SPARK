@extends('dosen.layouts.main')

@section('content-dosen')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Buat Saran/Masukan Baru</h6>
                    <form action="{{ route('saran-dosen.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Saran/Masukan</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori" name="kategori" required>
                                <option value="peminjaman">Peminjaman</option>
                                <option value="pelayanan">Pelayanan</option>
                                <option value="fasilitas">Fasilitas</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="isi" class="form-label">Isi Saran/Masukan</label>
                            <textarea class="form-control" id="isi" name="isi" rows="5" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Kirim Saran</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
