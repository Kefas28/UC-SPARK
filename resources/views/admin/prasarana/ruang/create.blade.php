@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Buat Ruang Baru</h6>
                    <form action="{{ route('ruang.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="gedung_id"
                            value=" @foreach ($gedungs as $g){{ $g->id }} @endforeach">
                        <input type="hidden" name="kampus_id"
                            value=" @foreach ($kampus as $k){{ $k->id }} @endforeach">

                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="kode" name="kode">
                        </div>
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Ruang</label>
                            <input type="text" class="form-control" id="nama" name="nama">
                        </div>

                        <div class="mb-3">
                            <label for="gedung_id" class="form-label">Nama Gedung</label>
                            <select class="form-select" id="gedung_id" name="gedung_id">
                                @foreach ($gedungs as $g)
                                    <option value="{{ $g->id }}">{{ $g->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Ubah select untuk kampus -->
                        <div class="mb-3">
                            <label for="kampus_id" class="form-label">Kampus</label>
                            <select class="form-select" id="kampus_id" name="kampus_id">
                                @foreach ($kampus as $k)
                                    <option value="{{ $k->id }}">{{ $k->lokasi }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">Kapasitas</label>
                            <input type="number" class="form-control" id="kapasitas" name="kapasitas">
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Gambar Ruang</label>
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
                        <button type="submit" class="btn btn-primary">Tambah Ruang</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
