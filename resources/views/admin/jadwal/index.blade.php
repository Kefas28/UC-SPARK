@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Daftar Jadwal Perkuliahan</h5>
                <a href="{{ route('jadwal.create') }}" class="btn btn-outline-primary mb-2">Tambah Data</a>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Kode</th>
                                <th>Mata Kuliah</th>
                                <th>Dosen</th>
                                <th>Kelas</th>
                                <th>Jam Mulai</th>
                                <th>Jam Selesai</th>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th>Ruang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($jadwalPerkuliahans as $key => $jadwal)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $jadwal->kode }}</td>
                                    <td>{{ $jadwal->mata_kuliah }}</td>
                                    <td>{{ $jadwal->dosen }}</td>
                                    <td>{{ $jadwal->kelas }}</td>
                                    <td>{{ $jadwal->jam_mulai }}</td>
                                    <td>{{ $jadwal->jam_selesai }}</td>
                                    <td>{{ $jadwal->tanggal }}</td>
                                    <td>{{ $jadwal->hari }}</td>
                                    <td>{{ $jadwal->ruang->nama }}</td>
                                    <td>
                                        <a href="{{ route('jadwal.edit', $jadwal->id) }}"
                                            class="btn btn-sm btn-primary">Edit</a>
                                        <form method="POST" action="{{ route('jadwal.destroy', $jadwal->id) }}"
                                            style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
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
