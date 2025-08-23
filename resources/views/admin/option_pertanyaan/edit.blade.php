@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Jawaban Pertanyaan</h6>
                    {{-- <div class="section-header-breadcrumb">
                        <div class="breadcrumb-item active"><a href="#">Master Data</a></div>
                        <div class="breadcrumb-item"><a href="#">Data Jawaban Pertanyaan</a></div>
                        <div class="breadcrumb-item">Edit Data</div>
                    </div> --}}
                    {{-- </div> --}}

                    <h6>Pertanyaan :
                        {{ $question->question_text ?: 'Belum terisi' }}</h6><br>

                    <div class="mb-3">
                        <form action="{{ route('admin.jawaban_pertanyaan.update', $option->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="hidden" class="form-control" id="category_id" name="category_id"
                                placeholder="Masukkan jawaban....." value="{{ $category_id }}">
                            <input type="hidden" class="form-control" id="question_id" name="question_id"
                                placeholder="Masukkan jawaban....." value="{{ $question->id }}">
                            @if ($question->tipe == 'pilihan')
                                <div class="form-group">
                                    <label>Jawaban</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="option_text" name="option_text"
                                            placeholder="Masukkan jawaban....."
                                            value="{{ old('option_text', $option->option_text) }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label>Nilai</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="point" name="point"
                                            placeholder="Masukkan nilai....." value="{{ old('point', $option->point) }}">
                                    </div>
                                </div>
                            @else
                                <div class="form-group">
                                    <label>Nilai</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" id="point" name="point"
                                            placeholder="Masukkan nilai....." value="{{ old('point', $option->point) }}">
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
        </section>
    @endsection
