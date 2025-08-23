<?php

namespace App\Http\Controllers;

use App\Models\Sarana;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SaranaQrCodeController extends Controller
{
    // Generate dan tampilkan QR Code
    public function generate($id)
    {
        $sarana = Sarana::with(['jenisSarana', 'ruang.gedung'])->findOrFail($id);

        // Generate QR Code dengan URL detail sarana
        $qrCode = QrCode::size(150)->generate($sarana->kode);

        return view('admin.sapras.sarana.qrcode', compact('sarana', 'qrCode'));
    }

    public function print()
    {
    $saranas = Sarana::with(['jenisSarana', 'ruang'])->get();
    return view('admin.sapras.sarana.export-pdf', compact('saranas'));
    }

    // Cetak QR Code ke PDF
    // public function print()
    // {

    //     // If no ID provided, print all QR codes
    //     $saranas = Sarana::with(['jenisSarana', 'ruang.gedung'])
    //                     ->orderBy('jenis_sarana_id')
    //                     ->get();

    //     // Pre-generate QR codes for all items
    //     $saranas->each(function ($item) {
    //         $item->qrCode = QrCode::size(150)->generate($item->kode);
    //     });

    //     $pdf = Pdf::loadView('admin.sapras.sarana.export-pdf', [
    //         'saranas' => $saranas
    //     ]);

    //     return $pdf->stream('all-qr-codes-sarana.pdf');
    // }
    // Tampilkan detail sarana saat scan
    public function showDetail($id)
    {
        $sarana = Sarana::with(['jenisSarana', 'ruang.gedung'])->findOrFail($id);
        return view('admin.sapras.sarana.detail', compact('sarana'));
    }

    // Halaman manajemen QR Code
    public function qrManager()
    {
        $saranas = Sarana::with(['jenisSarana', 'ruang'])->get();
        return view('admin.sapras.sarana.qr-manager', compact('saranas'));
    }

    // Halaman scanner
    public function scan()
    {
        return view('admin.sapras.sarana.scan');
    }

    // Proses scan QR Code
    public function handleScan(Request $request)
    {
        $kode = trim($request->qrcode);

        Log::info("Kode yang discan: " . $kode);

        $sarana = Sarana::with(['jenisSarana', 'ruang.gedung'])
                    ->where('kode', $kode)
                    ->first();

        if (!$sarana) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data tidak ditemukan untuk kode: ' . $kode
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => [
                'kode' => $sarana->kode,
                'jenis_sarana' => $sarana->jenisSarana->nama ?? '-',
                'lokasi' => ($sarana->ruang->nama ?? '-') . ', ' . ($sarana->ruang->gedung->nama ?? '-'),
                'kondisi' => $sarana->kondisi,
                'tanggal_perolehan' => $sarana->tanggal_perolehan,
                'detail_url' => route('sarana.detail', $sarana->id),
                'print_url' => route('sarana.qr.print', $sarana->id),
            ]
        ]);
    }



    public function export()
    {
        $saranas = Sarana::with(['jenisSarana', 'ruang'])->get();
        $pdf = PDF::loadView('admin.sapras.sarana.export-pdf', compact('saranas'));

        return $pdf->download('laporan-sarana-'.date('Y-m-d').'.pdf');
    }

}
