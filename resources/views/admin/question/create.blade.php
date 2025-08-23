@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h1>Tambah Data Pertanyaan</h1>
                    {{-- <div class="section-header-breadcrumb">
                        <div class="breadcrumb-item active"><a href="#">Pertanyaan</a></div>
                        <div class="breadcrumb-item">Tambah Data</div>
                    </div> --}}
                    <br>
                    <div class="card-body">
                        <form action="{{ route('admin.pertanyaan.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="category_id" value="{{ $category->id }}">

                            <div class="form-group">
                                <label>Pertanyaan</label>
                                <input type="text" class="form-control" name="question_text"
                                    placeholder="Masukkan pertanyaan.....">
                            </div>

                            <div class="form-group">
                                <label>Periode</label>
                                <select class="form-control" name="periode_id" id="periode_id">
                                    @foreach ($periode as $periode)
                                        <option value="{{ $periode->id }}">
                                            {{ $periode->tahun_akademik . ' - ' . $periode->semester }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Tipe Jawaban</label>
                                <select class="form-control" name="tipe" id="tipe">
                                    <option value="">Pilih Tipe Jawaban</option>
                                    <option value="jawaban">Jawaban Singkat</option>
                                    <option value="pilihan">Pilihan</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('admin.pertanyaan', $category->id) }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </section>
    </div>
@endsection
