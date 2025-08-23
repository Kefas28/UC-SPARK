<?php

namespace App\Http\Controllers;

use App\Models\Sarana;
use App\Models\Ruang;
use App\Models\Kampus;
use App\Models\Gedung;
use App\Models\JenisSarana;
use App\Models\Periode;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;

class SaranaController extends Controller
{
    public function index(Request $request)
    {
        $kampusList = Kampus::all();
        $gedungList = Gedung::all();
        $ruangList = Ruang::all();

        $periodeOptions = Periode::where('status', 'aktif')->get();
        $periode_id = $request->input('periode_id');

        $saranas = Sarana::query()
            ->when($periode_id, function ($query) use ($periode_id) {
                return $query->where('periode_id', $periode_id);
            })
            ->when($request->filled('kampus_id'), function ($query) use ($request) {
                return $query->whereHas('ruang.gedung.kampus', function ($q) use ($request) {
                    $q->where('id', $request->kampus_id);
                });
            })
            ->when($request->filled('gedung_id'), function ($query) use ($request) {
                return $query->whereHas('ruang.gedung', function ($q) use ($request) {
                    $q->where('id', $request->gedung_id);
                });
            })
            ->when($request->filled('ruang_id'), function ($query) use ($request) {
                return $query->where('ruang_id', $request->ruang_id);
            })
            ->with(['ruang.gedung.kampus', 'jenissarana.kategorisarana'])
            ->get();

        return view('admin.sapras.sarana.index', compact(
            'saranas',
            'periodeOptions',
            'kampusList',
            'gedungList',
            'ruangList'
        ));
    }


    public function create()
    {
        $ruangs = Ruang::all();
        $jenisSaranas = JenisSarana::all();
        $periodeAktif = Periode::where('status', 'aktif')->first();

        return view('admin.sapras.sarana.create', compact(
            'ruangs',
            'jenisSaranas',
            'periodeAktif'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'ruang_id' => 'nullable|exists:ruangs,id',
            'jenis_sarana_id' => 'nullable|exists:jenis_saranas,id',
            'merk_tipe_detil' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|string',
            'tanggal_perolehan' => 'nullable|date',
            'kondisi' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'periode_id' => 'nullable|exists:periodes,id',
        ]);

        $periodeId = $request->periode_id;
        $periode = Periode::findOrFail($periodeId);
        $tahunPerolehan = $request->tanggal_perolehan
            ? date('dmy', strtotime($request->tanggal_perolehan))
            : date('dmy');

        $ruangCode = Ruang::find($request->ruang_id)->kode ?? 'N/A';
        $jenisCode = JenisSarana::find($request->jenis_sarana_id)->kode ?? 'N/A';

        // Reset counter based on year and periode
        $counter = Sarana::where('periode_id', $periodeId)
            ->whereYear('created_at', $tahunPerolehan)
            ->count() + 1;

        $dataToCreate = [];

        for ($i = 0; $i < $request->jumlah; $i++) {
            do {
                $kode = str_pad($counter, 3, '0', STR_PAD_LEFT);
                $counter++;
            } while (Sarana::where('kode', $kode)->exists());

            $input = [
                'kode' => $kode,
                'ruang_id' => $request->ruang_id,
                'jenis_sarana_id' => $request->jenis_sarana_id,
                'merk_tipe_detil' => $request->merk_tipe_detil,
                'jumlah' => 1,
                'satuan' => $request->satuan,
                'tanggal_perolehan' => $request->tanggal_perolehan,
                'kondisi' => $request->kondisi,
                'periode_id' => $periodeId,
            ];

            if ($request->hasFile('img')) {
                $image = $request->file('img');
                if ($image->isValid()) {
                    $imageName = time() . '-' . $counter . '.' . $image->extension();
                    $image->move(public_path('images/sarana'), $imageName);
                    $input['img'] = 'images/sarana/' . $imageName;
                } else {
                    return redirect()->back()->withInput()->withErrors(['img' => 'File image is not valid or cannot be read.']);
                }
            }

            $dataToCreate[] = $input;
        }

        Sarana::insert($dataToCreate);

        return redirect()->route('sarana.index')->with('success', 'Data sarana berhasil ditambahkan');
    }

