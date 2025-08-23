<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Periode;
use App\Models\QuestionResult;
use App\Models\Result;
use App\Models\Question;
use Illuminate\Http\Request;

class CSIAnalysisController extends Controller
{
    public function getCSIAnalysis(Request $request)
    {
        try {
            $periodeId = $request->periode_id;

            if (!$periodeId) {
                return response()->json([
                    'error' => 'Parameter periode_id diperlukan'
                ], 400);
            }

            $periode = Periode::find($periodeId);

            if (!$periode) {
                return response()->json([
                    'error' => 'Periode tidak ditemukan'
                ], 404);
            }

            $results = Result::with(['questionResults.question.options'])
                ->where('periode_id', $periodeId)
                ->get();

            if ($results->isEmpty()) {
                return response()->json([
                    'error' => 'Tidak ada data untuk periode ini'
                ], 404);
            }

            // Hitung CSI
            $csiResults = $this->calculateCSI($results);

            // Hitung distribusi kepuasan
            $satisfactionDistribution = $this->calculateSatisfactionDistribution($results);

            return response()->json([
                'success' => true,
                'periode' => $periode->tahun_akademik.' '.ucfirst($periode->semester),
                'csi_score' => $csiResults['csi_score'],
                'interpretation' => $csiResults['interpretation'],
                'satisfaction_distribution' => $satisfactionDistribution,
                'total_respondents' => $results->count()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    private function calculateCSI($results)
    {
        $totalScore = 0;
        $totalQuestions = 0;
        $totalRespondents = $results->count();

        foreach ($results as $result) {
            foreach ($result->questionResults as $qr) {
                $totalScore += $qr->points;
                $totalQuestions++;
            }
        }

        // Hitung rata-rata skor per pertanyaan
        $averageScore = $totalQuestions > 0 ? ($totalScore / $totalQuestions) : 0;

        // Konversi ke persentase (skala 1-5 menjadi 0-100%)
        $csiScore = ($averageScore / 5) * 100;

        return [
            'csi_score' => round($csiScore, 2),
            'interpretation' => $this->interpretCSI($csiScore)
        ];
    }

    private function interpretCSI($score)
    {
        if ($score >= 80) {
            return 'Sangat Puas';
        } elseif ($score >= 60) {
            return 'Puas';
        } elseif ($score >= 40) {
            return 'Cukup Puas';
        } elseif ($score >= 20) {
            return 'Tidak Puas';
        } else {
            return 'Sangat Tidak Puas';
        }
    }

    private function calculateSatisfactionDistribution($results)
    {
        $distribution = [
            'sangat_puas' => 0,
            'puas' => 0,
            'netral' => 0,
            'tidak_puas' => 0,
            'sangat_tidak_puas' => 0
        ];

        $totalResponses = 0;

        foreach ($results as $result) {
            foreach ($result->questionResults as $qr) {
                $totalResponses++;
                switch ($qr->points) {
                    case 5: $distribution['sangat_puas']++; break;
                    case 4: $distribution['puas']++; break;
                    case 3: $distribution['netral']++; break;
                    case 2: $distribution['tidak_puas']++; break;
                    case 1: $distribution['sangat_tidak_puas']++; break;
                }
            }
        }

        // Konversi ke persentase
        if ($totalResponses > 0) {
            foreach ($distribution as $key => $value) {
                $distribution[$key] = round(($value / $totalResponses) * 100, 2);
            }
        }

        return $distribution;
    }

    public function getTrendData() {
        try {
            // Ambil data dari 5 periode terakhir dan urutkan secara ascending
            $periodes = Periode::orderBy('tahun_akademik', 'asc')
                ->orderByRaw("FIELD(semester, 'ganjil', 'genap')")
                ->limit(5)
                ->get();

            $trendData = [];
            $previousScore = null;

            foreach ($periodes as $periode) {
                $results = Result::where('periode_id', $periode->id)->get();

                if ($results->isEmpty()) {
                    continue;
                }

                $csiScore = $this->calculateCSI($results)['csi_score'];
                $trend = null;

                if ($previousScore !== null) {
                    if ($csiScore > $previousScore + 5) {
                        $trend = 'up';
                    } elseif ($csiScore < $previousScore - 5) {
                        $trend = 'down';
                    } else {
                        $trend = 'stable';
                    }
                }

                $trendData[] = [
                    'periode' => $periode->tahun_akademik . ' ' . ucfirst($periode->semester),
                    'score' => $csiScore,
                    'trend' => $trend
                ];

                $previousScore = $csiScore;
            }

            // Generate rekomendasi berdasarkan trend terakhir
            $latestTrend = null;
            if (!empty($trendData)) {
                $latest = end($trendData);
                $latestTrend = [
                    'trend' => $latest['trend'],
                    'recommendation' => $this->generateRecommendation($latest['trend'], $latest['score'])
                ];
            }

            return response()->json([
                'success' => true,
                'trend_data' => $trendData,
                'latest_trend' => $latestTrend
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => 'Terjadi kesalahan server: ' . $e->getMessage()
            ], 500);
        }
    }

    private function generateRecommendation($trend, $score)
    {
        if ($trend === 'up') {
            if ($score >= 80) {
                return "Sedang mempertahankan kualitas layanan dan tingkatkan inovasi untuk mempertahankan kepuasan tinggi.";
            } else {
                return "Sedang terus tingkatkan kualitas layanan untuk mencapai tingkat kepuasan yang lebih tinggi.";
            }
        } elseif ($trend === 'down') {
            if ($score < 40) {
                return "Sedang evaluasi menyeluruh dan perbaikan segera pada semua aspek layanan.";
            } else {
                return "Sedang mengidentifikasi penyebab penurunan dan lakukan perbaikan pada area yang paling dikeluhkan.";
            }
        } else {
            if ($score >= 70) {
                return "Sedang mempertahankan kualitas layanan dan cari area untuk peningkatan kecil.";
            } else {
                return "Sedang mencari peluang untuk peningkatan kualitas layanan meskipun stabil.";
            }
        }
    }
}
