<?php

namespace App\Http\Controllers;

use App\Models\JadwalPerkuliahan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DosenTidakHadirNotification;

class DosenJadwalController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->name;
        $jadwals = JadwalPerkuliahan::where('dosen', $dosen)
                    ->orderBy('tanggal', 'desc')
                    ->paginate(10);

        return view('dosen.jadwal.index', compact('jadwals'));
    }

    public function updateKehadiran(Request $request, $id)
    {
        $request->validate([
            'kehadiran' => 'required|in:hadir,tidak_hadir',
            'alasan' => 'required_if:kehadiran,tidak_hadir'
        ]);

        $jadwal = JadwalPerkuliahan::findOrFail($id);
        $jadwal->kehadiran_dosen = $request->kehadiran;
        $jadwal->alasan_tidak_hadir = $request->alasan;
        $jadwal->save();

        // Kirim notifikasi ke BAAK
        if ($request->kehadiran === 'tidak_hadir') {
            $baakUsers = User::where('role', 'baak')->get();
            Notification::send($baakUsers, new DosenTidakHadirNotification(
                $jadwal->dosen,
                $jadwal->mata_kuliah,
                $jadwal->tanggal,
                $request->alasan
            ));
        }

        return redirect()->back()->with('success', 'Status kehadiran berhasil diperbarui.');
    }
}
