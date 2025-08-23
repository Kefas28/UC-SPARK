<?php

namespace App\Http\Controllers;
use App\Models\Periode;
use Illuminate\Http\Request;

class PageController extends Controller
{
public function profil()
{
return view('landing.pages.profil');
}

public function kepuasan()
{
$periodes = Periode::orderBy('tahun_akademik', 'desc')
->orderByRaw("FIELD(semester, 'genap', 'ganjil')")
->get();
return view('landing.pages.kepuasan', compact('periodes'));
}


public function denah()
{
return view('landing.pages.denah');
}

public function sarana(Request $request)
{
    // Ambil data untuk filter dropdown
    $kampusList = \App\Models\Kampus::select('id', 'lokasi')->get();
    $gedungList = \App\Models\Gedung::select('id', 'nama', 'kampus_id')->get();
    $ruangList = \App\Models\Ruang::select('id', 'nama', 'gedung_id')->get();

    // Query data sarana dengan relasi
    $query = \App\Models\Sarana::with(['jenisSarana', 'ruang.gedung.kampus'])
                ->orderBy('jenis_sarana_id')
                ->orderBy('kode');

    // Filter berdasarkan kampus
    if ($request->kampus) {
        $query->whereHas('ruang.gedung', function($q) use ($request) {
            $q->where('kampus_id', $request->kampus);
        });
    }

    // Filter berdasarkan gedung
    if ($request->gedung) {
        $query->whereHas('ruang', function($q) use ($request) {
            $q->where('gedung_id', $request->gedung);
        });
    }

    // Filter berdasarkan ruang
    if ($request->ruang) {
        $query->where('ruang_id', $request->ruang);
    }

    $saranaList = $query->paginate(10);

    return view('landing.pages.sarana', compact(
        'kampusList',
        'gedungList',
        'ruangList',
        'saranaList'
    ));
}

public function prasarana(Request $request)
{
    // Ambil data kampus & gedung untuk filter
    $kampusList = \App\Models\Kampus::select('id', 'lokasi')->get();
    $gedungList = \App\Models\Gedung::select('id', 'nama', 'kampus_id')->get();

    // Query ruangan dengan relasi
    $query = \App\Models\Ruang::with(['gedung.kampus']);

    if ($request->kampus) {
        $query->whereHas('gedung', function($q) use ($request) {
            $q->where('kampus_id', $request->kampus);
        });
    }
    if ($request->gedung) {
        $query->where('gedung_id', $request->gedung);
    }

    $ruangs = $query->paginate(10);

    return view('landing.pages.prasarana', compact('kampusList', 'gedungList', 'ruangs'));
}

public function pemakaian_prasarana()
{
    $peminjamanList = \App\Models\PeminjamanPrasarana::with(['ruang.gedung.kampus'])
        ->where('status_verifikasi', 'disetujui')
        ->whereIn('status_peminjaman', ['berlangsung', 'selesai'])
        ->orderBy('tgl_peminjaman', 'desc')
        ->orderBy('waktu_peminjaman')
        ->get();

    return view('landing.pages.pemakaian_prasarana', compact('peminjamanList'));
}

public function pemakaian_sarana()
{
    $peminjamanList = \App\Models\PeminjamanSarana::with(['sarana.ruang.gedung.kampus'])
        ->where('status_verifikasi', 'disetujui')
        ->whereIn('status_peminjaman', ['berlangsung', 'selesai'])
        ->orderBy('tgl_peminjaman', 'desc')
        ->orderBy('waktu_peminjaman')
        ->get();

    return view('landing.pages.pemakaian_sarana', compact('peminjamanList'));
}

}
