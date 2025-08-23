<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CSIAnalysisController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/csi-analysis', [CSIAnalysisController::class, 'getCSIAnalysis']);
Route::get('/csi-trend', [CSIAnalysisController::class, 'getTrendData']);
Route::get('/periodes', function () {
return \App\Models\Periode::select('id', 'tahun_akademik', 'semester')
->orderBy('tahun_akademik', 'desc')
->orderByRaw("FIELD(semester, 'genap', 'ganjil')")
->get();
});
