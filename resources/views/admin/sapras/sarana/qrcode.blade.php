@extends('admin.layouts.main')

@section('content-admin')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">QR Code Sarana</div>

                <div class="card-body text-center">
                    <h4>{{ $sarana->jenisSarana->nama }}</h4>
                    <p>Kode: {{ $sarana->kode }}</p>
                    <p>Lokasi: {{ $sarana->ruang->nama }}, {{ $sarana->ruang->gedung->nama }}</p>

                    <div class="mt-4">
                        {!! $qrCode !!}
                    </div>

                    <div class="mt-4">
                        <a href="{{ route('sarana.qr.print', $sarana->id) }}" class="btn btn-primary">
                            Cetak QR Code
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
