@extends('layouts.app')

@section('title', 'Pembayaran Midtrans - Sistem Rawat Jalan RS')
@section('page-title', 'Pembayaran Transfer')

@section('content')
<div class="row">
    <div class="col-lg-8 mx-auto">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Pembayaran Transfer</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-info">
                    <h6><i class="fas fa-info-circle me-2"></i>Informasi Pembayaran</h6>
                    <p class="mb-0">
                        <strong>No. Transaksi:</strong> {{ $pembayaran->no_transaksi }}<br>
                        <strong>Total Pembayaran:</strong> <span class="fs-5 text-primary">Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</span>
                    </p>
                </div>

                <div id="snap-container" class="mb-3">
                    <p class="text-center">Memuat halaman pembayaran...</p>
                </div>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Penting:</strong> Jangan tutup halaman ini sampai pembayaran selesai. Setelah pembayaran berhasil, Anda akan diarahkan ke halaman konfirmasi.
                </div>

                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-info-circle me-2"></i>Cara Testing (Sandbox Mode)</h6>
                    <p class="mb-2"><strong>Untuk testing cepat, gunakan Credit Card:</strong></p>
                    <ul class="mb-0">
                        <li><strong>Card Number:</strong> <code>4811 1111 1111 1114</code> (Otomatis Success)</li>
                        <li><strong>CVV:</strong> <code>123</code></li>
                        <li><strong>Expiry Date:</strong> <code>12/25</code> (atau tanggal masa depan)</li>
                        <li><strong>3D Secure Password:</strong> <code>112233</code></li>
                    </ul>
                    <p class="mb-0 mt-2"><small>Atau gunakan <strong>Virtual Account</strong> dan test di <a href="https://simulator.sandbox.midtrans.com" target="_blank">Midtrans Simulator</a></small></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ $clientKey }}"></script>
<script>
    window.snap.pay('{{ $snapToken }}', {
        onSuccess: function(result){
            console.log('success');
            console.log(result);
            window.location.href = "{{ route('pembayaran.midtrans.finish', ['order_id' => $pembayaran->no_transaksi]) }}";
        },
        onPending: function(result){
            console.log('pending');
            console.log(result);
            window.location.href = "{{ route('pembayaran.midtrans.finish', ['order_id' => $pembayaran->no_transaksi]) }}";
        },
        onError: function(result){
            console.log('error');
            console.log(result);
            alert('Pembayaran gagal. Silakan coba lagi.');
        },
        onClose: function(){
            console.log('customer closed the popup without finishing the payment');
        }
    });
</script>
@endsection

