@extends('landing.layouts.main')

@section('content-landing')
    <br><br>

    <div class="container-fluid py-5 bg-light">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <h1 class="fw-bold text-dark mb-3">Prasarana</h1>
                    <p class="lead text-muted">Sistem Informasi Data Prasarana</p>
                </div>
            </div>

            <div class="card shadow-lg border-0 rounded-3 overflow-hidden">
                <div class="card-header bg-dark text-white py-3">
                    <h5 class="mb-0"><i class="fas fa-building me-2"></i> Daftar Prasarana</h5>
                </div>

                <div class="card-body p-4">
                    <form method="GET" class="row mb-4 g-3">
                        <div class="col-md-4">
                            <label for="filterKampus" class="form-label">Filter Kampus:</label>
                            <select id="filterKampus" name="kampus" class="form-select" onchange="this.form.submit()">
                                <option value="">Semua Kampus</option>
                                @foreach ($kampusList as $kampus)
                                    <option value="{{ $kampus->id }}"
                                        {{ request('kampus') == $kampus->id ? 'selected' : '' }}>
                                        {{ $kampus->lokasi }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="filterGedung" class="form-label">Filter Gedung:</label>
                            <select id="filterGedung" name="gedung" class="form-select" onchange="this.form.submit()"
                                {{ !request('kampus') ? 'disabled' : '' }}>
                                <option value="">Semua Gedung</option>
                                @foreach ($gedungList as $gedung)
                                    @if (!request('kampus') || $gedung->kampus_id == request('kampus'))
                                        <option value="{{ $gedung->id }}"
                                            {{ request('gedung') == $gedung->id ? 'selected' : '' }}>
                                            {{ $gedung->nama }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            @if (request('kampus') || request('gedung'))
                                <a href="/prasarana" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-sync-alt me-1"></i> Reset Filter
                                </a>
                            @endif
                        </div>
                    </form>

                    <!-- Tabel Data Ruangan -->
                    <div class="table-responsive">
                        <table class="table table-hover table-striped align-middle">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="15%">Kode Ruangan</th>
                                    <th width="20%">Nama Ruangan</th>
                                    <th width="10%">Kapasitas</th>
                                    <th width="15%">Gedung</th>
                                    <th width="15%">Kampus</th>
                                    <th width="20%">Gambar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($ruangs as $item)
                                    <tr>
                                        <td>{{ ($ruangs->currentPage() - 1) * $ruangs->perPage() + $loop->iteration }}</td>
                                        <td>{{ $item->kampus->kode . '.' . $item->gedung->kode . '.' . $item->kode }}</td>
                                        <td>{{ $item->nama }}</td>
                                        <td>{{ $item->kapasitas }}</td>
                                        <td>{{ $item->gedung->nama }}</td>
                                        <td>{{ $item->gedung->kampus->lokasi }}</td>
                                        <td>
                                            @if ($item->gambar)
                                                <button type="button" class="btn p-0 border-0 bg-transparent"
                                                    data-bs-toggle="modal" data-bs-target="#imageModal"
                                                    data-img="{{ asset($item->gambar) }}"
                                                    data-title="{{ $item->nama }}">
                                                    <img src="{{ asset($item->gambar) }}" alt="Gambar Ruangan"
                                                        class="img-thumbnail rounded shadow-sm"
                                                        style="width: 75px; height: 75px; object-fit: cover;">
                                                </button>
                                            @else
                                                <span class="text-muted">Tidak ada gambar</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">Tidak ada data ditemukan</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Menampilkan {{ $ruangs->firstItem() }} sampai {{ $ruangs->lastItem() }} dari
                            {{ $ruangs->total() }} data
                        </div>
                        <nav>
                            {{ $ruangs->onEachSide(1)->links('pagination::bootstrap-5') }}
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <br>

    <!-- Image Modal -->
    <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" id="modalImage" class="img-fluid" alt="">
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Enable gedung dropdown when kampus is selected
                const kampusSelect = document.getElementById('filterKampus');
                const gedungSelect = document.getElementById('filterGedung');

                if (kampusSelect.value) {
                    gedungSelect.disabled = false;
                }

                const buttons = document.querySelectorAll('[data-bs-target="#imageModal"]');
                const modalImage = document.getElementById('modalImage');
                const modalTitle = document.getElementById('imageModalTitle');

                buttons.forEach(button => {
                    button.addEventListener('click', function() {
                        const imgSrc = this.getAttribute('data-img');
                        const title = this.getAttribute('data-title');

                        modalImage.src = imgSrc;
                        modalTitle.textContent = title;
                    });
                });
            });
        </script>
    @endpush

    <style>
        .img-thumbnail {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
            cursor: pointer;
        }

        .img-thumbnail:hover {
            transform: scale(1.05);
        }

        .modal-content {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3);
        }

        .modal-body img {
            border-radius: 10px;
            max-height: 80vh;
            object-fit: contain;
        }


        .card {
            border: none;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .table th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
        }

        .img-thumbnail {
            transition: transform 0.3s ease;
        }

        .img-thumbnail:hover {
            transform: scale(1.05);
        }

        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
        }

        .pagination .page-link {
            color: #0d6efd;
        }
    </style>
@endsection
