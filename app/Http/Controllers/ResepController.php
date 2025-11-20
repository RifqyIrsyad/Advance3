<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\DetailResep;
use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ResepController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $query = Resep::with(['antrian.pasien', 'dokter', 'detailReseps']);
        
        // Filter berdasarkan dokter yang login
        if ($user && $user->role === 'dokter') {
            $currentDokter = Dokter::where('user_id', $user->id)->first();
            if ($currentDokter) {
                $query->where('dokter_id', $currentDokter->id);
            }
        }
        
        $reseps = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('resep.index', compact('reseps'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $antrianId = $request->get('antrian_id');
        $antrian = null;
        $currentDokter = null;
        
        // Ambil dokter yang sedang login
        $user = auth()->user();
        if ($user && $user->role === 'dokter') {
            $currentDokter = Dokter::where('user_id', $user->id)->first();
        }
        
        if ($antrianId) {
            $antrian = Antrian::with(['pasien', 'dokter', 'rekamMedis'])->find($antrianId);
            // Jika dokter login, filter antrian berdasarkan dokternya
            if ($currentDokter) {
                $antrian = Antrian::with(['pasien', 'dokter', 'rekamMedis'])
                    ->where('id', $antrianId)
                    ->where('dokter_id', $currentDokter->id)
                    ->first();
            }
        }
        
        $dokters = Dokter::where('status_aktif', true)->get();
        
        // Filter antrian berdasarkan dokter yang login
        // Ambil antrian yang statusnya 'dipanggil' dan belum punya resep
        $antrianQuery = Antrian::with(['pasien', 'dokter', 'rekamMedis'])
            ->where('status', 'dipanggil')
            ->whereDoesntHave('resep')
            ->whereHas('pasien')
            ->whereHas('dokter');
            
        if ($currentDokter) {
            $antrianQuery->where('dokter_id', $currentDokter->id);
        }
        
        $antrians = $antrianQuery->get();
        
        // Pass data antrian lengkap untuk JavaScript
        $antriansData = $antrians->map(function($a) {
            return [
                'id' => $a->id,
                'no_antrian' => $a->no_antrian,
                'pasien' => $a->pasien ? [
                    'nama' => $a->pasien->nama ?? '',
                    'umur' => $a->pasien->umur ?? 0,
                    'jenis_kelamin' => $a->pasien->jenis_kelamin ?? 'L',
                    'no_rekam_medis' => $a->pasien->no_rekam_medis ?? '',
                ] : null,
                'dokter' => $a->dokter ? [
                    'id' => $a->dokter->id,
                    'nama' => $a->dokter->nama ?? '',
                ] : null,
                'rekam_medis' => $a->rekamMedis ? [
                    'diagnosa' => $a->rekamMedis->diagnosa ?? '-'
                ] : null
            ];
        })->filter(function($a) {
            // Hanya ambil antrian yang memiliki pasien dan dokter
            return $a['pasien'] !== null && $a['dokter'] !== null;
        })->values();
        
        return view('resep.create', compact('antrian', 'dokters', 'antrians', 'currentDokter', 'antriansData'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'antrian_id' => 'required|exists:antrians,id',
            'dokter_id' => 'required|exists:dokters,id',
            'instruksi_penggunaan' => 'nullable|string',
            'obat' => 'required|array|min:1',
            'obat.*.nama_obat' => 'required|string',
            'obat.*.dosis' => 'required|string',
            'obat.*.satuan' => 'required|string',
            'obat.*.jumlah' => 'required|integer|min:1',
            'obat.*.aturan_pakai' => 'required|string',
            'obat.*.harga' => 'required|numeric|min:0'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $obatList = collect($request->obat)->filter(function ($item) {
            return is_array($item)
                && isset($item['nama_obat'], $item['dosis'], $item['satuan'], $item['jumlah'], $item['aturan_pakai'], $item['harga'])
                && $item['nama_obat'] !== null
                && $item['nama_obat'] !== '';
        });

        if ($obatList->isEmpty()) {
            return redirect()->back()
                ->withErrors(['obat' => 'Minimal satu obat dengan data lengkap harus diisi.'])
                ->withInput();
        }

        // Cek apakah antrian sudah memiliki resep
        $existingResep = Resep::where('antrian_id', $request->antrian_id)->first();
        if ($existingResep) {
            return redirect()->back()
                ->withErrors(['antrian_id' => 'Antrian ini sudah memiliki resep.'])
                ->withInput();
        }

        // Auto-fill dokter_id jika dokter yang login
        $user = auth()->user();
        $dokterId = $request->dokter_id;
        if ($user && $user->role === 'dokter') {
            $currentDokter = Dokter::where('user_id', $user->id)->first();
            if ($currentDokter) {
                $dokterId = $currentDokter->id;
            }
        }

        DB::beginTransaction();
        try {
            // Buat resep
            $resep = Resep::create([
                'antrian_id' => $request->antrian_id,
                'dokter_id' => $dokterId,
                'instruksi_penggunaan' => $request->instruksi_penggunaan
            ]);

            // Buat detail resep
        foreach ($obatList as $obat) {
                DetailResep::create([
                    'resep_id' => $resep->id,
                    'nama_obat' => $obat['nama_obat'],
                    'dosis' => $obat['dosis'],
                    'satuan' => $obat['satuan'],
                    'jumlah' => $obat['jumlah'],
                    'aturan_pakai' => $obat['aturan_pakai'],
                    'harga' => $obat['harga']
                ]);
            }

            DB::commit();

            return redirect()->route('resep.index')
                ->with('success', 'Resep berhasil dibuat.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan resep.'])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Resep $resep)
    {
        $resep->load(['antrian.pasien', 'dokter', 'detailReseps', 'pembayaran']);
        return view('resep.show', compact('resep'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Resep $resep)
    {
        $resep->load(['antrian.pasien', 'dokter', 'detailReseps']);
        $dokters = Dokter::where('status_aktif', true)->get();
        
        // Cek apakah status resep sudah selesai
        $isSelesai = $resep->status === 'selesai';
        
        // Cek apakah user adalah admin
        $isAdmin = auth()->user()->role === 'admin';
        
        return view('resep.edit', compact('resep', 'dokters', 'isSelesai', 'isAdmin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Resep $resep)
    {
        // Jika status sudah selesai, hanya admin yang bisa update
        if ($resep->status === 'selesai' && auth()->user()->role !== 'admin') {
            return redirect()->back()
                ->withErrors(['error' => 'Resep dengan status selesai tidak dapat diubah.'])
                ->withInput();
        }

        $validator = Validator::make($request->all(), [
            'dokter_id' => 'required|exists:dokters,id',
            'instruksi_penggunaan' => 'nullable|string',
            'status' => 'required|in:pending,diproses,selesai,batal'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Jika status selesai, gunakan status yang sudah ada
        $data = $request->all();
        if ($resep->status === 'selesai' && auth()->user()->role !== 'admin') {
            $data['status'] = $resep->status;
            $data['dokter_id'] = $resep->dokter_id;
        }

        $resep->update($data);

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Resep $resep)
    {
        $resep->delete();

        return redirect()->route('resep.index')
            ->with('success', 'Resep berhasil dihapus.');
    }

    /**
     * Print resep
     */
    public function print(Resep $resep)
    {
        $resep->load(['antrian.pasien', 'dokter', 'detailReseps', 'pembayaran']);
        return view('resep.print', compact('resep'));
    }

    /**
     * Update status resep
     */
    public function updateStatus(Request $request, Resep $resep)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,diproses,selesai,batal'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Status tidak valid.']);
        }

        $resep->update(['status' => $request->status]);

        return response()->json([
            'success' => true, 
            'message' => 'Status resep berhasil diperbarui.',
            'status' => $resep->status
        ]);
    }

    /**
     * Get detail resep for API
     */
    public function getDetail(Resep $resep)
    {
        $resep->load(['detailReseps']);
        
        return response()->json([
            'id' => $resep->id,
            'no_resep' => $resep->no_resep,
            'detail_reseps' => $resep->detailReseps->map(function($detail) {
                return [
                    'id' => $detail->id,
                    'nama_obat' => $detail->nama_obat,
                    'dosis' => $detail->dosis,
                    'satuan' => $detail->satuan,
                    'jumlah' => $detail->jumlah,
                    'aturan_pakai' => $detail->aturan_pakai,
                    'harga' => $detail->harga
                ];
            })
        ]);
    }
}
