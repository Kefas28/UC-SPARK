<?php
namespace App\Http\Controllers;

use App\Models\KategoriSarana;
use Illuminate\Http\Request;

class KategoriSaranaController extends Controller
{
public function index()
{
$kategoris = KategoriSarana::all();
return view('admin.sapras.kategori.index', compact('kategoris'));
}

public function create()
{
return view('admin.sapras.kategori.create');
}

public function store(Request $request)
{
$request->validate([
'nama' => 'required',
'kode' => 'required|unique:kategori_saranas,kode',
]);

KategoriSarana::create($request->all());

return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan');
}

public function show($id)
{
$kategori = KategoriSarana::findOrFail($id);
return view('admin.sapras.kategori.show', compact('kategori'));
}

public function edit($id)
{
$kategori = KategoriSarana::findOrFail($id);
return view('admin.sapras.kategori.edit', compact('kategori'));
}

public function update(Request $request, $id)
{
$request->validate([
'nama' => 'required',
'kode' => 'required|unique:kategori_saranas,kode,' . $id,
]);

$kategori = KategoriSarana::findOrFail($id);
$kategori->update($request->all());

return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui');
}

public function destroy($id)
{
$kategori = KategoriSarana::findOrFail($id);
$kategori->delete();

return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus');
}
}
