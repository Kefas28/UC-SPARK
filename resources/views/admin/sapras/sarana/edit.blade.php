@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Sarana</h6>
                    <form action="{{ route('sarana.update', $sarana->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="kode" name="kode"
                                value="{{ $sarana->kode }}">
                        </div>

                        <div class="mb-3">
                            <label for="ruang_id" class="form-label">Lokasi</label>
                            <select class="form-control" id="ruang_id" name="ruang_id">
                                @foreach ($ruangs as $ruang)
                                    <option value="{{ $ruang->id }}"
                                        {{ $sarana->ruang_id == $ruang->id ? 'selected' : '' }}>
                                        {{ $ruang->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="jenis_sarana_id" class="form-label">Jenis Sarana</label>
                            <select class="form-control" id="jenis_sarana_id" name="jenis_sarana_id">
                                @foreach ($jenisSaranas as $jenisSarana)
                                    <option value="{{ $jenisSarana->id }}"
                                        {{ $sarana->jenis_sarana_id == $jenisSarana->id ? 'selected' : '' }}>
                                        {{ $jenisSarana->nama }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="merk_tipe_detil" class="form-label">Merk/Tipe/Detil</label>
                            <input type="text" class="form-control" id="merk_tipe_detil" name="merk_tipe_detil"
                                value="{{ $sarana->merk_tipe_detil }}">
                        </div>
                        <div class="mb-3">
                            <label for="jumlah" class="form-label">Jumlah</label>
                            <input type="number" class="form-control" id="jumlah" name="jumlah"
                                value="{{ $sarana->jumlah }}">
                        </div>
                        <div class="mb-3">
                            <label for="satuan" class="form-label">Satuan</label>
                            <input type="text" class="form-control" id="satuan" name="satuan"
                                value="{{ $sarana->satuan }}">
                        </div>
                        <div class="mb-3">
                            <label for="kondisi" class="form-label">Kondisi</label>
                            <input type="text" class="form-control" id="kondisi" name="kondisi"
                                value="{{ $sarana->kondisi }}">
                        </div>
                        <div class="mb-3">
                            <label for="tanggal_perolehan" class="form-label">Tanggal Perolehan</label>
                            <input type="date" class="form-control" id="tanggal_perolehan" name="tanggal_perolehan"
                                value="{{ $sarana->tanggal_perolehan }}">
                        </div>
                        <div class="mb-3">
                            <label for="img" class="form-label">Gambar</label>
                            <input type="file" class="form-control" id="img" name="img">
                        </div>
                        <div class="mb-3">
                            <label for="status_kondisi" class="form-label">Status Kondisi</label>
                            <select name="status_kondisi" id="status_kondisi" class="form-control">
                                <option value="baik" {{ $sarana->status_kondisi == 'baik' ? 'selected' : '' }}>Baik
                                </option>
                                <option value="rusak" {{ $sarana->status_kondisi == 'rusak' ? 'selected' : '' }}>Rusak
                                </option>
                                <option value="hilang" {{ $sarana->status_kondisi == 'hilang' ? 'selected' : '' }}>Hilang
                                </option>
                                <option value="tidak digunakan"
                                    {{ $sarana->status_kondisi == 'tidak digunakan' ? 'selected' : '' }}>Tidak Digunakan
                                </option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status_mahasiswa" class="form-label">Status untuk Mahasiswa</label>
                            <select name="status_mahasiswa" id="status_mahasiswa" class="form-control">
                                <option value="bisa dipakai"
                                    {{ $sarana->status_mahasiswa == 'bisa dipakai' ? 'selected' : '' }}>Bisa Dipakai
                                </option>
                                <option value="pending" {{ $sarana->status_mahasiswa == 'pending' ? 'selected' : '' }}>
                                    Pending</option>
                                <option value="tidak bisa dipakai"
                                    {{ $sarana->status_mahasiswa == 'tidak bisa dipakai' ? 'selected' : '' }}>Tidak Bisa
                                    Dipakai</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="status_dosen" class="form-label">Status untuk Dosen</label>
                            <select name="status_dosen" id="status_dosen" class="form-control">
                                <option value="bisa dipakai"
                                    {{ $sarana->status_dosen == 'bisa dipakai' ? 'selected' : '' }}>Bisa Dipakai</option>
                                <option value="pending" {{ $sarana->status_dosen == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="tidak bisa dipakai"
                                    {{ $sarana->status_dosen == 'tidak bisa dipakai' ? 'selected' : '' }}>Tidak Bisa
                                    Dipakai</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
