<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resep Obat - {{ $resep->no_resep }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white;
            }
            .resep-card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
        
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        
        .resep-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
        }
        
        .header-resep {
            text-align: center;
            border-bottom: 3px solid #4a90e2;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .header-resep h3 {
            color: #4a90e2;
            font-weight: bold;
            margin: 0;
        }
        
        .resep-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #4a90e2;
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .info-section {
            margin-bottom: 25px;
        }
        
        .info-section h6 {
            color: #4a90e2;
            font-weight: bold;
            margin-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
        }
        
        .info-item {
            display: flex;
            margin-bottom: 10px;
        }
        
        .info-label {
            width: 200px;
            font-weight: 600;
            color: #666;
        }
        
        .info-value {
            flex: 1;
            color: #333;
        }
        
        .table {
            margin-top: 20px;
        }
        
        .table thead {
            background: #4a90e2;
            color: white;
        }
        
        .footer-resep {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }
        
        .signature-section {
            display: flex;
            justify-content: space-between;
            margin-top: 50px;
        }
        
        .signature-box {
            text-align: center;
            width: 45%;
        }
        
        .signature-line {
            border-top: 1px solid #333;
            margin-top: 60px;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <div class="resep-card">
        <div class="header-resep">
            <h3><i class="fas fa-hospital me-2"></i>Rumah Sakit</h3>
            <p class="mb-0 text-muted">Sistem Rawat Jalan</p>
            <p class="mb-0"><small>{{ now()->format('d F Y H:i:s') }}</small></p>
        </div>

        <div class="resep-number">
            RESEP OBAT - {{ $resep->no_resep }}
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="info-section">
                    <h6><i class="fas fa-user-injured me-2"></i>Data Pasien</h6>
                    <div class="info-item">
                        <span class="info-label">Nama:</span>
                        <span class="info-value">{{ $resep->antrian->pasien->nama }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">No. Rekam Medis:</span>
                        <span class="info-value">{{ $resep->antrian->pasien->no_rekam_medis }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Umur:</span>
                        <span class="info-value">{{ $resep->antrian->pasien->umur }} tahun</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Jenis Kelamin:</span>
                        <span class="info-value">
                            {{ $resep->antrian->pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                        </span>
                    </div>
                    @if($resep->antrian->pasien->no_bpjs)
                    <div class="info-item">
                        <span class="info-label">No. BPJS:</span>
                        <span class="info-value">{{ $resep->antrian->pasien->no_bpjs }}</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-section">
                    <h6><i class="fas fa-user-md me-2"></i>Data Dokter</h6>
                    <div class="info-item">
                        <span class="info-label">Nama:</span>
                        <span class="info-value">{{ $resep->dokter->nama }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Spesialisasi:</span>
                        <span class="info-value">{{ $resep->dokter->spesialisasi }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">No. SIP:</span>
                        <span class="info-value">{{ $resep->dokter->no_sip }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Tanggal Resep:</span>
                        <span class="info-value">{{ $resep->created_at->format('d F Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        @if($resep->instruksi_penggunaan)
        <div class="info-section">
            <h6><i class="fas fa-info-circle me-2"></i>Instruksi Penggunaan</h6>
            <p>{{ $resep->instruksi_penggunaan }}</p>
        </div>
        @endif

        <div class="info-section">
            <h6><i class="fas fa-pills me-2"></i>Daftar Obat</h6>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Obat</th>
                        <th>Dosis</th>
                        <th>Satuan</th>
                        <th width="10%">Jumlah</th>
                        <th>Aturan Pakai</th>
                        <th width="15%">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($resep->detailReseps as $index => $detail)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><strong>{{ $detail->nama_obat }}</strong></td>
                        <td>{{ $detail->dosis }}</td>
                        <td>{{ $detail->satuan }}</td>
                        <td>{{ $detail->jumlah }}</td>
                        <td>{{ $detail->aturan_pakai }}</td>
                        <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="table-primary">
                        <td colspan="6" class="text-end"><strong>Total Harga:</strong></td>
                        <td><strong>Rp {{ number_format($resep->detailReseps->sum('harga'), 0, ',', '.') }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if($resep->pembayaran)
        <div class="info-section">
            <h6><i class="fas fa-credit-card me-2"></i>Status Pembayaran</h6>
            <div class="row">
                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">No. Transaksi:</span>
                        <span class="info-value">{{ $resep->pembayaran->no_transaksi }}</span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Jenis Pembayaran:</span>
                        <span class="info-value">
                            <span class="badge bg-{{ $resep->pembayaran->jenis_pembayaran == 'bpjs' ? 'success' : 'warning' }}">
                                {{ strtoupper($resep->pembayaran->jenis_pembayaran) }}
                            </span>
                        </span>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-item">
                        <span class="info-label">Status:</span>
                        <span class="info-value">
                            @if($resep->pembayaran->status == 'lunas')
                                <span class="badge bg-success">Lunas</span>
                            @elseif($resep->pembayaran->status == 'pending')
                                <span class="badge bg-warning">Pending</span>
                            @else
                                <span class="badge bg-danger">Gagal</span>
                            @endif
                        </span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Total Biaya:</span>
                        <span class="info-value"><strong>Rp {{ number_format($resep->pembayaran->total_biaya, 0, ',', '.') }}</strong></span>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div class="footer-resep">
            <div class="signature-section">
                <div class="signature-box">
                    <div class="signature-line">
                        <strong>{{ $resep->dokter->nama }}</strong><br>
                        <small>Dokter</small>
                    </div>
                </div>
                <div class="signature-box">
                    <div class="signature-line">
                        <strong>Apoteker</strong><br>
                        <small>Farmasi</small>
                    </div>
                </div>
            </div>
            
            <div class="alert alert-info mt-4 mb-0">
                <i class="fas fa-info-circle me-2"></i>
                <strong>Catatan:</strong> Resep ini dapat digunakan untuk mengambil obat di apotek. 
                Pastikan pembayaran sudah lunas sebelum mengambil obat.
            </div>
        </div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary me-2">
            <i class="fas fa-print me-2"></i>Cetak Resep
        </button>
        <a href="{{ route('resep.show', $resep) }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

