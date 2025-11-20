@extends('layouts.app')

@section('title', 'Edit Rekam Medis - Sistem Rawat Jalan RS')
@section('page-title', 'Edit Rekam Medis')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('rekam-medis.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('rekam-medis.show', $rekamMedis) }}" class="btn btn-info">
            <i class="fas fa-eye me-1"></i>
            Lihat Detail
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Rekam Medis</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('rekam-medis.update', $rekamMedis) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Info Pasien -->
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Informasi Pasien</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Nama:</strong> {{ $rekamMedis->antrian->pasien->nama }}<br>
                                <strong>No. Rekam Medis:</strong> {{ $rekamMedis->antrian->pasien->no_rekam_medis }}<br>
                                <strong>Umur:</strong> {{ $rekamMedis->antrian->pasien->umur }} tahun
                            </div>
                            <div class="col-md-6">
                                <strong>Dokter:</strong> {{ $rekamMedis->dokter->nama }}<br>
                                <strong>Tanggal:</strong> {{ $rekamMedis->created_at->format('d F Y H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keluhan" class="form-label">Keluhan Utama <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('keluhan') is-invalid @enderror" 
                                  id="keluhan" name="keluhan" rows="3" required>{{ old('keluhan', $rekamMedis->keluhan) }}</textarea>
                        @error('keluhan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="pemeriksaan_fisik" class="form-label">Pemeriksaan Fisik</label>
                        <textarea class="form-control @error('pemeriksaan_fisik') is-invalid @enderror" 
                                  id="pemeriksaan_fisik" name="pemeriksaan_fisik" rows="3">{{ old('pemeriksaan_fisik', $rekamMedis->pemeriksaan_fisik) }}</textarea>
                        @error('pemeriksaan_fisik')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="diagnosa" class="form-label">Diagnosa <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('diagnosa') is-invalid @enderror" 
                                  id="diagnosa" name="diagnosa" rows="3" required>{{ old('diagnosa', $rekamMedis->diagnosa) }}</textarea>
                        @error('diagnosa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="tindakan" class="form-label">Tindakan</label>
                        <textarea class="form-control @error('tindakan') is-invalid @enderror" 
                                  id="tindakan" name="tindakan" rows="3">{{ old('tindakan', $rekamMedis->tindakan) }}</textarea>
                        @error('tindakan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Tanda Vital -->
                    <h6 class="text-primary mb-3">Tanda Vital</h6>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="berat_badan" class="form-label">Berat Badan (kg)</label>
                            <input type="number" step="0.1" class="form-control @error('berat_badan') is-invalid @enderror" 
                                   id="berat_badan" name="berat_badan" value="{{ old('berat_badan', $rekamMedis->berat_badan) }}">
                            @error('berat_badan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="tinggi_badan" class="form-label">Tinggi Badan (cm)</label>
                            <input type="number" step="0.1" class="form-control @error('tinggi_badan') is-invalid @enderror" 
                                   id="tinggi_badan" name="tinggi_badan" value="{{ old('tinggi_badan', $rekamMedis->tinggi_badan) }}">
                            @error('tinggi_badan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="tekanan_darah_sistol" class="form-label">Tekanan Darah Sistol (mmHg)</label>
                            <input type="number" class="form-control @error('tekanan_darah_sistol') is-invalid @enderror" 
                                   id="tekanan_darah_sistol" name="tekanan_darah_sistol" value="{{ old('tekanan_darah_sistol', $rekamMedis->tekanan_darah_sistol) }}">
                            @error('tekanan_darah_sistol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="tekanan_darah_diastol" class="form-label">Tekanan Darah Diastol (mmHg)</label>
                            <input type="number" class="form-control @error('tekanan_darah_diastol') is-invalid @enderror" 
                                   id="tekanan_darah_diastol" name="tekanan_darah_diastol" value="{{ old('tekanan_darah_diastol', $rekamMedis->tekanan_darah_diastol) }}">
                            @error('tekanan_darah_diastol')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="suhu_tubuh" class="form-label">Suhu Tubuh (°C)</label>
                            <input type="number" step="0.1" class="form-control @error('suhu_tubuh') is-invalid @enderror" 
                                   id="suhu_tubuh" name="suhu_tubuh" value="{{ old('suhu_tubuh', $rekamMedis->suhu_tubuh) }}">
                            @error('suhu_tubuh')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="denyut_nadi" class="form-label">Denyut Nadi (bpm)</label>
                            <input type="number" class="form-control @error('denyut_nadi') is-invalid @enderror" 
                                   id="denyut_nadi" name="denyut_nadi" value="{{ old('denyut_nadi', $rekamMedis->denyut_nadi) }}">
                            @error('denyut_nadi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="catatan_dokter" class="form-label">Catatan Dokter</label>
                        <textarea class="form-control @error('catatan_dokter') is-invalid @enderror" 
                                  id="catatan_dokter" name="catatan_dokter" rows="3">{{ old('catatan_dokter', $rekamMedis->catatan_dokter) }}</textarea>
                        @error('catatan_dokter')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('rekam-medis.show', $rekamMedis) }}" class="btn btn-secondary me-2">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Informasi</h6>
            </div>
            <div class="card-body">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Data yang bertanda (*) wajib diisi</li>
                        <li>Pastikan data yang diisi sudah benar</li>
                        <li>Rekam medis ini akan tersimpan secara permanen</li>
                    </ul>
                </div>

                <!-- Tanda Vital Normal -->
                <div class="mt-3">
                    <h6 class="text-muted">Tanda Vital Normal</h6>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item py-1">Tekanan Darah: 120/80 mmHg</div>
                        <div class="list-group-item py-1">Suhu Tubuh: 36.5-37.5°C</div>
                        <div class="list-group-item py-1">Denyut Nadi: 60-100 bpm</div>
                        <div class="list-group-item py-1">Berat Badan: Sesuai IMT</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection