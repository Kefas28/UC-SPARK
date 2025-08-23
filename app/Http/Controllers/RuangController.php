<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use App\Models\Kampus;
use App\Models\Gedung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RuangController extends Controller
{

        public function index(Request $request)
        {
            $userRole = Auth::user()->role;
            $viewPath = match ($userRole) {
                'mahasiswa' => 'mahasiswa.prasarana.ruang.index',
                'dosen' => 'dosen.prasarana.ruang.index',
                default => 'admin.prasarana.ruang.index',
            };

            $kampusList = Kampus::all();
            $gedungList = Gedung::all();

            $query = Ruang::with(['gedung', 'kampus']);

            if ($request->kampus_id) {
                $query->where('kampus_id', $request->kampus_id);
            }
            if ($request->gedung_id) {
                $query->where('gedung_id', $request->gedung_id);
            }

            $ruangs = $query->get();

            return view($viewPath, compact('ruangs', 'kampusList', 'gedungList'));
        }

  public function show($id)
  {
  $ruang = Ruang::findOrFail($id);
  return view('mahasiswa.sapras.ruang_detail', compact('ruang'));
  }

    public function create()
    {
        $gedungs = Gedung::all();
        $kampus = Kampus::all();
        return view('admin.prasarana.ruang.create', compact('gedungs', 'kampus'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'gedung_id' => 'required|exists:gedungs,id',
            'kampus_id' => 'required|exists:kampuses,id',
            'kapasitas' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status_kondisi' => 'required|in:baik,maintenance,tidak baik',
            'status_mahasiswa' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
            'status_dosen' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
        ]);

        $gedung = Gedung::findOrFail($request->gedung_id);
        $kodeRuang = $gedung->kode . '.' . $request->kode;

        if (Ruang::where('gedung_id', $request->gedung_id)->where('kode', $kodeRuang)->exists()) {
            return back()->withErrors(['kode' => 'Kode ruang sudah digunakan dalam gedung ini.'])->withInput();
        }

         $input = $request->only([
        'gedung_id', 'kampus_id', 'nama', 'kapasitas',
        'status_kondisi', 'status_mahasiswa', 'status_dosen']);

        $input['kode'] = $kodeRuang;

        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('images'), $imageName);
            $input['gambar'] = 'images/'.$imageName;
        }

        Ruang::create($input);

        return redirect()->route('ruang.index')->with('success', 'Data Ruang berhasil ditambahkan');
    }

    public function edit($id)
    {
        $ruang = Ruang::findOrFail($id);
        $gedungs = Gedung::all();
        $kampus = Kampus::all();
        return view('admin.prasarana.ruang.edit', compact('ruang', 'gedungs', 'kampus'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required',
            'nama' => 'required',
            'gedung_id' => 'required|exists:gedungs,id',
            'kampus_id' => 'required|exists:kampuses,id',
            'kapasitas' => 'required|integer',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'status_kondisi' => 'required|in:baik,maintenance,tidak baik',
            'status_mahasiswa' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
            'status_dosen' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
        ]);

        $ruang = Ruang::findOrFail($id);
        $kodeRuang = $request->kode;

        if (Ruang::where('gedung_id', $request->gedung_id)->where('kode', $kodeRuang)->where('id', '!=', $id)->exists()) {
            return back()->withErrors(['kode' => 'Kode ruang sudah digunakan dalam gedung ini.'])->withInput();
        }

        $input = $request->only([
        'gedung_id', 'kampus_id', 'nama', 'kapasitas',
        'status_kondisi', 'status_mahasiswa', 'status_dosen'
        ]);

        $input['kode'] = $kodeRuang;

        if ($request->hasFile('gambar')) {
            $imageName = time().'.'.$request->gambar->extension();
            $request->gambar->move(public_path('images'), $imageName);
            $input['gambar'] = 'images/'.$imageName;
        } else {
            $input['gambar'] = $ruang->gambar; // gunakan gambar lama jika tidak diganti
        }

        $ruang->update($input);

        return redirect()->route('ruang.index')->with('success', 'Data ruang berhasil diperbarui');
    }

    public function destroy($id)
    {
        $ruang = Ruang::findOrFail($id);
        $ruang->delete();
        return redirect()->route('ruang.index')->with('success', 'Data ruang berhasil dihapus');
    }

 public function export(Request $request)
{
    $kampus_id = $request->input('kampus_id');
    $gedung_id = $request->input('gedung_id');
    $exportType = $request->input('export');

    $query = Ruang::query()->with(['gedung.kampus']);

    // Filter berdasarkan kampus (melalui relasi gedung)
    if ($kampus_id) {
        $query->whereHas('gedung', function($q) use ($kampus_id) {
            $q->where('kampus_id', $kampus_id);
        });
    }

    // Filter langsung berdasarkan gedung
    if ($gedung_id) {
        $query->where('gedung_id', $gedung_id);
    }

    $ruangs = $query->get();

    // Export PDF
    if ($exportType == 'pdf') {
        return view('admin.prasarana.ruang.cetakpdf', compact('ruangs'));
    }

    // Export CSV
    if ($exportType == 'csv') {
        $filename = "Data_Ruang_" . date('YmdHis') . ".csv";
        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate"
        ];

        return response()->stream(function () use ($ruangs) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['No', 'Kode Ruang', 'Nama Ruang', 'Gedung', 'Kampus', 'Kapasitas', 'Status Kondisi', 'Status Mahasiswa', 'Status Dosen']);

            foreach ($ruangs as $index => $ruang) {
                fputcsv($handle, [
                    $index + 1,
                    $ruang->kode,
                    $ruang->nama,
                    optional($ruang->gedung)->nama ?? '-',
                    optional($ruang->gedung->kampus)->lokasi ?? '-',
                    $ruang->kapasitas,
                    $ruang->status_kondisi,
                    $ruang->status_mahasiswa,
                    $ruang->status_dosen
                ]);
            }

            fclose($handle);
        }, 200, $headers);
    }

    return back()->with('error', 'Tipe export tidak valid.');
}


}
