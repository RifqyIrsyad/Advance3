<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Antrian - Sistem Rawat Jalan RS</title>
    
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
        }
        
        body {
            background: #f8f9fa;
            padding: 20px;
        }
        
        .struk-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            max-width: 400px;
            margin: 0 auto;
            padding: 30px;
        }
        
        .header-struk {
            text-align: center;
            border-bottom: 2px dashed #dee2e6;
            padding-bottom: 20px;
            margin-bottom: 20px;
        }
        
        .header-struk h4 {
            color: #4a90e2;
            font-weight: bold;
            margin: 0;
        }
        
        .antrian-number {
            font-size: 3rem;
            font-weight: bold;
            color: #4a90e2;
            text-align: center;
            margin: 20px 0;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 10px;
        }
        
        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #f0f0f0;
        }
        
        .info-item:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #666;
        }
        
        .info-value {
            color: #333;
            text-align: right;
        }
        
        .footer-struk {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px dashed #dee2e6;
            color: #666;
            font-size: 0.9rem;
        }
        
        .qr-code-placeholder {
            width: 100px;
            height: 100px;
            background: #f0f0f0;
            border: 2px dashed #ccc;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 20px auto;
            border-radius: 5px;
        }
    </style>
</head>
<body>
    <div class="struk-card">
        <div class="header-struk">
            <h4><i class="fas fa-hospital me-2"></i>Rumah Sakit</h4>
            <p class="mb-0 text-muted">Sistem Rawat Jalan</p>
            <small class="text-muted">{{ now()->format('d F Y H:i:s') }}</small>
        </div>

        <div class="antrian-number">
            {{ $antrian->no_antrian }}
        </div>

        <div class="info-item">
            <span class="info-label">Nama Pasien:</span>
            <span class="info-value">{{ $antrian->pasien->nama }}</span>
        </div>

        <div class="info-item">
            <span class="info-label">No. Rekam Medis:</span>
            <span class="info-value">{{ $antrian->pasien->no_rekam_medis }}</span>
        </div>

        <div class="info-item">
            <span class="info-label">Dokter:</span>
            <span class="info-value">{{ $antrian->dokter->nama }}</span>
        </div>

        <div class="info-item">
            <span class="info-label">Spesialisasi:</span>
            <span class="info-value">{{ $antrian->dokter->spesialisasi }}</span>
        </div>

        <div class="info-item">
            <span class="info-label">Tanggal:</span>
            <span class="info-value">{{ $antrian->tanggal->format('d F Y') }}</span>
        </div>

        <div class="info-item">
            <span class="info-label">Status:</span>
            <span class="info-value">
                <span class="badge bg-warning">Menunggu</span>
            </span>
        </div>

        @if($antrian->keluhan)
        <div class="info-item">
            <span class="info-label">Keluhan:</span>
            <span class="info-value">{{ $antrian->keluhan }}</span>
        </div>
        @endif

        <div class="footer-struk">
            <p class="mb-2"><strong>Terima Kasih</strong></p>
            <p class="mb-0 small">
                Silakan menunggu hingga nomor antrian Anda dipanggil<br>
                Lihat display antrian untuk informasi terbaru
            </p>
        </div>
    </div>

    <div class="text-center mt-4 no-print">
        <button onclick="window.print()" class="btn btn-primary me-2">
            <i class="fas fa-print me-2"></i>Cetak Struk
        </button>
        <a href="{{ route('pendaftaran.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto print on load (optional, can be removed)
        // window.onload = function() {
        //     window.print();
        // }
    </script>
</body>
</html>

