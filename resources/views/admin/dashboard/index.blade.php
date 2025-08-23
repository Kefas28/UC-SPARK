@extends('admin.layouts.main')

@section('content-admin')
    <!-- Performance Summary Row -->
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h5 class="mb-0">
                        <i class="fa fa-chart-line text-primary me-2"></i>
                        Kinerja Penggunaan Ruangan Periode {{ $currentPeriod }}:
                        <span class="text-primary">
                            @if (count($usageData['monthly']) > 0)
                                {{ round(end($usageData['monthly']), 1) }}%
                            @else
                                N/A
                            @endif
                        </span>
                    </h5>
                    <small class="text-muted">*Berdasarkan rata-rata penggunaan ruangan 6 bulan terakhir</small>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-inline-block px-3 py-2 rounded" style="background-color: #e3f2fd;">
                        @if ($usageGrowth > 0)
                            <i class="fa fa-arrow-up text-success me-1"></i>
                            <span class="text-success">+{{ $usageGrowth }}% dari periode sebelumnya</span>
                        @elseif($usageGrowth < 0)
                            <i class="fa fa-arrow-down text-danger me-1"></i>
                            <span class="text-danger">{{ $usageGrowth }}% dari periode sebelumnya</span>
                        @else
                            <i class="fa fa-equals text-secondary me-1"></i>
                            <span class="text-secondary">Stabil dari periode sebelumnya</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <!-- Summary Cards -->
            <div class="col-sm-6 col-xl-3">
                <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                    <i class="fa fa-cube fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2">Sarana</p>
                        <h6 class="mb-0">{{ $saranaCount }}</h6>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                    <i class="fa fa-building fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2">Ruang</p>
                        <h6 class="mb-0">{{ $ruangCount }}</h6>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                    <i class="fa fa-building fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2">Gedung</p>
                        <h6 class="mb-0">{{ $gedungCount }}</h6>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="bg-light rounded d-flex align-items-center justify-content-between p-4">
                    <i class="fa fa-building fa-3x text-primary"></i>
                    <div class="ms-3">
                        <p class="mb-2">Kampus</p>
                        <h6 class="mb-0">{{ $kampusCount }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Performance Cards Section -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <div class="col-sm-6 col-xl-3">
                <div class="bg-light rounded p-4">
                    <h6 class="mb-4">Kinerja Penggunaan Ruang</h6>
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-0">
                                @if (count($usageData['monthly']) > 0)
                                    {{ round(end($usageData['monthly']), 1) }}%
                                @else
                                    N/A
                                @endif
                            </h5>
                            <small>Periode Terakhir</small>
                        </div>
                        <i class="fa fa-chart-line fa-2x text-primary"></i>
                    </div>
                    <div class="mt-2">
                        @if ($usageGrowth > 0)
                            <span class="badge bg-success">
                                <i class="fa fa-arrow-up me-1"></i> PERTAHANKAN (Naik {{ $usageGrowth }}%)
                            </span>
                        @elseif($usageGrowth < 0)
                            <span class="badge bg-warning text-dark">
                                <i class="fa fa-arrow-down me-1"></i> TINGKATKAN (Turun {{ abs($usageGrowth) }}%)
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="bg-light rounded p-4">
                    <h6 class="mb-4">Kepuasan Pengguna (CSAT)</h6>
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="mb-0">{{ $lastSatisfactionScore }}/5</h5>
                            <small>Nilai Terakhir</small>
                        </div>
                        <i class="fa fa-smile fa-2x text-primary"></i>
                    </div>
                    <div class="mt-2">
                        @if ($satisfactionGrowth > 0)
                            <span class="badge bg-success">
                                <i class="fa fa-arrow-up me-1"></i> PERTAHANKAN (Naik {{ $satisfactionGrowth }} poin)
                            </span>
                        @elseif($satisfactionGrowth < 0)
                            <span class="badge bg-warning text-dark">
                                <i class="fa fa-arrow-down me-1"></i> TINGKATKAN (Turun {{ abs($satisfactionGrowth) }}
                                poin)
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Charts Section -->
    <div class="container-fluid pt-4 px-4">
        <div class="row g-4">
            <!-- Facility Usage Charts -->
            <div class="col-sm-12 col-xl-6">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Grafik Penggunaan Ruang Per Semester</h6>
                    @if (count($usageData['monthly']) > 0)
                        <canvas id="monthly-usage-chart"></canvas>
                        <div class="mt-3 text-center">
                            @if ($usageGrowth > 0)
                                <span class="badge bg-success">
                                    <i class="fa fa-arrow-up me-1"></i> PERTAHANKAN (Naik {{ $usageGrowth }}% dari
                                    periode
                                    sebelumnya)
                                </span>
                            @elseif($usageGrowth < 0)
                                <span class="badge bg-warning text-dark">
                                    <i class="fa fa-arrow-down me-1"></i> TINGKATKAN (Turun {{ abs($usageGrowth) }}% dari
                                    periode sebelumnya)
                                </span>
                            @endif
                        </div>
                    @else
                        <div class="alert alert-info">
                            Tidak ada data pemakaian prasarana dalam periode ini.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Periode Comparison -->
            <div class="col-sm-12 col-xl-6">
                <div class="bg-light rounded h-100 p-4">
                    <h6 class="mb-4">Perbandingan Antar Periode</h6>
                    @if ($recentPeriodes->count() > 0)
                        <canvas id="periode-comparison-chart"></canvas>
                    @else
                        <div class="alert alert-info">
                            Tidak ada data periode sebelumnya untuk dibandingkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Facility Summary Section -->
    <div class="container-fluid pt-4 px-4">
        <div class="bg-light rounded p-4">
            <h5 class="mb-4">Rekap Sarana Prasarana</h5>
            <div class="row">
                @foreach ($kampusList as $kampus)
                    <div class="col-md-12 mb-4">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0">{{ $kampus->lokasi }}</h5>
                            </div>
                            <div class="card-body">
                                @foreach ($kampus->gedung as $gedung)
                                    <div class="card mb-3">
                                        <div class="card-header bg-secondary text-white">
                                            <h6 class="mb-0">{{ $gedung->nama }}</h6>
                                        </div>
                                        <div class="card-body">
                                            @foreach ($gedung->ruang as $ruang)
                                                <div class="card mb-2">
                                                    <div class="card-header bg-light">
                                                        <h6 class="mb-0">{{ $ruang->nama }}</h6>
                                                    </div>
                                                    <div class="card-body">
                                                        @php
                                                            $saranaByType = $ruang->sarana->groupBy('jenisSarana.nama');
                                                        @endphp
                                                        @foreach ($saranaByType as $type => $sarana)
                                                            <div class="mb-2">
                                                                <strong>{{ $type }}</strong>:
                                                                {{ $sarana->count() }} item
                                                                (Total: {{ $sarana->sum('jumlah') }})
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {

            // Monthly Usage Chart
            @if (count($usageData['monthly']) > 0)
                const monthlyCtx = document.getElementById('monthly-usage-chart');
                new Chart(monthlyCtx, {
                    type: 'bar',
                    data: {
                        labels: {!! json_encode(array_keys($usageData['monthly'])) !!},
                        datasets: [{
                            label: 'Persentase Penggunaan (%)',
                            data: {!! json_encode(array_values($usageData['monthly'])) !!},
                            backgroundColor: 'rgba(54, 162, 235, 0.7)',
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                title: {
                                    display: true,
                                    text: 'Persentase (%)'
                                }
                            }
                        }
                    }
                });
            @endif

            // Periode Comparison Chart
            @if ($recentPeriodes->count() > 0)
                const comparisonCtx = document.getElementById('periode-comparison-chart');

                // Blade Template
                const periodeLabels = {!! json_encode(
                    $recentPeriodes->map(function ($p) {
                            return $p->tahun_akademik . ' ' . ucfirst($p->semester);
                        })->values(), // cukup values(), jangan reverse
                ) !!};



                const usageData = {!! json_encode($recentPeriodeUsage) !!};

                new Chart(comparisonCtx, {
                    type: 'line',
                    data: {
                        labels: periodeLabels,
                        datasets: [{
                            label: 'Rata-rata Penggunaan Ruang (%)',
                            data: usageData,
                            borderColor: 'rgba(75, 192, 192, 1)',
                            backgroundColor: 'rgba(75, 192, 192, 0.2)',
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            y: {
                                beginAtZero: true,
                                max: 100,
                                title: {
                                    display: true,
                                    text: 'Persentase (%)'
                                }
                            }
                        }
                    }
                });
            @endif

            // Satisfaction Chart
            @if (count($questionnaireData) > 0 && $questionnaireData[0]['counts']['total'] > 0)
                const satisfactionCtx = document.getElementById('satisfaction-chart');
                new Chart(satisfactionCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Sangat Puas', 'Puas', 'Netral', 'Tidak Puas', 'Sangat Tidak Puas'],
                        datasets: [{
                            data: [
                                {{ $questionnaireData[0]['counts']['sangat_puas'] }},
                                {{ $questionnaireData[0]['counts']['puas'] }},
                                {{ $questionnaireData[0]['counts']['netral'] }},
                                {{ $questionnaireData[0]['counts']['tidak_puas'] }},
                                {{ $questionnaireData[0]['counts']['sangat_tidak_puas'] }}
                            ],
                            backgroundColor: [
                                'rgba(40, 167, 69, 0.8)',
                                'rgba(110, 198, 122, 0.8)',
                                'rgba(255, 206, 86, 0.8)',
                                'rgba(255, 159, 64, 0.8)',
                                'rgba(220, 53, 69, 0.8)'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'bottom'
                            }
                        }
                    }
                });
            @endif
        });
    </script>
@endpush
