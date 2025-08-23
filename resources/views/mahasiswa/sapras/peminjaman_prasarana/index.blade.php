@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h5 class="mb-4">Daftar Peminjaman Prasarana</h5>
                    @if ($message = Session::get('success'))
                        <div class="alert alert-success">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table id="example" class="table table-striped" style="width:100%">
                            <thead>
                                <tr>
                                    <th scope="col">No</th>
                                    <th scope="col">Kode</th>
                                    <th scope="col">Tanggal Peminjaman</th>
                                    <th scope="col">Nama Peminjam</th>
                                    <th scope="col">NIM</th>
                                    <th scope="col">Ruang</th>
                                    <th scope="col">Kegiatan</th>
                                    <th scope="col">Hari</th>
                                    <th scope="col">Waktu Peminjaman</th>
                                    <th scope="col">Waktu Pengembalian</th>
                                    <th scope="col">Status Verifikasi</th>
                                    <th scope="col">Alasan Penolakan</th>
                                    <th scope="col">Status Peminjaman</th>
                                    {{-- <th scope="col">Aksi</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peminjaman_prasaranas as $peminjaman)
                                    <tr>
                                        <th scope="row">{{ $loop->iteration }}</th>
                                        <td>{{ $peminjaman->kode }}</td>
                                        <td>{{ $peminjaman->tgl_peminjaman }}</td>
                                        <td>{{ $peminjaman->nama_peminjam }}</td>
                                        <td>{{ $peminjaman->nim }}</td>
                                        <td>{{ $peminjaman->ruang->nama }}</td>
                                        <td>{{ $peminjaman->keterangan_kegiatan }}</td>
                                        <td>{{ $peminjaman->hari }}</td>
                                        <td>{{ $peminjaman->waktu_peminjaman }}</td>
                                        <td>{{ $peminjaman->waktu_pengembalian }}</td>
                                        <td>{{ ucfirst($peminjaman->status_verifikasi) }}</td>
                                        <td>{{ ucfirst($peminjaman->alasan_penolakan) }}</td>
                                        <td>{{ ucfirst($peminjaman->status_peminjaman) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
