@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Peminjaman Sarana</h5>
                <div class="col-sm-12">
                    <div class="bg-light rounded p-4 mb-4">
                        <h6 class="mb-4">Ajukan Peminjaman Sarana</h6>
                        <p>Anda dapat mengajukan peminjaman sarana di sini.</p>
                        <button type="button" class="btn btn-primary"
                            onclick="window.location='{{ route('mahasiswa.peminjaman.sarana.create') }}'">Ajukan
                            Peminjaman</button>

                    </div>
                </div>
                <div class="table-responsive"> <!-- Tambahkan class table-responsive -->
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Kode</th>
                                <th scope="col">Tanggal Peminjaman</th>
                                <th scope="col">Nama Peminjam</th>
                                <th scope="col">NIM</th>
                                <th scope="col">Semester</th>
                                <th scope="col">Prodi</th>
                                <th scope="col">Kontak</th>
                                <th scope="col">Nama Sarana</th>
                                <th scope="col">Keterangan Kegiatan</th>
                                <th scope="col">Waktu Peminjaman</th>
                                <th scope="col">Waktu Pengembalian</th>
                                <th scope="col">Status Verifikasi</th>
                                <th scope="col">Status Peminjaman</th>
                                {{-- <th scope="col">Action</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjaman_saranas as $peminjaman_sarana)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $peminjaman_sarana->kode }}</td>
                                    <td>{{ $peminjaman_sarana->tgl_peminjaman }}</td>
                                    <td>{{ $peminjaman_sarana->nama_peminjam }}</td>
                                    <td>{{ $peminjaman_sarana->nim }}</td>
                                    <td>{{ $peminjaman_sarana->semester }}</td>
                                    <td>{{ $peminjaman_sarana->prodi }}</td>
                                    <td>{{ $peminjaman_sarana->kontak }}</td>
                                    <td>{{ $peminjaman_sarana->sarana->nama_jenis_barang }}</td>
                                    <td>{{ $peminjaman_sarana->keterangan_kegiatan }}</td>
                                    <td>{{ $peminjaman_sarana->waktu_peminjaman }}</td>
                                    <td>{{ $peminjaman_sarana->waktu_pengembalian }}</td>
                                    <td>{{ $peminjaman_sarana->status_verifikasi }}</td>
                                    <td>{{ $peminjaman_sarana->status_peminjaman }}</td>
                                    {{-- <td>
                                        <a href="{{ route('peminjaman.sarana.show', $peminjaman_sarana->id) }}"
                                            class="btn btn-info btn-sm">Lihat</a>
                                        <a href="{{ route('peminjaman.sarana.edit', $peminjaman_sarana->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('peminjaman.sarana.destroy', $peminjaman_sarana->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                        </form>
                                    </td> --}}
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
