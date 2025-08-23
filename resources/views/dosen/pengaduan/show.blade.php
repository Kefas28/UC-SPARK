@extends('dosen.layouts.main')

@section('content-dosen')
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-12 col-xl-12">
                <div class="bg-light rounded h-100 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="mb-0">Detail Pengaduan</h6>
                        <span
                            class="badge
                            @if ($pengaduan->status == 'diproses') bg-warning
                            @elseif($pengaduan->status == 'selesai') bg-success
                            @else bg-secondary @endif">
                            {{ ucfirst($pengaduan->status) }}
                        </span>
                    </div>

                    <div class="mb-4">
                        <h5>{{ $pengaduan->judul }}</h5>
                        <small class="text-muted">Dikirim pada: {{ $pengaduan->created_at->format('d M Y H:i') }}</small>
                    </div>

                    <div class="mb-3">
                        <p><strong>Kategori:</strong> {{ ucfirst($pengaduan->kategori) }}</p>
                    </div>

                    <div class="mb-3">
                        <p><strong>Deskripsi:</strong></p>
                        <p>{{ $pengaduan->deskripsi }}</p>
                    </div>

                    @if ($pengaduan->foto_path)
                        <div class="mb-3">
                            <p><strong>Foto:</strong></p>
                            <img src="{{ Storage::url($pengaduan->foto_path) }}" alt="Foto Pengaduan"
                                class="img-fluid rounded" style="max-height: 300px;">
                        </div>
                    @endif

                    @if ($pengaduan->status == 'selesai')
                        <div class="mb-3">
                            <p><strong>Solusi:</strong></p>
                            <p>{{ $pengaduan->solusi }}</p>
                        </div>
                    @endif

                    <a href="{{ route('pengaduan-dosen.index') }}" class="btn btn-secondary">Kembali</a>
                </div>
            </div>
        </div>
    </div>
@endsection
