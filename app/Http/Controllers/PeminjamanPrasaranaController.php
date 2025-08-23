<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanPrasarana;
use App\Models\Ruang;
use App\Models\User;
use App\Models\Periode;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use App\Notifications\PeminjamanStatusNotification;
use App\Notifications\PengajuanBaruNotification;


class PeminjamanPrasaranaController extends Controller
{

    public function index()
    {
        try {
            $user = Auth::user();

            $peminjaman_prasaranas = $user->role === 'baak'
                ? PeminjamanPrasarana::with(['ruang', 'user', 'periode'])
                    ->orderBy('tgl_peminjaman', 'desc')
                    ->get()
                : PeminjamanPrasarana::with(['ruang', 'user', 'periode'])
                    ->orderBy('tgl_peminjaman', 'desc')
                    ->where('user_id', $user->id)
                    ->get();

            foreach ($peminjaman_prasaranas as $peminjaman) {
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

            // MANUAL ARAH VIEW BERDASARKAN ROLE
            if ($user->role === 'mahasiswa') {
                return view('mahasiswa.sapras.peminjaman_prasarana.index', compact('peminjaman_prasaranas'));
            } elseif ($user->role === 'dosen') {
                return view('dosen.sapras.peminjaman_prasarana.index', compact('peminjaman_prasaranas'));
            } elseif ($user->role === 'staf') {
                return view('staf.sapras.peminjaman_prasarana.index', compact('peminjaman_prasaranas'));
            } elseif ($user->role === 'baak') {
                return view('baak.sapras.peminjaman_prasarana.index', compact('peminjaman_prasaranas'));
            } else {
                abort(403, 'Role tidak memiliki akses ke halaman ini');
            }

        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Terjadi kesalahan saat memuat data.');
        }
    }


    public function show($id)
    {
        $peminjaman = PeminjamanPrasarana::with('ruang')->findOrFail($id);
        return view('baak.sapras.peminjaman_prasarana.show', compact('peminjaman'));
    }

   public function create()
   {
   try {

   $ruangs = Ruang::all();
   $activePeriode = Periode::where('status', 'aktif')->first();

   return view($this->getViewPath('create'), compact('ruangs', 'activePeriode'));
   } catch (\Exception $e) {
   return redirect()->back()->withErrors('Terjadi kesalahan saat memuat halaman pembuatan.');
   }
   }

    public function createWithAutoData($ruangId, $tanggal, $selectedSlot = null)
    {
    $activePeriode = Periode::where('status', 'aktif')->first();
    $ruang = Ruang::findOrFail($ruangId);
    $user = Auth::user();

    // Daftar semua slot waktu yang tersedia
    $allSlots = [
    '07:30-09:30',
    '09:30-11:30',
    '11:30-12:30',
    '12:30-14:30',
    '14:30-16:30'
    ];

    // Ambil peminjaman yang sudah ada di ruangan ini pada tanggal tersebut
    $existingBookings = PeminjamanPrasarana::where('ruang_id', $ruang->id)
    ->where('tgl_peminjaman', $tanggal)
    ->get(['waktu_peminjaman', 'waktu_pengembalian']);

    // Filter slot yang masih kosong
    $availableSlots = array_values(array_filter($allSlots, function ($slot) use ($existingBookings) {
    [$start, $end] = explode('-', $slot);
    foreach ($existingBookings as $booking) {
    $existingStart = $booking->waktu_peminjaman;
    $existingEnd = $booking->waktu_pengembalian;

    // Deteksi overlap waktu
    if ($start < $existingEnd && $end> $existingStart) {
        return false;
        }
        }
        return true;
        }));


    return view(auth()->user()->role . '.sapras.peminjaman_prasarana.create', [
    'ruang' => $ruang,
    'tanggal' => $tanggal,
    'user' => $user,
    'activePeriode' => $activePeriode,
    'availableSlots' => array_merge($availableSlots, $selectedSlot ? [$selectedSlot] : []),
    'selectedSlot' => old('waktu_peminjaman_dropdown', $selectedSlot)
    ]);

    }


   public function store(Request $request)
   {
   $request->validate([
   'tgl_peminjaman' => 'required|date',
   'nama_peminjam' => 'required',
   'nim' => 'required',
   'periode' => 'required', // Langsung ambil dari request
   'prodi' => 'required', // Langsung ambil dari request
   'kontak' => 'required', // Langsung ambil dari request
   'ruang_id' => 'required|exists:ruangs,id',
   'keterangan_kegiatan' => 'required',
   'waktu_peminjaman' => 'required',
   'waktu_pengembalian' => 'required',
   'status_verifikasi' => 'nullable|in:pending,disetujui,ditolak',
   'status_peminjaman' => 'nullable|in:pending,berlangsung,selesai',
   ]);

   $input = $request->all(); // Ambil semua input request

   // Ambil tahun sekarang (2 digit), bulan, dan tanggal
   $tahun = date('y'); // 2 digit tahun (24 untuk 2024)
   $bulan = date('m'); // 2 digit bulan
   $tanggal = date('d'); // 2 digit tanggal

   // Ambil ID Mahasiswa (misal dari nim, ambil 3 digit terakhir)
   $nim = $request->nim;
   $id_mahasiswa = substr($nim, -3); // Ambil 3 digit terakhir dari NIM

   // Hitung jumlah peminjaman tahun ini
   $countPeminjamanTahunIni = PeminjamanPrasarana::whereYear('tgl_peminjaman', date('Y'))->count() + 1;
   $nomor_peminjaman = str_pad($countPeminjamanTahunIni, 3, '0', STR_PAD_LEFT); // Format 3 digit

   // Gabungkan format kode peminjaman
   $input['kode']  = "PR-{$tahun}{$bulan}{$tanggal}-{$id_mahasiswa}-{$nomor_peminjaman}";


   // Cek apakah ruang sudah dipinjam pada waktu yang sama
   $existingBooking = PeminjamanPrasarana::where('ruang_id', $request->ruang_id)
    ->where('tgl_peminjaman', $request->tgl_peminjaman)
    ->where(function ($query) use ($request) {
        $query->where(function ($q) use ($request) {
            $q->where('waktu_peminjaman', '<', $request->waktu_pengembalian)
              ->where('waktu_pengembalian', '>', $request->waktu_peminjaman);
        });
    })
    ->exists();


       if ($existingBooking) {
       return redirect()->back()->withErrors('Ruang sudah dipinjam pada waktu tersebut.');
       }

       // Status default
       $input['status_verifikasi'] = 'pending';
       $input['status_peminjaman'] = null;

       // Simpan ID pengguna yang membuat peminjaman
       $input['user_id'] = auth()->id();



       // Simpan ke database
       $peminjaman = PeminjamanPrasarana::create($input);

 // Kirim notifikasi ke BAAK
    $baakUsers = User::where('role', 'baak')->get();
    foreach ($baakUsers as $baak) {
        $baak->notify(new \App\Notifications\PengajuanBaruNotification(
            'Peminjaman Prasarana',
            $peminjaman->kode,
            auth()->user()->name
        ));

       // Redirect ke halaman sesuai role pengguna
       return redirect()->route(auth()->user()->role . '.peminjaman.prasarana.index')->with('success', 'Peminjaman
       prasarana berhasil ditambahkan');
       }
    }

    public function edit($id)
    {
        try {
            $peminjaman = PeminjamanPrasarana::findOrFail($id);
            $ruangs = Ruang::all();
            $Periodes = Periode::all();

                   // If the user is baak, maintain the original user_id
                   if (Auth::user()->role === 'baak') {
                   return view($this->getViewPath('edit'), compact('peminjaman', 'ruangs',
                   'periodes'));
                   }
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Terjadi kesalahan saat memuat halaman edit.');
        }
    }

public function update(Request $request, $id)
{
    try {
        $peminjaman = PeminjamanPrasarana::findOrFail($id);

        // Allow only the owner or baak to update
        if (Auth::user()->role !== 'baak' && Auth::user()->id !== $peminjaman->user_id) {
            return redirect()->back()->withErrors('You do not have permission to update this record.');
        }

        $request->validate([
            'kode' => 'required|unique:peminjaman_prasaranas,kode,'.$id,
            'tgl_peminjaman' => 'required|date',
            'nama_peminjam' => 'required',
            'nim' => 'required',
            'periode' => 'required',
            'prodi' => 'required',
            'kontak' => 'required',
            'ruang_id' => 'required|exists:ruangs,id',
            'keterangan_kegiatan' => 'required',
            'waktu_peminjaman' => 'required|date_format:H:i',
            'waktu_pengembalian' => 'required|date_format:H:i',
            'status_verifikasi' => 'nullable|in:pending,disetujui,ditolak',
            'status_peminjaman' => 'nullable|in:pending,berlangsung,selesai',
        ]);

        $input = $request->all();

        // Check if the room is already booked at that time
        $existingBooking = PeminjamanPrasarana::where('ruang_id', $request->ruang_id)
            ->where('tgl_peminjaman', $request->tgl_peminjaman)
            ->where(function($query) use ($request) {
                $query->whereBetween('waktu_peminjaman', [$request->waktu_peminjaman, $request->waktu_pengembalian])
                      ->orWhereBetween('waktu_pengembalian', [$request->waktu_peminjaman, $request->waktu_pengembalian]);
            })
            ->where('id', '!=', $id)
            ->exists();

        if ($existingBooking) {
            return redirect()->back()->withErrors('Ruang sudah dipinjam pada waktu tersebut.');
        }

        // If the user is baak, do not change the user_id
        if (Auth::user()->role === 'baak') {
            $input['user_id'] = $peminjaman->user_id; // Maintain the original user_id
        }

        $peminjaman->update($input);

        return redirect()->route(auth()->user()->role . '.peminjaman.prasarana.index')->with('success', 'Peminjaman
        prasarana berhasil diperbarui');
    } catch (\Exception $e) {
        return redirect()->back()->withErrors('Terjadi kesalahan saat memperbarui data.');
    }
}

    public function destroy($id)
    {
        try {
            PeminjamanPrasarana::findOrFail($id)->delete();
            return redirect()->route(auth()->user()->role . '.peminjaman.prasarana.index')->with('success', 'Peminjaman
            prasarana berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors('Terjadi kesalahan saat menghapus data.');
        }
    }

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

    public function markAsCompleted($id)
    {
    $peminjaman = PeminjamanPrasarana::findOrFail($id);

    // Pastikan hanya baak yang bisa menyelesaikan peminjaman
    if (auth()->user()->role !== 'baak') {
    return redirect()->route(auth()->user()->role . '.peminjaman.index')->with('error', 'Anda tidak memiliki izin.');
    }

    if ($peminjaman->status_peminjaman === 'berlangsung') {
    $peminjaman->status_peminjaman = 'selesai';
    $peminjaman->save();

    return redirect()->route(auth()->user()->role .'.peminjaman.index')->with('success', 'Peminjaman telah
    diselesaikan.');
    }

    return redirect()->route(auth()->user()->role .'.peminjaman.index')->with('error', 'Aksi tidak valid.');
    }

    public function updateVerifikasi($id, Request $request)
    {
        $request->validate([
            'status_verifikasi' => 'required|in:disetujui,ditolak',
            'alasan_penolakan' => 'required_if:status_verifikasi,ditolak'
        ]);

        $peminjaman = PeminjamanPrasarana::findOrFail($id);
        $peminjaman->status_verifikasi = $request->status_verifikasi;

        if ($request->status_verifikasi === 'ditolak') {
            $peminjaman->alasan_penolakan = $request->alasan_penolakan;
        } else {
            $peminjaman->alasan_penolakan = null;
        }

        $peminjaman->save();

        // Kirim notifikasi ke peminjam
        $peminjaman->user->notify(new PeminjamanStatusNotification(
            $peminjaman->status_verifikasi,
            $peminjaman->alasan_penolakan ?? null,
            $peminjaman->kode
        ));

        // Kirim notifikasi ke BAAK jika ada pengajuan baru
        if ($request->status_verifikasi === 'pending') {
            $baakUsers = User::where('role', 'baak')->get();
            foreach ($baakUsers as $baak) {
                $baak->notify(new PengajuanBaruNotification(
                    'Peminjaman Prasarana',
                    $peminjaman->kode,
                    $peminjaman->user->name
                ));
            }
        }

        return redirect()->back()->with('success', 'Status verifikasi berhasil diperbarui.');
    }

    public function markAsSelesai($id)
    {
    $peminjaman = PeminjamanPrasarana::findOrFail($id);

    if ($peminjaman->status_peminjaman === 'berlangsung') {
    $peminjaman->status_peminjaman = 'selesai';
    $peminjaman->save();

    return redirect()->route(auth()->user()->role .'.peminjaman.prasarana.index')->with('success', 'Peminjaman telah
    selesai.');
    }

    return redirect()->route(auth()->user()->role .'.peminjaman.prasarana.index')->with('error', 'Hanya peminjaman yang
    sedang berlangsung yang
    bisa diselesaikan.');
    }

    public function laporan(Request $request)
{
    $request->validate([
        'tanggal_mulai' => 'required|date',
        'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai'
    ]);

    $peminjaman = PeminjamanPrasarana::whereBetween('tgl_peminjaman', [
            $request->tanggal_mulai,
            $request->tanggal_selesai
        ])
        ->with(['ruang', 'user'])
        ->orderBy('tgl_peminjaman')
        ->get();

    $totalPeminjaman = $peminjaman->count();
    $disetujui = $peminjaman->where('status_verifikasi', 'disetujui')->count();
    $ditolak = $peminjaman->where('status_verifikasi', 'ditolak')->count();
    $pending = $peminjaman->where('status_verifikasi', 'pending')->count();

    return view('baak.peminjaman.laporan', compact(
        'peminjaman',
        'totalPeminjaman',
        'disetujui',
        'ditolak',
        'pending',
        'request'
    ));
}

    public function exportLaporan(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'export_type' => 'required|in:pdf,excel'
        ]);

        $peminjaman = PeminjamanPrasarana::with(['ruang', 'user'])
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
            return view('baak.sapras.peminjaman_prasarana.export_pdf', $data);
        } else {
            $filename = 'Laporan_Peminjaman_Prasarana_' . $request->tanggal_mulai . '_sd_' . $request->tanggal_selesai . '.csv';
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
                    'Ruang', 'Tanggal Peminjaman', 'Waktu Mulai',
                    'Waktu Selesai', 'Status Verifikasi', 'Status Peminjaman'
                ]);

                foreach ($data['peminjaman'] as $index => $item) {
                    fputcsv($handle, [
                        $index + 1,
                        $item->kode,
                        $item->nama_peminjam,
                        $item->nim,
                        $item->ruang->nama,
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
