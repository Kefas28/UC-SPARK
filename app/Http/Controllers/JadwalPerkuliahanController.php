<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JadwalPerkuliahan;
use App\Models\Ruang;
use App\Models\Periode;
use App\Models\PeminjamanPrasarana;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\view;

class JadwalPerkuliahanController extends Controller
{
    public function index()
    {
        $jadwalPerkuliahans = JadwalPerkuliahan::with(['ruang', 'periode', 'user'])->get();
        return view('baak.jadwal.index', compact('jadwalPerkuliahans'));
    }

    public function create()
    {
        $ruangs = Ruang::all();
        $activePeriode = Periode::where('status', 'aktif')->first();
        return view('baak.jadwal.create', compact('ruangs', 'activePeriode'));
    }

    public function store(Request $request)
    {

        $tanggalMulai = Carbon::parse($request->tanggal);
        $jumlahPertemuan = $request->jumlah; // Gunakan untuk perulangan saja

        if (!$request->jam_mulai || !$request->jam_selesai) {
        return back()->withErrors("Waktu belum dipilih");
    }


  for ($i = 0; $i < $jumlahPertemuan; $i++) { $tanggalJadwal=$tanggalMulai->copy()->addWeeks($i);
      $nomorJadwal = JadwalPerkuliahan::whereDate('tanggal', $tanggalJadwal)->count() + 1;
      $kodeJadwal = "JP-{$tanggalJadwal->format('Ymd')}-{$nomorJadwal}";

      JadwalPerkuliahan::create([
      'kode' => $kodeJadwal,
      'mata_kuliah' => $request->mata_kuliah,
      'dosen' => $request->dosen,
      'kelas' => $request->kelas,
      'jam_mulai' => $request->jam_mulai,
      'jam_selesai' => $request->jam_selesai,
      'tanggal' => $tanggalJadwal->format('Y-m-d'),
      'user_id' => Auth::id(),
      'ruang_id' => $request->ruang_id,
      'periode_id' => $request->periode_id,
      ]);
      }

      return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil ditambahkan.');
      }


    public function edit($id)
    {
        $jadwalPerkuliahan = JadwalPerkuliahan::findOrFail($id);
        $ruangs = Ruang::all();
        $periode = Periode::all();
       return view('baak.jadwal.edit', [
       'jadwal' => $jadwalPerkuliahan,
       'ruangs' => $ruangs,
       'periode' => $periode,
       'jam_mulai' => $jadwalPerkuliahan->jam_mulai,
       'jam_selesai' => $jadwalPerkuliahan->jam_selesai,
       ]);

    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'mata_kuliah' => 'required',
            'dosen' => 'required',
            'kelas' => 'required',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i',
        ]);

        $jadwalPerkuliahan = JadwalPerkuliahan::findOrFail($id);
        $jadwalPerkuliahan->update($request->all());

        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy($id)
    {
        JadwalPerkuliahan::findOrFail($id)->delete();
        return redirect()->route('jadwal.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function frontendIndex()
    {
        try {
            $user = Auth::user();
            $ruangs = Ruang::all();
            $jadwalPerkuliahans = JadwalPerkuliahan::with('ruang')->get();

            $peminjamanPrasaranas = PeminjamanPrasarana::with('ruang')
                ->where('status_verifikasi', 'disetujui')
                ->where('tgl_peminjaman', request('tanggal', date('Y-m-d')))
                ->orderBy('waktu_peminjaman')
                ->get();

            // Perbarui status
            foreach ($peminjamanPrasaranas as $peminjaman) {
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

            $time_slots = [
                '07:30 - 09:30',
                '09:30 - 11:30',
                '11:30 - 12:30',
                '12:30 - 14:30',
                '14:30 - 16:30',
            ];

            // === MANUAL ARAH VIEW BERDASARKAN ROLE ===
            if ($user->role === 'mahasiswa') {
                return view('mahasiswa.sapras.peminjaman_prasarana.tabel', compact('ruangs', 'jadwalPerkuliahans', 'peminjamanPrasaranas', 'time_slots'));
            } elseif ($user->role === 'dosen') {
                return view('dosen.sapras.peminjaman_prasarana.tabel', compact('ruangs', 'jadwalPerkuliahans', 'peminjamanPrasaranas', 'time_slots'));
            } elseif ($user->role === 'staf') {
                return view('staf.sapras.peminjaman_prasarana.tabel', compact('ruangs', 'jadwalPerkuliahans', 'peminjamanPrasaranas', 'time_slots'));
            } else {
                return view('baak.sapras.peminjaman_prasarana.tabel', compact('ruangs', 'jadwalPerkuliahans', 'peminjamanPrasaranas', 'time_slots'));
            }

        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Terjadi kesalahan saat memuat data.');
        }
    }




    // Return the view with the data

    // Method to resolve the status of PeminjamanPrasarana
    private function resolveStatusPeminjaman($tglPeminjaman, $waktuPeminjaman, $waktuPengembalian, $statusVerifikasi)
    {
        $currentDateTime = Carbon::now();
        $peminjamanDateTime = Carbon::parse($tglPeminjaman . ' ' . $waktuPeminjaman);
        $pengembalianDateTime = Carbon::parse($tglPeminjaman . ' ' . $waktuPengembalian);

        if ($statusVerifikasi != 'disetujui') {
             return 'pending';
        } elseif ($currentDateTime->between($peminjamanDateTime, $pengembalianDateTime)) {
            return 'berlangsung';
        } elseif ($currentDateTime->greaterThanOrEqualTo($pengembalianDateTime)) {
            return 'selesai';
        }
        return null;
    }
    }
