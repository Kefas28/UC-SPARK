<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.user.index', compact('users'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'role' => 'required|in:mahasiswa,dosen,baak,admin,staf',
            'name' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'status' => 'required|in:active,pending,inactive',
            'nim' => 'nullable|string|max:255',
            'nidn' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:255',
        ]);

        try {
            $input = $request->all();
            $input['password'] = bcrypt($request->password);

            User::create($input);

            return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->withErrors(['name' => 'Gagal menambahkan user.'])->with('error', 'Gagal menambahkan user.');
        }
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|in:mahasiswa,dosen,baak,admin,staf',
            'status' => 'required|in:active,pending,inactive',
            'nim' => 'nullable|string|max:255',
            'nidn' => 'nullable|string|max:255',
            'nip' => 'nullable|string|max:255',
        ]);

        $input = $request->all();
        if ($request->filled('password')) {
            $input['password'] = bcrypt($request->password);
        }

        $user = User::findOrFail($id);
        $user->update($input);

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('user.index')->with('success', 'User berhasil dihapus');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:active,pending,inactive'
        ]);

        $user = User::findOrFail($id);
        $user->status = $request->status;
        $user->save();

        return redirect()->route('user.index')->with('success', 'Status user berhasil diperbarui');
    }
}
