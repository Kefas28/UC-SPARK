<?php

namespace App\Http\Controllers;

use App\Models\JenisSarana;
use App\Models\KategoriSarana;
use Illuminate\Http\Request;

class JenisSaranaController extends Controller
{
    public function index()
    {
        $jenisSaranas = JenisSarana::with('kategoriSarana')->get();
        return view('admin.sapras.jenis_sarana.index', compact('jenisSaranas'));
    }

    public function create()
    {
        $kategoris = KategoriSarana::all();
        return view('admin.sapras.jenis_sarana.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_sarana_id' => 'required|exists:kategori_saranas,id',
            'nama' => 'required',
            'kode' => 'required|unique:jenis_saranas,kode',
        ]);

        JenisSarana::create([
            'kategori_sarana_id' => $request->kategori_sarana_id,
            'nama' => $request->nama,
            'kode' => $request->kode,
        ]);

        return redirect()->route('jenis_sarana.index')->with('success', 'Jenis Sarana berhasil ditambahkan');
    }

    public function show($id)
    {
        $jenisSarana = JenisSarana::findOrFail($id);
        return view('admin.sapras.jenis_sarana.show', compact('jenisSarana'));
    }

    public function edit($id)
    {
        $jenisSarana = JenisSarana::findOrFail($id);
        $kategoris = KategoriSarana::all();
        return view('admin.sapras.jenis_sarana.edit', compact('jenisSarana', 'kategoris'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kategori_sarana_id' => 'required|exists:kategori_saranas,id',
            'nama' => 'required',
            'kode' => 'required|unique:jenis_saranas,kode,' . $id,
        ]);

        $jenisSarana = JenisSarana::findOrFail($id);
        $jenisSarana->update([
            'kategori_sarana_id' => $request->kategori_sarana_id,
            'nama' => $request->nama,
            'kode' => $request->kode,
        ]);

        return redirect()->route('jenis_sarana.index')->with('success', 'Jenis Sarana berhasil diperbarui');
    }

    public function destroy($id)
    {
        $jenisSarana = JenisSarana::findOrFail($id);
        $jenisSarana->delete();

        return redirect()->route('jenis_sarana.index')->with('success', 'Jenis Sarana berhasil dihapus');
    }
}
