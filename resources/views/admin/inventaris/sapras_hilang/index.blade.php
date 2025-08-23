@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h3>Daftar Barang Hilang</h3>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Sarana</th>
                                <th>Lokasi</th>
                                <th>Tanggal Pemeriksaan</th>
                                <th>Tanggal Hilang</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($hilangs as $key => $hilang)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $hilang->sarana->jenisSarana->nama ?? '-' }}</td>
                                    <td>{{ $hilang->sarana->ruang->nama ?? '-' }}</td>
                                    <td>{{ $hilang->inventarisir->tanggal_pemeriksaan ?? '-' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalTanggal{{ $hilang->id }}">
                                            {{ $hilang->tanggal_hilang ?? 'Tambah Tanggal' }}
                                        </button>
                                    </td>
                                    <td>
                                        <form action="{{ route('hilang.destroy', $hilang->id) }}" method="POST"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>

                                </tr>

                                <!-- Modal Tambah/Edit Tanggal -->
                                <div class="modal fade" id="modalTanggal{{ $hilang->id }}" tabindex="-1"
                                    aria-labelledby="modalLabel{{ $hilang->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalLabel{{ $hilang->id }}">Ubah Tanggal
                                                    Hilang
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('hilang.update', $hilang->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-body">
                                                    <label for="tanggal_hilang" class="form-label">Tanggal Hilang</label>
                                                    <input type="date" name="tanggal_hilang" class="form-control"
                                                        value="{{ $hilang->tanggal_hilang ?? '' }}" required>

                                                    <label for="keterangan" class="form-label mt-2">Keterangan</label>
                                                    <textarea name="keterangan" class="form-control" rows="3" required>{{ $hilang->keterangan ?? '' }}</textarea>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                    <button type="button" class="btn btn-secondary"
                                                        data-bs-dismiss="modal">Tutup</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
