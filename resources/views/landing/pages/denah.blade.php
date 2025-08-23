@extends('landing.layouts.main')

@section('content-landing')

    {{-- Section Denah Kampus --}}
    <section class="section-padding bg-white">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <h3 class="fw-bold text-dark">Denah Kampus</h3>
                    <p class="text-muted">Berikut adalah denah lokasi sarana dan prasarana di lingkungan Universitas Catur
                        Insan Cendekia.</p>
                </div>
            </div>
            <div class="row justify-content-center mb-4">
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Kampus 202</h5>
                            <p class="card-text text-muted">Fasilitas utama termasuk ruang kuliah, laboratorium, dan
                                perpustakaan.</p>
                        </div>
                        <img src="{{ asset('assets/img/1.png') }}" class="d-block w-100" alt="Denah Kampus 1 - 1">


                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h5 class="card-title fw-bold">Kampus 58</h5>
                            <p class="card-text text-muted">Fokus pada kegiatan praktikum, pelatihan, dan kegiatan
                                mahasiswa.</p>
                        </div>
                        <img src="{{ asset('assets/img/2.png') }}" class="d-block w-100" alt="Denah Kampus 1 - 1"> <img
                            src="{{ asset('assets/img/3.png') }}" class="d-block w-100" alt="Denah Kampus 1 - 1"> <img
                            src="{{ asset('assets/img/4.png') }}" class="d-block w-100" alt="Denah Kampus 1 - 1">

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
