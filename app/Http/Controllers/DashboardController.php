<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Permohonan;
use App\Models\Jenper;

class DashboardController extends Controller
{
  public function index()
{
    $totalPermohonan   = Permohonan::count();

    // 🔥 GANTI totalPemohon menjadi jumlah status selesai
    $permohonanSelesai = Permohonan::where('status', 'selesai')->count();

    $permohonanHariIni = Permohonan::whereDate('created_at', now())->count();

    $pending           = Permohonan::where('status', 'pending')->count();

    $historiPermohonan = Permohonan::with(['user', 'jenper'])
                            ->latest()
                            ->take(5)
                            ->get();

    $permohonanPerJenis = Jenper::withCount('permohonans')->get();

    $chartLabels = $permohonanPerJenis->pluck('nama_jenper');
    $chartData   = $permohonanPerJenis->pluck('permohonans_count');

    return view('Backend.dashboard.index', compact(
        'totalPermohonan',
        'permohonanSelesai', // 🔥 kirim ini
        'permohonanHariIni',
        'pending',
        'historiPermohonan',
        'chartLabels',
        'chartData'
    ));
}
}
