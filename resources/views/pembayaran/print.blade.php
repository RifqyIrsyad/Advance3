<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Struk Pembayaran - {{ $pembayaran->no_transaksi }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 20px;
            background-color: #f8f9fa;
        }
        .receipt {
            background: #fff;
            border: 1px dashed #333;
            padding: 25px;
            max-width: 600px;
            margin: 0 auto;
        }
        .receipt-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .receipt-header h2 {
            margin: 0;
            font-size: 22px;
        }
        .receipt-header small {
            color: #6c757d;
        }
        .table-borderless th,
        .table-borderless td {
            padding: 4px 0;
            border-bottom: none !important;
        }
        @media print {
            body {
                margin: 0;
                background-color: #fff;
            }
            .receipt {
                border: none;
            }
            .btn-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="receipt">
        <div class="receipt-header">
            <h2>RS Rawat Jalan</h2>
            <small>Sistem Rawat Jalan Rumah Sakit</small>
            <hr>
            <p class="mb-0">Struk Pembayaran</p>
            <strong>#{{ $pembayaran->no_transaksi }}</strong>
        </div>

        <table class="table table-borderless">
            <tbody>
                <tr>
                    <th>Nama Pasien</th>
                    <td>: {{ $pembayaran->resep->antrian->pasien->nama }}</td>
                </tr>
                <tr>
                    <th>No. Rekam Medis</th>
                    <td>: {{ $pembayaran->resep->antrian->pasien->no_rekam_medis }}</td>
                </tr>
                <tr>
                    <th>Dokter</th>
                    <td>: {{ $pembayaran->resep->dokter->nama }}</td>
                </tr>
                <tr>
                    <th>Jenis Pembayaran</th>
                    <td>: {{ strtoupper($pembayaran->jenis_pembayaran) }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>: {{ strtoupper($pembayaran->status) }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>: {{ $pembayaran->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                @if($pembayaran->waktu_bayar)
                <tr>
                    <th>Waktu Bayar</th>
                    <td>: {{ $pembayaran->waktu_bayar->format('d/m/Y H:i') }}</td>
                </tr>
                @endif
            </tbody>
        </table>

        <h5 class="mt-4">Detail Obat</h5>
        <table class="table table-sm">
            <thead>
                <tr>
                    <th>Obat</th>
                    <th class="text-end">Harga</th>
                </tr>
            </thead>
            <tbody>
                @foreach($pembayaran->resep->detailReseps as $detail)
                <tr>
                    <td>{{ $detail->nama_obat }} ({{ $detail->jumlah }} {{ $detail->satuan }})</td>
                    <td class="text-end">Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th>Total</th>
                    <th class="text-end">Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        @if($pembayaran->catatan)
        <div class="mt-3">
            <strong>Catatan:</strong>
            <p class="mb-0">{{ $pembayaran->catatan }}</p>
        </div>
        @endif

        <div class="text-center mt-4">
            <small>Terima kasih telah menggunakan layanan kami.</small>
        </div>
    </div>

    <div class="text-center mt-3">
        <button class="btn btn-primary btn-print" onclick="window.print()">
            <i class="fas fa-print me-1"></i> Cetak Struk
        </button>
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-print">
            Kembali
        </a>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
</body>
</html>

