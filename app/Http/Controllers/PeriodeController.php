<?php

namespace App\Http\Controllers;

use App\Models\Periode;
use Illuminate\Http\Request;

class PeriodeController extends Controller
{
    public function index()
    {
        // Ambil semua periode dan tentukan status aktif secara otomatis berdasarkan tanggal
        $periodes = Periode::orderByDesc('tahun_akademik')
            ->orderByRaw("FIELD(semester, 'genap', 'ganjil')")
            ->get()
            ->map(function ($periode) {
                $today = now()->toDateString();
                $periode->status = ($periode->mulai <= $today && $periode->selesai >= $today) ? 'aktif' : 'tidak aktif';
                return $periode;
            });

        return view('admin.data_master.periode.index', compact('periodes'));
    }


    public function create()
    {
        return view('admin.data_master.periode.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'semester' => 'required|in:ganjil,genap',
            'tahun_akademik' => 'required|string|max:20',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after:mulai',
        ]);

        // Simpan tanpa status, karena dihitung otomatis
        Periode::create($request->only(['semester', 'tahun_akademik', 'mulai', 'selesai']));

        return redirect()->route('periode.index')->with('success', 'Periode berhasil ditambahkan!');
    }

    public function edit(Periode $periode)
    {
        return view('admin.data_master.periode.edit', compact('periode'));
    }

   public function update(Request $request, Periode $periode)
    {
        $request->validate([
            'semester' => 'required|in:ganjil,genap',
            'tahun_akademik' => 'required|string|max:20',
            'mulai' => 'required|date',
            'selesai' => 'required|date|after:mulai',
        ]);

        $periode->update($request->only(['semester', 'tahun_akademik', 'mulai', 'selesai']));

        return redirect()->route('periode.index')->with('success', 'Periode berhasil diupdate!');
    }

    public function destroy(Periode $periode)
    {
        $periode->delete();
        return redirect()->route('periode.index')->with('success', 'Periode berhasil dihapus!');
    }
}
