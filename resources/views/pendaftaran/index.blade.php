<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Antrian - Sistem Rawat Jalan RS</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    
    <style>
        body {
            background: linear-gradient(135deg, #4a90e2 0%, #5ba3d4 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .registration-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            max-width: 600px;
            width: 100%;
            padding: 40px;
        }
        
        .header-icon {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .header-icon i {
            font-size: 4rem;
            color: #4a90e2;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #4a90e2 0%, #5ba3d4 100%);
            border: none;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(74, 144, 226, 0.4);
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #4a90e2;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="registration-card">
        <div class="header-icon">
            <i class="fas fa-hospital"></i>
            <h2 class="mt-3 mb-0">Pendaftaran Antrian</h2>
            <p class="text-muted">Sistem Rawat Jalan Rumah Sakit</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('pendaftaran.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="no_rekam_medis" class="form-label">
                    <i class="fas fa-id-card me-2"></i>
                    Nomor Rekam Medis <span class="text-danger">*</span>
                </label>
                <input type="text" 
                       class="form-control form-control-lg @error('no_rekam_medis') is-invalid @enderror" 
                       id="no_rekam_medis" 
                       name="no_rekam_medis" 
                       value="{{ old('no_rekam_medis') }}" 
                       placeholder="Masukkan nomor rekam medis Anda" 
                       required
                       autofocus>
                @error('no_rekam_medis')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">
                    Masukkan nomor rekam medis yang telah diberikan saat pendaftaran pertama
                </small>
            </div>

            <div class="mb-3">
                <label for="dokter_id" class="form-label">
                    <i class="fas fa-user-md me-2"></i>
                    Pilih Dokter <span class="text-danger">*</span>
                </label>
                <select class="form-select form-select-lg @error('dokter_id') is-invalid @enderror" 
                        id="dokter_id" 
                        name="dokter_id" 
                        required>
                    <option value="">-- Pilih Dokter --</option>
                    @forelse($dokters as $dokter)
                        @php
                            $jadwalHariIni = $dokter->jadwals->first();
                            $jamPraktek = $jadwalHariIni ? substr($jadwalHariIni->jam_mulai, 0, 5) . ' - ' . substr($jadwalHariIni->jam_selesai, 0, 5) : '';
                        @endphp
                        <option value="{{ $dokter->id }}" {{ old('dokter_id') == $dokter->id ? 'selected' : '' }}>
                            {{ $dokter->nama }} - {{ $dokter->spesialisasi }} 
                            @if($jamPraktek)
                                ({{ $jamPraktek }})
                            @endif
                        </option>
                    @empty
                        <option value="" disabled>Tidak ada dokter yang berpraktik hari ini ({{ $hariIni }})</option>
                    @endforelse
                </select>
                @error('dokter_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                @if($dokters->isEmpty())
                    <small class="form-text text-warning">
                        <i class="fas fa-exclamation-triangle me-1"></i>
                        Tidak ada dokter yang berpraktik hari ini ({{ $hariIni }}). Silakan coba lagi di hari lain.
                    </small>
                @else
                    <small class="form-text text-muted">
                        <i class="fas fa-calendar me-1"></i>
                        Hanya menampilkan dokter yang berpraktik hari ini ({{ $hariIni }})
                    </small>
                @endif
            </div>

            <div class="mb-4">
                <label for="keluhan" class="form-label">
                    <i class="fas fa-comment-medical me-2"></i>
                    Keluhan Utama (Opsional)
                </label>
                <textarea class="form-control @error('keluhan') is-invalid @enderror" 
                          id="keluhan" 
                          name="keluhan" 
                          rows="3" 
                          placeholder="Jelaskan keluhan utama Anda">{{ old('keluhan') }}</textarea>
                @error('keluhan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="fas fa-paper-plane me-2"></i>
                    Daftar Antrian
                </button>
            </div>
        </form>

        <div class="info-box">
            <h6 class="mb-2"><i class="fas fa-info-circle me-2"></i>Informasi:</h6>
            <ul class="mb-0 small">
                <li>Pastikan nomor rekam medis Anda sudah benar</li>
                <li>Setelah pendaftaran, Anda akan mendapatkan nomor antrian</li>
                <li>Cetak struk antrian untuk bukti pendaftaran</li>
                <li>Jika belum memiliki nomor rekam medis, silakan hubungi petugas pendaftaran</li>
            </ul>
        </div>

        <div class="text-center mt-4">
            <a href="{{ route('antrian.display') }}" class="text-decoration-none" target="_blank">
                <i class="fas fa-tv me-2"></i>
                Lihat Display Antrian
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

