<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class PasienController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pasiens = Pasien::with('antrians')->paginate(10);
        return view('pasien.index', compact('pasiens'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('pasien.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'nik' => 'required|string|unique:pasiens,nik',
            'no_bpjs' => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telepon' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        Pasien::create($request->all());

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pasien $pasien)
    {
        $pasien->load(['antrians.dokter', 'antrians.rekamMedis', 'antrians.resep.detailReseps']);
        return view('pasien.show', compact('pasien'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pasien $pasien)
    {
        return view('pasien.edit', compact('pasien'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pasien $pasien)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'alamat' => 'required|string',
            'tanggal_lahir' => 'required|date',
            'nik' => 'required|string|unique:pasiens,nik,' . $pasien->id,
            'no_bpjs' => 'nullable|string',
            'jenis_kelamin' => 'required|in:L,P',
            'no_telepon' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $pasien->update($request->all());

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pasien $pasien)
    {
        $pasien->delete();

        return redirect()->route('pasien.index')
            ->with('success', 'Data pasien berhasil dihapus.');
    }

    /**
     * Search pasien by NIK or no_rekam_medis
     */
    public function search(Request $request)
    {
        $query = $request->get('query');
        
        $pasiens = Pasien::where('nik', 'like', "%{$query}%")
            ->orWhere('no_rekam_medis', 'like', "%{$query}%")
            ->orWhere('nama', 'like', "%{$query}%")
            ->get();

        return response()->json($pasiens);
    }

    /**
     * Print kartu pasien
     */
    public function printKartu(Pasien $pasien)
    {
        return view('pasien.kartu', compact('pasien'));
    }
}
