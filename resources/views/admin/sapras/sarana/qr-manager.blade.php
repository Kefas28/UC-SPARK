@extends('admin.layouts.main')

@section('content-admin')
    <br><br />
    <div class="container-fluid">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title">Manajemen QR Code Sarana</h3>
                <a href="{{ route('sarana.qr.print') }}" class="btn btn-primary">
                    <i class="fas fa-print"></i> Cetak Semua QR Code
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach ($saranas as $sarana)
                        <div class="col-md-4 mb-4">
                            <div class="nametag">
                                <div class="qr-code text-center my-3">
                                    {!! QrCode::size(200)->generate($sarana->kode) !!}
                                </div>
                                <div class="participant-name text-center">{{ $sarana->jenisSarana->nama }}</div>
                                <div class="church text-center">{{ $sarana->kode }}</div>
                                <div class="text-center mt-2">
                                    <small>Lokasi: {{ $sarana->ruang->nama ?? '-' }}</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <style>
        .nametag {
            background-color: #007bff;
            color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            height: 100%;
        }

        .participant-name {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .church {
            font-size: 16px;
            margin-bottom: 10px;
        }

        .qr-code img {
            border: 4px solid #ffffff;
            border-radius: 10px;
            background: white;
            padding: 10px;
        }
    </style>
@endsection
