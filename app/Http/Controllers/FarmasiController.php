<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;

class FarmasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::where('role', 'farmasi');
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $farmasis = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('farmasi.index', compact('farmasis'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('farmasi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'farmasi'
        ]);

        return redirect()->route('farmasi.index')
            ->with('success', 'Data farmasi berhasil ditambahkan. Email: ' . $request->email);
    }

    /**
     * Display the specified resource.
     */
    public function show(User $farmasi)
    {
        // Pastikan user adalah farmasi
        if ($farmasi->role !== 'farmasi') {
            return redirect()->route('farmasi.index')
                ->with('error', 'User bukan farmasi.');
        }

        return view('farmasi.show', compact('farmasi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $farmasi)
    {
        // Pastikan user adalah farmasi
        if ($farmasi->role !== 'farmasi') {
            return redirect()->route('farmasi.index')
                ->with('error', 'User bukan farmasi.');
        }

        return view('farmasi.edit', compact('farmasi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $farmasi)
    {
        // Pastikan user adalah farmasi
        if ($farmasi->role !== 'farmasi') {
            return redirect()->route('farmasi.index')
                ->with('error', 'User bukan farmasi.');
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $farmasi->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $farmasi->update($data);

        return redirect()->route('farmasi.index')
            ->with('success', 'Data farmasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $farmasi)
    {
        // Pastikan user adalah farmasi
        if ($farmasi->role !== 'farmasi') {
            return redirect()->route('farmasi.index')
                ->with('error', 'User bukan farmasi.');
        }

        $farmasi->delete();

        return redirect()->route('farmasi.index')
            ->with('success', 'Data farmasi berhasil dihapus.');
    }
}
