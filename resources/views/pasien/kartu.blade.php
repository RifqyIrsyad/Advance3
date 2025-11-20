<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Pasien - {{ $pasien->nama }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f5f5f5;
        }
        .kartu {
            width: 300px;
            height: 200px;
            background: linear-gradient(135deg, #4a90e2 0%, #5ba3d4 100%);
            border-radius: 15px;
            padding: 20px;
            color: white;
            box-shadow: 0 8px 32px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
        }
        .kartu::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            transform: rotate(45deg);
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            position: relative;
            z-index: 1;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 12px;
            opacity: 0.9;
        }
        .content {
            position: relative;
            z-index: 1;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 12px;
        }
        .info-label {
            font-weight: bold;
            opacity: 0.9;
        }
        .info-value {
            font-weight: normal;
        }
        .no-rekam-medis {
            text-align: center;
            margin-top: 15px;
            padding: 8px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }
        .qr-placeholder {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            background: rgba(255,255,255,0.2);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            text-align: center;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .kartu {
                box-shadow: none;
                margin: 0 auto;
            }
        }
    </style>
</head>
<body>
    <div class="kartu">
        <div class="qr-placeholder">
            QR<br>CODE
        </div>
        
        <div class="header">
            <h1>KARTU PASIEN</h1>
            <p>Rumah Sakit Rawat Jalan</p>
        </div>
        
        <div class="content">
            <div class="info-row">
                <span class="info-label">Nama:</span>
                <span class="info-value">{{ $pasien->nama }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Jenis Kelamin:</span>
                <span class="info-value">{{ $pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Tanggal Lahir:</span>
                <span class="info-value">{{ $pasien->tanggal_lahir->format('d/m/Y') }}</span>
            </div>
            <div class="info-row">
                <span class="info-label">Umur:</span>
                <span class="info-value">{{ $pasien->umur }} tahun</span>
            </div>
            @if($pasien->no_bpjs)
            <div class="info-row">
                <span class="info-label">BPJS:</span>
                <span class="info-value">{{ $pasien->no_bpjs }}</span>
            </div>
            @endif
            
            <div class="no-rekam-medis">
                No. Rekam Medis<br>
                {{ $pasien->no_rekam_medis }}
            </div>
        </div>
    </div>

    <script>
        // Auto print saat halaman dimuat
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 1000);
        }
    </script>
</body>
</html>
