<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Result;
use App\Models\Periode;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $user = auth()->user();
        $type_menu = 'dashboard';

        $periode = Periode::all();

        $query = Result::where('user_id', $user->id);


        if ($request->has('periode')) {
            $query->where('periode_id', $request->input('periode'));
        }

        $results = $query->get();

        return view('admin.result_quisioner.index', compact('user', 'type_menu', 'results', 'periode'));
    }

    public function index_hasil(Request $request): View
    {
        $user = auth()->user();
        $type_menu = 'dashboard';

        $periode = Periode::all();

        $query = Result::where('user_id', $user->id);


        if ($request->has('periode')) {
            $query->where('periode_id', $request->input('periode'));
        }

        $results = $query->get();
        $total_results = $query->count();

        return view('admin.result_quisioner.detail', compact('user', 'type_menu', 'total_results', 'results',  'periode'));
    }

    /**
     * Show the form for creating a new question (Admin Only)
     */
    public function create(): View
    {
        $user = auth()->user();
        $type_menu = 'dashboard';

        return view('admin.results.create', compact('user', 'type_menu'));
    }

    /**
     * Store a newly created question (Admin Only)
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'question_text' => 'required|string',
            'options' => 'required|array|min:2',
            'options.*' => 'required|string',
            'points' => 'required|array|min:2',
            'points.*' => 'required|integer|min:0'
        ]);

        $question = Question::create(['question_text' => $request->question_text]);

        foreach ($request->options as $index => $option) {
            $question->options()->create([
                'option_text' => $option,
                'points' => $request->points[$index]
            ]);
        }

        return redirect()->route('admin.questions.index')->with('message', 'Question successfully created!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $user = auth()->user();
        $result = Result::findOrFail($id);
        $type_menu = 'dashboard';

        return view('admin.result.detail', compact('user', 'type_menu', 'result'));
    }

    /**
     * Remove the specified question (Admin Only)
     */
    public function destroy($id): RedirectResponse
    {
        $question = Question::findOrFail($id);
        $question->delete();

        return redirect()->route('admin.questions.index')->with('message', 'Question successfully deleted!');
    }
}
