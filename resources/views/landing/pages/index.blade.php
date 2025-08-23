@extends('landing.layouts.main')

@section('content-landing')
    <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="{{ asset('assets/img/home-1.jpg') }}" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                    <h5>Pendataan Sarana dan Prasarana</h5>
                    <p>Sistem terintegrasi untuk pendataan lengkap sarana dan prasarana di Universitas Catur Insan Cendekia.
                    </p>

                    <p><a href="#" class="btn btn-warning mt-3">Selengkapnya</a></p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assets/img/home-2.jpg') }}" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                    <h5>Peminjaman Sarana dan Prasarana</h5>
                    <p>Kelola peminjaman dengan mudah dan transparan melalui sistem online kami.</p>

                    <p><a href="#" class="btn btn-warning mt-3">Selengkapnya</a></p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assets/img/home-3.jpg') }}" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                    <h5>Kuisioner Kepuasan Pengguna</h5>
                    <p>Kumpulkan umpan balik dari pengguna untuk meningkatkan kualitas layanan.</p>

                    <p><a href="#" class="btn btn-warning mt-3">Selengkapnya</a></p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="{{ asset('assets/img/home-3.jpg') }}" class="d-block w-100" alt="...">
                <div class="carousel-caption">
                    <h5>Inventarisir Sarana dan Prasarana</h5>
                    <p>Memastikan ketersediaan dan kondisi fasilitas kampus melalui sistem inventarisasi.</p>
                    <p><a href="#" class="btn btn-warning mt-3">Selengkapnya</a></p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators"
            data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- about section starts -->
    <section id="about" class="about section-padding">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 col-md-12">
                    <div class="about-img">
                        <img src="{{ asset('assets/img/about.jpg') }}" alt="" class="img-fluid rounded-3 shadow">
                    </div>
                </div>
                <div class="col-lg-6 col-md-12 ps-lg-5 mt-md-5">
                    <div class="about-text">
                        <span class="badge bg-warning text-dark mb-3">Tentang Kami</span>
                        <h2 class="fw-bold">UC-SPARK - Sistem Manajemen Fasilitas Kampus</h2>
                        <p class="lead">Platform digital untuk pengelolaan sarana prasarana yang efisien dan transparan.
                        </p>
                        <div class="d-flex mt-4">
                            <a href="#" class="btn btn-warning me-3">Selengkapnya</a>
                            <a href="#" class="btn btn-outline-secondary">Video Demo</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- about section Ends -->

    <!-- services section Starts -->
    <section class="services section-padding" id="services">
        <div class="container">
            <div class="row">
                <div class="col-md-12 text-center mb-5">
                    <span class="badge bg-warning text-dark mb-2">Fasilitas</span>
                    <h2 class="fw-bold">Kelola Aset Kampus Dengan Mudah</h2>
                    <p class="lead">Manajemen lengkap untuk semua kebutuhan sarana prasarana</p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="card border-0 shadow-hover h-100">
                        <div class="card-body p-4 text-center">
                            <div
                                class="icon-square bg-light text-dark d-inline-flex align-items-center justify-content-center fs-4 mb-4 rounded">
                                <i class="bi bi-building"></i>
                            </div>
                            <h3 class="fw-bold">46+</h3>
                            <p class="text-muted">Prasarana Kampus</p>
                            <a href="#" class="btn btn-sm btn-warning">Lihat Detail</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card border-0 shadow-hover h-100">
                        <div class="card-body p-4 text-center">
                            <div
                                class="icon-square bg-light text-dark d-inline-flex align-items-center justify-content-center fs-4 mb-4 rounded">
                                <i class="bi bi-building"></i>
                            </div>
                            <h3 class="fw-bold">273+</h3>
                            <p class="text-muted">Sarana Kampus</p>
                            <a href="#" class="btn btn-sm btn-warning">Lihat Detail</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- services section Ends -->

    <!-- portfolio strats -->
    {{-- <section id="testimonial" class="testimonial section-padding bg-light">
        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4 mb-lg-5">
                    <span class="badge bg-warning text-dark mb-2">Testimoni</span>
                    <h2 class="fw-bold mb-2">Apa Kata Pengguna?</h2>
                    <p class="text-muted">Lihat apa yang dikatakan pengguna tentang layanan kami</p>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner"> --}}
                            <!-- Item 1 -->
                            {{-- <div class="carousel-item active">
                                <div class="card border h-100">
                                    <div class="card-body p-3 p-md-4 p-lg-5 text-center">
                                        <div class="mb-3 mb-md-4">
                                            <img src="{{ asset('assets_admin/img/user.jpg') }}" alt="User"
                                                class="rounded-circle mb-3" width="80" alt="Testimoni 1">
                                            <div class="rating mb-2 mb-md-3">
                                                <i class="bi bi-star-fill text-warning"></i>
                                                <i class="bi bi-star-fill text-warning"></i>
                                                <i class="bi bi-star-fill text-warning"></i>
                                                <i class="bi bi-star-fill text-warning"></i>
                                                <i class="bi bi-star-fill text-warning"></i>
                                            </div>
                                            <p class="fst-italic mb-3 mb-md-4">"UC-SPARK sangat membantu dalam peminjaman
                                                ruangan dan inventarisasi fasilitas. Prosesnya cepat dan efisien!"</p>
                                        </div>
                                        <div class="testimonial-author">
                                            <h5 class="fw-bold mb-1">Kefas Zefanya Agusya</h5>
                                            <p class="text-muted small">Mahasiswa Teknik Informatika</p>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}

                            <!-- Item 2 -->
                            {{-- <div class="carousel-item">
                                <div class="card border h-100">
                                    <div class="card-body p-3 p-md-4 p-lg-5 text-center">
                                        <div class="mb-3 mb-md-4">
                                            <img src="{{ asset('assets_admin/img/user.jpg') }}" alt="User"
                                                class="rounded-circle mb-3" width="80" alt="Testimoni 2">
                                            <div class="rating mb-2 mb-md-3">
                                                <i class="bi bi-star-fill text-warning"></i>
                                                <i class="bi bi-star-fill text-warning"></i>
                                                <i class="bi bi-star-fill text-warning"></i>
                                                <i class="bi bi-star-fill text-warning"></i>
                                                <i class="bi bi-star-half text-warning"></i>
                                            </div>
                                            <p class="fst-italic mb-3 mb-md-4">"Antarmuka yang user-friendly dan sistem
                                                yang responsif. Sangat memudahkan pekerjaan administrasi kami."</p>
                                        </div>
                                        <div class="testimonial-author">
                                            <h5 class="fw-bold mb-1">Kefas Zefanya Agusya</h5>
                                            <p class="text-muted small">Mahasiswa Teknik Informatika</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        <!-- Controls -->
                        {{-- <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark bg-opacity-10 rounded-circle p-2"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark bg-opacity-10 rounded-circle p-2"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section> --}}
    <!-- portfolio ends -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <script>
        // Animasi saat scroll
        window.addEventListener('scroll', reveal);

        function reveal() {
            var reveals = document.querySelectorAll('.reveal');

            for (var i = 0; i < reveals.length; i++) {
                var windowheight = window.innerHeight;
                var revealtop = reveals[i].getBoundingClientRect().top;
                var revealpoint = 150;

                if (revealtop < windowheight - revealpoint) {
                    reveals[i].classList.add('animate__animated', 'animate__fadeInUp');
                }
            }
        }
    </script>
@endsection
