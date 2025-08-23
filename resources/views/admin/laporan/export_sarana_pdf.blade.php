<!-- resources/views/admin/laporan/export_sarana_pdf.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penggunaan Sarana</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 20px; }
        .period { margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Laporan Peminjaman Sarana</h2>
        <h3>Periode: {{ $tanggal_mulai }} s/d {{ $tanggal_selesai }}</h3>
    </div>

    <div class="summary">
        <p>Total Peminjaman: {{ $total }}</p>
        <p>Disetujui: {{ $disetujui }} | Ditolak: {{ $ditolak }} | Pending: {{ $pending }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Peminjam</th>
                <th>NIM</th>
                <th>Sarana</th>
                <th>Jenis Sarana</th>
                <th>Ruang</th>
                <th>Tanggal</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjaman as $index => $item)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $item->kode }}</td>
                <td>{{ $item->nama_peminjam }}</td>
                <td>{{ $item->nim }}</td>
                <td>{{ $item->sarana->nama }}</td>
                <td>{{ $item->sarana->jenisSarana->nama }}</td>
                <td>{{ $item->sarana->ruang->nama ?? '-' }}</td>
                <td>{{ $item->tgl_peminjaman }}</td>
                <td>{{ $item->waktu_peminjaman }}</td>
                <td>{{ $item->waktu_pengembalian }}</td>
                <td>{{ ucfirst($item->status_verifikasi) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
