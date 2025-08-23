<!-- resources/views/admin/periode/edit.blade.php -->
@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Edit Periode Akademik</h5>
                <form method="POST" action="{{ route('periode.update', $periode->id) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="semester" class="form-label">Semester</label>
                        <select class="form-select" id="semester" name="semester" required>
                            <option value="ganjil" {{ $periode->semester === 'ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="genap" {{ $periode->semester === 'genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="tahun_akademik" class="form-label">Tahun Akademik</label>
                        <input type="text" class="form-control" id="tahun_akademik" name="tahun_akademik"
                            value="{{ $periode->tahun_akademik }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="mulai" name="mulai"
                            value="{{ $periode->mulai }}" required>
                    </div>
                    <div class="mb-3">
                        <label for="selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="selesai" name="selesai"
                            value="{{ $periode->selesai }}" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
@endsection
