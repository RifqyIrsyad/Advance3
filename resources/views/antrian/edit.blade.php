@extends('layouts.app')

@section('title', 'Edit Antrian - Sistem Rawat Jalan RS')
@section('page-title', 'Edit Antrian')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('antrian.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('antrian.show', $antrian) }}" class="btn btn-info">
            <i class="fas fa-eye me-1"></i>
            Lihat Detail
        </a>
    </div>
</div>
@endsection

@section('content')
@php
    $isPembayaranLunas = $antrian->resep && $antrian->resep->pembayaran && $antrian->resep->pembayaran->status === 'lunas';
@endphp
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Form Edit Antrian</h6>
            </div>
            <div class="card-body">
                <form action="{{ route('antrian.update', $antrian) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <!-- Info Antrian -->
                    <div class="alert alert-info">
                        <h6><i class="fas fa-info-circle me-2"></i>Informasi Antrian</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <strong>No. Antrian:</strong> {{ $antrian->no_antrian }}<br>
                                <strong>Pasien:</strong> {{ $antrian->pasien->nama }}<br>
                                <strong>Dokter:</strong> {{ $antrian->dokter->nama }}
                            </div>
                            <div class="col-md-6">
                                <strong>Tanggal:</strong> {{ $antrian->tanggal->format('d F Y') }}<br>
                                <strong>Waktu Daftar:</strong> {{ $antrian->created_at->format('H:i') }}
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status" required>
                                <option value="menunggu" {{ old('status', $antrian->status) == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="dipanggil" {{ old('status', $antrian->status) == 'dipanggil' ? 'selected' : '' }}>Dipanggil</option>
                                @if($isPembayaranLunas)
                                <option value="selesai" {{ old('status', $antrian->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                @endif
                                <option value="batal" {{ old('status', $antrian->status) == 'batal' ? 'selected' : '' }}>Batal</option>
                            </select>
                            @if(!$isPembayaranLunas)
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Status selesai tersedia setelah pembayaran pasien dinyatakan lunas.
                                </small>
                            @endif
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="loket" class="form-label">Loket</label>
                            <select class="form-select @error('loket') is-invalid @enderror" 
                                    id="loket" name="loket">
                                <option value="">Pilih Loket</option>
                                <option value="1" {{ old('loket', $antrian->loket) == '1' ? 'selected' : '' }}>Loket 1</option>
                                <option value="2" {{ old('loket', $antrian->loket) == '2' ? 'selected' : '' }}>Loket 2</option>
                                <option value="3" {{ old('loket', $antrian->loket) == '3' ? 'selected' : '' }}>Loket 3</option>
                                <option value="4" {{ old('loket', $antrian->loket) == '4' ? 'selected' : '' }}>Loket 4</option>
                            </select>
                            @error('loket')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keluhan" class="form-label">Keluhan Utama</label>
                        <textarea class="form-control @error('keluhan') is-invalid @enderror" 
                                  id="keluhan" name="keluhan" rows="3">{{ old('keluhan', $antrian->keluhan) }}</textarea>
                        @error('keluhan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('antrian.show', $antrian) }}" class="btn btn-secondary me-2">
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
                <h6 class="m-0 font-weight-bold text-info">Riwayat Status</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Antrian Dibuat</h6>
                            <p class="timeline-text">{{ $antrian->created_at->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    
                    @if($antrian->waktu_dipanggil)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-info"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Dipanggil</h6>
                            <p class="timeline-text">{{ $antrian->waktu_dipanggil->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($antrian->waktu_selesai)
                    <div class="timeline-item">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6 class="timeline-title">Selesai</h6>
                            <p class="timeline-text">{{ $antrian->waktu_selesai->format('d/m/Y H:i') }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Aksi Cepat -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-warning">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                @if($antrian->status == 'menunggu')
                <form action="{{ route('antrian.update', $antrian) }}" method="POST" class="mb-2">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="dipanggil">
                    <button type="submit" class="btn btn-info w-100">
                        <i class="fas fa-bell me-1"></i>
                        Panggil Antrian
                    </button>
                </form>
                @endif
                
                @if($antrian->status == 'dipanggil' && $isPembayaranLunas)
                <form action="{{ route('antrian.update', $antrian) }}" method="POST" class="mb-2">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="selesai">
                    <button type="submit" class="btn btn-success w-100">
                        <i class="fas fa-check me-1"></i>
                        Tandai Selesai
                    </button>
                </form>
                @endif
                
                @if($antrian->status != 'batal')
                <form action="{{ route('antrian.update', $antrian) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="status" value="batal">
                    <button type="submit" class="btn btn-danger w-100" 
                            onclick="return confirm('Apakah Anda yakin ingin membatalkan antrian ini?')">
                        <i class="fas fa-times me-1"></i>
                        Batalkan Antrian
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #e9ecef;
}

.timeline-content {
    background: #f8f9fa;
    padding: 10px 15px;
    border-radius: 8px;
    border-left: 3px solid #e9ecef;
}

.timeline-title {
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 5px;
    color: #495057;
}

.timeline-text {
    font-size: 12px;
    color: #6c757d;
    margin: 0;
}
</style>
@endsection