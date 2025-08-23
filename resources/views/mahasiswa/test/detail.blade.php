@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Data Kuisioner Mahasiswa</h5>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item"><a href="/mahasiswa/hasil_penilaian">Data Kuisioner</a></div>
                    <div class="breadcrumb-item">Penilaian Mahasiswa</div>
                </div>
            </div>

            <div class="section-body">

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <a href="/mahasiswa/hasil_penilaian" class="btn btn-primary">Kembali</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table-striped table" id="table-1">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Pertanyaan</th>
                                                <th>Jawaban</th>
                                                <th>Nilai</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($results->questions as $question)
                                                <tr>
                                                    <td>{{ $loop->index + 1 }}.</td>
                                                    <td>{{ $question->question_text }}</td>
                                                    <td>{{ $question->pivot->option_text }}</td>
                                                    <td>{{ $question->pivot->points }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </section>
        </div>
    @endsection
