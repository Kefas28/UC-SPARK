@extends('mahasiswa.layouts.main')

@section('content-mahasiswa')
    <div class="container mt-5">
        <h2>Detail Ruangan</h2>
        <div class="card p-4">
            <h4>{{ $ruang->nama }}</h4>
            <p><strong>Kampus:</strong> {{ $ruang->kampus->lokasi }}</p>
            <p><strong>Gedung:</strong> {{ $ruang->gedung->nama }}</p>
            <p><strong>Posisi:</strong> {{ $ruang->nama }}</p>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
@endsection
