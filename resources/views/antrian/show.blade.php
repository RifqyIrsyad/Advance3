@extends('layouts.app')

@section('title', 'Detail Antrian - Sistem Rawat Jalan RS')
@section('page-title', 'Detail Antrian')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('antrian.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('antrian.edit', $antrian) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>
            Edit
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Data Antrian -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Data Antrian</h6>
            </div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr>
                        <td><strong>No. Antrian:</strong></td>
                        <td><span class="badge bg-primary fs-6">{{ $antrian->no_antrian }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal:</strong></td>
                        <td>{{ $antrian->tanggal->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @switch($antrian->status)
                                @case('menunggu')
                                    <span class="badge bg-warning">Menunggu</span>
                                    @break
                                @case('dipanggil')
                                    <span class="badge bg-info">Dipanggil</span>
                                    @break
                                @case('selesai')
                                    <span class="badge bg-success">Selesai</span>
                                    @break
                                @case('batal')
                                    <span class="badge bg-danger">Batal</span>
                                    @break
                            @endswitch
                        </td>
                    </tr>
                    @if($antrian->loket)
                    <tr>
                        <td><strong>Loket:</strong></td>
                        <td><span class="badge bg-secondary">Loket {{ $antrian->loket }}</span></td>
                    </tr>
                    @endif
                    <tr>
                        <td><strong>Waktu Daftar:</strong></td>
                        <td>{{ $antrian->created_at->format('H:i') }}</td>
                    </tr>
                    @if($antrian->waktu_dipanggil)
                    <tr>
                        <td><strong>Waktu Dipanggil:</strong></td>
                        <td>{{ $antrian->waktu_dipanggil->format('H:i') }}</td>
                    </tr>
                    @endif
                    @if($antrian->waktu_selesai)
                    <tr>
                        <td><strong>Waktu Selesai:</strong></td>
                        <td>{{ $antrian->waktu_selesai->format('H:i') }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Data Pasien -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-success">Data Pasien</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-circle fa-4x text-success"></i>
                </div>
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $antrian->pasien->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>No. Rekam Medis:</strong></td>
                        <td><span class="badge bg-primary">{{ $antrian->pasien->no_rekam_medis }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Umur:</strong></td>
                        <td>{{ $antrian->pasien->umur }} tahun</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Kelamin:</strong></td>
                        <td>
                            @if($antrian->pasien->jenis_kelamin == 'L')
                                <i class="fas fa-male text-primary"></i> Laki-laki
                            @else
                                <i class="fas fa-female text-pink"></i> Perempuan
                            @endif
                        </td>
                    </tr>
                    @if($antrian->pasien->no_bpjs)
                    <tr>
                        <td><strong>No. BPJS:</strong></td>
                        <td><span class="badge bg-success">{{ $antrian->pasien->no_bpjs }}</span></td>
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
                        <td>{{ $antrian->dokter->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Spesialisasi:</strong></td>
                        <td><span class="badge bg-info">{{ $antrian->dokter->spesialisasi }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>No. SIP:</strong></td>
                        <td>{{ $antrian->dokter->no_sip }}</td>
                    </tr>
                    @if($antrian->dokter->no_telepon)
                    <tr>
                        <td><strong>No. Telepon:</strong></td>
                        <td>{{ $antrian->dokter->no_telepon }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Keluhan -->
@if($antrian->keluhan)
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
                <p class="mb-0">{{ $antrian->keluhan }}</p>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Rekam Medis -->
@if($antrian->rekamMedis)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-file-medical me-2"></i>
                    Rekam Medis
                </h6>
                <a href="{{ route('rekam-medis.show', $antrian->rekamMedis) }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-eye me-1"></i>
                    Lihat Detail
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>Diagnosa:</strong><br>
                        <p class="text-muted">{{ $antrian->rekamMedis->diagnosa }}</p>
                    </div>
                    <div class="col-md-6">
                        <strong>Pemeriksaan Fisik:</strong><br>
                        <p class="text-muted">{{ $antrian->rekamMedis->pemeriksaan_fisik ?? '-' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<!-- Resep -->
@if($antrian->resep)
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-success">
                    <i class="fas fa-prescription-bottle me-2"></i>
                    Resep Obat
                </h6>
                <a href="{{ route('resep.show', $antrian->resep) }}" class="btn btn-sm btn-outline-success">
                    <i class="fas fa-eye me-1"></i>
                    Lihat Detail
                </a>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <strong>No. Resep:</strong><br>
                        <span class="badge bg-success">{{ $antrian->resep->no_resep }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong><br>
                        @switch($antrian->resep->status)
                            @case('pending')
                                <span class="badge bg-warning">Pending</span>
                                @break
                            @case('diproses')
                                <span class="badge bg-info">Diproses</span>
                                @break
                            @case('selesai')
                                <span class="badge bg-success">Selesai</span>
                                @break
                            @case('batal')
                                <span class="badge bg-danger">Batal</span>
                                @break
                        @endswitch
                    </div>
                </div>
                <div class="mt-3">
                    <strong>Jumlah Obat:</strong> {{ $antrian->resep->detailReseps->count() }} item<br>
                    <strong>Total Harga:</strong> Rp {{ number_format($antrian->resep->detailReseps->sum('harga'), 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection
