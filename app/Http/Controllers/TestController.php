<?php

namespace App\Http\Controllers;

use App\Models\Option;
use App\Models\Result;
use App\Models\Periode;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TestController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $type_menu = "dashboard";

        $periodeAktif = Periode::where('status', 'aktif')->first();
        $categories = Category::all();

        $userHasFilled = false;
        if ($periodeAktif) {
            $userHasFilled = Result::where('periode_id', $periodeAktif->id)
                ->where('user_id', $user->id)
                ->exists();

            if (!$userHasFilled) {
                $categories = Category::with(['questions.questionOptions'])->get();
            }

            // MANUAL ARAH VIEW BERDASARKAN ROLE
            if ($user->role === 'mahasiswa') {
                return view('mahasiswa.test.index', compact('user', 'type_menu', 'userHasFilled', 'categories', 'periodeAktif'));
            } elseif ($user->role === 'dosen') {
                return view('dosen.test.index', compact('user', 'type_menu', 'userHasFilled', 'categories', 'periodeAktif'));
            } elseif ($user->role === 'staf') {
                return view('staf.test.index', compact('user', 'type_menu', 'userHasFilled', 'categories', 'periodeAktif'));
            } else {
                return view('baak.test.index', compact('user', 'type_menu', 'userHasFilled', 'categories', 'periodeAktif'));
            }
        }

        return redirect()->back()->with('error', 'Semester atau Tahun Akademik belum diatur.');
    }

    public function create()
    {
        $user = auth()->user();
        $type_menu = "dashboard";

        $categories = Category::with(['questions' => function ($query) {
            $query->with('questionOptions')->orderBy('id', 'ASC');
        }])->get();

        // MANUAL ARAH VIEW BERDASARKAN ROLE
        if ($user->role === 'mahasiswa') {
            return view('mahasiswa.test.create', compact('user', 'categories', 'type_menu'));
        } elseif ($user->role === 'dosen') {
            return view('dosen.test.create', compact('user', 'categories', 'type_menu'));
        } elseif ($user->role === 'staf') {
            return view('staf.test.create', compact('user', 'categories', 'type_menu'));
        } else {
            return view('baak.test.create', compact('user', 'categories', 'type_menu'));
        }
    }

    public function store(Request $request)
    {
        $user = auth()->user();
        $periode = Periode::where('status', 'aktif')->first();

        if (!$periode) {
            return redirect()->back()->with('error', 'Semester atau Tahun Akademik belum diatur.');
        }

        if (Result::where('user_id', $user->id)->where('periode_id', $periode->id)->exists()) {
            return redirect()->route($user->role . '.penilaian')->with('error', 'Anda sudah mengisi kuisioner untuk semester ini.');
        }

        $request->validate([
            'questions' => 'required|array',
            'questions.*' => 'required|exists:options,id',
        ], [
            'questions.required' => 'Tidak ada pertanyaan yang dijawab.',
            'questions.*.required' => 'Semua pertanyaan wajib dijawab.',
        ]);

        $options = Option::whereIn('id', array_values($request->input('questions')))->get();

        $result = Result::create([
            'user_id' => $user->id,
            'periode_id' => $periode->id,
            'total_points' => $options->sum('point'),
            'status' => 'selesai',
        ]);

        $questions = $options->mapWithKeys(function ($option) {
            return [
                $option->question_id => [
                    'option_id' => $option->id,
                    'option_text' => $option->option_text,
                    'points' => $option->point
                ]
            ];
        })->toArray();

        $result->questions()->sync($questions);

        return redirect()->route($user->role . '.penilaian')->with('success', 'Kuisioner berhasil disimpan.');
    }
}
