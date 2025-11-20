<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Dokter;
use App\Models\Antrian;
use App\Models\JadwalDokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class PendaftaranController extends Controller
{
    /**
     * Show public registration form for patients
     */
    public function index()
    {
        // Ambil nama hari dalam bahasa Indonesia
        $hariIni = $this->getHariIndonesia(now()->dayOfWeek);
        
        // Ambil dokter yang punya jadwal aktif hari ini
        $dokters = Dokter::where('status_aktif', true)
            ->whereHas('jadwals', function($query) use ($hariIni) {
                $query->where('hari', $hariIni)
                      ->where('status_aktif', true);
            })
            ->with(['jadwals' => function($query) use ($hariIni) {
                $query->where('hari', $hariIni)
                      ->where('status_aktif', true);
            }])
            ->get();
        
        return view('pendaftaran.index', compact('dokters', 'hariIni'));
    }

    /**
     * Get hari dalam bahasa Indonesia
     */
    private function getHariIndonesia($dayOfWeek)
    {
        $hari = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu'
        ];
        
        return $hari[$dayOfWeek] ?? 'Senin';
    }

    /**
     * Store patient registration (public)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'no_rekam_medis' => 'required|string',
            'dokter_id' => 'required|exists:dokters,id',
            'keluhan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Cari pasien berdasarkan nomor rekam medis
        $pasien = Pasien::where('no_rekam_medis', $request->no_rekam_medis)->first();
        
        if (!$pasien) {
            return redirect()->back()
                ->withErrors(['no_rekam_medis' => 'Nomor rekam medis tidak ditemukan. Silakan hubungi petugas untuk pendaftaran.'])
                ->withInput();
        }

        // Cek apakah pasien sudah memiliki antrian aktif hari ini untuk dokter yang sama
        $existingAntrian = Antrian::where('pasien_id', $pasien->id)
            ->where('dokter_id', $request->dokter_id)
            ->hariIni()
            ->whereIn('status', ['menunggu', 'dipanggil'])
            ->first();

        if ($existingAntrian) {
            return redirect()->back()
                ->withErrors(['no_rekam_medis' => 'Anda sudah memiliki antrian aktif untuk dokter ini hari ini.'])
                ->withInput();
        }

        // Generate nomor antrian
        $lastAntrian = Antrian::where('dokter_id', $request->dokter_id)
            ->hariIni()
            ->orderBy('no_antrian', 'desc')
            ->first();

        $noAntrian = $lastAntrian ? (int)$lastAntrian->no_antrian + 1 : 1;

        $antrian = Antrian::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $request->dokter_id,
            'no_antrian' => str_pad($noAntrian, 3, '0', STR_PAD_LEFT),
            'tanggal' => today(),
            'keluhan' => $request->keluhan,
            'status' => 'menunggu'
        ]);

        return redirect()->route('pendaftaran.struk', $antrian)
            ->with('success', 'Pendaftaran berhasil! Silakan cetak struk antrian Anda.');
    }

    /**
     * Print queue slip
     */
    public function struk(Antrian $antrian)
    {
        $antrian->load(['pasien', 'dokter']);
        return view('pendaftaran.struk', compact('antrian'));
    }
}

