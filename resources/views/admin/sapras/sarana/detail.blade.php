@extends('admin.layouts.main')

@section('content-admin')
    <div class="container my-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Detail Sarana</h5>
                    </div>
                    <div class="card-body text-center">
                        @if (isset($sarana))
                            <h4 class="mb-1">{{ $sarana->jenisSarana->nama }}</h4>
                            <p class="mb-1"><strong>Kode:</strong> {{ $sarana->kode }}</p>
                            <p class="mb-3"><strong>Lokasi:</strong> {{ $sarana->ruang->nama }},
                                {{ $sarana->ruang->gedung->nama }}</p>

                            @if ($sarana->img)
                                <img src="{{ asset('storage/' . $sarana->img) }}" class="img-fluid rounded border mb-4"
                                    style="max-height: 250px;" alt="Foto Sarana">
                            @else
                                <p class="text-muted mb-4">Tidak ada gambar tersedia</p>
                            @endif

                            <table class="table table-bordered text-start">
                                <tr>
                                    <th width="40%">Merk/Tipe/Detil</th>
                                    <td>{{ $sarana->merk_tipe_detil }}</td>
                                </tr>
                                <tr>
                                    <th>Jumlah</th>
                                    <td>{{ $sarana->jumlah }} {{ $sarana->satuan }}</td>
                                </tr>
                                <tr>
                                    <th>Tanggal Perolehan</th>
                                    <td>{{ \Carbon\Carbon::parse($sarana->tanggal_perolehan)->format('d M Y') }}</td>
                                </tr>
                                <tr>
                                    <th>Kondisi</th>
                                    <td>
                                        <span
                                            class="badge bg-{{ $sarana->kondisi == 'baik' ? 'success' : ($sarana->kondisi == 'rusak_ringan' ? 'warning' : 'danger') }}">
                                            {{ ucfirst(str_replace('_', ' ', $sarana->kondisi)) }}
                                        </span>
                                    </td>
                                </tr>
                            </table>

                            <div class="mt-3">
                                <a href="{{ route('sarana.qr.print', $sarana->id) }}" class="btn btn-warning">
                                    <i class="fas fa-print"></i> Cetak QR Code
                                </a>
                            </div>
                        @else
                            <div class="alert alert-danger">
                                Data sarana tidak tersedia.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
