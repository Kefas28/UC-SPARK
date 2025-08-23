@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Tambah Jenis Sarana Baru</h6>
                    <form action="{{ route('jenis_sarana.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="kategori_sarana_id" class="form-label">Kategori Sarana</label>
                            <select class="form-select" id="kategori_sarana_id" name="kategori_sarana_id">
                                <option value="" selected>Pilih Kategori</option>
                                @foreach ($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama</label>
                            <input type="text" class="form-control" id="nama" name="nama" required>
                        </div>
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="kode" name="kode" required>
                        </div>
                        <button type="submit" class="btn btn-primary">Tambah Jenis Sarana</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
