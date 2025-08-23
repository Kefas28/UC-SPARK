<div class="card">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0">Laporan Peminjaman</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('baak.peminjaman.laporan') }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                    <input type="date" class="form-control" id="tanggal_mulai" name="tanggal_mulai" required
                        value="{{ $request->tanggal_mulai ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                    <input type="date" class="form-control" id="tanggal_selesai" name="tanggal_selesai" required
                        value="{{ $request->tanggal_selesai ?? '' }}">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Tampilkan</button>
                </div>
            </div>
        </form>

        @if(isset($peminjaman))
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h6 class="card-title">Total Peminjaman</h6>
                        <h2 class="text-primary">{{ $totalPeminjaman }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h6 class="card-title">Disetujui</h6>
                        <h2 class="text-success">{{ $disetujui }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h6 class="card-title">Ditolak</h6>
                        <h2 class="text-danger">{{ $ditolak }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-light">
                    <div class="card-body text-center">
                        <h6 class="card-title">Pending</h6>
                        <h2 class="text-warning">{{ $pending }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <h5>Detail Peminjaman</h5>
            <div>
                <a href="{{ route('baak.peminjaman.export', [
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai,
                    'format' => 'pdf'
                ]) }}" class="btn btn-danger me-2">
                    <i class="fas fa-file-pdf"></i> Export PDF
                </a>
                <a href="{{ route('baak.peminjaman.export', [
                    'tanggal_mulai' => $request->tanggal_mulai,
                    'tanggal_selesai' => $request->tanggal_selesai,
                    'format' => 'excel'
                ]) }}" class="btn btn-success">
                    <i class="fas fa-file-excel"></i> Export Excel
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Nama Peminjam</th>
                        <th>Ruang</th>
                        <th>Waktu</th>
                        <th>Kegiatan</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($peminjaman as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->tgl_peminjaman->format('d/m/Y') }}</td>
                        <td>{{ $item->nama_peminjam }}</td>
                        <td>{{ $item->ruang->nama }}</td>
                        <td>{{ $item->waktu_peminjaman }} - {{ $item->waktu_pengembalian }}</td>
                        <td>{{ Str::limit($item->keterangan_kegiatan, 30) }}</td>
                        <td>
                            <span class="badge bg-{{ $item->status_verifikasi === 'disetujui' ? 'success' :
                                ($item->status_verifikasi === 'ditolak' ? 'danger' : 'warning') }}">
                                {{ ucfirst($item->status_verifikasi) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
