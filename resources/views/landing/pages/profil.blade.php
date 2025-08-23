@extends('landing.layouts.main')

@section('content-landing')
    <br>
    <br>
    <br>

    {{-- Section Hero --}}
    <section class="section-padding text-center bg-dark text-white">
        <div class="container">
            <h2 class="mb-4 fw-bold">Profil <span class="text-warning">UC-SPARK</span></h2>
            <p class="lead">UC-SPARK (Sistem Informasi Sarana dan Prasarana) adalah platform digital yang mendukung
                pengelolaan fasilitas kampus secara transparan, efisien, dan terintegrasi.</p>
        </div>
    </section>

    {{-- Section Visi Misi Tujuan --}}
    <section class="section-padding bg-light">
        <div class="container">
            <div class="row text-center mb-5">
                <div class="col">
                    <h3 class="fw-bold text-dark">Visi, Misi & Tujuan</h3>
                    <p class="text-muted">Mendorong pengelolaan sarana dan prasarana yang modern dan berkualitas untuk
                        mendukung kegiatan akademik dan non-akademik.</p>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-4 d-flex flex-column align-items-center text-center">
                    <div class="icon-box bg-warning text-white p-4 rounded-circle mb-3">
                        <i class="fas fa-eye fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Visi</h4>
                    <p>Mewujudkan layanan sarana dan prasarana kampus yang unggul, transparan, dan berkelanjutan berbasis
                        teknologi informasi.</p>
                </div>
                <div class="col-lg-4 d-flex flex-column align-items-center text-center">
                    <div class="icon-box bg-secondary text-white p-4 rounded-circle mb-3">
                        <i class="fas fa-bullseye fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Misi</h4>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-dark"></i> Digitalisasi layanan prasarana kampus</li>
                        <li><i class="fas fa-check text-dark"></i> Meningkatkan efisiensi pengelolaan aset</li>
                        <li><i class="fas fa-check text-dark"></i> Menyediakan data fasilitas secara real-time</li>
                    </ul>
                </div>
                <div class="col-lg-4 d-flex flex-column align-items-center text-center">
                    <div class="icon-box bg-warning text-white p-4 rounded-circle mb-3">
                        <i class="fas fa-flag fa-2x"></i>
                    </div>
                    <h4 class="fw-bold">Tujuan</h4>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-dark"></i> Optimalisasi penggunaan fasilitas kampus</li>
                        <li><i class="fas fa-check text-dark"></i> Mempermudah proses peminjaman & perawatan</li>
                        <li><i class="fas fa-check text-dark"></i> Mendukung kegiatan akademik yang produktif</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Variabel untuk menyimpan chart instances
            let pieChart = null;
            let trendChart = null;

            // Load Trend Data saat pertama kali
            loadTrendData();

            // Load Periodes untuk dropdown
            loadPeriodes();

            // Form Submission for CSI Analysis
            $('#csiAnalysisForm').submit(function(e) {
                e.preventDefault();
                const periodeId = $(this).find('select[name="periode"]').val();

                if (!periodeId) {
                    showAlert('warning', 'Silakan pilih periode terlebih dahulu');
                    return;
                }

                loadCSIData(periodeId);
            });

            function loadPeriodes() {
                showLoading('#csiAnalysisForm select[name="periode"]', 'Memuat periode...');

                $.get('/api/periodes')
                    .done(function(data) {
                        const select = $('select[name="periode"]');
                        select.empty().append('<option value="">Pilih Periode</option>');

                        data.forEach(function(item) {
                            select.append(
                                `<option value="${item.id}">${item.tahun_akademik} - ${item.semester}</option>`
                            );
                        });
                    })
                    .fail(function() {
                        showAlert('danger', 'Gagal memuat data periode');
                    })
                    .always(function() {
                        removeLoading('#csiAnalysisForm select[name="periode"]');
                    });
            }

            function loadCSIData(periodeId) {
                showLoading('#csiAnalysisForm button[type="submit"]', 'Memuat...');
                $('#csiResultContainer').hide();

                $.get('/api/csi-analysis', {
                        periode_id: periodeId
                    })
                    .done(function(response) {
                        if (response.success) {
                            displayCSIData(response);
                        } else {
                            showAlert('warning', response.error || 'Tidak ada data untuk periode ini');
                            resetCSIContainer();
                        }
                    })
                    .fail(function(xhr) {
                        const errorMsg = xhr.responseJSON?.error || 'Terjadi kesalahan saat memuat data';
                        showAlert('danger', errorMsg);
                        resetCSIContainer();
                    })
                    .always(function() {
                        removeLoading('#csiAnalysisForm button[type="submit"]');
                    });
            }

            function loadTrendData() {
                $.get('/api/csi-trend')
                    .done(function(response) {
                        if (response.success) {
                            renderTrendChart(response.trend_data);
                            updateTrendAnalysis(response.latest_trend);
                        } else {
                            console.error('Gagal memuat data trend:', response.error);
                            $('.trend-analysis').html(`
                        <div class="alert alert-warning">
                            Data trend tidak tersedia
                        </div>
                    `);
                        }
                    })
                    .fail(function(xhr) {
                        console.error('Error loading trend data:', xhr.responseJSON?.error);
                        $('.trend-analysis').html(`
                    <div class="alert alert-danger">
                        Gagal memuat data trend
                    </div>
                `);
                    });
            }

            function displayCSIData(data) {
                // Update score and interpretation
                $('#csiScore').text(data.csi_score + '%');

                const interpretation = $('#csiInterpretation');
                interpretation.removeClass('alert-success alert-info alert-warning alert-danger');

                if (data.interpretation.includes('Sangat Puas')) {
                    interpretation.addClass('alert-success');
                } else if (data.interpretation.includes('Puas')) {
                    interpretation.addClass('alert-info');
                } else if (data.interpretation.includes('Cukup')) {
                    interpretation.addClass('alert-warning');
                } else {
                    interpretation.addClass('alert-danger');
                }

                interpretation.html(`
            <h4 class="mb-0">${data.interpretation}</h4>
            <p class="mb-0 mt-2">Berdasarkan ${data.total_respondents} responden (${data.periode})</p>
        `);

                // Update pie chart
                renderPieChart(data.satisfaction_distribution);

                // Show container
                $('#csiResultContainer').fadeIn();
            }

            function renderPieChart(distribution) {
                const ctx = document.getElementById('csiPieChart');

                // Destroy previous chart if exists
                if (pieChart) {
                    pieChart.destroy();
                }

                const labels = ['Sangat Puas', 'Puas', 'Netral', 'Tidak Puas', 'Sangat Tidak Puas'];
                const dataValues = [
                    distribution.sangat_puas || 0,
                    distribution.puas || 0,
                    distribution.netral || 0,
                    distribution.tidak_puas || 0,
                    distribution.sangat_tidak_puas || 0
                ];

                pieChart = new Chart(ctx, {
                    type: 'pie',
                    data: {
                        labels: labels,
                        datasets: [{
                            data: dataValues,
                            backgroundColor: ['#4CAF50', '#2196F3', '#FFC107', '#FF9800',
                                '#F44336'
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
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.label}: ${context.raw}%`;
                                    }
                                }
                            }
                        }
                    }
                });

                // Update legend
                const legendItems = [{
                        color: '#4CAF50',
                        label: 'Sangat Puas'
                    },
                    {
                        color: '#2196F3',
                        label: 'Puas'
                    },
                    {
                        color: '#FFC107',
                        label: 'Netral'
                    },
                    {
                        color: '#FF9800',
                        label: 'Tidak Puas'
                    },
                    {
                        color: '#F44336',
                        label: 'Sangat Tidak Puas'
                    }
                ];

                const legendHtml = legendItems.map(item => `
            <div class="legend-item d-inline-flex align-items-center me-3 mb-2">
                <span class="legend-color me-2" style="display:inline-block; width:12px; height:12px; background:${item.color}"></span>
                <span>${item.label}</span>
            </div>
        `).join('');

                $('.pie-legend').html(legendHtml);
            }

            function renderTrendChart(trendData) {
                const trendCtx = document.getElementById('csiTrendChart');

                // Destroy previous chart if exists
                if (trendChart) {
                    trendChart.destroy();
                }

                if (!trendData || trendData.length === 0) {
                    trendCtx.closest('.card-body').innerHTML =
                        '<div class="alert alert-warning">Data trend tidak tersedia</div>';
                    return;
                }

                const labels = trendData.map(item => item.periode);
                const dataPoints = trendData.map(item => item.score);
                const backgroundColors = trendData.map(item => {
                    if (!item.trend) return '#6c757d'; // gray for first data point
                    return item.trend === 'up' ? '#28a745' :
                        item.trend === 'down' ? '#dc3545' : '#ffc107';
                });

                trendChart = new Chart(trendCtx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Nilai CSI (%)',
                            data: dataPoints,
                            borderColor: '#4e73df',
                            backgroundColor: 'rgba(78, 115, 223, 0.05)',
                            pointBackgroundColor: backgroundColors,
                            pointRadius: 6,
                            pointHoverRadius: 8,
                            fill: true,
                            tension: 0.3
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return `${context.dataset.label}: ${context.raw}%`;
                                    }
                                }
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: false,
                                min: Math.max(0, Math.min(...dataPoints) - 10),
                                max: Math.min(100, Math.max(...dataPoints) + 10),
                                ticks: {
                                    callback: function(value) {
                                        return value + '%';
                                    }
                                }
                            }
                        }
                    }
                });
            }

            function updateTrendAnalysis(latestTrend) {
                if (!latestTrend) {
                    $('.trend-analysis').html(
                        '<div class="alert alert-info">Data trend terbaru tidak tersedia</div>');
                    return;
                }

                const trendBox = $('.trend-analysis');
                let alertClass, icon;

                if (latestTrend.trend === 'up') {
                    alertClass = 'alert-success';
                    icon = 'fa-arrow-up';
                } else if (latestTrend.trend === 'down') {
                    alertClass = 'alert-danger';
                    icon = 'fa-arrow-down';
                } else {
                    alertClass = 'alert-warning';
                    icon = 'fa-equals';
                }

                const trendText = latestTrend.trend === 'up' ? 'Meningkat' :
                    latestTrend.trend === 'down' ? 'Menurun' : 'Stabil';

                trendBox.html(`
            <div class="alert ${alertClass}">
                <h5 class="mb-2">
                    <i class="fas ${icon} me-2"></i>
                    ${trendText} dari periode sebelumnya
                </h5>
                <p class="mb-0">
                    <strong>Rekomendasi:</strong> ${latestTrend.recommendation}
                </p>
            </div>
        `);
            }

            function resetCSIContainer() {
                // Destroy charts
                if (pieChart) {
                    pieChart.destroy();
                    pieChart = null;
                }

                // Reset content
                $('#csiScore').text('');
                $('#csiInterpretation').html('').removeClass('alert-success alert-info alert-warning alert-danger');
                $('.pie-legend').html('');

                // Show empty state
                $('#csiResultContainer').show();
            }

            function showLoading(selector, text) {
                $(selector).prop('disabled', true);
                if ($(selector).is('button')) {
                    $(selector).html(`<i class="fas fa-spinner fa-spin me-1"></i> ${text}`);
                } else {
                    $(selector).prepend(`<option value="" disabled>${text}</option>`);
                }
            }

            function removeLoading(selector) {
                $(selector).prop('disabled', false);
                if ($(selector).is('button')) {
                    $(selector).html('<i class="fas fa-chart-pie me-1"></i> Tampilkan');
                } else {
                    $(selector).find('option[disabled]').remove();
                }
            }

            function showAlert(type, message) {
                const alert = `
            <div class="alert alert-${type} alert-dismissible fade show">
                <i class="fas fa-exclamation-circle me-2"></i>
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

                // Temporary show alert at the top of the section
                $('.section-padding.bg-light').prepend(alert);

                // Auto dismiss after 5 seconds
                setTimeout(() => {
                    $('.alert').alert('close');
                }, 5000);
            }
        });
    </script>
@endpush
