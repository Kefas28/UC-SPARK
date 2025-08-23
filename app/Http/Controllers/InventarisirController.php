<?php

namespace App\Http\Controllers;

use App\Models\Hilang;
use Illuminate\Http\Request;
use App\Models\Inventarisir;
use App\Models\Perbaikan;
use App\Models\Sarana;
use App\Models\Ruang;
use App\Models\Gedung;
use App\Models\Kampus;
use App\Models\Periode;
use App\Models\TidakDigunakan;


class InventarisirController extends Controller
{
    // Menampilkan daftar ruangan dengan inventarisasi terakhir
public function listRuangan(Request $request)
{
    $bulanSekarang = $request->input('bulan', now()->month);
    $tahunSekarang = $request->input('tahun', now()->year);
    $kampusId = $request->input('kampus_id');
    $gedungId = $request->input('gedung_id');

    $query = Ruang::with(['inventarisir' => function ($q) use ($bulanSekarang, $tahunSekarang) {
        $q->whereMonth('tanggal_pemeriksaan', $bulanSekarang)
          ->whereYear('tanggal_pemeriksaan', $tahunSekarang)
          ->orderByDesc('tanggal_pemeriksaan');
    }, 'gedung.kampus']);

    if ($kampusId) {
        $query->whereHas('gedung.kampus', fn($q) => $q->where('id', $kampusId));
    }

    if ($gedungId) {
        $query->where('gedung_id', $gedungId);
    }

    $ruangList = $query->get();
    $kampusList = Kampus::all();
    $gedungList = Gedung::when($kampusId, fn($q) => $q->where('kampus_id', $kampusId))->get();

    return view('admin.inventaris.inventarisir.list_ruang', compact(
        'ruangList', 'bulanSekarang', 'tahunSekarang', 'kampusList', 'gedungList'
    ));
}



public function index(Request $request, $ruang_id)
{
    $bulan = $request->input('bulan', date('m'));
    $tahun = $request->input('tahun', date('Y'));

    $ruangan = Ruang::findOrFail($ruang_id);

    $saranaList = Sarana::with('jenisSarana')
        ->where('ruang_id', $ruang_id)
        ->get();

    // histori inventarisasi bulan & tahun yg dipilih
    $inventarisirList = Inventarisir::where('ruang_id', $ruang_id)
        ->whereMonth('tanggal_pemeriksaan', $bulan)
        ->whereYear('tanggal_pemeriksaan', $tahun)
        ->get()
        ->keyBy('sarana_id');

    return view('admin.inventaris.inventarisir.index', compact('ruangan', 'saranaList', 'inventarisirList', 'bulan', 'tahun'));
}



public function store(Request $request)
{
$request->validate([
'tanggal_pemeriksaan' => 'required|date',
'ruang_id' => 'required|exists:ruangs,id',
'sarana' => 'required|array',
]);

$tanggal = $request->tanggal_pemeriksaan;
$ruang_id = $request->ruang_id;
$saranaData = $request->sarana;
$user_id = auth()->id();

$periode = Periode::where('status', 'aktif')->first();

foreach ($saranaData as $sarana_id => $data) {
$inventarisir = Inventarisir::updateOrCreate(
['tanggal_pemeriksaan' => $tanggal, 'ruang_id' => $ruang_id, 'sarana_id' => $sarana_id],
[
'status_kondisi' => $data['status_kondisi'],
'catatan' => $data['catatan'] ?? null,
'user_id' => $user_id,
'periode_id' => $periode->id,
]
);

// Update status kondisi sarana
Sarana::where('id', $sarana_id)->update(['status_kondisi' => $data['status_kondisi']]);

// Jika status sarana "tidak digunakan", simpan ke tabel tidak_digunakan
if ($data['status_kondisi'] == 'tidak digunakan') {
TidakDigunakan::updateOrCreate(
['sarana_id' => $sarana_id],
[
'inventarisir_id' => $inventarisir->id,
'tanggal_tidak_digunakan' => $tanggal,
'keterangan' => $data['catatan'] ?? 'Tidak disebutkan',
]
);
}

// Jika status sarana "hilang", simpan ke tabel hilang
if ($data['status_kondisi'] == 'hilang') {
Hilang::updateOrCreate(
['sarana_id' => $sarana_id],
[
'inventarisir_id' => $inventarisir->id,
'tanggal_hilang' => $tanggal,
'keterangan' => $data['catatan'] ?? 'Tidak disebutkan',
'user_id' => $user_id,
]
);
}
}

   $periode = Periode::where('status', 'aktif')->first();

 // Jika status sarana "rusak", simpan ke tabel perbaikan
 if ($data['status_kondisi'] == 'rusak') {
 Perbaikan::updateOrCreate(
 ['sarana_id' => $sarana_id],
 [
 'inventarisir_id' => $inventarisir->id,
 'catatan' => $data['catatan'] ?? 'Belum ada keterangan',
 'ruang_id' => $ruang_id,
     'user_id' => $user_id,
 'periode_id' => $periode->id,
 ]
 );
 }

return redirect()->route('inventarisir.index', ['ruang_id' => $ruang_id, 'tanggal' => $tanggal])
->with('success', 'Inventarisasi berhasil disimpan.');
}


    // Menghapus data inventarisir
    public function destroy($id)
    {
        $inventarisir = Inventarisir::findOrFail($id);
        $inventarisir->delete();

        return redirect()->back()->with('success', 'Data inventarisir berhasil dihapus.');
    }

    // Laporan Inventarisir
public function report(Request $request)
{
    $bulan = $request->input('bulan', date('m'));
    $tahun = $request->input('tahun', date('Y'));
    $ruang_id = $request->input('ruang_id');

    $query = \App\Models\Inventarisir::with(['sarana.jenisSarana', 'ruang'])
        ->whereMonth('tanggal_pemeriksaan', $bulan)
        ->whereYear('tanggal_pemeriksaan', $tahun)
        ->when($ruang_id, fn($q) => $q->where('ruang_id', $ruang_id))
        ->orderBy('sarana_id') // agar histori sarana berurutan
        ->orderByDesc('tanggal_pemeriksaan');

    $results = $query->get();

    $ruangList = \App\Models\Ruang::all();

    return view('admin.inventaris.inventarisir.report', compact('results', 'ruangList', 'bulan', 'tahun', 'ruang_id'));
}



}
