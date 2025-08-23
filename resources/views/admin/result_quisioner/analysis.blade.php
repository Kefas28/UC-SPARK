@extends('admin.layouts.main')

@section('content-admin')

    <style>
        .pie-chart-container {
            width: 260px;
            max-width: 320px;
            min-width: 180px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        #hasilKepuasan {
            width: 100% !important;
            height: auto !important;
            max-width: 260px;
            max-height: 260px;
            aspect-ratio: 1/1;
        }

        .pie-legend {
            display: flex;
            flex-direction: row;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
            font-size: 1em;
            margin-top: 8px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .legend-color {
            display: inline-block;
            width: 18px;
            height: 18px;
            border-radius: 3px;
            margin-right: 4px;
            border: 1px solid #ddd;
        }

        @media (max-width: 700px) {
            .alert-info {
                flex-direction: column !important;
                align-items: flex-start !important;
            }

            .pie-chart-container {
                width: 100px;
                max-width: 100px;
            }

            #hasilKepuasan {
                max-width: 80px;
                max-height: 80px;
            }
        }
    </style>

    <div class="container-fluid pt-4 px-4">
        <div class="col-12">
            <div class="bg-light rounded h-100 p-4">
                <div class="card-header">
                    <h4>Analisis Kepuasan Pengguna</h4>
                </div>
                <div class="card-body">
                {{-- Filter Tahun Akademik & Semester --}}
                <form method="GET" action="{{ route('analysis.analyze') }}" class="row mb-4 g-3">
                    <div class="col-md-4">
                        <select name="periode" class="form-select" required>
                            <option value="">Pilih Periode</option>
                            @foreach ($periode as $item)
                                @php
                                    $today = \Carbon\Carbon::now()->toDateString();
                                    $isAktif = $item->mulai <= $today && $item->selesai >= $today;
                                @endphp

                                @if (!$isAktif) {{-- hanya tampilkan yang tidak aktif --}}
                                    <option value="{{ $item->id }}" {{ request('periode') == $item->id ? 'selected' : '' }}>
                                        {{ $item->tahun_akademik }} - {{ ucfirst($item->semester) }}
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-chart-bar"></i> Tampilkan Analisis
                        </button>
                    </div>
                </form>


                    {{-- Analisis Detail --}}
                    @if (isset($selectedPeriode))
                        <div class="detailed-analysis">
                            <h4 class="mb-4">Analisis Detail untuk Semester
                                {{ $results->first()->periode->semester ?? '-' }}
                                Tahun Akademik {{ $results->first()->periode->tahun_akademik ?? '-' }}</h4>

                            {{-- CSI Result --}}
                            @isset($csiResults)
                                @php
                                    $interpretColor = match (strtolower($csiResults['interpretation'] ?? '')) {
                                        'sangat puas' => '#4CAF50',
                                        'puas' => '#2196F3',
                                        'cukup puas' => '#FFC107',
                                        'tidak puas' => '#FF9800',
                                        'sangat tidak puas' => '#F44336',
                                        default => '#333',
                                    };
                                @endphp
                                <div class="alert alert-info d-flex flex-column align-items-center justify-content-center text-center"
                                    style="gap: 1.5rem; background: #e3f6fd;">
                                    <div class="pie-chart-container mb-2">
                                        <canvas id="hasilKepuasan"></canvas>
                                    </div>
                                    <div class="pie-legend mb-2 d-flex flex-row justify-content-center flex-wrap gap-3">
                                        <span class="legend-item"><span class="legend-color" style="background:#4CAF50"></span>
                                            Sangat
                                            Puas</span>
                                        <span class="legend-item"><span class="legend-color" style="background:#2196F3"></span>
                                            Puas</span>
                                        <span class="legend-item"><span class="legend-color" style="background:#FFC107"></span>
                                            Netral</span>
                                        <span class="legend-item"><span class="legend-color" style="background:#FF9800"></span>
                                            Tidak
                                            Puas</span>
                                        <span class="legend-item"><span class="legend-color" style="background:#F44336"></span>
                                            Sangat
                                            Tidak Puas</span>
                                    </div>
                                    <div>
                                        <h5>Customer Satisfaction Index (CSI): {{ $csiResults['csi_score'] }}%</h5>
                                        <p class="mb-0">
                                            Interpretasi:
                                            <strong style="color: {{ $interpretColor }}">
                                                {{ $csiResults['interpretation'] }}
                                            </strong>
                                        </p>
                                    </div>
                                </div>
                            @endisset

                            {{-- IPA Table --}}
                            @isset($ipaResults)
                                <div class="card mb-4">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Analisis Importance-Performance (IPA)</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-striped table-bordered">
                                                <thead class="thead-dark">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Atribut</th>
                                                        <th>Importance (X)</th>
                                                        <th>Performance (Y)</th>
                                                        <th>TKI</th>
                                                        <th>Kuadran</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach ($ipaResults as $index => $ipa)
                                                        <tr>
                                                            <td>{{ $index + 1 }}</td>
                                                            <td>Pertanyaan {{ $index + 1 }}</td>
                                                            <td>{{ round($ipa['importance_mean'], 2) }}</td>
                                                            <td>{{ round($ipa['performance_mean'], 2) }}</td>
                                                            <td>{{ round($ipa['tki'], 2) }}%</td>
                                                            <td>{{ $ipa['quadrant'] }}</td>
                                                            <td>
                                                                <span
                                                                    class="badge
                                                              @if ($ipa['quadrant'] == 'B') badge-danger
                                                              @elseif($ipa['quadrant'] == 'A') badge-success
                                                              @elseif($ipa['quadrant'] == 'C') badge-warning
                                                              @else badge-secondary @endif">
                                                                    {{ $ipa['status'] }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            @endisset

                            {{-- Recommendations --}}
                            @isset($recommendations)
                                <div class="card">
                                    <div class="card-header bg-primary text-white">
                                        <h5 class="mb-0">Rekomendasi Perbaikan</h5>
                                    </div>
                                    <div class="card-body">
                                        @if (count($recommendations['priority']) > 0)
                                            <div class="alert alert-danger">
                                                <h6><i class="fas fa-exclamation-triangle"></i> Prioritas Perbaikan Segera:</h6>
                                                <ul>
                                                    @foreach ($recommendations['priority'] as $item)
                                                        <li>
                                                            <strong>{{ $item['question'] }}</strong><br>
                                                            Importance: {{ $item['importance'] }},
                                                            Performance: {{ $item['performance'] }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if (count($recommendations['maintain']) > 0)
                                            <div class="alert alert-success">
                                                <h6><i class="fas fa-check-circle"></i> Pertahankan Kinerja:</h6>
                                                <ul>
                                                    @foreach ($recommendations['maintain'] as $item)
                                                        <li>
                                                            <strong>{{ $item['question'] }}</strong><br>
                                                            Importance: {{ $item['importance'] }},
                                                            Performance: {{ $item['performance'] }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        @if (count($recommendations['excessive']) > 0)
                                            <div class="alert alert-warning">
                                                <h6><i class="fas fa-info-circle"></i> Sumber Daya Berlebihan:</h6>
                                                <ul>
                                                    @foreach ($recommendations['excessive'] as $item)
                                                        <li>
                                                            <strong>{{ $item['question'] }}</strong><br>
                                                            Importance: {{ $item['importance'] }},
                                                            Performance: {{ $item['performance'] }}
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endisset

                            {{-- Satisfaction Score Table --}}
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0">Detail Hasil Kuesioner (Total Poin)</h5>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th rowspan="2">No</th>
                                                    <th rowspan="2">Pertanyaan</th>
                                                    <th colspan="5" class="text-center">Jumlah Responden</th>
                                                    <th rowspan="2">Total Poin</th>
                                                    <th rowspan="2">Rata-rata</th>
                                                </tr>
                                                <tr>
                                                    <th>Sangat Puas (5)</th>
                                                    <th>Puas (4)</th>
                                                    <th>Netral (3)</th>
                                                    <th>Tidak Puas (2)</th>
                                                    <th>Sangat Tidak Puas (1)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($satisfactionLevels as $index => $data)
                                                    <tr>
                                                        <td>{{ $index + 1 }}</td>
                                                        <td>{{ $data['question_text'] }}</td>
                                                        <td>{{ $data['counts']['sangat_puas'] }}</td>
                                                        <td>{{ $data['counts']['puas'] }}</td>
                                                        <td>{{ $data['counts']['netral'] }}</td>
                                                        <td>{{ $data['counts']['tidak_puas'] }}</td>
                                                        <td>{{ $data['counts']['sangat_tidak_puas'] }}</td>
                                                        <td>{{ $data['counts']['total_points'] }}</td>
                                                        <td>{{ $data['average_score'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('hasilKepuasan');
            if (!ctx) return;
            new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: ['Sangat Puas', 'Puas', 'Netral', 'Tidak Puas', 'Sangat Tidak Puas'],
                    datasets: [{
                        data: [
                            {{ $totalSatisfaction['sangat_puas'] ?? 0 }},
                            {{ $totalSatisfaction['puas'] ?? 0 }},
                            {{ $totalSatisfaction['netral'] ?? 0 }},
                            {{ $totalSatisfaction['tidak_puas'] ?? 0 }},
                            {{ $totalSatisfaction['sangat_tidak_puas'] ?? 0 }}
                        ],
                        backgroundColor: [
                            '#4CAF50', '#2196F3', '#FFC107', '#FF9800', '#F44336'
                        ],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            display: false
                        },
                        title: {
                            display: false
                        }
                    }
                }
            });
        });
    </script>
@endpush
