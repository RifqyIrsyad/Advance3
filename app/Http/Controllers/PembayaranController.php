<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\Resep;
use App\Models\DetailResep;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Notification;

class PembayaranController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pembayarans = Pembayaran::with(['resep.antrian.pasien', 'resep.dokter'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('pembayaran.index', compact('pembayarans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $resepId = $request->get('resep_id');
        $resep = null;
        
        if ($resepId) {
            $resep = Resep::with(['antrian.pasien', 'dokter', 'detailReseps'])->find($resepId);
        }
        
        $reseps = Resep::with(['antrian.pasien', 'dokter', 'detailReseps'])
            ->whereIn('status', ['pending', 'diproses', 'selesai'])
            ->whereDoesntHave('pembayaran')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Pass semua resep data untuk fallback JavaScript
        $resepsData = $reseps->map(function($r) {
            return [
                'id' => $r->id,
                'detail_reseps' => $r->detailReseps
            ];
        });
        
        return view('pembayaran.create', compact('resep', 'reseps', 'resepsData'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'resep_id' => 'required|exists:reseps,id',
            'jenis_pembayaran' => 'required|in:bpjs,mandiri',
            'metode_pembayaran' => 'required_if:jenis_pembayaran,mandiri|nullable|in:tunai,transfer',
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Cek apakah resep sudah memiliki pembayaran
        $existingPembayaran = Pembayaran::where('resep_id', $request->resep_id)->first();
        if ($existingPembayaran) {
            return redirect()->back()
                ->withErrors(['resep_id' => 'Resep ini sudah memiliki pembayaran.'])
                ->withInput();
        }

        DB::beginTransaction();
        try {
            // Ambil data resep dengan detail resep
            $resep = Resep::with(['detailReseps', 'antrian.pasien', 'dokter'])->find($request->resep_id);
            
            // Validasi bahwa semua obat sudah memiliki harga
            foreach ($resep->detailReseps as $detailResep) {
                if (!$detailResep->harga || $detailResep->harga <= 0) {
                    return redirect()->back()
                        ->withErrors(['error' => 'Resep ini memiliki obat yang belum ditentukan harganya. Silakan pastikan dokter sudah mengisi harga untuk semua obat.'])
                        ->withInput();
                }
            }
            
            // Hitung total biaya dari harga yang sudah ada di detail resep
            $totalBiaya = $resep->detailReseps->sum('harga');

            // Jika BPJS, otomatis lunas
            $status = $request->jenis_pembayaran === 'bpjs' ? 'lunas' : 'pending';
            $waktuBayar = $request->jenis_pembayaran === 'bpjs' ? now() : null;

            $pembayaran = Pembayaran::create([
                'resep_id' => $request->resep_id,
                'jenis_pembayaran' => $request->jenis_pembayaran,
                'total_biaya' => $totalBiaya,
                'status' => $status,
                'metode_pembayaran' => $request->metode_pembayaran,
                'catatan' => $request->catatan,
                'waktu_bayar' => $waktuBayar
            ]);

            // Jika pembayaran BPJS (otomatis lunas), update status resep dan antrian
            if ($status === 'lunas') {
                $resep->update(['status' => 'selesai']);
                
                $antrian = $resep->antrian;
                if ($antrian->status !== 'selesai') {
                    $antrian->update([
                        'status' => 'selesai',
                        'waktu_selesai' => now()
                    ]);
                }
                
                DB::commit();
                return redirect()->route('pembayaran.index')
                    ->with('success', 'Pembayaran berhasil dibuat.');
            }

            // Jika pembayaran Mandiri dengan Transfer, redirect ke Midtrans
            if ($request->jenis_pembayaran === 'mandiri' && $request->metode_pembayaran === 'transfer') {
                DB::commit();
                return $this->processMidtransPayment($pembayaran, $resep);
            }

            // Jika pembayaran Mandiri dengan Tunai, tetap pending
            DB::commit();
            return redirect()->route('pembayaran.index')
                ->with('success', 'Pembayaran berhasil dibuat. Menunggu konfirmasi pembayaran tunai.');
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->withErrors(['error' => 'Terjadi kesalahan saat menyimpan pembayaran: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Process Midtrans payment
     */
    private function processMidtransPayment($pembayaran, $resep)
    {
        // Konfigurasi Midtrans
        // Ambil langsung dari env untuk memastikan tidak ada masalah dengan config cache
        $serverKey = env('MIDTRANS_SERVER_KEY', config('midtrans.server_key'));
        
        // Jika masih kosong, gunakan default dari config
        if (empty($serverKey)) {
            $serverKey = '';
        }
        
        // Trim untuk menghilangkan spasi
        $serverKey = trim($serverKey);
        
        // Pastikan server key tidak kosong
        if (empty($serverKey)) {
            return redirect()->back()
                ->withErrors(['error' => 'Server key Midtrans tidak dikonfigurasi. Pastikan MIDTRANS_SERVER_KEY ada di file .env'])
                ->withInput();
        }
        
        // Set konfigurasi Midtrans
        Config::$serverKey = $serverKey;
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', config('midtrans.is_production', false));
        Config::$isSanitized = env('MIDTRANS_IS_SANITIZED', config('midtrans.is_sanitized', true));
        Config::$is3ds = env('MIDTRANS_IS_3DS', config('midtrans.is_3ds', true));

        $params = [
            'transaction_details' => [
                'order_id' => $pembayaran->no_transaksi,
                'gross_amount' => (int) $pembayaran->total_biaya,
            ],
            'customer_details' => [
                'first_name' => $resep->antrian->pasien->nama,
                'email' => $resep->antrian->pasien->email ?? 'pasien@example.com',
                'phone' => $resep->antrian->pasien->no_telepon ?? '',
            ],
            'item_details' => $resep->detailReseps->map(function($detail) {
                return [
                    'id' => $detail->id,
                    'price' => (int) $detail->harga,
                    'quantity' => 1,
                    'name' => $detail->nama_obat,
                ];
            })->toArray(),
        ];

        try {
            $snapToken = Snap::getSnapToken($params);
            
            // Simpan order_id ke pembayaran
            $pembayaran->update([
                'midtrans_order_id' => $pembayaran->no_transaksi
            ]);

            return view('pembayaran.midtrans', [
                'pembayaran' => $pembayaran,
                'snapToken' => $snapToken,
                'clientKey' => config('midtrans.client_key')
            ]);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Gagal memproses pembayaran Midtrans: ' . $e->getMessage()])
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Pembayaran $pembayaran)
    {
        $pembayaran->load(['resep.antrian.pasien', 'resep.dokter', 'resep.detailReseps']);
        return view('pembayaran.show', compact('pembayaran'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Pembayaran $pembayaran)
    {
        $pembayaran->load(['resep.antrian.pasien', 'resep.dokter']);
        return view('pembayaran.edit', compact('pembayaran'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,lunas,gagal',
            'metode_pembayaran' => 'nullable|string',
            'catatan' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $request->only(['status', 'metode_pembayaran', 'catatan']);
        
        if ($request->status === 'lunas' && !$pembayaran->waktu_bayar) {
            $data['waktu_bayar'] = now();
            
            // Update status resep menjadi selesai jika pembayaran lunas
            $pembayaran->resep->update(['status' => 'selesai']);
            
            // Update status antrian menjadi selesai jika belum selesai
            $antrian = $pembayaran->resep->antrian;
            if ($antrian->status !== 'selesai') {
                $antrian->update([
                    'status' => 'selesai',
                    'waktu_selesai' => now()
                ]);
            }
        }

        $pembayaran->update($data);

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Pembayaran $pembayaran)
    {
        $pembayaran->delete();

        return redirect()->route('pembayaran.index')
            ->with('success', 'Pembayaran berhasil dihapus.');
    }

    /**
     * Print struk pembayaran
     */
    public function print(Pembayaran $pembayaran)
    {
        $pembayaran->load(['resep.antrian.pasien', 'resep.dokter', 'resep.detailReseps']);
        return view('pembayaran.print', compact('pembayaran'));
    }

    /**
     * Handle Midtrans notification
     */
    public function midtransNotification(Request $request)
    {
        // Konfigurasi Midtrans
        $serverKey = env('MIDTRANS_SERVER_KEY', config('midtrans.server_key'));
        if (empty($serverKey)) {
            $serverKey = '';
        }
        Config::$serverKey = trim($serverKey);
        Config::$isProduction = env('MIDTRANS_IS_PRODUCTION', config('midtrans.is_production', false));

        try {
            $notification = new Notification();
            $transaction = $notification->transaction_status;
            $orderId = $notification->order_id;
            $transactionId = $notification->transaction_id;
            $fraud = $notification->fraud_status;

            // Cari pembayaran berdasarkan order_id
            $pembayaran = Pembayaran::where('midtrans_order_id', $orderId)->first();

            if (!$pembayaran) {
                return response()->json(['message' => 'Pembayaran tidak ditemukan'], 404);
            }

            DB::beginTransaction();

            // Update data Midtrans
            $pembayaran->update([
                'midtrans_transaction_id' => $transactionId,
                'midtrans_response' => json_encode($notification)
            ]);

            // Handle status transaksi
            if ($transaction == 'capture') {
                if ($fraud == 'challenge') {
                    $pembayaran->update(['status' => 'pending']);
                } else if ($fraud == 'accept') {
                    $this->markPaymentAsPaid($pembayaran);
                }
            } else if ($transaction == 'settlement') {
                $this->markPaymentAsPaid($pembayaran);
            } else if ($transaction == 'pending') {
                $pembayaran->update(['status' => 'pending']);
            } else if ($transaction == 'deny') {
                $pembayaran->update(['status' => 'gagal']);
            } else if ($transaction == 'expire') {
                $pembayaran->update(['status' => 'gagal']);
            } else if ($transaction == 'cancel') {
                $pembayaran->update(['status' => 'gagal']);
            }

            DB::commit();

            return response()->json(['message' => 'Notification processed'], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Error: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Handle Midtrans finish redirect
     */
    public function midtransFinish(Request $request)
    {
        $orderId = $request->order_id;
        $pembayaran = Pembayaran::where('midtrans_order_id', $orderId)->first();

        if (!$pembayaran) {
            return redirect()->route('pembayaran.index')
                ->with('error', 'Pembayaran tidak ditemukan.');
        }

        if ($pembayaran->status === 'lunas') {
            return redirect()->route('pembayaran.show', $pembayaran)
                ->with('success', 'Pembayaran berhasil dilakukan.');
        }

        return redirect()->route('pembayaran.show', $pembayaran)
            ->with('info', 'Pembayaran sedang diproses. Status akan diperbarui secara otomatis.');
    }

    /**
     * Mark payment as paid and update related records
     */
    private function markPaymentAsPaid($pembayaran)
    {
        $pembayaran->update([
            'status' => 'lunas',
            'waktu_bayar' => now()
        ]);

        // Update status resep menjadi selesai
        $pembayaran->resep->update(['status' => 'selesai']);

        // Update status antrian menjadi selesai jika belum selesai
        $antrian = $pembayaran->resep->antrian;
        if ($antrian->status !== 'selesai') {
            $antrian->update([
                'status' => 'selesai',
                'waktu_selesai' => now()
            ]);
        }
    }

    /**
     * Update status pembayaran
     */
    public function updateStatus(Request $request, Pembayaran $pembayaran)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,lunas,gagal'
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'message' => 'Status tidak valid.']);
        }

        $data = ['status' => $request->status];
        
        if ($request->status === 'lunas' && !$pembayaran->waktu_bayar) {
            $data['waktu_bayar'] = now();
            
            // Update status resep menjadi selesai jika pembayaran lunas
            $pembayaran->resep->update(['status' => 'selesai']);
            
            // Update status antrian menjadi selesai jika belum selesai
            $antrian = $pembayaran->resep->antrian;
            if ($antrian->status !== 'selesai') {
                $antrian->update([
                    'status' => 'selesai',
                    'waktu_selesai' => now()
                ]);
            }
        }

        $pembayaran->update($data);

        return response()->json([
            'success' => true, 
            'message' => 'Status pembayaran berhasil diperbarui.',
            'status' => $pembayaran->status
        ]);
    }
}
