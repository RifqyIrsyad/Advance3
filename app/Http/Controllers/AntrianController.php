<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Pasien;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AntrianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $hariIni = $this->getHariIndonesia(now()->dayOfWeek);
        $doktersHariIni = $this->getDoktersHariIni($hariIni);

        $baseQuery = Antrian::with(['pasien', 'dokter', 'resep.pembayaran'])
            ->hariIni();

        $antrians = (clone $baseQuery)
            ->orderBy('no_antrian')
            ->paginate(20);

        $statMenunggu = (clone $baseQuery)->where('status', 'menunggu')->count();
        $statSelesai = (clone $baseQuery)->where('status', 'selesai')->count();
        $statMenungguPembayaran = (clone $baseQuery)
            ->where('status', 'dipanggil')
            ->whereHas('resep', function($query) {
                $query->where(function($subQuery) {
                    $subQuery->whereDoesntHave('pembayaran')
                             ->orWhereHas('pembayaran', function($sub) {
                                 $sub->where('status', '!=', 'lunas');
                             });
                });
            })
            ->count();
        
        return view('antrian.index', compact(
            'antrians',
            'doktersHariIni',
            'hariIni',
            'statMenunggu',
            'statSelesai',
            'statMenungguPembayaran'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $hariIni = $this->getHariIndonesia(now()->dayOfWeek);
        $doktersHariIni = $this->getDoktersHariIni($hariIni);
        return view('antrian.create', compact('doktersHariIni', 'hariIni'));
    }

    /**
     * Store a newly created resource in storage.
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
                ->withErrors(['no_rekam_medis' => 'Pasien tidak ditemukan.'])
                ->withInput();
        }

        // Generate nomor antrian
        $lastAntrian = Antrian::where('dokter_id', $request->dokter_id)
            ->hariIni()
            ->orderBy('no_antrian', 'desc')
            ->first();

        $noAntrian = $lastAntrian ? (int)$lastAntrian->no_antrian + 1 : 1;

        Antrian::create([
            'pasien_id' => $pasien->id,
            'dokter_id' => $request->dokter_id,
            'no_antrian' => str_pad($noAntrian, 3, '0', STR_PAD_LEFT),
            'tanggal' => today(),
            'keluhan' => $request->keluhan
        ]);

        return redirect()->route('antrian.index')
            ->with('success', 'Antrian berhasil didaftarkan. Nomor antrian: ' . str_pad($noAntrian, 3, '0', STR_PAD_LEFT));
    }

    /**
     * Display the specified resource.
     */
    public function show(Antrian $antrian)
    {
        $antrian->load(['pasien', 'dokter', 'rekamMedis', 'resep.detailReseps']);
        return view('antrian.show', compact('antrian'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Antrian $antrian)
    {
        $antrian->load(['pasien', 'dokter', 'resep.pembayaran']);
        $dokters = Dokter::where('status_aktif', true)->get();
        return view('antrian.edit', compact('antrian', 'dokters'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Antrian $antrian)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:menunggu,dipanggil,selesai,batal',
            'loket' => 'nullable|integer|min:1|max:4'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->only(['status', 'loket']);
        
        if ($request->status === 'dipanggil') {
            $data['waktu_dipanggil'] = now();
        } elseif ($request->status === 'selesai') {
            $antrian->loadMissing('resep.pembayaran');
            if (
                !$antrian->resep ||
                !$antrian->resep->pembayaran ||
                $antrian->resep->pembayaran->status !== 'lunas'
            ) {
                return redirect()->back()
                    ->withErrors(['status' => 'Tidak dapat menandai selesai sebelum pembayaran lunas.'])
                    ->withInput();
            }
            $data['waktu_selesai'] = now();
        }

        $antrian->update($data);

        return redirect()->route('antrian.index')
            ->with('success', 'Status antrian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Antrian $antrian)
    {
        $antrian->delete();

        return redirect()->route('antrian.index')
            ->with('success', 'Antrian berhasil dihapus.');
    }

    /**
     * Panggil antrian berikutnya
     */
    public function panggilAntrian(Request $request)
    {
        $dokterId = $request->dokter_id;
        $loket = $request->loket;

        $hariIni = $this->getHariIndonesia(now()->dayOfWeek);
        $dokterValid = Dokter::where('id', $dokterId)
            ->whereHas('jadwals', function($query) use ($hariIni) {
                $query->where('hari', $hariIni)
                      ->where('status_aktif', true);
            })
            ->exists();

        if (!$dokterValid) {
            return response()->json([
                'success' => false,
                'message' => 'Dokter tidak memiliki jadwal aktif hari ini.'
            ], 422);
        }

        $antrian = Antrian::where('dokter_id', $dokterId)
            ->hariIni()
            ->status('menunggu')
            ->orderBy('no_antrian')
            ->first();

        if ($antrian) {
            $antrian->update([
                'status' => 'dipanggil',
                'loket' => $loket,
                'waktu_dipanggil' => now()
            ]);

            return response()->json([
                'success' => true,
                'antrian' => $antrian->load('pasien'),
                'message' => "Antrian nomor {$antrian->no_antrian} dipanggil ke loket {$loket}"
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Tidak ada antrian yang menunggu'
        ]);
    }

    /**
     * Get antrian untuk display
     */
    public function getAntrianDisplay()
    {
        $antrians = Antrian::with(['pasien', 'dokter'])
            ->hariIni()
            ->whereIn('status', ['dipanggil', 'selesai'])
            ->orderBy('waktu_dipanggil', 'desc')
            ->limit(10)
            ->get();

        return response()->json($antrians);
    }

    /**
     * Ambil daftar dokter yang punya jadwal hari ini
     */
    protected function getDoktersHariIni(string $hariIni)
    {
        return Dokter::where('status_aktif', true)
            ->whereHas('jadwals', function($query) use ($hariIni) {
                $query->where('hari', $hariIni)
                      ->where('status_aktif', true);
            })
            ->with(['jadwals' => function($query) use ($hariIni) {
                $query->where('hari', $hariIni)
                      ->where('status_aktif', true);
            }])
            ->orderBy('nama')
            ->get();
    }

    /**
     * Konversi hari ke bahasa Indonesia
     */
    protected function getHariIndonesia(int $dayOfWeek): string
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
}
