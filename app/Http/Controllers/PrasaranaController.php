<?php

namespace App\Http\Controllers;

use App\Models\Prasarana;
use Illuminate\Http\Request;

class PrasaranaController extends Controller
{

    
    public function index()
    {
    $prasaranas = Prasarana::all();
    return view('admin.sapras.prasarana.index', compact('prasaranas'));
    }

    public function create()
    {
    return view('admin.sapras.prasarana.create');
    }

    public function store(Request $request)
    {
    $request->validate([
    'nama_prasarana' => 'required',
    'total_luas' => 'required|integer',
    'kapasitas' => 'required|integer',
    'keterangan' => 'nullable',
    ]);

    $input = $request->all();

    Prasarana::create($input);

    return redirect()->route('prasarana.index')->with('success', 'Data prasarana berhasil ditambahkan');
    }

    public function show($id)
    {
    $prasarana = Prasarana::findOrFail($id);
    return view('admin.sapras.prasarana.show', compact('prasarana'));
    }

    public function edit($id)
    {
    $prasarana = Prasarana::findOrFail($id);
    return view('admin.sapras.prasarana.edit', compact('prasarana'));
    }

    public function update(Request $request, $id)
    {
    $request->validate([
    'nama_prasarana' => 'required',
    'total_luas' => 'required|integer',
    'kapasitas' => 'required|integer',
    'keterangan' => 'nullable',
    ]);

    $input = $request->all();

    $prasarana = Prasarana::findOrFail($id);
    $prasarana->update($input);

    return redirect()->route('prasarana.index')->with('success', 'Data prasarana berhasil diperbarui');
    }

    public function destroy($id)
    {
    $prasarana = Prasarana::findOrFail($id);
    $prasarana->delete();

    return redirect()->route('prasarana.index')->with('success', 'Data prasarana berhasil dihapus');
    }
}
