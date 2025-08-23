<?php

namespace App\Http\Controllers;

use App\Models\Gedung;
use App\Models\Kampus;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GedungController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $gedungs = Gedung::with(['kampus'])->get();
        return view('admin.prasarana.gedung.index', compact('gedungs'));
    }

    public function create()
    {
        $kampus = Kampus::all();
        return view('admin.prasarana.gedung.create', compact('kampus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kampus_id' => 'required|exists:kampuses,id',
            'kode' => [
                'required',
                'string',
                Rule::unique('gedungs')->where(function ($query) use ($request) {
                    return $query->where('kampus_id', $request->kampus_id);
                })
            ],
            'nama' => 'required|string|max:255',
            'lokasi' => 'required|string|max:255',
            'lantai' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status_kondisi' => 'required|in:baik,maintenance,tidak baik',
            'status_mahasiswa' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
            'status_dosen' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
        ]);

        $path = null;
        if ($request->hasFile('gambar')) {
            $imageName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $imageName);
            $path = 'images/' . $imageName;
        }

        Gedung::create([
            'kampus_id' => $request->kampus_id,
            'kode' => $request->kode,  // Kode hanya unik dalam kampus yang sama
            'nama' => $request->nama,
            'lokasi' => $request->lokasi,
            'lantai' => $request->lantai,
            'gambar' => $path,
                 'status_kondisi' => $request->status_kondisi,
                 'status_mahasiswa' => $request->status_mahasiswa,
                 'status_dosen' => $request->status_dosen,
        ]);

        return redirect()->route('gedung.index')->with('success', 'Data gedung berhasil ditambahkan');
    }

    public function edit($id)
    {
        $gedung = Gedung::findOrFail($id);
        $kampus = Kampus::all();
        return view('admin.prasarana.gedung.edit', compact('gedung', 'kampus'));
    }

    public function update(Request $request, $id)
    {
        $gedung = Gedung::findOrFail($id);

        $request->validate([
            'kampus_id' => 'required|exists:kampuses,id',
            'kode' => [
                'required',
                'string',
                Rule::unique('gedungs')->where(function ($query) use ($request, $id) {
                    return $query->where('kampus_id', $request->kampus_id)->where('id', '!=', $id);
                })
            ],
            'nama' => 'required',
            'lokasi' => 'required',
            'lantai' => 'required|integer|min:1',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status_kondisi' => 'required|in:baik,maintenance,tidak baik',
            'status_mahasiswa' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
            'status_dosen' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
        ]);

        $path = $gedung->gambar;
        if ($request->hasFile('gambar')) {
            $imageName = time() . '.' . $request->gambar->extension();
            $request->gambar->move(public_path('images'), $imageName);
            $path = 'images/' . $imageName;
        }

        $gedung->update([
            'kampus_id' => $request->kampus_id,
            'kode' => $request->kode,
            'nama' => $request->nama,
            'lokasi' => $request->lokasi,
            'lantai' => $request->lantai,
            'gambar' => $path,
            'status_kondisi' => $request->status_kondisi,
            'status_mahasiswa' => $request->status_mahasiswa,
            'status_dosen' => $request->status_dosen,
        ]);

        return redirect()->route('gedung.index')->with('success', 'Data gedung berhasil diperbarui');
    }

    public function destroy($id)
    {
        $gedung = Gedung::findOrFail($id);
        $gedung->delete();

        return redirect()->route('gedung.index')->with('success', 'Data gedung berhasil dihapus');
    }
}
