@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h5>Tambah Jawaban</h5>
                    {{-- <div class="section-header-breadcrumb">
                        <div class="breadcrumb-item active"><a href="#">Pertanyaan</a></div>
                        <div class="breadcrumb-item"><a href="#">Jawaban</a></div>
                        <div class="breadcrumb-item">Tambah Jawaban</div>
                    </div> --}}
                    <br>
                    <div class="mb-3">

                        <h6>Pertanyaan :
                            {{ $question->question_text ?: 'Belum terisi' }}</h6><br>

                        <div class="card-body">
                            <form action="/admin/jawaban_pertanyaan" method="POST">
                                @csrf
                                <input type="hidden" class="form-control" id="category_id" name="category_id"
                                    placeholder="Masukkan jawaban....." value="{{ $category_id }}">
                                <input type="hidden" class="form-control" id="question_id" name="question_id"
                                    placeholder="Masukkan jawaban....." value="{{ $question->id }}">
                                @if ($question->tipe == 'pilihan')
                                    <div class="form-group">
                                        <label>Jawaban</label>
                                        <div class="input-group">
                                            <input type="text" class="form-control" id="option_text" name="option_text"
                                                placeholder="Masukkan jawaban.....">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label>Nilai</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="point" name="point"
                                                placeholder="Masukkan nilai.....">
                                        </div>
                                    </div>
                                @else
                                    <div class="form-group">
                                        <label>Nilai</label>
                                        <div class="input-group">
                                            <input type="number" class="form-control" id="point" name="point"
                                                placeholder="Masukkan nilai.....">
                                        </div>
                                    </div>
                                @endif

                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('admin.jawaban_pertanyaan', [$category_id, $question->id]) }}"
                                    class="btn btn-primary">Kembali</a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </section>
    </div>
@endsection
