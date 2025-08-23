<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Result;
use App\Models\QuestionResult;
use App\Models\Option;
use App\Models\Periode;
use Illuminate\Http\Request;

class AnalysisController extends Controller
{
    public function analyzeResults(Request $request)
    {
        $user = auth()->user();
        $type_menu = 'dashboard';

        // Filter data
        $periode = Periode::orderByDesc('tahun_akademik')
        ->orderByRaw("FIELD(semester, 'genap', 'ganjil')")
        ->get();

        // Berdasarkan Periode yang dipilih, ambil hasil kuesioner
        $groupedResults = Result::with(['periode'])
            ->get()
            ->groupBy(['periode']);

        // Jika tidak ada periode yang dipilih, tampilkan semua hasil kuesioner
        if ($request->filled('periode')) {
            $results = Result::with([
                    'questionResults.question.options',
                    'periode'
                ])
                ->where('periode_id', $request->periode)
                ->get();

                $totalSatisfaction = [
                    'sangat_puas' => 0,
                    'puas' => 0,
                    'netral' => 0,
                    'tidak_puas' => 0,
                    'sangat_tidak_puas' => 0,
                ];

                $allResponses = QuestionResult::whereIn('result_id', $results->pluck('id'))->get();

                foreach ($allResponses as $response) {
                    switch ($response->points) {
                        case 5: $totalSatisfaction['sangat_puas']++; break;
                        case 4: $totalSatisfaction['puas']++; break;
                        case 3: $totalSatisfaction['netral']++; break;
                        case 2: $totalSatisfaction['tidak_puas']++; break;
                        case 1: $totalSatisfaction['sangat_tidak_puas']++; break;
                    }}

            if ($results->isEmpty()) {
                return view('admin.result_quisioner.analysis', [
                    'user' => $user,
                    'type_menu' => $type_menu,
                    'periode' => $periode,
                    'groupedResults' => $groupedResults,
                    'error' => 'Tidak ada data hasil kuesioner yang ditemukan.'
                ]);
            }

            $satisfactionLevels = $this->calculateSatisfactionLevels($results);
            $ipaResults = $this->calculateIPA($results);
            $csiResults = $this->calculateCSI($results);
            $recommendations = $this->generateRecommendations($ipaResults);

            return view('admin.result_quisioner.analysis', [
                'user' => $user,
                'type_menu' => $type_menu,
                'periode' => $periode,
                'groupedResults' => $groupedResults,
                'ipaResults' => $ipaResults,
                'csiResults' => $csiResults,
                'satisfactionLevels' => $satisfactionLevels,
                'totalSatisfaction' => $totalSatisfaction,
                'recommendations' => $recommendations,
                'selectedPeriode' => $request->periode,
                'results' => $results,
            ]);
        }

        return view('admin.result_quisioner.analysis', [
            'user' => $user,
            'type_menu' => $type_menu,
            'periode' => $periode,
            'groupedResults' => $groupedResults
        ]);
    }

    private function calculateSatisfactionLevels($results)
    {
        $satisfactionData = [];

        // Ambil semua pertanyaan yang ada
        $Questions = Question::get();

        foreach ($Questions as $question) {
            $counts = [
                'sangat_puas' => 0,
                'puas' => 0,
                'netral' => 0,
                'tidak_puas' => 0,
                'sangat_tidak_puas' => 0,
                'total_points' => 0
            ];

            // Ambil semua question_result yang terkait dengan pertanyaan ini
            $questionResults = QuestionResult::whereIn('result_id', $results->pluck('id'))
                ->where('question_id', $question->id)
                ->get();

            foreach ($questionResults as $qr) {
                $counts['total_points'] += $qr->points;

                // Hitung jumlah responden untuk setiap tingkat kepuasan
                if ($qr->points == 5) {
                    $counts['sangat_puas']++;
                } elseif ($qr->points == 4) {
                    $counts['puas']++;
                } elseif ($qr->points == 3) {
                    $counts['netral']++;
                } elseif ($qr->points == 2) {
                    $counts['tidak_puas']++;
                } elseif ($qr->points == 1) {
                    $counts['sangat_tidak_puas']++;
                }
            }

            $satisfactionData[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'counts' => $counts,
                'total_responses' => $questionResults->count(),
                'average_score' => $questionResults->count() > 0 ? round($counts['total_points'] / $questionResults->count(), 2) : 0
            ];
        }

        return $satisfactionData;
    }

    private function calculateIPA($results)
    {
        $ipaData = [];

        // Ambil semua pertanyaan yang terkait dengan hasil
        $questionIds = QuestionResult::whereIn('result_id', $results->pluck('id'))
                            ->pluck('question_id')
                            ->unique();

        $questions = Question::with(['options', 'questionResults' => function($query) use ($results) {
            $query->whereIn('result_id', $results->pluck('id'));
        }])
        ->whereIn('id', $questionIds)
        ->get();

        // Pisahkan pertanyaan menjadi importance dan performance
        $importanceQuestions = $questions->where('type', 'importance')->values();
        $performanceQuestions = $questions->where('type', 'performance')->values();

        $importanceMeans = [];
        $performanceMeans = [];

        foreach ($importanceQuestions as $q) {
            $mean = $q->questionResults->avg('points') ?? 0;
            $importanceMeans[] = $mean;
        }
        foreach ($performanceQuestions as $q) {
            $mean = $q->questionResults->avg('points') ?? 0;
            $performanceMeans[] = $mean;
        }

        $totalImportance = array_sum($importanceMeans);

        for ($i = 0; $i < count($importanceMeans); $i++) {
            $importanceMean = $importanceMeans[$i];
            $performanceMean = $performanceMeans[$i] ?? 0;
            $question = $importanceQuestions[$i];

            $tki = $totalImportance > 0 ? ($importanceMean / $totalImportance) * 100 : 0;
            $quadrant = $this->determineQuadrant($importanceMean, $performanceMean);

            $ipaData[] = [
                'question_id' => $question->id,
                'question_text' => $question->question_text,
                'importance_mean' => $importanceMean,
                'performance_mean' => $performanceMean,
                'tki' => $tki,
                'quadrant' => $quadrant,
                'status' => $this->getStatus($quadrant)
            ];
        }

        return $ipaData;
    }

