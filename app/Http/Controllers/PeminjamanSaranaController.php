<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PeminjamanSarana;
use App\Models\Periode;
use App\Models\Ruang;
use App\Models\Sarana;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class PeminjamanSaranaController extends Controller
{
    public function index()
    {
        try {
            $user = Auth::user();

            $peminjaman_saranas = $user->role === 'baak'
                ? PeminjamanSarana::with(['sarana', 'user', 'periode'])
                    ->orderBy('tgl_peminjaman', 'desc')
                    ->get()
                : PeminjamanSarana::with(['sarana', 'user', 'periode'])
                    ->orderBy('tgl_peminjaman', 'desc')
                    ->where('user_id', $user->id)
                    ->get();

            // Update status_peminjaman otomatis
            foreach ($peminjaman_saranas as $peminjaman) {
                $status = $this->resolveStatusPeminjaman(
                    $peminjaman->tgl_peminjaman,
                    $peminjaman->waktu_peminjaman,
                    $peminjaman->waktu_pengembalian,
                    $peminjaman->status_verifikasi
                );

                if ($status !== null && $status !== $peminjaman->status_peminjaman) {
                    $peminjaman->update(['status_peminjaman' => $status]);
                }
            }

            // Arahkan ke view sesuai role
            if ($user->role === 'mahasiswa') {
                return view('mahasiswa.sapras.peminjaman_sarana.index', compact('peminjaman_saranas'));
            } elseif ($user->role === 'dosen') {
                return view('dosen.sapras.peminjaman_sarana.index', compact('peminjaman_saranas'));
            } elseif ($user->role === 'staf') {
                return view('staf.sapras.peminjaman_sarana.index', compact('peminjaman_saranas'));
            } elseif ($user->role === 'baak') {
                return view('baak.sapras.peminjaman_sarana.index', compact('peminjaman_saranas'));
            } else {
                abort(403, 'Role tidak memiliki akses ke halaman ini');
            }

        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Terjadi kesalahan saat memuat data.');
        }
    }

    public function show($id)
    {
        $user = Auth::user();
        $peminjaman = PeminjamanSarana::findOrFail($id);

        if ($user->role === 'mahasiswa') {
            return view('mahasiswa.sapras.peminjaman_sarana.show', compact('peminjaman'));
        } elseif ($user->role === 'dosen') {
            return view('dosen.sapras.peminjaman_sarana.show', compact('peminjaman'));
        } elseif ($user->role === 'staf') {
            return view('staf.sapras.peminjaman_sarana.show', compact('peminjaman'));
        } else {
            return view('baak.sapras.peminjaman_sarana.show', compact('peminjaman'));
        }
    }

    public function create()
    {
        $user = Auth::user();
        $activePeriode = Periode::where('status', 'aktif')->first();
        $ruangs = Ruang::all();

        if (!$activePeriode) {
            return redirect()->back()->with('error', 'Tidak ada periode aktif saat ini.');
        }

        $data = [
            'saranas' => Sarana::all(),
            'activePeriode' => $activePeriode,
            'ruangs' => $ruangs,
        ];

        if ($user->role === 'mahasiswa') {
            return view('mahasiswa.sapras.peminjaman_sarana.create', $data);
        } elseif ($user->role === 'dosen') {
            return view('dosen.sapras.peminjaman_sarana.create', $data);
        } elseif ($user->role === 'staf') {
            return view('staf.sapras.peminjaman_sarana.create', $data);
        } else {
            return view('baak.sapras.peminjaman_sarana.create', $data);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode' => 'required|unique:peminjaman_saranas,kode',
            'tgl_peminjaman' => 'required|date',
            'nama_peminjam' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'semester' => 'required|string|max:50',
            'prodi' => 'required|string|max:255',
            'kontak' => 'required|string|max:20',
            'sarana_id' => 'required|exists:saranas,id',
            'keterangan_kegiatan' => 'nullable|string',
            'waktu_peminjaman' => 'required',
            'waktu_pengembalian' => 'required',
            'status_verifikasi' => 'required|in:pending,disetujui,ditolak',
        ]);

        $user = Auth::user();

        $status_peminjaman = $this->resolveStatusPeminjaman(
            $request->tgl_peminjaman,
            $request->waktu_peminjaman,
            $request->waktu_pengembalian,
            $request->status_verifikasi
        );

        $peminjaman = PeminjamanSarana::create(array_merge($request->all(), [
            'user_id' => $user->id,
            'periode_id' => Periode::where('status', 'aktif')->first()->id,
            'status_peminjaman' => $status_peminjaman
        ]));

        $peminjaman_saranas = $user->role === 'baak'
            ? PeminjamanSarana::orderBy('tgl_peminjaman', 'desc')->get()
            : PeminjamanSarana::where('user_id', $user->id)->orderBy('tgl_peminjaman', 'desc')->get();

        // Kirim notifikasi ke BAAK
        $baakUsers = User::where('role', 'baak')->get();
        foreach ($baakUsers as $baak) {
            $baak->notify(new \App\Notifications\PengajuanBaruNotification(
                'Peminjaman Sarana Baru',
                $peminjaman->kode,
                auth()->user()->name
            ));
        }

        if ($user->role === 'mahasiswa') {
            return view('mahasiswa.sapras.peminjaman_sarana.index', compact('peminjaman_saranas'))->with('success', 'Peminjaman berhasil dibuat.');
        } elseif ($user->role === 'dosen') {
            return view('dosen.sapras.peminjaman_sarana.index', compact('peminjaman_saranas'))->with('success', 'Peminjaman berhasil dibuat.');
        } elseif ($user->role === 'staf') {
            return view('staf.sapras.peminjaman_sarana.index', compact('peminjaman_saranas'))->with('success', 'Peminjaman berhasil dibuat.');
        } else {
            return view('baak.sapras.peminjaman_sarana.index', compact('peminjaman_saranas'))->with('success', 'Peminjaman berhasil dibuat.');
        }
    }

    public function edit($id)
    {
        $user = Auth::user();

        $data = [
            'peminjaman_sarana' => PeminjamanSarana::findOrFail($id),
            'saranas' => Sarana::all(),
            'periode' => Periode::all(),
        ];

        if ($user->role === 'mahasiswa') {
            return view('mahasiswa.sapras.peminjaman_sarana.edit', $data);
        } elseif ($user->role === 'dosen') {
            return view('dosen.sapras.peminjaman_sarana.edit', $data);
        } elseif ($user->role === 'staf') {
            return view('staf.sapras.peminjaman_sarana.edit', $data);
        } else {
            return view('baak.sapras.peminjaman_sarana.edit', $data);
        }
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode' => 'required|unique:peminjaman_saranas,kode,' . $id,
            'tgl_peminjaman' => 'required|date',
            'nama_peminjam' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'semester' => 'required|string|max:50',
            'prodi' => 'required|string|max:255',
            'kontak' => 'required|string|max:20',
            'sarana_id' => 'required|exists:saranas,id',
            'keterangan_kegiatan' => 'nullable|string',
            'waktu_peminjaman' => 'required',
            'waktu_pengembalian' => 'required',
            'status_verifikasi' => 'required|in:pending,disetujui,ditolak',
        ]);

        $peminjaman_sarana = PeminjamanSarana::findOrFail($id);

        $status_peminjaman = $this->resolveStatusPeminjaman(
            $request->tgl_peminjaman,
            $request->waktu_peminjaman,
            $request->waktu_pengembalian,
            $request->status_verifikasi
        );

        $peminjaman_sarana->update(array_merge($request->all(), [
            'status_peminjaman' => $status_peminjaman
        ]));

        return redirect()->back()->with('success', 'Peminjaman berhasil diperbarui.');
    }

    public function markAsComplete($id)
    {
        Log::info("Attempting to complete peminjaman: ".$id);

        try {
            $peminjaman = PeminjamanSarana::findOrFail($id);
            Log::info("Current status: ".$peminjaman->status_peminjaman);

            $peminjaman->status_peminjaman = 'selesai';
            $saved = $peminjaman->save();

            Log::info("Save result: ".($saved ? 'true' : 'false'));
            Log::info("Status after save: ".$peminjaman->status_peminjaman);

            if (!$saved) {
                Log::error("Failed to save peminjaman");
            }

            return redirect()->back()
                ->with('success', 'Peminjaman Sarana telah diselesaikan.');

        } catch (\Exception $e) {
            Log::error("Error completing peminjaman: ".$e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal menyelesaikan peminjaman');
        }
    }

    private function resolveStatusPeminjaman($tgl_peminjaman, $waktu_peminjaman, $waktu_pengembalian, $status_verifikasi)
    {
        $now = Carbon::now();

        if ($status_verifikasi !== 'disetujui') {
            return 'pending';
        }

        $startDateTime = Carbon::parse($tgl_peminjaman . ' ' . $waktu_peminjaman);
        $endDateTime = Carbon::parse($tgl_peminjaman . ' ' . $waktu_pengembalian);

        if ($now->lt($startDateTime)) {
            return 'pending';
        } elseif ($now->between($startDateTime, $endDateTime)) {
            return 'berlangsung';
        } else {
            return 'selesai';
        }
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:disetujui,ditolak',
            'alasan_penolakan' => 'nullable|string'
        ]);

        $peminjaman = PeminjamanSarana::findOrFail($id);

    // Update status verifikasi
    $peminjaman->status_verifikasi = $request->status_verifikasi;

    if ($request->status_verifikasi === 'ditolak') {
        $peminjaman->alasan_penolakan = $request->alasan_penolakan;
        $peminjaman->status_peminjaman = 'pending'; // tetap pending kalau ditolak
    } else {
        // Hitung status_peminjaman berdasarkan waktu
        $peminjaman->status_peminjaman = $this->resolveStatusPeminjaman(
            $peminjaman->tgl_peminjaman,
            $peminjaman->waktu_peminjaman,
            $peminjaman->waktu_pengembalian,
            $request->status_verifikasi
        );
        $peminjaman->alasan_penolakan = null; // reset alasan kalau disetujui
    }

    $peminjaman->save();

    return redirect()->back()->with('success', 'Status verifikasi berhasil diperbarui.');
}

 public function exportLaporan(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'export_type' => 'required|in:pdf,excel'
        ]);

        $peminjaman = PeminjamanSarana::with(['sarana.jenisSarana', 'sarana.ruang', 'user'])
            ->whereBetween('tgl_peminjaman', [
                $request->tanggal_mulai,
                $request->tanggal_selesai
            ])
            ->orderBy('tgl_peminjaman')
            ->get();

        $data = [
            'peminjaman' => $peminjaman,
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_selesai' => $request->tanggal_selesai,
            'total' => $peminjaman->count(),
            'disetujui' => $peminjaman->where('status_verifikasi', 'disetujui')->count(),
            'ditolak' => $peminjaman->where('status_verifikasi', 'ditolak')->count(),
            'pending' => $peminjaman->where('status_verifikasi', 'pending')->count()
        ];

        if ($request->export_type === 'pdf') {
            return view('baak.sapras.peminjaman_sarana.export_pdf', $data);
        } else {
            $filename = 'Laporan_Peminjaman_Sarana_' . $request->tanggal_mulai . '_sd_' . $request->tanggal_selesai . '.csv';
            $headers = [
                "Content-Type" => "text/csv",
                "Content-Disposition" => "attachment; filename=$filename",
                "Pragma" => "no-cache",
                "Cache-Control" => "must-revalidate"
            ];

            return response()->stream(function() use ($data) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, [
                    'No', 'Kode', 'Nama Peminjam', 'NIM',
                    'Sarana', 'Jenis Sarana', 'Ruang',
                    'Tanggal Peminjaman', 'Waktu Mulai',
                    'Waktu Selesai', 'Status Verifikasi', 'Status Peminjaman'
                ]);

                foreach ($data['peminjaman'] as $index => $item) {
                    fputcsv($handle, [
                        $index + 1,
                        $item->kode,
                        $item->nama_peminjam,
                        $item->nim,
                        $item->sarana->nama,
                        $item->sarana->jenisSarana->nama,
                        $item->sarana->ruang->nama ?? '-',
                        $item->tgl_peminjaman,
                        $item->waktu_peminjaman,
                        $item->waktu_pengembalian,
                        $item->status_verifikasi,
                        $item->status_peminjaman
                    ]);
                }

                fclose($handle);
            }, 200, $headers);
        }
    }

}
