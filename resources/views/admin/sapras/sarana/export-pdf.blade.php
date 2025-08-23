<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak QR Code Sarana</title>
    <style>
        @page {
            size: A4;
            margin: 10mm;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            margin: 0;
            padding: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .print-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            width: 100%;
        }

        .qr-card {
            background-color: #007bff;
            color: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            break-inside: avoid;
            page-break-inside: avoid;
        }

        .qr-code-container {
            margin: 10px auto;
            padding: 5px;
            background: white;
            display: inline-block;
            border-radius: 8px;
        }

        .qr-title {
            font-size: 16px;
            font-weight: bold;
            margin: 10px 0 5px;
        }

        .qr-code {
            width: 120px;
            height: 120px;
        }

        .qr-info {
            font-size: 12px;
            margin-top: 5px;
        }

        @media print {
            body {
                background-color: white !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .print-container {
                grid-template-columns: repeat(3, 1fr);
            }

            .qr-card {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
                background-color: #007bff !important;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>Daftar QR Code Sarana</h2>
        <p class="no-print">Dokumen ini akan otomatis dicetak</p>
    </div>

    <div class="print-container">
        @foreach ($saranas as $sarana)
            <div class="qr-card">
                <div class="qr-code-container">
                    {!! QrCode::size(120)->encoding('UTF-8')->generate($sarana->kode) !!}
                </div>
                <div class="qr-title">{{ $sarana->jenisSarana->nama }}</div>
                <div class="qr-info">Kode: {{ $sarana->kode }}</div>
                <div class="qr-info">Lokasi: {{ $sarana->ruang->nama ?? '-' }}</div>
            </div>
        @endforeach
    </div>

    <script>
        window.onload = function() {
            setTimeout(function() {
                window.print();
                setTimeout(window.close, 500);
            }, 500);
        }
    </script>
</body>

</html>
