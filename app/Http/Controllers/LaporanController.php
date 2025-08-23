<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PeminjamanSarana;
use App\Models\PeminjamanPrasarana;

class LaporanController extends Controller
{
    // SARANA
    public function saranaIndex()
    {
        return view('admin.laporan.sarana');
    }

    public function exportSarana(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'format' => 'required|in:pdf,excel'
        ]);

        $peminjaman = PeminjamanSarana::with(['sarana.jenisSarana', 'sarana.ruang', 'user'])
            ->whereBetween('tgl_peminjaman', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ])
            ->orderBy('tgl_peminjaman')
            ->get();

        $data = [
            'peminjaman' => $peminjaman,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'total' => $peminjaman->count(),
            'disetujui' => $peminjaman->where('status_verifikasi', 'disetujui')->count(),
            'ditolak' => $peminjaman->where('status_verifikasi', 'ditolak')->count(),
            'pending' => $peminjaman->where('status_verifikasi', 'pending')->count()
        ];

        if ($request->format === 'pdf') {
            return view('admin.laporan.export_sarana_pdf', $data);
        } else {
            $filename = 'Laporan_Sarana_' . $request->tanggal_mulai . '_sd_' . $request->tanggal_selesai . '.csv';
            $headers = [
                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate"
            ];

            return response()->stream(function() use ($data) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, [
                    'No', 'Kode', 'Nama Peminjam', 'NIM',
                    'Sarana', 'Jenis Sarana', 'Ruang',
                    'Tanggal Peminjaman', 'Waktu Mulai',
                    'Waktu Selesai', 'Status Verifikasi', 'Status Peminjaman'
                ]);

                foreach ($data['peminjaman'] as $index => $item) {
                    fputcsv($handle, [
                        $index + 1,
                        $item->kode,
                        $item->nama_peminjam,
                        $item->nim,
                        $item->sarana->nama,
                        $item->sarana->jenisSarana->nama,
                        $item->sarana->ruang->nama ?? '-',
                        $item->tgl_peminjaman,
                        $item->waktu_peminjaman,
                        $item->waktu_pengembalian,
                        $item->status_verifikasi,
                        $item->status_peminjaman
                    ]);
                }

                fclose($handle);
            }, 200, $headers);
        }
    }

    // PRASARANA
    public function prasaranaIndex()
    {
        return view('admin.laporan.prasarana');
    }

    public function exportPrasarana(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'format' => 'required|in:pdf,excel'
        ]);

        $peminjaman = PeminjamanPrasarana::with(['ruang', 'user'])
            ->whereBetween('tgl_peminjaman', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ])
            ->orderBy('tgl_peminjaman')
            ->get();

        $data = [
            'peminjaman' => $peminjaman,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'total' => $peminjaman->count(),
            'disetujui' => $peminjaman->where('status_verifikasi', 'disetujui')->count(),
            'ditolak' => $peminjaman->where('status_verifikasi', 'ditolak')->count(),
            'pending' => $peminjaman->where('status_verifikasi', 'pending')->count()
        ];

        if ($request->format === 'pdf') {
            return view('admin.laporan.export_prasarana_pdf', $data);
        } else {
            $filename = 'Laporan_Prasarana_' . $request->tanggal_mulai . '_sd_' . $request->tanggal_selesai . '.csv';
            $headers = [
                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate"
            ];

            return response()->stream(function() use ($data) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, [
                    'No', 'Kode', 'Nama Peminjam', 'NIM',
                    'Ruang', 'Tanggal Peminjaman', 'Waktu Mulai',
                    'Waktu Selesai', 'Status Verifikasi', 'Status Peminjaman'
                ]);

                foreach ($data['peminjaman'] as $index => $item) {
                    fputcsv($handle, [
                        $index + 1,
                        $item->kode,
                        $item->nama_peminjam,
                        $item->nim,
                        $item->ruang->nama,
                        $item->tgl_peminjaman,
                        $item->waktu_peminjaman,
                        $item->waktu_pengembalian,
                        $item->status_verifikasi,
                        $item->status_peminjaman
                    ]);
                }

                fclose($handle);
            }, 200, $headers);
        }
    }
}
