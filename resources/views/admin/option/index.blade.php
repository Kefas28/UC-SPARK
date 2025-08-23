@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Jawaban</h5>
                {{-- <div class="section-header-breadcrumb">
                        <div class="breadcrumb-item"><a href="/admin/pertanyaan_atasan">Pertanyaan</a></div>
                        <div class="breadcrumb-item active"><a href="#">Data Dosen</a></div>
                        <div class="breadcrumb-item">Penilaian Atasan</div>
                    </div> --}}
            </div>

            <div class="section-body">

                <div class="row">
                    <div class="col-12">
                        <div class="card">

                            <h6 style="margin-left: 25px; margin-top: 20px;">Pertanyaan :
                                {{ $question->question_text ?: 'Belum terisi' }}</h6>

                            <div class="card-header">
                                <a href="{{ route('admin.jawaban_pertanyaan.create', $question->id) }}"
                                    class="btn btn-primary">Tambah Data</a>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="table table-striped" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th class="text-center">
                                                    No
                                                </th>
                                                <th>Pertanyaan</th>
                                                <th>Jawaban</th>
                                                <th>Nilai</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($options as $dt)
                                                <tr>
                                                    <td class="text-center">{{ $loop->index + 1 }}.</td>
                                                    <td>{{ $dt->question_id->question_text ?: 'Belum terisi' }}</td>
                                                    <td>{{ $dt->option_text ?: 'Belum terisi' }}</td>
                                                    <td>{{ $dt->point ?: 'Belum terisi' }}</td>
                                                    <td>
                                                        <div class="btn-group btn-group-sm">
                                                            <a href="{{ route('admin.jawaban_pertanyaan.edit', $dt->id) }}"
                                                                class="btn btn-icon btn-primary"><i
                                                                    class="fas fa-edit"></i></a>
                                                            <form
                                                                action="{{ route('admin.jawaban_pertanyaan.destroy', $dt->id) }}"
                                                                method="POST">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit"
                                                                    onclick="javascript: return confirm('Apakah anda yakin ingin menghapus data ini ?')"
                                                                    class="btn btn-icon btn-primary ms-3">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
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
    </div>
@endsection
