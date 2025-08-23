<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Notifications\PengajuanBaruNotification;
use App\Notifications\StatusPengaduanNotification;

class PengaduanController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pengaduan = $user->role === 'baak'
            ? Pengaduan::latest()->paginate(10)
            : Pengaduan::where('user_id', $user->id)->latest()->paginate(10);

        return view($user->role . '.pengaduan.index', compact('pengaduan'));
    }

    public function create()
    {
        return view(auth()->user()->role . '.pengaduan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'deskripsi' => 'required',
            'kategori' => 'required|in:kerusakan,kebersihan,keamanan,lainnya',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = [
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'kategori' => $request->kategori
        ];

        if ($request->hasFile('foto')) {
            $data['foto_path'] = $request->file('foto')->store('pengaduan', 'public');
        }

        $pengaduan = Pengaduan::create($data);

        // Kirim notifikasi ke BAAK
        $baakUsers = User::where('role', 'baak')->get();
        foreach ($baakUsers as $baak) {
            $baak->notify(new PengajuanBaruNotification(
                'Pengaduan',
                'P#' . $pengaduan->id,
                auth()->user()->name
            ));
        }

        return redirect()->back()->with('success', 'Pengaduan berhasil dikirim');
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $this->authorize('view', $pengaduan);

        return view(auth()->user()->role . '.pengaduan.show', compact('pengaduan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);
        $pengaduan->update(['status' => $request->status, 'solusi' => $request->solusi]);

        // Kirim notifikasi ke pengadu
        $pengaduan->user->notify(new StatusPengaduanNotification(
            $pengaduan->judul,
            $request->status,
            $request->solusi
        ));

        return redirect()->back()->with('success', 'Status pengaduan diperbarui');
    }
}
