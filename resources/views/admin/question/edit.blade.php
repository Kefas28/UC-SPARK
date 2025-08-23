@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h1>Edit Data Pertanyaan Mahasiswa</h1>
                    {{-- <div class="section-header-breadcrumb">
                        <div class="breadcrumb-item active"><a href="#">Pertanyaan</a></div>
                        <div class="breadcrumb-item"><a href="#">Data Kinerja Penunjang</a></div>
                        <div class="breadcrumb-item">Edit Data</div>
                    </div> --}}
                    <br>
                    <div class="card-body">
                        <form action="{{ route('admin.pertanyaan.update', $question->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" class="form-control" id="category_id" name="category_id"
                                value="{{ $category->id }}">

                            <div class="form-group">
                                <label>Pertanyaan</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="question_text" name="question_text"
                                        value="{{ $question->question_text }}">
                                </div>
                            </div>
                            <div class="form-group">
                                <label>Periode</label>
                                <select class="form-control selectric" name="periode_id" id="periode_id">
                                    @foreach ($periode as $periode)
                                        <option value="{{ $periode->id }}"
                                            {{ $periode->id == $question->periode_id ? 'selected' : '' }}>
                                            {{ $periode->tahun_akademik }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Tipe Jawaban</label>
                                <select class="form-control selectric" name="tipe" id="tipe">
                                    <option value="jawaban" {{ $question->tipe == 'jawaban' ? 'selected' : '' }}>
                                        Jawaban Singkat</option>
                                    <option value="pilihan" {{ $question->tipe == 'pilihan' ? 'selected' : '' }}>
                                        Pilihan</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="/admin/pertanyaan" class="btn btn-primary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        </section>
    </div>
@endsection
