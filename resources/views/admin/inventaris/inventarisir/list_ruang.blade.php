@extends('admin.layouts.main')
@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <h5 class="mb-4">Daftar Ruangan</h5>

                <form method="GET" action="{{ route('inventarisir.ruangan') }}" class="row mb-3">
                    {{-- Kampus --}}
                    <div class="col-md-3">
                        <label for="kampus_id" class="form-label">Kampus</label>
                        <select name="kampus_id" id="kampus_id" class="form-select">
                            <option value="">-- Semua Kampus --</option>
                            @foreach ($kampusList as $kampus)
                                <option value="{{ $kampus->id }}"
                                    {{ request('kampus_id') == $kampus->id ? 'selected' : '' }}>
                                    {{ $kampus->lokasi }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Gedung --}}
                    <div class="col-md-3">
                        <label for="gedung_id" class="form-label">Gedung</label>
                        <select name="gedung_id" id="gedung_id" class="form-select">
                            <option value="">-- Semua Gedung --</option>
                            @foreach ($gedungList as $gedung)
                                <option value="{{ $gedung->id }}"
                                    {{ request('gedung_id') == $gedung->id ? 'selected' : '' }}>
                                    {{ $gedung->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Bulan & Tahun --}}
                    <div class="col-md-2">
                        <label for="bulan" class="form-label">Bulan</label>
                        <select name="bulan" id="bulan" class="form-select">
                            @foreach (range(1, 12) as $bulan)
                                <option value="{{ $bulan }}" {{ $bulan == $bulanSekarang ? 'selected' : '' }}>
                                    {{ date('F', mktime(0, 0, 0, $bulan, 1)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label for="tahun" class="form-label">Tahun</label>
                        <select name="tahun" id="tahun" class="form-select">
                            @for ($i = date('Y'); $i >= 2020; $i--)
                                <option value="{{ $i }}" {{ $i == $tahunSekarang ? 'selected' : '' }}>
                                    {{ $i }}</option>
                            @endfor
                        </select>
                    </div>

                    <div class="col-md-2 align-self-end">
                        <button type="submit" class="btn btn-primary w-100">Filter</button>
                    </div>
                </form>


                <div class="row mb-3">
                    <div class="col-md-4 align-self-end">
                        <a href="{{ route('inventarisir.report') }}" class="btn btn-outline-info w-100">
                            <i class="fas fa-history"></i> Riwayat Inventarisasi
                        </a>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Ruangan</th>
                            <th>Bulan</th>
                            <th>Tanggal Inventarisir Terakhir</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ruangList as $key => $ruangan)
                            <tr>
                                <td>{{ $key + 1 }}</td>
                                <td>{{ $ruangan->nama }}</td>
                                <td>{{ date('F', mktime(0, 0, 0, $bulanSekarang, 1)) }}</td>
                                <td>
                                    @if ($ruangan->inventarisir->first()?->tanggal_pemeriksaan)
                                        {{ \Carbon\Carbon::parse($ruangan->inventarisir->first()->tanggal_pemeriksaan)->format('d-m-Y') }}
                                    @else
                                        -
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('inventarisir.index', ['ruang_id' => $ruangan->id, 'bulan' => $bulanSekarang, 'tahun' => $tahunSekarang]) }}"
                                        class="btn btn-primary btn-sm">
                                        Inventarisir
                                    </a>

                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