    /**
     * Menentukan kuadran pada diagram IPA
     */
    private function determineQuadrant($importance, $performance)
    {
        $avgImportance = 3; // Nilai tengah skala Likert 1-5
        $avgPerformance = 3; // Nilai tengah skala Likert 1-5

        if ($importance >= $avgImportance && $performance >= $avgPerformance) {
            return 'A'; // Pertahankan prestasi
        } elseif ($importance >= $avgImportance && $performance < $avgPerformance) {
            return 'B'; // Prioritas utama
        } elseif ($importance < $avgImportance && $performance >= $avgPerformance) {
            return 'C'; // Berlebihan
        } else {
            return 'D'; // Prioritas rendah
        }
    }

    /**
     * Menentukan status rekomendasi berdasarkan kuadran
     */
    private function getStatus($quadrant)
    {
        switch ($quadrant) {
            case 'A':
                return 'Pertahankan';
            case 'B':
                return 'Perlu Perbaikan Segera';
            case 'C':
                return 'Berlebihan';
            case 'D':
                return 'Prioritas Rendah';
            default:
                return 'Tidak Diketahui';
        }
    }

    /**
     * Menghitung Customer Satisfaction Index (CSI)
     */
    private function calculateCSI($results)
    {
        // Ambil semua question_result yang terkait dengan results
        $questionResults = QuestionResult::whereIn('result_id', $results->pluck('id'))
            ->with('question')
            ->get()
            ->groupBy('question_id');

        // Ambil semua pertanyaan importance dan performance
        $importanceQuestions = Question::where('type', 'importance')->get()->values();
        $performanceQuestions = Question::where('type', 'performance')->get()->values();

        $totalImportance = 0;
        $importanceMeans = [];
        $performanceMeans = [];

        $count = min(count($importanceQuestions), count($performanceQuestions));
        // Hitung nilai rata-rata performance dan importance
        for ($i = 0; $i < $count; $i++) {
            $importanceId = $importanceQuestions[$i]->id;
            $performanceId = $performanceQuestions[$i]->id;

            $impData = $questionResults[$importanceId] ?? collect();
            $perfData = $questionResults[$performanceId] ?? collect();

            $miss = $impData->avg('points') ?? 0;$mss = $perfData->avg('points') ?? 0;

            $importanceMeans[] = $miss;
            $performanceMeans[] = $mss;
            $totalImportance += $miss;
        }
        // Perhitungan CSI sesuai rumus manual
        $maxScore = 5; // Jika skala 1-5, maka max = 4 (atau 5, sesuaikan dengan skala kamu)
        $csiTotal = 0;

        for ($i = 0; $i < $count; $i++) {
            $wf = $totalImportance > 0 ? $importanceMeans[$i] / $totalImportance : 0;
            $ws = $performanceMeans[$i] * $wf;
            $csiTotal += $ws;
        }

        $csi = $maxScore > 0 ? ($csiTotal / $maxScore) * 100 : 0;

        return [
            'csi_score' => round($csi, 2),
            'interpretation' => $this->interpretCSI($csi)
        ];
    }

    /**
     * Interpretasi nilai CSI
     */
    private function interpretCSI($score)
    {
        if ($score >= 80) {
            return 'Sangat Puas'; // 80–100
        } elseif ($score >= 60) {
            return 'Puas'; // 60–79.99
        } elseif ($score >= 40) {
            return 'Cukup Puas'; // 40–59.99
        } elseif ($score >= 20) {
            return 'Tidak Puas'; // 20–39.99
        } else {
            return 'Sangat Tidak Puas'; // 0–19.99
        }
    }

    /**
     * Generate rekomendasi berdasarkan hasil IPA
     */
    private function generateRecommendations($ipaResults)
    {
        $recommendations = [
            'priority' => [],
            'maintain' => [],
            'excessive' => [],
            'low_priority' => []
        ];

        foreach ($ipaResults as $item) {
            $rec = [
                'question' => $item['question_text'],
                'importance' => round($item['importance_mean'], 2),
                'performance' => round($item['performance_mean'], 2)
            ];

            switch ($item['quadrant']) {
                case 'A':
                    $recommendations['maintain'][] = $rec;
                    break;
                case 'B':
                    $recommendations['priority'][] = $rec;
                    break;
                case 'C':
                    $recommendations['excessive'][] = $rec;
                    break;
                case 'D':
                    $recommendations['low_priority'][] = $rec;
                    break;
            }
        }

        return $recommendations;
    }

    /**
     * Generate laporan PDF
     */
    public function generatePDFReport(Request $request)
    {
        // Implementasi generate PDF menggunakan library seperti Dompdf atau Laravel Excel
        // ...
    }
}
