<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>QR Code Sarana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }

        .qr-code-container {
            text-align: center;
            margin: 20px auto;
        }

        .qr-info {
            margin-top: 15px;
            font-size: 14px;
        }

        .qr-code {
            margin: 0 auto;
            width: 200px;
        }
    </style>
</head>

<body>
    <div class="qr-code-container">
        <h2>QR Code Sarana</h2>
        <div class="qr-code">
            {!! $sarana->qrCode !!}
            <div class="qr-info">
                <p><strong>Jenis Sarana:</strong> {{ $sarana->jenisSarana->nama }}</p>
                <p><strong>Kode:</strong> {{ $sarana->kode }}</p>
                <p><strong>Lokasi:</strong> {{ $sarana->ruang->nama }}, {{ $sarana->ruang->gedung->nama }}</p>
                <p><strong>Tanggal Perolehan :</strong>{{ $sarana->tanggal_perolehan }}</p>
            </div>
        </div>
</body>

</html>
