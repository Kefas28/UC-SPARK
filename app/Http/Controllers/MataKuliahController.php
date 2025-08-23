<?php

namespace App\Http\Controllers;

use App\Models\MataKuliah;
use App\Models\User;
use Illuminate\Http\Request;

class MataKuliahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $data = MataKuliah::all();

        $type_menu = 'dashboard';

        return view('admin.data_master.mata_kuliah.index', compact('user', 'data', 'type_menu'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = auth()->user();

        $dosen = User::where('role', '=', 'dosen')->get();

        $type_menu = 'dashboard';

        return view('admin.data_master.mata_kuliah.create', compact('user', 'type_menu', 'dosen'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'code' => 'required',
            'name' => 'required',
            'sks' => 'required',
            'semester' => 'required',
            'status' => 'required'

        ], [
            'user_id.required' => 'Kode wajib diisi',
            'code.required' => 'Kode wajib diisi',
            'name.required' => 'Nama wajib diisi',
            'name.required' => 'SKS wajib diisi',
            'semester.required' => 'Semester wajib diisi',
            'status.required' => 'kondisi wajib dipilih',
        ]);

        $data = [
            'user_id' => $request->input('user_id'),
            'code' => $request->input('code'),
            'name' => $request->input('name'),
            'sks' => $request->input('sks'),
            'semester' => $request->input('semester'),
            'status' => $request->input('status'),
        ];

        MataKuliah::create($data);

        return redirect('/admin/mata_kuliah')->with([
            'message' => 'Mata Kuliah berhasil dibuat !',
            'alert-type' => 'success'
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(MataKuliah $mataKuliah)
    {
        $user = auth()->user();

        return view('admin.data_master.mata_kuliah.show', compact('User'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = auth()->user();

        $data = MataKuliah::findOrFail($id);

        $dosen = User::where('role', '=', 'dosen')->get();

        $type_menu = 'dashboard';

        return view('admin.data_master.mata_kuliah.edit', compact('user', 'data', 'type_menu', 'dosen'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required',
            'code' => 'required',
            'name' => 'required',
            'sks' => 'required',
            'semester' => 'required',
            'status' => 'required',

        ], [
            'user_id.required' => 'Dosen wajib diisi',
            'code.required' => 'Kode kategori wajib diisi',
            'name.required' => 'nama kategori wajib diisi',
            'sks.required' => 'SKS kategori wajib diisi',
            'semester.required' => 'Semester kategori wajib diisi',
            'status.required' => 'data_pendukung kategori wajib diisi',
        ]);

        $user = auth()->user();

        $data = [
            'user_id' => $request->input('user_id'),
            'code' => $request->input('code'),
            'name' => $request->input('name'),
            'sks' => $request->input('sks'),
            'semester' => $request->input('semester'),
            'status' => $request->input('status'),
        ];


        $mata_kuliah = MataKuliah::findOrFail($id);

        $mata_kuliah->update($data);

        $type_menu = 'dashboard';

        return redirect('/admin/mata_kuliah')->with([
            'message' => 'Mata Kuliah berhasil diperbarui !',
            'alert-type' => 'success',
            'user' => $user,
            'type_menu' => $type_menu,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $mata_kuliah = MataKuliah::findOrFail($id);

        $mata_kuliah->delete();
        // Alert::success('user Biaya', 'Berhasil dihapus!!');
        $user = auth()->user();

        $type_menu = 'dashboard';

        return redirect('/admin/mata_kuliah')->with([
            'message' => 'Mata Kuliah berhasil dihapus !',
            'alert-type' => 'success',
            'user' => $user,
            'type_menu' => $type_menu,
        ]);
    }
}
