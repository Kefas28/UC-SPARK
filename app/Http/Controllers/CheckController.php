<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckController extends Controller
{
    public function peminjaman()
    {
        if (Auth::check()) {
            return view("pages.frontend.peminjaman");
        } else {
            return redirect("/login");
        }
    }

    public function index_mahasiswa()
    {
        if (Auth::check()) {
            return view("mahasiswa.dashboard.index");
        } else {
            return redirect("/login");
        }
    }
}
