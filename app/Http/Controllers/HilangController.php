<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Hilang;
use App\Models\Sarana;
use App\Models\Inventarisir;

class HilangController extends Controller
{
    // Menampilkan daftar barang hilang
public function index()
{
$hilangs = Hilang::with(['sarana.jenisSarana', 'sarana.ruang', 'inventarisir'])
->whereHas('sarana', function ($query) {
$query->where('status_kondisi', 'hilang');
})
->get();

return view('admin.inventaris.sapras_hilang.index', compact('hilangs'));
}


    // Form tambah barang hilang
    public function create()
    {
        $saranas = Sarana::where('status_kondisi', 'hilang')->get();
        return view('hilang.create', compact('saranas'));
    }

    // Simpan data barang hilang
    public function store(Request $request)
    {
        $request->validate([
            'sarana_id' => 'required|exists:saranas,id',
            'tanggal_hilang' => 'required|date',
            'keterangan' => 'nullable|string'
        ]);

        $inventarisir = Inventarisir::where('sarana_id', $request->sarana_id)->latest()->first();

        Hilang::create([
            'sarana_id' => $request->sarana_id,
            'inventarisir_id' => $inventarisir ? $inventarisir->id : null,
            'tanggal_hilang' => $request->tanggal_hilang,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('hilang.index')->with('success', 'Barang hilang berhasil ditambahkan.');
    }

    // Form edit barang hilang
    public function edit(Hilang $hilang)
    {
        return view('hilang.edit', compact('hilang'));
    }

    // Update data barang hilang
   public function update(Request $request, $id)
   {
        $request->validate([
            'tanggal_hilang' => 'required|date',
            'keterangan' => 'required|string',
        ]);

        $hilang = Hilang::findOrFail($id);
        $hilang->update([
            'tanggal_hilang' => $request->tanggal_hilang,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('hilang.index')->with('success', 'Data barang hilang diperbarui.');
   }


    // Hapus data barang hilang
    public function destroy(Hilang $hilang)
    {
        $hilang->delete();
        return redirect()->route('hilang.index')->with('success', 'Data barang hilang berhasil dihapus.');
    }
}
