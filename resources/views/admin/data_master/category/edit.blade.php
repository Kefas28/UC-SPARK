@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h1>Edit Kategori</h1>
                    {{-- <div class="section-header-breadcrumb">
                        <div class="breadcrumb-item active"><a href="#">Master Data</a></div>
                        <div class="breadcrumb-item"><a href="/admin/category">Data Kategori</a></div>
                        <div class="breadcrumb-item">Edit Data</div>
                    </div> --}}
                    <br>
                    <div class="card-body">
                        <form action="{{ route('category.update', $data->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <div class="form-group">
                                <label>Nama</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Masukkan Nama....." value="{{ old('name', $data->name) }}">
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select class="form-control" name="status" id="status">
                                    <option value="aktif" {{ $data->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="nonaktif" {{ $data->status == 'nonaktif' ? 'selected' : '' }}>Tidak Aktif
                                    </option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="/admin/category" class="btn btn-primary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
