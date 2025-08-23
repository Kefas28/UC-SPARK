<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TidakDigunakan;
use App\Models\Sarana;
use App\Models\Inventarisir;

class TidakDigunakanController extends Controller
{

public function index()
{
$tidakDigunakan = TidakDigunakan::with(['sarana.jenisSarana', 'sarana.ruang', 'inventarisir'])->get();
return view('admin.inventaris.sapras_tidak_digunakan.index', compact('tidakDigunakan'));
}



    // Form tambah barang tidak digunakan
    public function create()
    {
        $saranas = Sarana::where('status_kondisi', 'tidak digunakan')->get();
        return view('tidak_digunakan.create', compact('saranas'));
    }

    // Simpan data barang tidak digunakan
    public function store(Request $request)
    {
        $request->validate([
            'sarana_id' => 'required|exists:saranas,id',
            'tanggal_tidak_digunakan' => 'required|date',
            'keterangan' => 'nullable|string'
        ]);

        $inventarisir = Inventarisir::where('sarana_id', $request->sarana_id)->latest()->first();

        TidakDigunakan::create([
            'sarana_id' => $request->sarana_id,
            'inventarisir_id' => $inventarisir ? $inventarisir->id : null,
            'tanggal_tidak_digunakan' => $request->tanggal_tidak_digunakan,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('tidak_digunakan.index')->with('success', 'Barang tidak digunakan berhasil ditambahkan.');
    }

    // Form edit barang tidak digunakan
public function edit(TidakDigunakan $tidakDigunakan)
{
$saranas = Sarana::where('status_kondisi', 'tidak digunakan')->get();
return view('tidak_digunakan.edit', compact('tidakDigunakan', 'saranas'));
}

    // Update data barang tidak digunakan
    public function update(Request $request, TidakDigunakan $tidakDigunakan)
    {
        $request->validate([
            'tanggal_tidak_digunakan' => 'required|date',
            'keterangan' => 'nullable|string'
        ]);

        $tidakDigunakan->update([
            'tanggal_tidak_digunakan' => $request->tanggal_tidak_digunakan,
            'keterangan' => $request->keterangan
        ]);

        return redirect()->route('tidak_digunakan.index')->with('success', 'Data barang tidak digunakan berhasil diperbarui.');
    }

    // Hapus data barang tidak digunakan
    public function destroy(TidakDigunakan $tidakDigunakan)
    {
        $tidakDigunakan->delete();
        return redirect()->route('tidak_digunakan.index')->with('success', 'Data barang tidak digunakan berhasil dihapus.');
    }



}
