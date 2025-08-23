<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sarana;
use App\Models\Perbaikan;
use App\Models\Periode;
use Illuminate\Support\Facades\Auth;

class PerbaikanController extends Controller
{
    /**
     * Menampilkan daftar sarana yang rusak atau dalam perbaikan
     */
public function index()
{
$saranas = Sarana::with([
'jenisSarana',
'perbaikan' => function ($query) {
$query->orderByDesc('created_at')->limit(1); // Ambil hanya 1 data terbaru
},
'inventarisir' => function ($query) {
$query->latest()->limit(1); // Ambil hanya 1 data terbaru
}
])
->where('status_kondisi', 'rusak')
->get();

return view('admin.inventaris.sapras_perbaikan.index', compact('saranas'));
}



    /**
     * Mengajukan perbaikan sarana
     */
     public function repair(Request $request, $id)
     {
     $request->validate([
     'tanggal_rusak' => 'nullable|date',
     'tanggal_mulai' => 'nullable|date',
     'vendor' => 'nullable|string|max:255'
     ]);

     $sarana = Sarana::with('inventarisir')->findOrFail($id);

     // Pastikan Periode aktif
     $periode = Periode::where('status', 'aktif')->first();


     if (!$periode) {
     return redirect()->back()->with('error', 'Periode akademik tidak ditemukan.');
     }

     // Ambil inventarisir terbaru dari sarana
     $inventarisirTerbaru = $sarana->inventarisir()->latest()->first();

     Perbaikan::create([
     'ruang_id' => $sarana->ruang_id,
     'sarana_id' => $id,
     'inventarisir_id' => $inventarisirTerbaru ? $inventarisirTerbaru->id : null, // ID Inventarisir terbaru
     'user_id' => Auth::id(),
     'tanggal_mulai' => $request->tanggal_mulai,
     'tanggal_rusak' => $request->tanggal_rusak,
     'vendor' => $request->vendor,
     'status' => 'proses',
     'periode_id' => $periode->id,
     ]);

     return redirect()->route('sapras.maintenance')->with('success', 'Perbaikan berhasil diajukan.');
     }

    /**
     * Membatalkan penggunaan sarana (Membuang)
     */
    public function discard($id)
    {
        $sarana = Sarana::findOrFail($id);
        $sarana->update(['status_kondisi' => 'tidak digunakan']);

        return redirect()->route('sapras.maintenance')->with('success', 'Barang telah dibuang.');
    }

    /**
     * Menandai perbaikan sebagai selesai atau tidak dapat diperbaiki
     */
    public function completeRepair(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:selesai,tidak dapat diperbaiki',
            'tanggal_selesai' => 'required|date',
            'catatan' => 'nullable|string|max:255'
        ]);

        $perbaikan = Perbaikan::where('sarana_id', $id)->where('status', 'proses')->firstOrFail();
        $perbaikan->update([
            'tanggal_selesai' => $request->tanggal_selesai,
            'status' => $request->status,
            'catatan' => $request->catatan
        ]);

        if ($request->status === 'selesai') {
            Sarana::where('id', $id)->update(['status_kondisi' => 'baik']);
        } elseif ($request->status === 'tidak dapat diperbaiki') {
            Sarana::where('id', $id)->update(['status_kondisi' => 'tidak digunakan']);
        }

        return redirect()->back()->with('success', 'Status perbaikan diperbarui.');
    }

       public function hilang()
       {
       $saranas = Sarana::with(['jenisSarana'])
       ->where('status_kondisi', 'hilang')->get();
       return view('admin.inventaris.sapras_hilang.index', compact('saranas'));
       }

       /**
       * Menampilkan daftar barang yang tidak dapat digunakan
       */
       public function tidakDigunakan()
       {
        $saranas = Sarana::with(['jenisSarana'])
        ->where('status_kondisi', 'tidak digunakan')->get();
       return view('admin.inventaris.sapras_tidak_digunakan.index', compact('saranas'));
       }
}
