@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">

            <form method="GET" action="{{ route('sarana.index') }}" class="row mb-3 g-3">
                <div class="col-md-3">
                    <select name="kampus_id" class="form-select" onchange="this.form.submit()">
                        <option value="">Semua Kampus</option>
                        @foreach ($kampusList as $kampus)
                            <option value="{{ $kampus->id }}" {{ request('kampus_id') == $kampus->id ? 'selected' : '' }}>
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
                <div class="col-md-3">
                    <select name="ruang_id" class="form-select" onchange="this.form.submit()"
                        {{ request('gedung_id') ? '' : 'disabled' }}>
                        <option value="">Semua Ruang</option>
                        @foreach ($ruangList as $ruang)
                            @if (!request('gedung_id') || $ruang->gedung_id == request('gedung_id'))
                                <option value="{{ $ruang->id }}"
                                    {{ request('ruang_id') == $ruang->id ? 'selected' : '' }}>
                                    {{ $ruang->nama }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    @if (request('kampus_id') || request('gedung_id') || request('ruang_id'))
                        <a href="{{ route('sarana.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-sync-alt me-1"></i> Reset Filter
                        </a>
                    @endif
                </div>
            </form>


            <!-- Form untuk cetak PDF dan Excel -->
            <div class="mb-4">
                <form method="GET" action="{{ route('sarana.export') }}" class="d-inline">
                    <input type="hidden" name="kampus_id" value="{{ request('kampus_id') }}">
                    <input type="hidden" name="gedung_id" value="{{ request('gedung_id') }}">
                    <input type="hidden" name="ruang_id" value="{{ request('ruang_id') }}">
                    <button type="submit" name="export" value="pdf" class="btn btn-danger">
                        <i class="fas fa-file-pdf"></i> Cetak PDF
                    </button>
                </form>
                <form method="GET" action="{{ route('sarana.export') }}" class="d-inline">
                    <input type="hidden" name="kampus_id" value="{{ request('kampus_id') }}">
                    <input type="hidden" name="gedung_id" value="{{ request('gedung_id') }}">
                    <input type="hidden" name="ruang_id" value="{{ request('ruang_id') }}">
                    <button type="submit" name="export" value="csv" class="btn btn-success">
                        <i class="fas fa-file-excel"></i> Cetak Excel
                    </button>
                </form>
            </div>

            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Daftar Sarana</h5>
                <a href="{{ route('sarana.create') }}" class="btn btn-outline-primary mb-2">Tambah Sarana</a>
                <div class="table-responsive">
                    <table id="example" class="table table-striped" style="width:100%">
                        <thead>
                            <tr>
                                <th scope="col" style="width: 5%;">No</th>
                                <th scope="col" style="width: 10%;">Kode</th>
                                <th scope="col" style="width: 15%;">Ruang</th>
                                <th scope="col" style="width: 15%;">Jenis Sarana</th>
                                <th scope="col" style="width: 15%;">Merk/Tipe</th>
                                <th scope="col" style="width: 10%;">Satuan</th>
                                <th scope="col" style="width: 10%;">Tanggal Perolehan</th>
                                <th scope="col" style="width: 10%;">Kondisi</th>
                                <th scope="col" style="width: 10%;">Gambar</th>
                                {{-- <th scope="col" style="width: 10%;">QR Code</th> --}}
                                <th scope="col" style="width: 10%;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($saranas as $sarana)
                                <tr>
                                    <th scope="row">{{ $loop->iteration }}</th>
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


                                    </td>
                                    <td>{{ $sarana->ruang->nama ?? '-' }}</td>
                                    <td>{{ $sarana->jenissarana->nama ?? '-' }}</td>
                                    <td>{{ $sarana->merk_tipe_detil }}</td>
                                    <td>{{ $sarana->satuan }}</td>
                                    <td>{{ $sarana->tanggal_perolehan }}</td>
                                    <td>{{ $sarana->kondisi }}</td>
                                    <td>
                                        @if ($sarana->img)
                                            <div class="w-24 h-24 overflow-hidden rounded-lg shadow border">
                                                <img src="{{ $sarana->img ? asset($sarana->img) : asset('images/default-building.png') }}"
                                                    alt="Gambar Sarana" class="w-100 h-100 object-cover" />
                                            </div>
                                        @else
                                            <span class="text-muted">Tidak ada gambar</span>
                                        @endif
                                    </td>

                                    </td>
                                    {{-- <td>
                                        <a href="{{ route('sarana.qr.generate', $sarana->id) }}">
                                            {!! QrCode::size(150)->generate($sarana->kode) !!}
                                        </a>
                                    </td> --}}
                                    <td>
                                        {{-- <a href="{{ route('sarana.qr.print', $sarana->id) }}"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-print"></i> Cetak
                                        </a> --}}
                                        <a href="{{ route('sarana.edit', $sarana->id) }}"
                                            class="btn btn-warning btn-sm">Edit</a>
                                        <form action="{{ route('sarana.destroy', $sarana->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm"
                                                onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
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
