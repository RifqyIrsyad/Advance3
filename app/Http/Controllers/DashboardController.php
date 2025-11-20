<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Resep;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Display dashboard utama
     */
    public function index()
    {
        // Statistik hari ini
        $antrianHariIni = Antrian::hariIni()->count();
        $antrianMenunggu = Antrian::hariIni()->status('menunggu')->count();
        $antrianDipanggil = Antrian::hariIni()->status('dipanggil')->count();
        $antrianSelesai = Antrian::hariIni()->status('selesai')->count();
        
        // Total pasien
        $totalPasien = Pasien::count();
        
        // Total dokter aktif
        $totalDokter = Dokter::where('status_aktif', true)->count();
        
        // Resep hari ini
        $resepHariIni = Resep::whereDate('created_at', today())->count();
        
        // Pembayaran hari ini
        $pembayaranHariIni = Pembayaran::whereDate('created_at', today())
            ->where('status', 'lunas')
            ->sum('total_biaya');

        // Antrian terbaru
        $antrianTerbaru = Antrian::with(['pasien', 'dokter'])
            ->hariIni()
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Grafik antrian per jam (7 jam terakhir)
        $grafikAntrian = [];
        for ($i = 6; $i >= 0; $i--) {
            $jam = Carbon::now()->subHours($i)->format('H:00');
            $count = Antrian::whereDate('created_at', today())
                ->whereTime('created_at', '>=', Carbon::now()->subHours($i)->startOfHour())
                ->whereTime('created_at', '<=', Carbon::now()->subHours($i)->endOfHour())
                ->count();
            
            $grafikAntrian[] = [
                'jam' => $jam,
                'jumlah' => $count
            ];
        }

        return view('dashboard.index', compact(
            'antrianHariIni',
            'antrianMenunggu',
            'antrianDipanggil',
            'antrianSelesai',
            'totalPasien',
            'totalDokter',
            'resepHariIni',
            'pembayaranHariIni',
            'antrianTerbaru',
            'grafikAntrian'
        ));
    }
}
