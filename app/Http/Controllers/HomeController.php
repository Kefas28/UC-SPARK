<?php

namespace App\Http\Controllers;

use App\Models\Sarana;
use App\Models\Ruang;
use App\Models\Gedung;
use App\Models\Kampus;
use App\Models\User;
use App\Models\Result;
use App\Models\PeminjamanSarana;
use App\Models\PeminjamanPrasarana;
use App\Models\Periode;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\JadwalPerkuliahan;
use Illuminate\Support\Facades\Log;

class HomeController extends Controller
{
    public function index()
    {
        $saranaCount = Sarana::count();
        $ruangCount = Ruang::count();
        $pemakaiCount = User::count();

        return view('landing.pages.index', compact('saranaCount', 'ruangCount', 'pemakaiCount'));
    }

    public function dosen()
    {
        $data = auth()->user();
        if ($data->role !== 'dosen') {
            abort(403, 'Unauthorized');
        }
        return view('dosen.dashboard.index', compact('data'));
    }

    public function mahasiswa()
    {
        $data = auth()->user();
        if ($data->role !== 'mahasiswa') {
            abort(403, 'Unauthorized');
        }
        return view('mahasiswa.dashboard.index', compact('data'));
    }

    public function baak()
    {
        $data = auth()->user();
        if ($data->role !== 'baak') {
            abort(403, 'Unauthorized');
        }
        return view('baak.dashboard.index', compact('data'));
    }

    public function staf()
    {
        $data = auth()->user();
        if ($data->role !== 'staf') {
            abort(403, 'Unauthorized');
        }
        return view('staf.dashboard.index', compact('data'));
    }

    public function admin()
    {
        $user = auth()->user();
        $type_menu = 'dashboard';

        // Ambil data CSI untuk dashboard
        $periodes = Periode::where('selesai', '<', now()->toDateString())
            ->orderByDesc('tahun_akademik', 'desc')
            ->orderByRaw("FIELD(semester, 'genap', 'ganjil')")
            ->limit(5)
            ->get();

        // Get current active period
        $currentPeriod = Periode::where('status', 'aktif')->first();

        if (!$currentPeriod) {
            $currentPeriod = Periode::orderByDesc('tahun_akademik', 'desc')
                ->orderByRaw("FIELD(semester, 'genap', 'ganjil')")
                ->first();
        }

        $currentPeriodName = $currentPeriod
            ? $currentPeriod->tahun_akademik . ' ' . ucfirst($currentPeriod->semester)
            : 'Tidak Ada Periode Aktif';

        // Get recent periods for trend analysis
        $recentPeriodes = Periode::orderByDesc('tahun_akademik', 'desc')
            ->orderByRaw("FIELD(semester, 'genap', 'ganjil')")
            ->take(5)
            ->get();

        // Calculate facility usage data
        $currentData = $this->getFacilityUsageData($currentPeriod);
        $currentAvg = !empty($currentData['monthly'])
            ? array_sum($currentData['monthly']) / count($currentData['monthly'])
            : 0;

        // Get previous period data
        $previousPeriod = $currentPeriod
            ? Periode::where('id', '<', $currentPeriod->id)
                ->orderByDesc('id')
                ->first()
            : null;



        $previousData = $previousPeriod ? $this->getFacilityUsageData($previousPeriod) : null;
        $previousAvg = ($previousData && !empty($previousData['monthly']))
            ? array_sum($previousData['monthly']) / count($previousData['monthly'])
            : 0;

        // Calculate growth percentage safely
        $usageGrowth = $this->calculateSafeGrowth($currentAvg, $previousAvg);

        // Get other dashboard data
        $saranaCount = Sarana::count();
        $ruangCount = Ruang::count();
        $gedungCount = Gedung::count();
        $kampusCount = Kampus::count();
        $peminjamanSaranaCount = PeminjamanSarana::count();
        $peminjamanPrasaranaCount = PeminjamanPrasarana::count();

        $questionnaireData = $this->getQuestionnaireAnalysisData();
        $lastSatisfactionScore = !empty($questionnaireData)
            ? round($questionnaireData[0]['average'], 1)
            : 0;
        $satisfactionGrowth = $this->calculateSatisfactionGrowth($questionnaireData);

        return view('admin.dashboard.index', [
            'user' => $user,
            'type_menu' => $type_menu,
            'satisfactionDistribution' => $satisfactionDistribution ?? null,
            'currentPeriod' => $currentPeriodName,
            'usageData' => $currentData,
            'usageGrowth' => $usageGrowth,
            'saranaCount' => $saranaCount,
            'ruangCount' => $ruangCount,
            'gedungCount' => $gedungCount,
            'kampusCount' => $kampusCount,
            'kampusList' => Kampus::with('gedung.ruang.sarana.jenisSarana')->get(),
            'recentPeriodes' => $recentPeriodes,
            'recentPeriodeUsage' => $recentPeriodes->map(function ($periode) {
            $data = app(HomeController::class)->getFacilityUsageData($periode); // Trick to use the method
            return count($data['monthly']) > 0 ? array_sum($data['monthly']) / count($data['monthly']) : 0;
            }),

            'peminjamanSaranaCount' => $peminjamanSaranaCount,
            'peminjamanPrasaranaCount' => $peminjamanPrasaranaCount,
            'questionnaireData' => $questionnaireData,
            'satisfactionGrowth' => $satisfactionGrowth,
            'lastSatisfactionScore' => $lastSatisfactionScore,
            'currentAvg' => $currentAvg,
            'previousAvg' => $previousAvg
        ]);
    }

