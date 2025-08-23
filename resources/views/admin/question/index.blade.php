@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Pertanyaan untuk {{ $category->name }}</h5>

                <form method="GET" class="form-inline">
                    <select name="periode" class="form-control mr-2">
                        <option value="">Periode</option>
                        @foreach ($periodes as $periode)
                            <option value="{{ $periode->id }}" {{ request('periode') == $periode->id ? 'selected' : '' }}>
                                {{ $periode->tahun_akademik }} - {{ $periode->semester }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary">Filter</button>
                </form>

                <br>
                <a href="{{ route('admin.pertanyaan.create', $category->id) }}" class="btn btn-primary ml-auto">Tambah
                    Pertanyaan</a>
                <br></br>

                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>Pertanyaan</th>
                                <th>Periode</th>
                                <th>Tipe</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($questions as $question)
                                <tr>
                                    <td>
                                        <a href="{{ route('admin.jawaban_pertanyaan', [$category->id, $question->id]) }}">
                                            {{ $question->question_text }}
                                        </a>
                                    </td>
                                    <td>{{ $question->periode->tahun_akademik }}</td>
                                    <td>{{ ucfirst($question->type) }}</td>
                                    <td>
                                        <a href="{{ route('admin.pertanyaan.edit', [$category->id, $question->id]) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form
                                            action="{{ route('admin.pertanyaan.destroy', [$category->id, $question->id]) }}"
                                            method="POST" style="display:inline"
                                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus kategori ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endsection
