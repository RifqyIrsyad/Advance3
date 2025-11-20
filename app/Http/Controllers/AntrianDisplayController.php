<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;

class AntrianDisplayController extends Controller
{
    /**
     * Display antrian untuk layar TV
     */
    public function index()
    {
        $dokters = Dokter::where('status_aktif', true)->get();
        return view('antrian.display', compact('dokters'));
    }

    /**
     * Get data antrian untuk AJAX
     */
    public function getData()
    {
        // Ambil semua antrian hari ini untuk display
        $antrians = Antrian::with(['pasien', 'dokter'])
            ->hariIni()
            ->orderBy('waktu_dipanggil', 'desc')
            ->orderBy('no_antrian', 'asc')
            ->limit(20)
            ->get();

        return response()->json($antrians);
    }

    /**
     * Get antrian yang sedang menunggu
     */
    public function getMenunggu()
    {
        $antrians = Antrian::with(['pasien', 'dokter'])
            ->hariIni()
            ->status('menunggu')
            ->orderBy('no_antrian')
            ->get();

        return response()->json($antrians);
    }

    /**
     * Get antrian berdasarkan dokter
     */
    public function getByDokter($dokterId)
    {
        $antrians = Antrian::with(['pasien', 'dokter'])
            ->where('dokter_id', $dokterId)
            ->hariIni()
            ->orderBy('no_antrian')
            ->get();

        return response()->json($antrians);
    }
}