    private function calculateSafeGrowth($current, $previous)
    {
        if ($previous == 0) {
            return $current > 0 ? 100 : 0;
        }
        return round((($current - $previous) / $previous) * 100, 1);
    }

    private function getFacilityUsageData($periode)
    {
        if (!$periode) return ['monthly' => []];

        $totalRooms = Ruang::count();
        if ($totalRooms == 0) return ['monthly' => []];

        // Ambil peminjaman prasarana yang disetujui
        $bookings = PeminjamanPrasarana::whereBetween('tgl_peminjaman', [$periode->mulai, $periode->selesai])
            ->where('status_verifikasi', 'disetujui')
            ->select('ruang_id', 'tgl_peminjaman')
            ->get();

        // Ambil jadwal perkuliahan di periode ini
        $jadwalKuliah = JadwalPerkuliahan::whereBetween('tanggal', [$periode->mulai, $periode->selesai])
            ->select('ruang_id', 'tanggal')
            ->get();

        // Gabungkan keduanya
        $allBookings = $bookings->map(function($b) {
                return [
                    'ruang_id' => $b->ruang_id,
                    'tanggal'  => $b->tgl_peminjaman
                ];
            })
            ->merge(
                $jadwalKuliah->map(function($j) {
                    return [
                        'ruang_id' => $j->ruang_id,
                        'tanggal'  => $j->tanggal
                    ];
                })
            );

        $monthlyUsage = [];
        $months = CarbonPeriod::create($periode->mulai, '1 month', $periode->selesai);

        foreach ($months as $month) {
            $monthStart = $month->copy()->startOfMonth();
            $monthEnd = $month->copy()->endOfMonth();

            $monthBookings = $allBookings->filter(function($booking) use ($monthStart, $monthEnd) {
                return Carbon::parse($booking['tanggal'])->between($monthStart, $monthEnd);
            });

            $usageDays = [];
            $daysInMonth = $monthStart->daysInMonth;

            for ($day = 1; $day <= $daysInMonth; $day++) {
                $date = $monthStart->copy()->addDays($day - 1);

                $dayBookings = $monthBookings->filter(function($booking) use ($date) {
                    return Carbon::parse($booking['tanggal'])->isSameDay($date);
                });

                $usageDays[] = ($dayBookings->count() / $totalRooms) * 100;
            }

            $monthlyUsage[$month->format('Y-m')] = count($usageDays) > 0
                ? array_sum($usageDays) / count($usageDays)
                : 0;
        }

        return [
            'monthly' => $monthlyUsage,
            'total_rooms' => $totalRooms
        ];
    }


    private function getQuestionnaireAnalysisData()
    {
        $results = Result::with(['questionResults.question', 'periode'])
            ->orderBy('created_at', 'desc')
            ->take(2) // Only get last 2 periods
            ->get()
            ->groupBy('periode_id');

        if ($results->isEmpty()) {
            return [
                [
                    'periode' => null,
                    'counts' => [
                        'sangat_puas' => 0,
                        'puas' => 0,
                        'netral' => 0,
                        'tidak_puas' => 0,
                        'sangat_tidak_puas' => 0,
                        'total' => 0
                    ],
                    'average' => 0
                ]
            ];
        }

        $analysisData = [];
        foreach ($results as $periode => $resultGroup) {
            $periodeData = $resultGroup->first()->periode;
            $satisfactionCounts = [
                'sangat_puas' => 0,
                'puas' => 0,
                'netral' => 0,
                'tidak_puas' => 0,
                'sangat_tidak_puas' => 0,
                'total' => 0
            ];

            foreach ($resultGroup as $result) {
                foreach ($result->questionResults as $qr) {
                    switch ($qr->points) {
                        case 5: $satisfactionCounts['sangat_puas']++; break;
                        case 4: $satisfactionCounts['puas']++; break;
                        case 3: $satisfactionCounts['netral']++; break;
                        case 2: $satisfactionCounts['tidak_puas']++; break;
                        case 1: $satisfactionCounts['sangat_tidak_puas']++; break;
                    }
                    $satisfactionCounts['total']++;
                }
            }

            $analysisData[] = [
                'periode' => $periodeData,
                'counts' => $satisfactionCounts,
                'average' => $satisfactionCounts['total'] > 0
                    ? ($satisfactionCounts['sangat_puas'] * 5 +
                       $satisfactionCounts['puas'] * 4 +
                       $satisfactionCounts['netral'] * 3 +
                       $satisfactionCounts['tidak_puas'] * 2 +
                       $satisfactionCounts['sangat_tidak_puas'] * 1) / $satisfactionCounts['total']
                    : 0
            ];
        }

        return $analysisData;
    }

    private function calculateSatisfactionGrowth($questionnaireData)
    {
        if (count($questionnaireData) < 2) {
            return 0;
        }

        $current = $questionnaireData[0]['average'];
        $previous = $questionnaireData[1]['average'];

        return round($current - $previous, 1);
    }

    public function guest()
    {
        return view('pages.backend.prasarana.kampus.index');
    }
}
