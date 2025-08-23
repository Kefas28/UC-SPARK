@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h1>Edit Jawaban Pertanyaan</h1>
                    {{-- <div class="section-header-breadcrumb">
                        <div class="breadcrumb-item active"><a href="#">Master Data</a></div>
                        <div class="breadcrumb-item"><a href="#">Data Kinerja Penunjang</a></div>
                        <div class="breadcrumb-item">Edit Data</div>
                    </div> --}}
                </div>

                <div class="section-body">

                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <h6 style="margin-left: 25px; margin-top: 20px;">Pertanyaan :
                                    {{ $question->question_text ?: 'Belum terisi' }}</h6>
                                <div class="card-body">
                                    <form action="{{ route('admin.jawaban_pertanyaan.update', $option->id) }}"
                                        method="POST">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" class="form-control" id="question_id" name="question_id"
                                            placeholder="Masukkan jawaban....." value="{{ $question->id }}">
                                        <div class="form-group">
                                            <label>Jawaban</label>
                                            <div class="input-group">
                                                <input type="text" class="form-control" id="option_text"
                                                    name="option_text" placeholder="Masukkan jawaban....."
                                                    value="{{ old('option_text', $option->option_text) }}">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label>Nilai</label>
                                            <div class="input-group">
                                                <input type="number" class="form-control" id="point" name="point"
                                                    placeholder="Masukkan nilai....."
                                                    value="{{ old('point', $option->point) }}">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-primary">Simpan</button>
                                        <a href="{{ route('admin.jawaban_pertanyaan', $question->id) }}"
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

