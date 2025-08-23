@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Jenis Sarana</h5>
                <a href="{{ route('jenis_sarana.create') }}" class="btn btn-outline-primary mb-2">Tambah Jenis Sarana</a>
                
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Nama</th>
                                <th scope="col">Kode</th>
                                <th scope="col">Kategori</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jenisSaranas as $jenisSarana)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $jenisSarana->nama }}</td>
                                    <td>{{ $jenisSarana->kategoriSarana->kode . $jenisSarana->kode }}</td>
                                    <td>{{ $jenisSarana->kategoriSarana->nama }}</td>
                                    <td>
                                        {{-- <a href="{{ route('jenis_sarana.show', $jenisSarana->id) }}"
                                            class="btn btn-info btn-sm">Lihat</a> --}}
                                        <a href="{{ route('jenis_sarana.edit', $jenisSarana->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('jenis_sarana.destroy', $jenisSarana->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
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
