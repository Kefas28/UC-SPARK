@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Daftar Gedung</h5>
                <a href="{{ route('gedung.create') }}" class="btn btn-outline-primary mb-2">Tambah Gedung</a>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Kode</th>
                                <th scope="col">Nama Gedung</th>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Lantai</th>
                                <th scope="col">Gambar</th>
                                <th scope="col">Status Kondisi</th>
                                <th scope="col">Status Mahasiswa</th>
                                <th scope="col">Status Dosen</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($gedungs as $gedung)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $gedung->kampus->kode . '.' . $gedung->kode }}</td>
                                    <td>{{ $gedung->nama }}</td>
                                    <td>{{ $gedung->lokasi }}</td>
                                    <td>{{ $gedung->lantai }}</td>
                                    <td>
                                        @if ($gedung->gambar)
                                            <div class="w-24 h-24 overflow-hidden rounded-lg shadow border">
                                                <img src="{{ $gedung->gambar ? asset($gedung->gambar) : asset('images/default-building.png') }}"
                                                    alt="Gambar Gedung" class="w-100 h-100 object-cover" />
                                            </div>
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>
                                    <td>{{ ucfirst($gedung->status_kondisi) }}</td>
                                    <td>{{ ucfirst($gedung->status_mahasiswa) }}</td>
                                    <td>{{ ucfirst($gedung->status_dosen) }}</td>
                                    <td>
                                        <a href="{{ route('gedung.edit', $gedung->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('gedung.destroy', $gedung->id) }}" method="POST"
                                            style="display: inline;">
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
