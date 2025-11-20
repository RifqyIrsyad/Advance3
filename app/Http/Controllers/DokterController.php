<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\JadwalDokter;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $dokters = Dokter::with('jadwals')->paginate(10);
        return view('dokter.index', compact('dokters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dokter.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'spesialisasi' => 'required|string|max:255',
            'no_sip' => 'required|string|unique:dokters,no_sip',
            'no_telepon' => 'nullable|string',
            'alamat' => 'nullable|string',
            'status_aktif' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Buat user account untuk dokter
            $user = User::create([
                'name' => $request->nama,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'dokter'
            ]);

            // Buat data dokter
            Dokter::create([
                'user_id' => $user->id,
                'nama' => $request->nama,
                'spesialisasi' => $request->spesialisasi,
                'no_sip' => $request->no_sip,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'status_aktif' => $request->has('status_aktif') ? true : false
            ]);

            DB::commit();

            return redirect()->route('dokter.index')
                ->with('success', 'Data dokter berhasil ditambahkan. Email: ' . $request->email);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan data: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Dokter $dokter)
    {
        $dokter->load(['jadwals', 'antrians.pasien', 'rekamMedis.antrian.pasien']);
        return view('dokter.show', compact('dokter'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dokter $dokter)
    {
        $dokter->load('user');
        return view('dokter.edit', compact('dokter'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dokter $dokter)
    {
        $validator = Validator::make($request->all(), [
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $dokter->user_id,
            'password' => 'nullable|string|min:8|confirmed',
            'spesialisasi' => 'required|string|max:255',
            'no_sip' => 'required|string|unique:dokters,no_sip,' . $dokter->id,
            'no_telepon' => 'nullable|string',
            'alamat' => 'nullable|string',
            'status_aktif' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Update user account
            $userData = [
                'name' => $request->nama,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            $dokter->user->update($userData);

            // Update data dokter
            $dokter->update([
                'nama' => $request->nama,
                'spesialisasi' => $request->spesialisasi,
                'no_sip' => $request->no_sip,
                'no_telepon' => $request->no_telepon,
                'alamat' => $request->alamat,
                'status_aktif' => $request->has('status_aktif') ? true : false
            ]);

            DB::commit();

            return redirect()->route('dokter.index')
                ->with('success', 'Data dokter berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dokter $dokter)
    {
        DB::beginTransaction();
        try {
            $user = $dokter->user;
            $dokter->delete();
            
            // Hapus user account juga
            if ($user) {
                $user->delete();
            }

            DB::commit();

            return redirect()->route('dokter.index')
                ->with('success', 'Data dokter berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle status aktif dokter
     */
    public function toggleStatus(Dokter $dokter)
    {
        $dokter->update(['status_aktif' => !$dokter->status_aktif]);

        $status = $dokter->status_aktif ? 'diaktifkan' : 'dinonaktifkan';
        
        return redirect()->route('dokter.index')
            ->with('success', "Dokter berhasil {$status}.");
    }
}
