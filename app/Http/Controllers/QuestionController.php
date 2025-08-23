<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Question;
use App\Models\Periode;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    public function index(Request $request, $category_id)
    {
        $user = auth()->user();
        $type_menu = 'dashboard';
        $category = Category::findOrFail($category_id);
        $periodes = Periode::all();

        $questions = Question::where('category_id', $category_id)
            ->when($request->periode, function($query) use ($request) {
                return $query->where('periode_id', $request->periode);
            })
            ->with('periode')
            ->get();

        return view('admin.question.index', compact(
            'user', 'type_menu', 'category', 'questions', 'periodes'
        ));
    }

    public function create($category_id)
    {
        $user = auth()->user();
        $type_menu = 'dashboard';
        $category = Category::findOrFail($category_id);
        $periode = Periode::all();

        return view('admin.question.create', compact('user', 'type_menu', 'category', 'periode'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'question_text' => 'required',
            'category_id' => 'required',
            'periode_id' => 'required',
            'tipe' => 'required|in:pilihan,jawaban',
        ]);

        Question::create([
            'question_text' => $request->question_text,
            'category_id' => $request->category_id,
            'periode_id' => $request->periode_id,
            'tipe' => $request->tipe,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('admin.pertanyaan', $request->category_id)
            ->with('success', 'Question created successfully');
    }

    public function edit($category_id,$id)
    {
        $user = auth()->user();
        $type_menu = 'dashboard';
        $question = Question::findOrFail($id);
        $category = Category::findOrFail($question->category_id);
        $periode = Periode::all();

        return view('admin.question.edit', compact('user', 'type_menu', 'question', 'category', 'periode'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'question_text' => 'required',
            'periode_id' => 'required',
            'tipe' => 'required|in:pilihan,jawaban',
        ]);

        $question = Question::findOrFail($id);
        $question->update([
            'question_text' => $request->question_text,
            'periode_id' => $request->periode_id,
            'tipe' => $request->tipe,
        ]);

        return redirect()->route('admin.pertanyaan', $question->category_id)
            ->with('success', 'Question updated successfully');
    }

    public function destroy($category_id, $id)
    {
        $question = Question::findOrFail($id);
        $category_id = $question->category_id;
        $question->delete();

        return redirect()->route('admin.pertanyaan', $category_id)
            ->with('success', 'Question deleted successfully');
    }
}