    public function edit($id)
    {
        $sarana = Sarana::findOrFail($id);
        $ruangs = Ruang::all();
        $jenisSaranas = JenisSarana::all();
        $periodeAktif = Periode::where('status', 'aktif')->first();

        return view('admin.sapras.sarana.edit', compact(
            'sarana',
            'ruangs',
            'jenisSaranas',
            'periodeAktif'
        ));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'ruang_id' => 'nullable|exists:ruangs,id',
            'jenis_sarana_id' => 'nullable|exists:jenis_saranas,id',
            'kode' => 'required|string',
            'merk_tipe_detil' => 'required|string',
            'jumlah' => 'required|integer|min:1',
            'satuan' => 'required|string',
            'tanggal_perolehan' => 'nullable|date',
            'kondisi' => 'required|string',
            'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'periode_id' => 'nullable|exists:periodes,id',
            'status_kondisi' => 'required|in:baik,rusak,hilang,tidak digunakan',
            'status_mahasiswa' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
            'status_dosen' => 'required|in:bisa dipakai,pending,tidak bisa dipakai',
        ]);

        $sarana = Sarana::findOrFail($id);

        $path = $sarana->img;
        if ($request->hasFile('img')) {
            $path = $request->file('img')->store('images', 'public');
        }

        $sarana->update([
            'ruang_id' => $request->ruang_id,
            'jenis_sarana_id' => $request->jenis_sarana_id,
            'kode' => $request->kode,
            'merk_tipe_detil' => $request->merk_tipe_detil,
            'jumlah' => $request->jumlah,
            'satuan' => $request->satuan,
            'tanggal_perolehan' => $request->tanggal_perolehan,
            'kondisi' => $request->kondisi,
            'img' => $path,
            'periode_id' => $request->periode_id,
            'status_kondisi' => $request->status_kondisi,
            'status_mahasiswa' => $request->status_mahasiswa,
            'status_dosen' => $request->status_dosen,
        ]);

        return redirect()->route('sarana.index')->with('success', 'Data sarana berhasil diperbarui');
    }

    public function destroy($id)
    {
        $sarana = Sarana::findOrFail($id);
        $sarana->delete();

        return redirect()->route('sarana.index')->with('success', 'Data sarana berhasil dihapus');
    }

    public function export(Request $request)
    {
        $kampus_id = $request->input('kampus_id');
        $gedung_id = $request->input('gedung_id');
        $ruang_id = $request->input('ruang_id');
        $periode_id = $request->input('periode_id');
        $exportType = $request->input('export');

        // Ambil nama periode untuk nama file
        $periode = Periode::find($periode_id);
        $periodeName = $periode ? $periode->tahun_akademik . '-' . $periode->semester : 'all-periods';

        // Query sarana dengan filter relasi
        $query = Sarana::with(['ruang.gedung.kampus', 'jenisSarana']);

        $kampusList = Kampus::all();
        $gedungList = Gedung::all();
        $ruangList = Ruang::all();

        $selectedKampus = $kampusList->firstWhere('id', $kampus_id);
        $selectedGedung = $gedungList->firstWhere('id', $gedung_id);
        $selectedRuang = $ruangList->firstWhere('id', $ruang_id);


        if ($kampus_id) {
            $query->whereHas('ruang.gedung', function($q) use ($kampus_id) {
                $q->where('kampus_id', $kampus_id);
            });
        }
        if ($gedung_id) {
            $query->whereHas('ruang', function($q) use ($gedung_id) {
                $q->where('gedung_id', $gedung_id);
            });
        }
        if ($ruang_id) {
            $query->where('ruang_id', $ruang_id);
        }
        if ($periode_id) {
            $query->where('periode_id', $periode_id);
        }

        $saranas = $query->get();

        // Export PDF
        if ($exportType == 'pdf') {
            return view('admin.sapras.sarana.cetakpdf', compact('saranas', 'periode', 'selectedKampus', 'selectedGedung', 'selectedRuang'));
        }
        // Export CSV
        else if ($exportType == 'csv') {
            $filename = "Sarana-{$periodeName}.csv";
            $headers = [
                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename=\"$filename\"",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate, post-check=0, pre-check=0"
            ];

            return response()->stream(function () use ($saranas) {
                $handle = fopen('php://output', 'w');
                // Header kolom
                fputcsv($handle, [
                    'Kode', 'Ruang', 'Gedung', 'Kampus', 'Jenis Sarana',
                    'Merk/Tipe Detil', 'Satuan', 'Kondisi', 'Tanggal Perolehan'
                ]);
                // Data
                foreach ($saranas as $sarana) {
                    fputcsv($handle, [
                        $sarana->kode,
                        optional($sarana->ruang)->nama,
                        optional($sarana->ruang->gedung)->nama,
                        optional($sarana->ruang->gedung->kampus)->lokasi,
                        optional($sarana->jenisSarana)->nama,
                        $sarana->merk_tipe_detil,
                        $sarana->satuan,
                        $sarana->kondisi,
                        $sarana->tanggal_perolehan ? Carbon::parse($sarana->tanggal_perolehan)->format('d-m-Y') : 'N/A',
                    ]);
                }
                fclose($handle);
            }, 200, $headers);
        }

        // Jika tipe export tidak valid
        return response()->json(['error' => 'Invalid export type'], 400);
    }
}
