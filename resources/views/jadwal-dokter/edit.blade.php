@extends('layouts.app')

@section('title', 'Edit Jadwal Dokter - Sistem Rawat Jalan RS')
@section('page-title', 'Edit Jadwal Dokter')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('jadwal-dokter.index') }}" class="btn btn-outline-secondary">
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
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Jadwal Dokter</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('jadwal-dokter.update', $jadwalDokter) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="dokter_id" class="form-label">Dokter <span class="text-danger">*</span></label>
                        <select class="form-select @error('dokter_id') is-invalid @enderror" 
                                id="dokter_id" name="dokter_id" required>
                            <option value="">Pilih Dokter</option>
                            @foreach($dokters as $dokter)
                                <option value="{{ $dokter->id }}" 
                                        {{ (old('dokter_id', $jadwalDokter->dokter_id) == $dokter->id) ? 'selected' : '' }}>
                                    {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                                </option>
                            @endforeach
                        </select>
                        @error('dokter_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="hari" class="form-label">Hari <span class="text-danger">*</span></label>
                            <select class="form-select @error('hari') is-invalid @enderror" 
                                    id="hari" name="hari" required>
                                <option value="">Pilih Hari</option>
                                @foreach($hariList as $hari)
                                    <option value="{{ $hari }}" 
                                            {{ (old('hari', $jadwalDokter->hari) == $hari) ? 'selected' : '' }}>
                                        {{ $hari }}
                                    </option>
                                @endforeach
                            </select>
                            @error('hari')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="kuota_pasien" class="form-label">Kuota Pasien <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('kuota_pasien') is-invalid @enderror" 
                                   id="kuota_pasien" name="kuota_pasien" 
                                   value="{{ old('kuota_pasien', $jadwalDokter->kuota_pasien) }}" min="1" required>
                            @error('kuota_pasien')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jam_mulai" class="form-label">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('jam_mulai') is-invalid @enderror" 
                                   id="jam_mulai" name="jam_mulai" 
                                   value="{{ old('jam_mulai', $jadwalDokter->jam_mulai ? substr($jadwalDokter->jam_mulai, 0, 5) : '') }}" required>
                            @error('jam_mulai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="jam_selesai" class="form-label">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" class="form-control @error('jam_selesai') is-invalid @enderror" 
                                   id="jam_selesai" name="jam_selesai" 
                                   value="{{ old('jam_selesai', $jadwalDokter->jam_selesai ? substr($jadwalDokter->jam_selesai, 0, 5) : '') }}" required>
                            @error('jam_selesai')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="form-check">
                            <input type="hidden" name="status_aktif" value="0">
                            <input class="form-check-input" type="checkbox" 
                                   id="status_aktif" name="status_aktif" 
                                   value="1"
                                   {{ old('status_aktif', $jadwalDokter->status_aktif) ? 'checked' : '' }}>
                            <label class="form-check-label" for="status_aktif">
                                Status Aktif
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('jadwal-dokter.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>
                            Update Jadwal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Informasi</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Catatan:</strong>
                </p>
                <ul class="text-muted small">
                    <li>Pastikan jam selesai lebih besar dari jam mulai</li>
                    <li>Jadwal yang sama untuk dokter dan hari yang sama tidak bisa dibuat</li>
                    <li>Kuota pasien menentukan jumlah maksimal pasien yang bisa dilayani</li>
                    <li>Jadwal yang tidak aktif tidak akan muncul di pendaftaran</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

