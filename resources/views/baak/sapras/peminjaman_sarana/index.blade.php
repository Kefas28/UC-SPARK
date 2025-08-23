@extends('baak.layouts.main')

@section('content-baak')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded p-4 mb-4">
                <h5 class="mb-3">Export Laporan Peminjaman Sarana</h5>
                <form method="GET" action="{{ route('baak.peminjaman.sarana.export') }}" class="row g-3">
                    <div class="col-md-3">
                        <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required>
                    </div>
                    <div class="col-md-3">
                        <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                        <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required>
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" name="export_type" value="pdf" class="btn btn-danger me-2">
                            <i class="fas fa-file-pdf"></i> Cetak PDF
                        </button>
                        <button type="submit" name="export_type" value="excel" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Cetak Excel
                        </button>
                    </div>
                </form>
            </div>
            
            <h5 class="mb-4">Daftar Peminjaman Sarana</h5>
            <a href="{{ route('baak.peminjaman.sarana.create') }}" class="btn btn-outline-primary mb-2">Tambah
                Peminjaman</a>
            <div class="table-responsive">
                <table id="example" class="table table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Peminjam</th>
                            <th>Ruang</th>
                            <th>Jenis Sarana</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Status Verifikasi</th>
                            <th>Status Peminjaman</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman_saranas as $peminjaman_sarana)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $peminjaman_sarana->kode }}</td>
                                <td>{{ $peminjaman_sarana->nama_peminjam }}</td>
                                <td>{{ $peminjaman_sarana->sarana->ruang->nama ?? '-' }}</td>
                                <td>{{ $peminjaman_sarana->sarana->jenisSarana->nama ?? '-' }}</td>
                                <td>{{ $peminjaman_sarana->tgl_peminjaman }}</td>
                                <td>
                                    @if ($peminjaman_sarana->status_verifikasi === 'pending')
                                        <!-- Gunakan form terpisah untuk setiap aksi -->
                                        <div class="d-flex gap-2">
                                            <!-- Form Setujui -->
                                            <form id="approveForm{{ $peminjaman_sarana->id }}"
                                                action="{{ route('baak.peminjaman.sarana.verifikasi', $peminjaman_sarana->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="hidden" name="status_verifikasi" value="disetujui">
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-check"></i> Setujui
                                                </button>
                                            </form>

                                            <!-- Button Tolak dengan Modal -->
                                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal"
                                                data-bs-target="#rejectionModal{{ $peminjaman_sarana->id }}">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        </div>

                                        <!-- Modal Penolakan dengan Form Terpisah -->
                                        <div class="modal fade" id="rejectionModal{{ $peminjaman_sarana->id }}"
                                            tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form
                                                        action="{{ route('baak.peminjaman.sarana.verifikasi', $peminjaman_sarana->id) }}"
                                                        method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="hidden" name="status_verifikasi" value="ditolak">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Alasan Penolakan</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <textarea name="alasan_penolakan" class="form-control" required></textarea>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Batal</button>
                                                            <button type="submit" class="btn btn-danger">Konfirmasi
                                                                Penolakan</button>
                                                        </div>
                                                </div>
                                            </div>
                                        </div>
                                        </form>
                                    @else
                                        <span
                                            class="badge bg-{{ $peminjaman_sarana->status_verifikasi === 'disetujui' ? 'success' : 'danger' }}">
                                            {{ ucfirst($peminjaman_sarana->status_verifikasi) }}
                                        </span>
                                        @if ($peminjaman_sarana->alasan_penolakan)
                                            <!-- Tombol Info -->
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                data-bs-target="#alasanModal{{ $peminjaman_sarana->id }}">
                                                <i class="fas fa-info-circle"></i>
                                            </button>

                                            <!-- Modal Info Alasan -->
                                            <div class="modal fade" id="alasanModal{{ $peminjaman_sarana->id }}"
                                                tabindex="-1">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Alasan Penolakan</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            {{ $peminjaman_sarana->alasan_penolakan }}
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Tutup</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </td>


                                <td>{{ ucfirst($peminjaman_sarana->status_peminjaman) }}</td>
                                <td>
                                    <a href="{{ route('baak.peminjaman.sarana.show', $peminjaman_sarana->id) }}"
                                        class="btn btn-info btn-sm">Info</a>

                                    @if ($peminjaman_sarana->status_verifikasi == 'disetujui')
                                        @if ($peminjaman_sarana->status_peminjaman == 'menunggu')
                                            <form class="delete-form"
                                                action="{{ route('baak.peminjaman.sarana.destroy', $peminjaman_sarana->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
                                            </form>
                                        @elseif ($peminjaman_sarana->status_peminjaman == 'berlangsung')
                                            <form id="finishForm{{ $peminjaman_sarana->id }}"
                                                action="{{ route('baak.peminjaman.sarana.selesai', $peminjaman_sarana->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="fas fa-check"></i> Selesai
                                                </button>
                                            </form>
                                        @endif
                                    @endif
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
