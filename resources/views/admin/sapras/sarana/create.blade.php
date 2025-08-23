@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Tambah Sarana Baru</h6>
                    <form action="{{ route('sarana.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label>Periode (Aktif)</label>
                            <input type="text" class="form-control" value="{{ $periodeAktif->tahun_akademik }}" readonly>
                            <input type="hidden" name="periode_id" value="{{ $periodeAktif->id }}">
                        </div>


                        <div class="mb-3">
                            <label for="ruang_id">Ruang</label>
                            <select name="ruang_id" id="ruang_id" class="form-control">
                                <option value="">Pilih Ruang</option>
                                @foreach ($ruangs as $ruang)
                                    <option value="{{ $ruang->id }}">{{ $ruang->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="jenis_sarana_id">Jenis Sarana</label>
                            <select name="jenis_sarana_id" id="jenis_sarana_id" class="form-control">
                                <option value="">Pilih Jenis Sarana</option>
                                @foreach ($jenisSaranas as $jenisSarana)
                                    <option value="{{ $jenisSarana->id }}">{{ $jenisSarana->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="merk_tipe_detil">Merk/Tipe/Detil</label>
                            <input type="text" name="merk_tipe_detil" id="merk_tipe_detil" class="form-control"
                                value="{{ old('merk_tipe_detil') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah">Jumlah</label>
                            <input type="number" name="jumlah" id="jumlah" class="form-control"
                                value="{{ old('jumlah') }}" required min="1">
                        </div>

                        <div class="mb-3">
                            <label for="satuan">Satuan</label>
                            <input type="text" name="satuan" id="satuan" class="form-control"
                                value="{{ old('satuan') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_perolehan">Tanggal Perolehan</label>
                            <input type="date" name="tanggal_perolehan" id="tanggal_perolehan" class="form-control"
                                value="{{ old('tanggal_perolehan') }}">
                        </div>

                        <div class="mb-3">
                            <label for="kondisi">Kondisi</label>
                            <input type="text" name="kondisi" id="kondisi" class="form-control"
                                value="{{ old('kondisi') }}" required>
                        </div>

                        <button type="submit" class="btn btn-primary">Tambah Sarana</button>
                        <a href="{{ route('sarana.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
