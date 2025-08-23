@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">

            <div class="bg-light rounded p-4 mb-4">
                <h5 class="mb-3">Export Data</h5>
                <form method="GET" action="{{ route('ruang.index') }}" class="row mb-3 g-3">
                    <div class="col-md-3">
                        <select name="kampus_id" class="form-select" onchange="this.form.submit()">
                            <option value="">Semua Kampus</option>
                            @foreach ($kampusList as $kampus)
                                <option value="{{ $kampus->id }}"
                                    {{ request('kampus_id') == $kampus->id ? 'selected' : '' }}>
                                    {{ $kampus->lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select name="gedung_id" class="form-select" onchange="this.form.submit()"
                            {{ request('kampus_id') ? '' : 'disabled' }}>
                            <option value="">Semua Gedung</option>
                            @foreach ($gedungList as $gedung)
                                @if (!request('kampus_id') || $gedung->kampus_id == request('kampus_id'))
                                    <option value="{{ $gedung->id }}"
                                        {{ request('gedung_id') == $gedung->id ? 'selected' : '' }}>
                                        {{ $gedung->nama }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3 d-flex align-items-end">
                        @if (request('kampus_id') || request('gedung_id'))
                            <a href="{{ route('ruang.index') }}" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-sync-alt me-1"></i> Reset Filter
                            </a>
                        @endif
                    </div>
                </form>


                <!-- Form untuk cetak PDF dan Excel -->
                <div class="mb-4">
                    <form method="GET" action="{{ route('ruang.export') }}" class="d-inline">
                        <input type="hidden" name="kampus_id" value="{{ request('kampus_id') }}">
                        <input type="hidden" name="gedung_id" value="{{ request('gedung_id') }}">
                        <input type="hidden" name="export" value="pdf">
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-file-pdf"></i> Cetak PDF
                        </button>
                    </form>

                    <form method="GET" action="{{ route('ruang.export') }}" class="d-inline">
                        <input type="hidden" name="kampus_id" value="{{ request('kampus_id') }}">
                        <input type="hidden" name="gedung_id" value="{{ request('gedung_id') }}">
                        <input type="hidden" name="export" value="csv">
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-file-excel"></i> Cetak Excel
                        </button>
                    </form>

                </div>
            </div>

            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Daftar Ruang</h5>
                <a href="{{ route('ruang.create') }}" class="btn btn-outline-primary mb-2">Tambah Ruang</a>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="col">No</th>
                                <th scope="col">Kode</th>
                                <th scope="col">Nama Ruang</th>
                                <th scope="col">Gedung</th>
                                <th scope="col">Lokasi</th>
                                <th scope="col">Kapasitas</th>
                                <th scope="col">Status Kondisi</th>
                                <th scope="col">Gambar</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($ruangs as $ruang)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
                                    <td>{{ $ruang->kampus->kode . '.' . $ruang->gedung->kode . '.' . $ruang->kode }}</td>
                                    <td>{{ $ruang->nama }}</td>
                                    <td>{{ $ruang->gedung->nama }}</td>
                                    <td>{{ $ruang->kampus->lokasi }}</td>
                                    <td>{{ $ruang->kapasitas }}</td>
                                    <td>{{ ucfirst($ruang->status_kondisi) }}</td>
                                    <td>
                                        @if ($ruang->gambar)
                                            <div class="w-24 h-24 overflow-hidden rounded-lg shadow border">
                                                <img src="{{ $ruang->gambar ? asset($ruang->gambar) : asset('images/default-building.png') }}"
                                                    alt="Gambar Ruang" class="w-100 h-100 object-cover" />
                                            </div>
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('ruang.edit', $ruang->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('ruang.destroy', $ruang->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="javascript: return confirm('Apakah anda yakin ingin menghapus data ini ?')">Hapus</button>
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
