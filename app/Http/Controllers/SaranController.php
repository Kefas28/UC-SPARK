<?php

namespace App\Http\Controllers;

use App\Models\Saran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\SaranResponNotification;

class SaranController extends Controller
{

    public function index()
    {
        $user = Auth::user();
        $saran = $user->role === 'baak'
            ? Saran::latest()->paginate(10)
            : Saran::where('user_id', $user->id)->latest()->paginate(10);

        return view($user->role . '.saran.index', compact('saran'));
    }

    public function create()
    {
        return view(auth()->user()->role . '.saran.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|max:255',
            'isi' => 'required',
            'kategori' => 'required|in:peminjaman,pelayanan,fasilitas,lainnya'
        ]);

        Saran::create([
            'user_id' => auth()->id(),
            'judul' => $request->judul,
            'isi' => $request->isi,
            'kategori' => $request->kategori
        ]);

        return redirect()->route('saran-'. auth()->user()->role . '.index')
            ->with('success', 'Saran/masukan berhasil dikirim');
    }

    public function show($id)
    {
        $saran = Saran::findOrFail($id);
        $this->authorize('view', $saran);

        return view(auth()->user()->role . '.saran.show', compact('saran'));
    }

    public function updateRespon(Request $request, $id)
    {
        $request->validate([
            'respon' => 'required',
            'status' => 'required|in:diproses,selesai'
        ]);

        $saran = Saran::findOrFail($id);
        $saran->update([
            'respon' => $request->respon,
            'status' => $request->status
        ]);

        // Kirim notifikasi ke pengguna
        $saran->user->notify(new SaranResponNotification(
            $saran->judul,
            $request->respon
        ));

        return redirect()->back()->with('success', 'Respon berhasil dikirim');
    }
}
