@extends('dosen.layouts.main')

@section('content-dosen')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0">Detail Saran/Masukan</h6>
                        <span
                            class="badge
                            @if ($saran->status == 'diproses') bg-warning
                            @elseif($saran->status == 'selesai') bg-success
                            @else bg-secondary @endif">
                            {{ ucfirst($saran->status) }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <h5>{{ $saran->judul }}</h5>
                        <small class="text-muted">Dikirim pada: {{ $saran->created_at->format('d M Y H:i') }}</small>
                    </div>

                    <div class="mb-3">
                        <p><strong>Kategori:</strong> {{ ucfirst($saran->kategori) }}</p>
                    </div>

                    <div class="mb-3">
                        <p><strong>Isi:</strong></p>
                        <p>{{ $saran->isi }}</p>
                    </div>

                    @if ($saran->status == 'selesai')
                        <div class="mb-3">
                            <p><strong>Respon:</strong></p>
                            <p>{{ $saran->respon }}</p>
                        </div>
                    @endif

                    <a href="{{ route('saran-dosen.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
