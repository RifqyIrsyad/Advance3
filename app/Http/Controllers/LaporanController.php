<?php

namespace App\Http\Controllers;

use App\Models\Antrian;
use App\Models\Pembayaran;
use App\Models\DetailResep;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanController extends Controller
{
    /**
     * Display laporan index
     */
    public function index()
    {
        return view('laporan.index');
    }

    /**
     * Laporan kunjungan pasien
     */
    public function kunjungan(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $kunjungans = Antrian::with(['pasien', 'dokter'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal', 'desc')
            ->get();

        // Statistik
        $totalKunjungan = $kunjungans->count();
        $kunjunganSelesai = $kunjungans->where('status', 'selesai')->count();
        $kunjunganBatal = $kunjungans->where('status', 'batal')->count();

        // Kunjungan per dokter
        $kunjunganPerDokter = $kunjungans->groupBy('dokter.nama')
            ->map(function ($items) {
                return $items->count();
            })
            ->sortDesc();

        // Kunjungan per hari
        $kunjunganPerHari = $kunjungans->groupBy(function ($item) {
            return $item->tanggal->format('Y-m-d');
        })->map(function ($items) {
            return $items->count();
        });

        return view('laporan.kunjungan', compact(
            'kunjungans',
            'startDate',
            'endDate',
            'totalKunjungan',
            'kunjunganSelesai',
            'kunjunganBatal',
            'kunjunganPerDokter',
            'kunjunganPerHari'
        ));
    }

    /**
     * Laporan penggunaan obat
     */
    public function obat(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $obats = DetailResep::with(['resep.antrian.pasien', 'resep.dokter'])
            ->whereHas('resep', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->get();

        // Statistik
        $totalObat = $obats->count();
        $totalNilai = $obats->sum('harga');
        $obatUnik = $obats->unique('nama_obat')->count();

        // Obat paling banyak digunakan
        $obatPopuler = $obats->groupBy('nama_obat')
            ->map(function ($items) {
                return [
                    'jumlah' => $items->sum('jumlah'),
                    'total_harga' => $items->sum('harga')
                ];
            })
            ->sortByDesc('jumlah')
            ->take(10);

        // Obat per dokter
        $obatPerDokter = $obats->groupBy('resep.dokter.nama')
            ->map(function ($items) {
                return [
                    'jumlah_obat' => $items->count(),
                    'total_harga' => $items->sum('harga')
                ];
            })
            ->sortByDesc('total_harga');

        return view('laporan.obat', compact(
            'obats',
            'startDate',
            'endDate',
            'totalObat',
            'totalNilai',
            'obatUnik',
            'obatPopuler',
            'obatPerDokter'
        ));
    }

    /**
     * Export laporan kunjungan ke PDF
     */
    public function exportKunjungan(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $kunjungans = Antrian::with(['pasien', 'dokter'])
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal', 'desc')
            ->get();

        // Generate PDF (implementasi PDF generation)
        return response()->json(['message' => 'Export PDF belum diimplementasi']);
    }

    /**
     * Export laporan obat ke PDF
     */
    public function exportObat(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', now()->endOfMonth()->format('Y-m-d'));

        $obats = DetailResep::with(['resep.antrian.pasien', 'resep.dokter'])
            ->whereHas('resep', function ($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->get();

        // Generate PDF (implementasi PDF generation)
        return response()->json(['message' => 'Export PDF belum diimplementasi']);
    }
}
