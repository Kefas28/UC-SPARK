@extends('admin.layouts.main')

@section('title', 'Scan QR Code Sarana')

@section('content-admin')
    <div class="container py-4">
        <div class="card shadow rounded">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-qrcode me-2"></i> Scan QR Code Sarana</h5>
            </div>

            <div class="card-body">
                <div id="camera-status" class="alert alert-info d-flex align-items-center">
                    <i class="fas fa-info-circle me-2"></i> Arahkan kamera ke QR Code untuk memindai data sarana.
                </div>

                <div class="row">
                    <!-- Kamera -->
                    <div class="col-md-6 mb-4">
                        <div id="reader" class="border rounded shadow-sm w-100" style="min-height: 280px;"></div>
                        <select id="camera-select" class="form-select mt-3"></select>
                    </div>

                    <!-- Hasil Scan -->
                    <div class="col-md-6 mb-4">
                        <div id="scan-result" class="card border-success d-none h-100">
                            <div class="card-header bg-success text-white">
                                <h6 class="mb-0"><i class="fas fa-check-circle me-1"></i> Hasil Scan Sarana</h6>
                            </div>
                            <div class="card-body p-3">
                                <table class="table table-sm table-bordered mb-0">
                                    <tr>
                                        <th class="bg-light">Kode</th>
                                        <td id="result-kode">-</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Jenis</th>
                                        <td id="result-jenis">-</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Lokasi</th>
                                        <td id="result-lokasi">-</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Kondisi</th>
                                        <td id="result-kondisi">-</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Tanggal Perolehan</th>
                                        <td id="result-tanggal">-</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Waktu Scan</th>
                                        <td id="result-waktu">-</td>
                                    </tr>
                                    <tr>
                                        <th class="bg-light">Aksi</th>
                                        <td id="result-detail"></td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <div id="waiting-info" class="text-center text-muted mt-4">
                            <i class="fas fa-qrcode fa-3x mb-2"></i>
                            <p class="mb-0">Scan QR Code untuk melihat detail sarana.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://unpkg.com/html5-qrcode@2.3.8"></script>
    <script>
        const html5QrCode = new Html5Qrcode("reader");
        const selectCamera = document.getElementById("camera-select");

        function updateStatus(message, type = 'info') {
            const status = document.getElementById('camera-status');
            status.className = 'alert alert-' + type + ' d-flex align-items-center';
            status.innerHTML = `<i class="fas fa-info-circle me-2"></i> ${message}`;
        }

        function displayResult(data) {
            document.getElementById('result-kode').textContent = data.kode;
            document.getElementById('result-jenis').textContent = data.jenis_sarana;
            document.getElementById('result-lokasi').textContent = data.lokasi;
            document.getElementById('result-kondisi').textContent = data.kondisi;
            document.getElementById('result-tanggal').textContent = data.tanggal_perolehan;
            document.getElementById('result-waktu').textContent = new Date().toLocaleString();
            document.getElementById('result-detail').innerHTML = `
            <a href="${data.detail_url}" class="btn btn-sm btn-primary me-2" target="_blank">
                <i class="fas fa-eye"></i> Lihat Detail
            </a>
            <a href="${data.print_url}" class="btn btn-sm btn-warning" target="_blank">
                <i class="fas fa-print"></i> Cetak QR
            </a>
        `;

            document.getElementById('scan-result').classList.remove('d-none');
            document.getElementById('waiting-info').style.display = 'none';
        }

        function startScanner(cameraId) {
            html5QrCode.start(
                cameraId, {
                    fps: 10,
                    qrbox: {
                        width: 250,
                        height: 250
                    }
                },
                (decodedText, decodedResult) => {
                    html5QrCode.stop();
                    updateStatus("Memproses hasil scan...", "info");

                    fetch("{{ route('sarana.qr.handleScan') }}", {
                            method: "POST",
                            headers: {
                                "Content-Type": "application/json",
                                "X-CSRF-TOKEN": "{{ csrf_token() }}"
                            },
                            body: JSON.stringify({
                                qrcode: decodedText
                            })
                        })
                        .then(res => {
                            if (!res.ok) throw new Error("Data tidak ditemukan");
                            return res.json();
                        })
                        .then(response => {
                            if (response.status === "success") {
                                displayResult(response.data);
                                updateStatus("Scan berhasil", "success");
                                new Audio('https://www.soundjay.com/button/beep-07.wav').play().catch(() => {});
                                Swal.fire("Berhasil", "QR Code berhasil dipindai", "success");
                            } else {
                                throw new Error(response.message);
                            }
                        })
                        .catch(err => {
                            updateStatus("Gagal: " + err.message, "danger");
                            Swal.fire("Gagal", err.message, "error");
                        });
                }
            ).then(() => {
                updateStatus("Kamera aktif", 'success');
            }).catch(err => {
                updateStatus("Gagal memulai kamera: " + err.message, 'danger');
            });
        }

        Html5Qrcode.getCameras().then(cameras => {
            if (cameras.length === 0) return updateStatus("Tidak ada kamera ditemukan", 'danger');
            cameras.forEach((cam, idx) => {
                const opt = document.createElement("option");
                opt.value = cam.id;
                opt.text = cam.label || `Kamera ${idx + 1}`;
                selectCamera.appendChild(opt);
            });
            startScanner(selectCamera.value);
            selectCamera.addEventListener('change', function() {
                html5QrCode.stop().then(() => startScanner(this.value));
            });
        }).catch(err => updateStatus("Tidak dapat mengakses kamera: " + err.message, 'danger'));
    </script>
@endpush
