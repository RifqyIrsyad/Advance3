<?php

namespace App\Http\Controllers;

use App\Models\RekamMedis;
use App\Models\Antrian;
use App\Models\Dokter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RekamMedisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();
        $query = RekamMedis::with(['antrian.pasien', 'dokter']);
        
        // Filter berdasarkan dokter yang login
        if ($user && $user->role === 'dokter') {
            $currentDokter = Dokter::where('user_id', $user->id)->first();
            if ($currentDokter) {
                $query->where('dokter_id', $currentDokter->id);
            }
        }
        
        $rekamMedis = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('rekam-medis.index', compact('rekamMedis'));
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
            $antrian = Antrian::with(['pasien', 'dokter'])->find($antrianId);
            // Jika dokter login, filter antrian berdasarkan dokternya
            if ($currentDokter) {
                $antrian = Antrian::with(['pasien', 'dokter'])
                    ->where('id', $antrianId)
                    ->where('dokter_id', $currentDokter->id)
                    ->first();
            }
        }
        
        $dokters = Dokter::where('status_aktif', true)->get();
        
        // Filter antrian berdasarkan dokter yang login
        $antrianQuery = Antrian::with(['pasien', 'dokter'])
            ->where('status', 'dipanggil')
            ->whereDoesntHave('rekamMedis');
            
        if ($currentDokter) {
            $antrianQuery->where('dokter_id', $currentDokter->id);
        }
        
        $antrians = $antrianQuery->get();
        
        return view('rekam-medis.create', compact('antrian', 'dokters', 'antrians', 'currentDokter'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'antrian_id' => 'required|exists:antrians,id',
            'dokter_id' => 'required|exists:dokters,id',
            'keluhan' => 'required|string',
            'pemeriksaan_fisik' => 'nullable|string',
            'diagnosa' => 'required|string',
            'tindakan' => 'nullable|string',
            'catatan_dokter' => 'nullable|string',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_badan' => 'nullable|numeric|min:0',
            'tekanan_darah_sistol' => 'nullable|integer|min:0|max:300',
            'tekanan_darah_diastol' => 'nullable|integer|min:0|max:200',
            'suhu_tubuh' => 'nullable|integer|min:30|max:50',
            'denyut_nadi' => 'nullable|integer|min:30|max:200'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Cek apakah antrian sudah memiliki rekam medis
        $existingRekamMedis = RekamMedis::where('antrian_id', $request->antrian_id)->first();
        if ($existingRekamMedis) {
            return redirect()->back()
                ->withErrors(['antrian_id' => 'Antrian ini sudah memiliki rekam medis.'])
                ->withInput();
        }

        // Auto-fill dokter_id jika dokter yang login
        $user = auth()->user();
        $data = $request->all();
        if ($user && $user->role === 'dokter') {
            $currentDokter = Dokter::where('user_id', $user->id)->first();
            if ($currentDokter) {
                $data['dokter_id'] = $currentDokter->id;
            }
        }

        RekamMedis::create($data);

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Rekam medis berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(RekamMedis $rekamMedis)
    {
        $rekamMedis->load(['antrian.pasien', 'dokter']);
        return view('rekam-medis.show', compact('rekamMedis'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RekamMedis $rekamMedis)
    {
        $rekamMedis->load(['antrian.pasien', 'dokter']);
        $dokters = Dokter::where('status_aktif', true)->get();
        
        // Cek apakah status antrian sudah selesai
        $isSelesai = $rekamMedis->antrian && $rekamMedis->antrian->status === 'selesai';
        
        // Cek apakah user adalah admin
        $isAdmin = auth()->user()->role === 'admin';
        
        return view('rekam-medis.edit', compact('rekamMedis', 'dokters', 'isSelesai', 'isAdmin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RekamMedis $rekamMedis)
    {
        $validator = Validator::make($request->all(), [
            'dokter_id' => 'required|exists:dokters,id',
            'keluhan' => 'required|string',
            'pemeriksaan_fisik' => 'nullable|string',
            'diagnosa' => 'required|string',
            'tindakan' => 'nullable|string',
            'catatan_dokter' => 'nullable|string',
            'berat_badan' => 'nullable|numeric|min:0',
            'tinggi_badan' => 'nullable|numeric|min:0',
            'tekanan_darah_sistol' => 'nullable|integer|min:0|max:300',
            'tekanan_darah_diastol' => 'nullable|integer|min:0|max:200',
            'suhu_tubuh' => 'nullable|integer|min:30|max:50',
            'denyut_nadi' => 'nullable|integer|min:30|max:200'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $rekamMedis->update($request->all());

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Rekam medis berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RekamMedis $rekamMedis)
    {
        $rekamMedis->delete();

        return redirect()->route('rekam-medis.index')
            ->with('success', 'Rekam medis berhasil dihapus.');
    }

    /**
     * Print rekam medis
     */
    public function print(RekamMedis $rekamMedis)
    {
        $rekamMedis->load(['antrian.pasien', 'dokter']);
        return view('rekam-medis.print', compact('rekamMedis'));
    }
}
