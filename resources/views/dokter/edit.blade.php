@extends('layouts.app')

@section('title', 'Edit Dokter - Sistem Rawat Jalan RS')
@section('page-title', 'Edit Data Dokter')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('dokter.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('dokter.show', $dokter) }}" class="btn btn-info">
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
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Data Dokter</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('dokter.update', $dokter) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nama" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror" 
                                   id="nama" name="nama" value="{{ old('nama', $dokter->nama) }}" required>
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="spesialisasi" class="form-label">Spesialisasi <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('spesialisasi') is-invalid @enderror" 
                                   id="spesialisasi" name="spesialisasi" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" required>
                            @error('spesialisasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $dokter->user->email ?? '') }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Email ini digunakan untuk login dokter</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="no_sip" class="form-label">No. SIP <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('no_sip') is-invalid @enderror" 
                                   id="no_sip" name="no_sip" value="{{ old('no_sip', $dokter->no_sip) }}" required>
                            @error('no_sip')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password">
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Kosongkan jika tidak ingin mengubah password (minimal 8 karakter)</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation">
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="no_telepon" class="form-label">No. Telepon</label>
                            <input type="text" class="form-control @error('no_telepon') is-invalid @enderror" 
                                   id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $dokter->no_telepon) }}">
                            @error('no_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label">Alamat</label>
                        <textarea class="form-control @error('alamat') is-invalid @enderror" 
                                  id="alamat" name="alamat" rows="3">{{ old('alamat', $dokter->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="status_aktif" name="status_aktif" value="1" 
                                   {{ old('status_aktif', $dokter->status_aktif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_aktif">
                                Status Aktif
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('dokter.show', $dokter) }}" class="btn btn-secondary me-2">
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
                <h6 class="m-0 font-weight-bold text-info">Informasi Dokter</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-md fa-4x text-primary"></i>
                </div>
                
                <table class="table table-borderless table-sm">
                    <tr>
                        <td><strong>Total Antrian:</strong></td>
                        <td><span class="badge bg-info">{{ $dokter->antrians->count() }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Antrian Selesai:</strong></td>
                        <td><span class="badge bg-success">{{ $dokter->antrians->where('status', 'selesai')->count() }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Rekam Medis:</strong></td>
                        <td><span class="badge bg-primary">{{ $dokter->rekamMedis->count() }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Resep Obat:</strong></td>
                        <td><span class="badge bg-warning">{{ $dokter->reseps->count() }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Terdaftar:</strong></td>
                        <td>{{ $dokter->created_at->format('d/m/Y') }}</td>
                    </tr>
                </table>

                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Perhatian:</strong>
                    <ul class="mb-0 mt-2">
                        <li>No. SIP harus unik dan tidak boleh sama dengan dokter lain</li>
                        <li>Dokter yang tidak aktif tidak akan muncul di daftar pilihan antrian</li>
                        <li>Data yang bertanda (*) wajib diisi</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Auto format telepon
    document.getElementById('no_telepon').addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        e.target.value = value;
    });
</script>
@endsection