@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Kampus</h5>
                <a href="{{ route('kampus.create') }}" class="btn btn-outline-primary mb-2">Tambah Kampus</a>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Kode</th>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Alamat</th>
                                <th scope="col">Luas Tanah</th>
                                <th scope="col">Gambar</th>
                                <th scope="col">Status Kondisi</th>
                                <th scope="col">Status Mahasiswa</th>
                                <th scope="col">Status Dosen</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kampus as $kmps)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $kmps->kode }}</td>
                                    <td>{{ $kmps->lokasi }}</td>
                                    <td>{{ $kmps->alamat }}</td>
                                    <td>{{ number_format($kmps->luas_tanah) }} m<sup>2</sup></td>
                                    <td>
                                        @if ($kmps->gambar)
                                            <div class="w-24 h-24 overflow-hidden rounded-lg shadow border">
                                                <img src="{{ $kmps->gambar ? asset($kmps->gambar) : asset('images/default-building.png') }}"
                                                    alt="Gambar Kampus" class="w-100 h-100 object-cover" />
                                            </div>
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>
                                    <td>{{ ucfirst($kmps->status_kondisi) }}</td>
                                    <td>{{ ucfirst($kmps->status_mahasiswa) }}</td>
                                    <td>{{ ucfirst($kmps->status_dosen) }}</td>
                                    <td>
                                        <a href="{{ route('kampus.edit', $kmps->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('kampus.destroy', $kmps->id) }}" method="POST"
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
