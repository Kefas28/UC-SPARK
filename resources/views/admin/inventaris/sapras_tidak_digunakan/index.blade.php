@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h3>Daftar Barang Tidak Dapat Digunakan</h3>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Sarana</th>
                                <th>Lokasi</th>
                                <th>Tanggal Inventarisir</th>
                                <th>Tanggal Tidak Digunakan</th>
                                {{-- <th>Aksi</th> --}}
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tidakDigunakan as $key => $item)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $item->sarana->jenisSarana->nama ?? '-' }}</td>
                                    <td>{{ $item->sarana->ruang->nama ?? '-' }}</td>
                                    <td>{{ $item->inventarisir->tanggal_pemeriksaan ?? '-' }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                                            data-bs-target="#modalTanggal{{ $item->id }}">
                                            {{ $item->tanggal_tidak_digunakan ?? 'Tambah Tanggal' }}
                                        </button>
                                    </td>
                                    {{-- <td>
                                    <form action="{{ route('tidak_digunakan.destroy', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td> --}}
                                </tr>

                                <!-- Modal Tambah/Edit Tanggal Tidak Digunakan -->
                                <div class="modal fade" id="modalTanggal{{ $item->id }}" tabindex="-1"
                                    aria-labelledby="modalLabel{{ $item->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="modalLabel{{ $item->id }}">Ubah Tanggal
                                                    Tidak
                                                    Digunakan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <form action="{{ route('tidak_digunakan.update', $item->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="mb-3">
                                                        <label for="tanggal_tidak_digunakan" class="form-label">Tanggal
                                                            Tidak
                                                            Digunakan</label>
                                                        <input type="date" name="tanggal_tidak_digunakan"
                                                            class="form-control"
                                                            value="{{ $item->tanggal_tidak_digunakan ?? '' }}" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label for="keterangan" class="form-label">Keterangan</label>
                                                        <textarea name="keterangan" class="form-control" rows="3">{{ $item->keterangan ?? '' }}</textarea>
                                                    </div>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </form>
                                            </div>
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
