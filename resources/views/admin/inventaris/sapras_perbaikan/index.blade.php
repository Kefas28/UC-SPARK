@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h2 class="mb-4">Sarana dalam Perbaikan</h2>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Sarana</th>
                                <th>Kode</th>
                                <th>Tanggal Inventarisir</th>
                                <th>Tanggal Rusak</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>


                            @foreach ($saranas as $sarana)
                                @php
                                    $latestPerbaikan = $sarana->perbaikan->first(); // Ambil perbaikan terbaru
                                @endphp

                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $sarana->jenisSarana->nama }}</td>
                                    <td>
                                        {{ optional($sarana->ruang->gedung->kampus)->kode .
                                            '.' .
                                            optional($sarana->ruang->gedung)->kode .
                                            '.' .
                                            optional($sarana->ruang)->kode .
                                            '.' .
                                            \Carbon\Carbon::parse($sarana->tanggal_perolehan)->format('y') .
                                            '.' .
                                            optional($sarana->jenissarana->kategorisarana)->kode .
                                            optional($sarana->jenissarana)->kode .
                                            '.' .
                                            $sarana->kode }}
                                    </td>
                                    <td>
                                        {{ optional($sarana->inventarisir->first())->tanggal_pemeriksaan ?? '-' }}
                                    </td>

                                    <td>
                                        {{ optional($sarana->perbaikan->first())->tanggal_rusak ?? '-' }}
                                    </td>

                                    <td>
                                        @if ($latestPerbaikan)
                                            {{ $latestPerbaikan->status }}
                                        @else
                                            Belum diperbaiki
                                        @endif
                                    </td>
                                    <td>
                                        @if (!$latestPerbaikan || $latestPerbaikan->status === 'selesai')
                                            <button class="btn btn-warning" data-bs-toggle="modal"
                                                data-bs-target="#repairModal{{ $sarana->id }}">
                                                Ajukan Perbaikan
                                            </button>
                                            <form action="{{ route('sapras.discard', $sarana->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-danger">Buang</button>
                                            </form>
                                        @elseif ($latestPerbaikan->status === 'proses')
                                            <button class="btn btn-success" data-bs-toggle="modal"
                                                data-bs-target="#completeModal{{ $sarana->id }}">
                                                Selesaikan
                                            </button>
                                            <button class="btn btn-danger" data-bs-toggle="modal"
                                                data-bs-target="#notFixedModal{{ $sarana->id }}">
                                                Tidak Bisa Diperbaiki
                                            </button>
                                        @endif
                                    </td>
                                </tr>

                                <!-- Modal Perbaikan -->
                                <div class="modal fade" id="repairModal{{ $sarana->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('sapras.repair', $sarana->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Perbaiki {{ $sarana->jenisSarana->nama }}</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label class="form-label">Tanggal Rusak</label>
                                                        <input type="date" class="form-control" name="tanggal_rusak"
                                                            required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Vendor Perbaikan</label>
                                                        <input type="text" class="form-control" name="vendor" required>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tanggal Mulai</label>
                                                        <input type="date" class="form-control" name="tanggal_mulai"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-primary">Mulai Perbaikan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Selesai Perbaikan -->
                                <div class="modal fade" id="completeModal{{ $sarana->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('sapras.complete', $sarana->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="selesai">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Sarana Bisa Diperbaiki</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">

                                                    <div class="mb-3">
                                                        <label class="form-label">Catatan</label>
                                                        <textarea class="form-control" name="catatan" required></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tanggal Selesai</label>
                                                        <input type="date" class="form-control" name="tanggal_selesai"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-success">Selesai</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>

                                <!-- Modal Tidak Dapat Diperbaiki -->
                                <div class="modal fade" id="notFixedModal{{ $sarana->id }}" tabindex="-1"
                                    aria-hidden="true">
                                    <div class="modal-dialog">
                                        <form action="{{ route('sapras.complete', $sarana->id) }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="status" value="tidak dapat diperbaiki">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Sarana Tidak Dapat Diperbaiki</h5>
                                                    <button type="button" class="btn-close"
                                                        data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">

                                                    <div class="mb-3">
                                                        <label class="form-label">Catatan</label>
                                                        <textarea class="form-control" name="catatan" required></textarea>
                                                    </div>
                                                    <div class="mb-3">
                                                        <label class="form-label">Tanggal Selesai</label>
                                                        <input type="date" class="form-control" name="tanggal_selesai"
                                                            required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="submit" class="btn btn-danger">Tandai Rusak</button>
                                                </div>
                                            </div>
                                        </form>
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
