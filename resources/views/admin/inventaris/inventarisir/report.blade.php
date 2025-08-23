@extends('admin.layouts.main')

@section('content-admin')
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded h-100 p-4">
            <h5 class="mb-4">Riwayat Inventarisasi Sarana</h5>

            <form method="GET" action="{{ route('inventarisir.report') }}" class="row g-3 mb-4">
                <div class="col-md-3">
                    <label for="bulan" class="form-label">Bulan</label>
                    <select name="bulan" id="bulan" class="form-select">
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="tahun" class="form-label">Tahun</label>
                    <select name="tahun" id="tahun" class="form-select">
                        @for ($y = now()->year; $y >= now()->year - 5; $y--)
                            <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="ruang_id" class="form-label">Ruangan</label>
                    <select name="ruang_id" id="ruang_id" class="form-select">
                        <option value="">-- Semua Ruangan --</option>
                        @foreach ($ruangList as $ruang)
                            <option value="{{ $ruang->id }}" {{ $ruang_id == $ruang->id ? 'selected' : '' }}>
                                {{ $ruang->nama }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan Riwayat</button>
                </div>
            </form>


            @if ($results->isEmpty())
                <div class="alert alert-warning">Tidak ada data inventarisasi untuk filter yang dipilih.</div>
            @else
                @php
                    $grouped = $results->groupBy('sarana_id');
                @endphp

                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-secondary">
                            <tr>
                                <th>Tanggal</th>
                                <th>Ruangan</th>
                                <th>Nama Sarana</th>
                                <th>Status</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($grouped as $sarana_id => $histories)
                                @php
                                    $first = $histories->first();
                                @endphp
                                <tr class="table-primary">
                                    <td colspan="5">
                                        <strong>{{ $first->sarana->jenisSarana->nama ?? 'Sarana Tidak Diketahui' }}</strong>
                                    </td>
                                </tr>
                                @foreach ($histories as $item)
                                    <tr>
                                        <td>{{ \Carbon\Carbon::parse($item->tanggal_pemeriksaan)->format('d/m/Y') }}</td>
                                        <td>{{ $item->ruang->nama ?? '-' }}</td>
                                        <td>{{ $item->sarana->kode ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge
        @if ($item->status_kondisi === 'baik') bg-success
        @elseif ($item->status_kondisi === 'rusak') bg-warning
        @elseif ($item->status_kondisi === 'hilang') bg-danger
        @else bg-secondary @endif">
                                                {{ ucfirst($item->status_kondisi) }}
                                            </span>
                                        </td>
                                        <td>{{ $item->catatan ?? '-' }}</td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
