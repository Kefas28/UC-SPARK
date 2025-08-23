<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function registerStore(Request $request)
    {
        $messages = [
            'name.required' => 'Nama tidak boleh kosong',
            'name.unique' => 'Nama sudah dimiliki, silahkan login!',
            'password.required' => 'Password tidak boleh kosong',
            'password.min' => 'Password minimal 8 karakter',
            'password.max' => 'Password maksimal 16 karakter',
            'rePassword.required' => 'Konfirmasi Password tidak boleh kosong',
            'rePassword.same' => 'Konfirmasi Password tidak valid'
        ];

        $request->validate([
            'role' => 'required|in:admin,baak,staf,mahasiswa,dosen',
            'name' => 'required|unique:users',
            'password' => 'required|min:8|max:16',
            'rePassword' => 'required|same:password',
        ], $messages);

        $additionalFields = [];
        if ($request->role === 'mahasiswa') {
            $request->validate(['nim' => 'required|unique:users']);
            $additionalFields['nim'] = $request->nim;
        } elseif ($request->role === 'dosen') {
            $request->validate(['nidn' => 'required|unique:users']);
            $additionalFields['nidn'] = $request->nidn;
        } elseif ($request->role === 'baak') {
            $request->validate(['nip' => 'required|unique:users']);
            $additionalFields['nip'] = $request->nip;
        } elseif ($request->role === 'staf') {
            $request->validate(['nip' => 'required|unique:users']);
            $additionalFields['nip'] = $request->nip;
        }

        $user = User::create(array_merge([
            'name' => $request->name,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'pending', // default status is pending
        ], $additionalFields));

        return redirect('/login')->with('success', 'Registrasi berhasil, silahkan login setelah akun diaktifkan.');
    }

    public function login()
    {
        return view('auth.login');
    }

    public function loginStore(Request $request)
    {
        $messages = [
            'identifier.required' => 'Nama/NIM/NIDN tidak boleh kosong',
            'password.required' => 'Password tidak boleh kosong',
        ];

        $request->validate([
            'identifier' => 'required',
            'password' => 'required',
        ], $messages);

        $user = User::where('name', $request->identifier)
                    ->orWhere('nim', $request->identifier)
                    ->orWhere('nip', $request->identifier)
                    ->orWhere('nidn', $request->identifier)
                    ->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->status !== 'active') {
                return back()->withInput()->withErrors(['identifier' => 'Akun Anda belum aktif. Hubungi admin.']);
            }

            Auth::login($user);

            return match ($user->role) {
                'admin' => redirect('admin/dashboard'),
                'baak' => redirect('baak/dashboard'),
                'staf' => redirect('staf/dashboard'),
                'mahasiswa' => redirect('mahasiswa/dashboard'),
                'dosen' => redirect('dosen/dashboard'),
                default => redirect('/'),
            };
        } else {
            return back()->withInput()->withErrors(['identifier' => 'Login gagal, periksa kembali data Anda.']);
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login')->with('success', 'Logout Berhasil');
    }
}
