@extends('layouts.app')

@section('title', 'Detail Rekam Medis - Sistem Rawat Jalan RS')
@section('page-title', 'Detail Rekam Medis')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('rekam-medis.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('rekam-medis.edit', $rekamMedis) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>
            Edit
        </a>
        <a href="{{ route('rekam-medis.print', $rekamMedis) }}" class="btn btn-primary" target="_blank">
            <i class="fas fa-print me-1"></i>
            Cetak
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Data Pasien -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Data Pasien</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-circle fa-4x text-primary"></i>
                </div>
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $rekamMedis->antrian->pasien->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>No. Rekam Medis:</strong></td>
                        <td><span class="badge bg-primary">{{ $rekamMedis->antrian->pasien->no_rekam_medis }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Umur:</strong></td>
                        <td>{{ $rekamMedis->antrian->pasien->umur }} tahun</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Kelamin:</strong></td>
                        <td>
                            @if($rekamMedis->antrian->pasien->jenis_kelamin == 'L')
                                <i class="fas fa-male text-primary"></i> Laki-laki
                            @else
                                <i class="fas fa-female text-pink"></i> Perempuan
                            @endif
                        </td>
                    </tr>
                    @if($rekamMedis->antrian->pasien->no_bpjs)
                    <tr>
                        <td><strong>No. BPJS:</strong></td>
                        <td><span class="badge bg-success">{{ $rekamMedis->antrian->pasien->no_bpjs }}</span></td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Data Dokter -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Data Dokter</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-md fa-4x text-info"></i>
                </div>
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $rekamMedis->dokter->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Spesialisasi:</strong></td>
                        <td><span class="badge bg-info">{{ $rekamMedis->dokter->spesialisasi }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>No. SIP:</strong></td>
                        <td>{{ $rekamMedis->dokter->no_sip }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Data Antrian -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-success">Data Antrian</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>No. Antrian:</strong></td>
                        <td><span class="badge bg-primary">{{ $rekamMedis->antrian->no_antrian }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal:</strong></td>
                        <td>{{ $rekamMedis->antrian->tanggal->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Waktu:</strong></td>
                        <td>{{ $rekamMedis->created_at->format('H:i') }}</td>
                    </tr>
                    @if($rekamMedis->antrian->keluhan)
                    <tr>
                        <td><strong>Keluhan:</strong></td>
                        <td>{{ $rekamMedis->antrian->keluhan }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Keluhan -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-warning">
                    <i class="fas fa-comment-medical me-2"></i>
                    Keluhan Utama
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $rekamMedis->keluhan }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Pemeriksaan Fisik -->
@if($rekamMedis->pemeriksaan_fisik)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">
                    <i class="fas fa-stethoscope me-2"></i>
                    Pemeriksaan Fisik
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $rekamMedis->pemeriksaan_fisik }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Diagnosa -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-danger">
                    <i class="fas fa-diagnoses me-2"></i>
                    Diagnosa
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $rekamMedis->diagnosa }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Tindakan -->
@if($rekamMedis->tindakan)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="fas fa-procedures me-2"></i>
                    Tindakan
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $rekamMedis->tindakan }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Tanda Vital -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-heartbeat me-2"></i>
                    Tanda Vital
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    @if($rekamMedis->berat_badan)
                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <i class="fas fa-weight fa-2x text-primary mb-2"></i>
                            <h5>{{ $rekamMedis->berat_badan }} kg</h5>
                            <small class="text-muted">Berat Badan</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($rekamMedis->tinggi_badan)
                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <i class="fas fa-ruler-vertical fa-2x text-primary mb-2"></i>
                            <h5>{{ $rekamMedis->tinggi_badan }} cm</h5>
                            <small class="text-muted">Tinggi Badan</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($rekamMedis->tekanan_darah_sistol && $rekamMedis->tekanan_darah_diastol)
                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <i class="fas fa-heartbeat fa-2x text-danger mb-2"></i>
                            <h5>{{ $rekamMedis->tekanan_darah_sistol }}/{{ $rekamMedis->tekanan_darah_diastol }}</h5>
                            <small class="text-muted">Tekanan Darah (mmHg)</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($rekamMedis->suhu_tubuh)
                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <i class="fas fa-thermometer-half fa-2x text-warning mb-2"></i>
                            <h5>{{ $rekamMedis->suhu_tubuh }}°C</h5>
                            <small class="text-muted">Suhu Tubuh</small>
                        </div>
                    </div>
                    @endif
                    
                    @if($rekamMedis->denyut_nadi)
                    <div class="col-md-3 mb-3">
                        <div class="text-center">
                            <i class="fas fa-heart fa-2x text-danger mb-2"></i>
                            <h5>{{ $rekamMedis->denyut_nadi }} bpm</h5>
                            <small class="text-muted">Denyut Nadi</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Catatan Dokter -->
@if($rekamMedis->catatan_dokter)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-secondary">
                    <i class="fas fa-sticky-note me-2"></i>
                    Catatan Dokter
                </h6>
            </div>
            <div class="card-body">
                <p class="mb-0">{{ $rekamMedis->catatan_dokter }}</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
