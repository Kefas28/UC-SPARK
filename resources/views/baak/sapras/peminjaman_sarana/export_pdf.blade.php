<!DOCTYPE html>
<html>

<head>
    <title>Laporan Peminjaman Sarana</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0 auto;
            width: 1000px
        }

        .header {
            text-align: center;
            margin-bottom: 20px
        }

        .logo {
            width: 100px;
            float: left;
            margin-right: 20px
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            text-decoration: underline
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px
        }

        .table th,
        .table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center
        }

        .table th {
            background-color: #f2f2f2
        }

        .watermark {
            position: absolute;
            top: 20%;
            left: 20%;
            opacity: 0.05;
            font-size: 200pt;
            filter: alpha(opacity=20);
        }

        .footer {
            text-align: right;
            margin-top: 50px
        }

        .summary {
            margin-top: 30px
        }
    </style>
</head>

<body onload="window.print()">
    <div class="watermark">ASLI</div>

    <div class="header">
        <img src="{{ asset('assets_cetak/logo.png') }}" class="logo">
        <h2>Universitas Catur Insan Cendekia</h2>
        <p>Jl. Kesambi No.202, Drajat, Kec. Kesambi, Kota Cirebon, Jawa Barat 45133</p>
        <hr>
        <h3 class="title">LAPORAN PEMINJAMAN SARANA</h3>
        <p>Periode: {{ \Carbon\Carbon::parse($tanggal_mulai)->format('d F Y') }} s/d
            {{ \Carbon\Carbon::parse($tanggal_selesai)->format('d F Y') }}</p>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Peminjam</th>
                <th>NIM</th>
                <th>Sarana</th>
                <th>Jenis</th>
                <th>Ruang</th>
                <th>Tanggal</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($peminjaman as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->kode }}</td>
                    <td>{{ $item->nama_peminjam }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->sarana->nama }}</td>
                    <td>{{ $item->sarana->jenisSarana->nama }}</td>
                    <td>{{ $item->sarana->ruang->nama ?? '-' }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tgl_peminjaman)->format('d/m/Y') }}</td>
                    <td>{{ $item->waktu_peminjaman }}</td>
                    <td>{{ $item->waktu_pengembalian }}</td>
                    <td>{{ ucfirst($item->status_verifikasi) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <h4>Ringkasan:</h4>
        <p>Total Peminjaman: {{ $total }}</p>
        <p>Disetujui: {{ $disetujui }}</p>
        <p>Ditolak: {{ $ditolak }}</p>
        <p>Pending: {{ $pending }}</p>
    </div>

    <div class="footer">
        <p>Cirebon, {{ \Carbon\Carbon::now()->format('d F Y') }}</p>
        <br><br><br>
        <p>Bagian Sarana dan Prasarana</p>
    </div>
</body>

</html>
