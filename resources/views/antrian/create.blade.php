@extends('layouts.app')

@section('title', 'Daftar Antrian - Sistem Rawat Jalan RS')
@section('page-title', 'Daftar Antrian Baru')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('antrian.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Form Pendaftaran Antrian</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('antrian.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="no_rekam_medis" class="form-label">Nomor Rekam Medis <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="text" class="form-control @error('no_rekam_medis') is-invalid @enderror" 
                                   id="no_rekam_medis" name="no_rekam_medis" 
                                   value="{{ old('no_rekam_medis') }}" 
                                   placeholder="Masukkan nomor rekam medis pasien" required>
                            <button type="button" class="btn btn-outline-secondary" id="searchPasien">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                        @error('no_rekam_medis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Masukkan nomor rekam medis pasien untuk mencari data pasien
                        </div>
                    </div>

                    <!-- Info Pasien -->
                    <div id="pasienInfo" class="alert alert-info" style="display: none;">
                        <h6><i class="fas fa-user-injured me-2"></i>Data Pasien</h6>
                        <div id="pasienDetails"></div>
                    </div>

                    <div class="mb-3">
                        <label for="dokter_id" class="form-label">Pilih Dokter ({{ $hariIni }}) <span class="text-danger">*</span></label>
                        <select class="form-select @error('dokter_id') is-invalid @enderror" 
                                id="dokter_id" name="dokter_id" 
                                {{ $doktersHariIni->isEmpty() ? 'disabled' : '' }} required>
                            <option value="">Pilih Dokter</option>
                            @forelse($doktersHariIni as $dokter)
                                @php
                                    $jadwal = $dokter->jadwals->first();
                                    $jamPraktek = $jadwal ? substr($jadwal->jam_mulai, 0, 5) . ' - ' . substr($jadwal->jam_selesai, 0, 5) : '';
                                @endphp
                                <option value="{{ $dokter->id }}" {{ old('dokter_id') == $dokter->id ? 'selected' : '' }}>
                                    {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                                    @if($jamPraktek)
                                        ({{ $jamPraktek }})
                                    @endif
                                </option>
                            @empty
                                <option value="" disabled>Tidak ada dokter yang berpraktik hari ini</option>
                            @endforelse
                        </select>
                        @if($doktersHariIni->isEmpty())
                            <small class="text-danger d-block mt-2">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                Tidak ada dokter dengan jadwal aktif pada hari {{ $hariIni }}. Tambahkan jadwal dokter terlebih dahulu.
                            </small>
                        @endif
                        @error('dokter_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="keluhan" class="form-label">Keluhan Utama</label>
                        <textarea class="form-control @error('keluhan') is-invalid @enderror" 
                                  id="keluhan" name="keluhan" rows="3" 
                                  placeholder="Masukkan keluhan utama pasien (opsional)">{{ old('keluhan') }}</textarea>
                        @error('keluhan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('antrian.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary" {{ $doktersHariIni->isEmpty() ? 'disabled' : '' }}>
                            <i class="fas fa-save me-1"></i>
                            Daftar Antrian
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Informasi Antrian</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Pastikan nomor rekam medis sudah benar</li>
                        <li>Pasien harus sudah terdaftar di sistem</li>
                        <li>Nomor antrian akan otomatis dibuat</li>
                        <li>Antrian berlaku untuk hari ini saja</li>
                    </ul>
                </div>

                <!-- Daftar Pasien Terbaru -->
                <div class="mt-3">
                    <h6 class="text-muted">Pasien Terbaru</h6>
                    <div class="list-group list-group-flush">
                        @foreach(\App\Models\Pasien::latest()->limit(5)->get() as $pasien)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div>
                                <small class="fw-bold">{{ $pasien->nama }}</small><br>
                                <small class="text-muted">{{ $pasien->no_rekam_medis }}</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    onclick="setRekamMedis('{{ $pasien->no_rekam_medis }}')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Search pasien
    document.getElementById('searchPasien').addEventListener('click', function() {
        const noRekamMedis = document.getElementById('no_rekam_medis').value;
        
        if (noRekamMedis) {
            fetch(`{{ route('pasien.search') }}?query=${noRekamMedis}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        const pasien = data[0];
                        showPasienInfo(pasien);
                    } else {
                        showError('Pasien tidak ditemukan');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showError('Terjadi kesalahan saat mencari pasien');
                });
        }
    });

    // Auto search saat input berubah
    document.getElementById('no_rekam_medis').addEventListener('input', function() {
        const noRekamMedis = this.value;
        
        if (noRekamMedis.length >= 3) {
            fetch(`{{ route('pasien.search') }}?query=${noRekamMedis}`)
                .then(response => response.json())
                .then(data => {
                    if (data.length > 0) {
                        const pasien = data[0];
                        if (pasien.no_rekam_medis === noRekamMedis) {
                            showPasienInfo(pasien);
                        }
                    } else {
                        hidePasienInfo();
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
        } else {
            hidePasienInfo();
        }
    });

    function showPasienInfo(pasien) {
        const pasienInfo = document.getElementById('pasienInfo');
        const pasienDetails = document.getElementById('pasienDetails');
        
        pasienDetails.innerHTML = `
            <div class="row">
                <div class="col-6">
                    <strong>Nama:</strong><br>
                    <strong>NIK:</strong><br>
                    <strong>Jenis Kelamin:</strong><br>
                    <strong>Umur:</strong>
                </div>
                <div class="col-6">
                    ${pasien.nama}<br>
                    ${pasien.nik}<br>
                    ${pasien.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'}<br>
                    ${calculateAge(pasien.tanggal_lahir)} tahun
                </div>
            </div>
        `;
        
        pasienInfo.style.display = 'block';
    }

    function hidePasienInfo() {
        document.getElementById('pasienInfo').style.display = 'none';
    }

    function showError(message) {
        const pasienInfo = document.getElementById('pasienInfo');
        const pasienDetails = document.getElementById('pasienDetails');
        
        pasienDetails.innerHTML = `
            <div class="alert alert-danger mb-0">
                <i class="fas fa-exclamation-circle me-2"></i>
                ${message}
            </div>
        `;
        
        pasienInfo.style.display = 'block';
    }

    function setRekamMedis(noRekamMedis) {
        document.getElementById('no_rekam_medis').value = noRekamMedis;
        document.getElementById('searchPasien').click();
    }

    function calculateAge(birthDate) {
        if (!birthDate) {
            return '-';
        }

        const birth = new Date(birthDate);
        if (isNaN(birth.getTime())) {
            return '-';
        }

        const today = new Date();
        let age = today.getFullYear() - birth.getFullYear();
        const monthDiff = today.getMonth() - birth.getMonth();
        
        if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birth.getDate())) {
            age--;
        }
        
        return Math.max(age, 0);
    }
</script>
@endsection
