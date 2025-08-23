@extends('admin.layouts.main')

@section('content-admin')
    <div class="container">
        <h1 class="mb-4">Laporan Hasil Penilaian Mahasiswa</h1>

        <div class="row mb-4">
            <div class="col-md-6">
                <h4>Total Responden: {{ $totalRespondents }}</h4>
            </div>
            <div class="col-md-6">
                <h4>Total Pertanyaan: {{ $totalQuestions }}</h4>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="thead-dark">
                    <tr>
                        <th>Pertanyaan</th>
                        <th>Opsi 1</th>
                        <th>Opsi 2</th>
                        <th>Opsi 3</th>
                        <th>Opsi 4</th>
                        <th>Opsi 5</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reportData as $questionId => $data)
                        <tr>
                            <td>{{ $data['question_text'] }}</td>
                            @foreach ($data['responses'] as $response)
                                <td>{{ $response }} ({{ number_format($data['percentages'][$loop->index], 2) }}%)</td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
