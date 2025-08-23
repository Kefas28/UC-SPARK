<?php

namespace App\Http\Controllers;

use App\Models\Kampus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KampusController extends Controller
{
    public function index()
    {
        $userRole = Auth::user()->role;

        $viewPath = match ($userRole) {
            'mahasiswa' => 'mahasiswa.prasarana.kampus.index',
            'dosen' => 'dosen.prasarana.kampus.index',
            default => 'admin.prasarana.kampus.index',
        };

        $kampus = Kampus::all();
        return view($viewPath, compact('kampus'));
    }

    public function create()
    {
        return view('admin.prasarana.kampus.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:kampuses',
            'lokasi' => 'required',
            'alamat' => 'required',
            'luas_tanah' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status_kondisi' => 'required|in:baik,maintenance,tidak baik',
            'status_mahasiswa' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
            'status_dosen' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
        ]);

        $input = $request->all();

        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('images'), $imageName);
            $input['gambar'] = 'images/'.$imageName;
        }

        Kampus::create($input);

        return redirect()->route('kampus.index')->with('success', 'Data kampus berhasil ditambahkan');
    }

    public function show($id)
    {
        $kampus = Kampus::findOrFail($id);
        return view('admin.prasarana.kampus.show', compact('kampus'));
    }

    public function edit($id)
    {
        $kampus = Kampus::findOrFail($id);
        return view('admin.prasarana.kampus.edit', compact('kampus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required|unique:kampuses,kode,'.$id,
            'lokasi' => 'required',
            'alamat' => 'required',
            'luas_tanah' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status_kondisi' => 'required|in:baik,maintenance,tidak baik',
            'status_mahasiswa' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
            'status_dosen' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
        ]);

        $input = $request->all();

        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('images'), $imageName);
            $input['gambar'] = 'images/'.$imageName;
        }

        $kampus = Kampus::findOrFail($id);
        $kampus->update($input);

        return redirect()->route('kampus.index')->with('success', 'Data kampus berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kampus = Kampus::findOrFail($id);
        $kampus->delete();

        return redirect()->route('kampus.index')->with('success', 'Data kampus berhasil dihapus');
    }
}
