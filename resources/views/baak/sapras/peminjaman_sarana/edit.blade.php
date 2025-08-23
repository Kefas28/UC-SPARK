@extends('baak.layouts.main')

@section('content-baak')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Edit Peminjaman Sarana</h6>
                    <form action="{{ route('baak.peminjaman.sarana.update', $peminjaman_sarana->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            <input type="text" class="form-control" id="kode" name="kode"
                                value="{{ old('kode', $peminjaman_sarana->kode) }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="nama_peminjam" class="form-label">Nama Peminjam</label>
                            <input type="text" class="form-control" id="nama_peminjam" name="nama_peminjam"
                                value="{{ old('nama_peminjam', $peminjaman_sarana->nama_peminjam) }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="tgl_peminjaman" class="form-label">Tanggal Peminjaman</label>
                            <input type="date" class="form-control" id="tgl_peminjaman" name="tgl_peminjaman"
                                value="{{ old('tgl_peminjaman', $peminjaman_sarana->tgl_peminjaman) }}" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="status_verifikasi" class="form-label">Status Verifikasi</label>
                            <div>
                                @if ($peminjaman_sarana->status_verifikasi == 'pending')
                                    <button type="submit" name="status_verifikasi" value="disetujui"
                                        class="btn btn-success">Disetujui</button>
                                    <button type="submit" name="status_verifikasi" value="ditolak"
                                        class="btn btn-danger">Ditolak</button>
                                @else
                                    <input type="text" class="form-control"
                                        value="{{ ucfirst($peminjaman_sarana->status_verifikasi) }}" readonly>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="status_peminjaman" class="form-label">Status Peminjaman</label>
                            <div>
                                @if ($peminjaman_sarana->status_peminjaman == 'berlangsung')
                                    <button type="submit" name="status_peminjaman" value="selesai"
                                        class="btn btn-primary">Selesai</button>
                                @else
                                    <input type="text" class="form-control"
                                        value="{{ ucfirst($peminjaman_sarana->status_peminjaman) }}" readonly>
                                @endif
                            </div>
                        </div>

                        <a href="{{ route('baak.peminjaman.sarana.index') }}" class="btn btn-secondary">Kembali</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
