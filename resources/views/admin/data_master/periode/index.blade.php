<!-- resources/views/admin/periode/index.blade.php -->
@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Daftar Periode Akademik</h5>
                <a href="{{ route('periode.create') }}" class="btn btn-outline-primary mb-2">Tambah Periode</a>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Semester</th>
                                <th>Tahun Akademik</th>
                                <th>Mulai</th>
                                <th>Selesai</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($periodes as $key => $periode)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ ucfirst($periode->semester) }}</td>
                                    <td>{{ $periode->tahun_akademik }}</td>
                                    <td>{{ $periode->mulai }}</td>
                                    <td>{{ $periode->selesai }}</td>
                                    <td>
                                        <span class="badge bg-{{ $periode->status === 'aktif' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($periode->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <a href="{{ route('periode.edit', $periode->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form action="{{ route('periode.destroy', $periode->id) }}" method="POST"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
