@extends('baak.layouts.main')

@section('content-baak')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded p-4 mb-4">
                <h5 class="mb-3">Export Laporan Peminjaman Prasarana</h5>
                <form method="GET" action="{{ route('baak.peminjaman.prasarana.export') }}" class="row g-3">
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

            @if ($message = Session::get('success'))
                <div class="alert alert-success">
                    <p>{{ $message }}</p>
                </div>
            @endif
            <div class="table-responsive">
                <table id="example" class="table table-striped" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Peminjam</th>
                            <th>Ruang</th>
                            <th>Tanggal Peminjaman</th>
                            <th>Waktu Peminjaman</th>
                            <th>Waktu Pengembalian</th>
                            <th>Status Verifikasi</th>
                            <th>Status Peminjaman</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman_prasaranas as $peminjaman)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $peminjaman->nama_peminjam }}</td>
                                <td>{{ $peminjaman->ruang->nama }}</td>
                                <td>{{ $peminjaman->tgl_peminjaman }}</td>
                                <td>{{ $peminjaman->waktu_peminjaman }}</td>
                                <td>{{ $peminjaman->waktu_pengembalian }}</td>
                                <td>
                                    @if ($peminjaman->status_verifikasi === 'pending')
                                        <!-- Gunakan form terpisah untuk setiap aksi -->
                                        <div class="d-flex gap-2">
                                            <!-- Form Setujui -->
                                            <form id="approveForm{{ $peminjaman->id }}"
                                                action="{{ route('baak.peminjaman.prasarana.verifikasi', $peminjaman->id) }}"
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
                                                data-bs-target="#rejectionModal{{ $peminjaman->id }}">
                                                <i class="fas fa-times"></i> Tolak
                                            </button>
                                        </div>

                                        <!-- Modal Penolakan dengan Form Terpisah -->
                                        <div class="modal fade" id="rejectionModal{{ $peminjaman->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <form
                                                        action="{{ route('baak.peminjaman.prasarana.verifikasi', $peminjaman->id) }}"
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
                                            class="badge bg-{{ $peminjaman->status_verifikasi === 'disetujui' ? 'success' : 'danger' }}">
                                            {{ ucfirst($peminjaman->status_verifikasi) }}
                                        </span>
                                        @if ($peminjaman->alasan_penolakan)
                                            <!-- Tombol buka modal -->
                                            <button class="btn btn-sm btn-info" data-bs-toggle="modal"
                                                data-bs-target="#alasanModal{{ $peminjaman->id }}">
                                                <i class="fas fa-info-circle"></i>
                                            </button>

                                            <!-- Modal -->
                                            <div class="modal fade" id="alasanModal{{ $peminjaman->id }}" tabindex="-1"
                                                aria-labelledby="alasanModalLabel{{ $peminjaman->id }}" aria-hidden="true">
                                                <div class="modal-dialog">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title"
                                                                id="alasanModalLabel{{ $peminjaman->id }}">Alasan
                                                                Penolakan</h5>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            {{ $peminjaman->alasan_penolakan }}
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
                                <td>{{ ucfirst($peminjaman->status_peminjaman) }}</td>
                                <td>
                                    <a href="{{ route('baak.peminjaman.prasarana.show', $peminjaman->id) }}"
                                        class="btn btn-info btn-sm">Info</a>

                                    @if ($peminjaman->status_verifikasi == 'disetujui')
                                        @if ($peminjaman->status_peminjaman == 'pending')
                                            <form class="delete-form d-inline"
                                                action="{{ route('baak.peminjaman.prasarana.destroy', $peminjaman->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            </form>
                                        @elseif ($peminjaman->status_peminjaman == 'berlangsung')
                                            <form id="finishForm{{ $peminjaman->id }}"
                                                action="{{ route('baak.peminjaman.prasarana.selesai', $peminjaman->id) }}"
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
@endsection
