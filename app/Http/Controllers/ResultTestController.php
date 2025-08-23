<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Periode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ResultTestController extends Controller
{
public function index(Request $request)
{
$user = auth()->user();
$type_menu = 'dashboard';

// Mendapatkan data semester dan tahun akademik
$periode = Periode::orderByDesc('tahun_akademik')
->orderByRaw("FIELD(semester, 'genap', 'ganjil')")
->get();

$query = Result::query();

// Filter berdasarkan semester dan tahun akademik
if ($request->has('periode')) {
$query->where('periode_id', $request->periode);
}


$results = $query->get();

return view('admin.result_quisioner.index', compact('user', 'type_menu', 'results', 'periode'));
}

    public function show($id)
    {
        $user = auth()->user();

        $results = Result::findOrFail($id);

        $type_menu = 'dashboard';

        if ($user->role == "admin") {
            return view('admin.result_quisioner.detail', compact('user', 'type_menu', 'results'));
        } else {
            return view('admin.result_quisioner.detail', compact('user', 'type_menu', 'results'));
        }
    }

    public function destroy($id): RedirectResponse
    {
        $result = Result::findOrFail($id);

        $result->delete();

        {

return redirect('/admin/hasil_penilaian_mahasiswa')->with([
'message' => 'Berhasil dihapus!',
'alert-type' => 'success',
'user' => auth()->user(),
'type_menu' => 'dashboard',
]);
        }
    }

public function generateReport(Request $request)
{
    // Fetch data based on user input
    $query = Result::query();

    if ($request->has('periode')) {
        $query->where('periode_id', $request->input('periode'));
    }

    $results = $query->with('questions')->get(); // Eager load questions

    // Prepare the data for the report
    $totalRespondents = $results->count();
    $totalQuestions = 16; // Assuming there are 16 questions

    // Aggregate the results
    $reportData = [];
    foreach ($results as $result) {
        foreach ($result->questions as $question) {
            if (!isset($reportData[$question->id])) {
                $reportData[$question->id] = [
                    'question_text' => $question->question_text,
                    'responses' => [0, 0, 0, 0, 0], // For options 1 to 5
                ];
            }
            $reportData[$question->id]['responses'][$question->pivot->points - 1]++;
        }
    }

    // Calculate the percentage
    foreach ($reportData as &$data) {
        $totalResponses = array_sum($data['responses']);
        $data['percentages'] = array_map(function($count) use ($totalResponses) {
            return ($totalResponses > 0) ? ($count / $totalResponses) * 100 : 0;
        }, $data['responses']);
    }

    return view('admin.result_quisioner.report', compact('totalRespondents', 'totalQuestions', 'reportData'));
}
}
