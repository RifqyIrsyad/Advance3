@extends('layouts.app')

@section('title', 'Input Rekam Medis - Sistem Rawat Jalan RS')
@section('page-title', 'Input Rekam Medis')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('rekam-medis.index') }}" class="btn btn-outline-secondary">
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
                <h6 class="m-0 font-weight-bold text-primary">Form Rekam Medis</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('rekam-medis.store') }}" method="POST">
                    @csrf
                    
                    <!-- Pilih Antrian -->
                    <div class="mb-4">
                        <label for="antrian_id" class="form-label">Pilih Antrian <span class="text-danger">*</span></label>
                        <select class="form-select @error('antrian_id') is-invalid @enderror" 
                                id="antrian_id" name="antrian_id" required>
                            <option value="">Pilih Antrian</option>
                            @foreach($antrians as $antrianOption)
                                <option value="{{ $antrianOption->id }}" 
                                        {{ old('antrian_id', $antrian?->id) == $antrianOption->id ? 'selected' : '' }}>
                                    {{ $antrianOption->no_antrian }} - {{ $antrianOption->pasien->nama }} 
                                    ({{ $antrianOption->dokter->nama }})
                                </option>
                            @endforeach
                        </select>
                        @error('antrian_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Info Pasien -->
                    @if($antrian)
                    <div class="alert alert-info">
                        <h6><i class="fas fa-user-injured me-2"></i>Data Pasien</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Nama:</strong> {{ $antrian->pasien->nama }}<br>
                                <strong>Umur:</strong> {{ $antrian->pasien->umur }} tahun<br>
                                <strong>Jenis Kelamin:</strong> {{ $antrian->pasien->jenis_kelamin == 'L' ? 'Laki-laki' : 'Perempuan' }}
                            </div>
                            <div class="col-md-6">
                                <strong>No. Rekam Medis:</strong> {{ $antrian->pasien->no_rekam_medis }}<br>
                                <strong>Dokter:</strong> {{ $antrian->dokter->nama }}<br>
                                <strong>Keluhan:</strong> {{ $antrian->keluhan ?? '-' }}
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="dokter_id" class="form-label">Dokter <span class="text-danger">*</span></label>
                            @php
                                $selectedDokterId = old('dokter_id', $antrian?->dokter_id ?? ($currentDokter?->id ?? ''));
                                $isDokterLogin = $currentDokter && auth()->user()->role === 'dokter';
                                $isAdmin = auth()->user()->role === 'admin';
                            @endphp
                            <select class="form-select @error('dokter_id') is-invalid @enderror" 
                                    id="dokter_id" name="dokter_id" 
                                    required
                                    {{ ($isDokterLogin && !$isAdmin) ? 'disabled' : '' }}>
                                <option value="">Pilih Dokter</option>
                                @foreach($dokters as $dokter)
                                    <option value="{{ $dokter->id }}" 
                                            {{ $selectedDokterId == $dokter->id ? 'selected' : '' }}>
                                        {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                                    </option>
                                @endforeach
                            </select>
                            @if($isDokterLogin && !$isAdmin)
                                <input type="hidden" name="dokter_id" value="{{ $currentDokter->id }}">
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle"></i> Dokter otomatis terisi sesuai akun Anda
                                </small>
                            @endif
                            @error('dokter_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keluhan" class="form-label">Keluhan Utama <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('keluhan') is-invalid @enderror" 
                                  id="keluhan" name="keluhan" rows="3" required>{{ old('keluhan', $antrian?->keluhan) }}</textarea>
                        @error('keluhan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="pemeriksaan_fisik" class="form-label">Pemeriksaan Fisik</label>
                        <textarea class="form-control @error('pemeriksaan_fisik') is-invalid @enderror" 
                                  id="pemeriksaan_fisik" name="pemeriksaan_fisik" rows="3">{{ old('pemeriksaan_fisik') }}</textarea>
                        @error('pemeriksaan_fisik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="diagnosa" class="form-label">Diagnosa <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('diagnosa') is-invalid @enderror" 
                                  id="diagnosa" name="diagnosa" rows="3" required>{{ old('diagnosa') }}</textarea>
                        @error('diagnosa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tindakan" class="form-label">Tindakan</label>
                        <textarea class="form-control @error('tindakan') is-invalid @enderror" 
                                  id="tindakan" name="tindakan" rows="3">{{ old('tindakan') }}</textarea>
                        @error('tindakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanda Vital -->
                    <h6 class="text-primary mb-3"><i class="fas fa-heartbeat me-2"></i>Tanda Vital</h6>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label for="berat_badan" class="form-label">Berat Badan (kg)</label>
                            <input type="number" step="0.1" class="form-control @error('berat_badan') is-invalid @enderror" 
                                   id="berat_badan" name="berat_badan" value="{{ old('berat_badan') }}">
                            @error('berat_badan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm)</label>
                            <input type="number" step="0.1" class="form-control @error('tinggi_badan') is-invalid @enderror" 
                                   id="tinggi_badan" name="tinggi_badan" value="{{ old('tinggi_badan') }}">
                            @error('tinggi_badan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="tekanan_darah_sistol" class="form-label">Tekanan Darah Sistol</label>
                            <input type="number" class="form-control @error('tekanan_darah_sistol') is-invalid @enderror" 
                                   id="tekanan_darah_sistol" name="tekanan_darah_sistol" value="{{ old('tekanan_darah_sistol') }}">
                            @error('tekanan_darah_sistol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-3 mb-3">
                            <label for="tekanan_darah_diastol" class="form-label">Tekanan Darah Diastol</label>
                            <input type="number" class="form-control @error('tekanan_darah_diastol') is-invalid @enderror" 
                                   id="tekanan_darah_diastol" name="tekanan_darah_diastol" value="{{ old('tekanan_darah_diastol') }}">
                            @error('tekanan_darah_diastol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="suhu_tubuh" class="form-label">Suhu Tubuh (°C)</label>
                            <input type="number" class="form-control @error('suhu_tubuh') is-invalid @enderror" 
                                   id="suhu_tubuh" name="suhu_tubuh" value="{{ old('suhu_tubuh') }}">
                            @error('suhu_tubuh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="denyut_nadi" class="form-label">Denyut Nadi (bpm)</label>
                            <input type="number" class="form-control @error('denyut_nadi') is-invalid @enderror" 
                                   id="denyut_nadi" name="denyut_nadi" value="{{ old('denyut_nadi') }}">
                            @error('denyut_nadi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="catatan_dokter" class="form-label">Catatan Dokter</label>
                        <textarea class="form-control @error('catatan_dokter') is-invalid @enderror" 
                                  id="catatan_dokter" name="catatan_dokter" rows="3">{{ old('catatan_dokter') }}</textarea>
                        @error('catatan_dokter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('rekam-medis.index') }}" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Simpan Rekam Medis
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Antrian Menunggu</h6>
            </div>
            <div class="card-body">
                @if($antrians->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($antrians as $antrianOption)
                        <div class="list-group-item d-flex justify-content-between align-items-center py-2">
                            <div>
                                <small class="fw-bold">Antrian {{ $antrianOption->no_antrian }}</small><br>
                                <small class="text-muted">{{ $antrianOption->pasien->nama }}</small><br>
                                <small class="text-muted">{{ $antrianOption->dokter->nama }}</small>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-primary" 
                                    onclick="selectAntrian({{ $antrianOption->id }}, '{{ $antrianOption->pasien->nama }}', '{{ $antrianOption->dokter->nama }}', '{{ $antrianOption->dokter->id }}')">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center text-muted">
                        <i class="fas fa-user-md fa-3x mb-3"></i>
                        <p>Tidak ada antrian yang menunggu</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function selectAntrian(antrianId, namaPasien, namaDokter, dokterId) {
        document.getElementById('antrian_id').value = antrianId;
        document.getElementById('dokter_id').value = dokterId;
        
        // Update info pasien
        const infoDiv = document.querySelector('.alert-info');
        if (infoDiv) {
            infoDiv.innerHTML = `
                <h6><i class="fas fa-user-injured me-2"></i>Data Pasien</h6>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Nama:</strong> ${namaPasien}<br>
                        <strong>Dokter:</strong> ${namaDokter}
                    </div>
                </div>
            `;
        }
    }

    // Auto update dokter saat antrian dipilih
    document.getElementById('antrian_id').addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.value) {
            // Extract dokter ID from option text or use a data attribute
            // This is a simplified approach - in real implementation, you might want to use AJAX
        }
    });
</script>
@endsection
