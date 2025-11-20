@extends('layouts.app')

@section('title', 'Detail Dokter - Sistem Rawat Jalan RS')
@section('page-title', 'Detail Dokter')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('dokter.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('dokter.edit', $dokter) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>
            Edit
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Data Dokter -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Data Dokter</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-md fa-5x text-primary"></i>
                </div>
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $dokter->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>Spesialisasi:</strong></td>
                        <td><span class="badge bg-info">{{ $dokter->spesialisasi }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>No. SIP:</strong></td>
                        <td>{{ $dokter->no_sip }}</td>
                    </tr>
                    <tr>
                        <td><strong>No. Telepon:</strong></td>
                        <td>{{ $dokter->no_telepon ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Status:</strong></td>
                        <td>
                            @if($dokter->status_aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    @if($dokter->alamat)
                    <tr>
                        <td><strong>Alamat:</strong></td>
                        <td>{{ $dokter->alamat }}</td>
                    </tr>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <!-- Jadwal Praktek -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Jadwal Praktek</h6>
            </div>
            <div class="card-body">
                @if($dokter->jadwals->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Hari</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Kuota Pasien</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dokter->jadwals as $jadwal)
                                <tr>
                                    <td><span class="badge bg-primary">{{ $jadwal->hari }}</span></td>
                                    <td>{{ $jadwal->jam_mulai }}</td>
                                    <td>{{ $jadwal->jam_selesai }}</td>
                                    <td>{{ $jadwal->kuota_pasien }} pasien</td>
                                    <td>
                                        @if($jadwal->status_aktif)
                                            <span class="badge bg-success">Aktif</span>
                                        @else
                                            <span class="badge bg-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada jadwal praktek</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Statistik Dokter -->
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-list-ol fa-2x text-primary mb-2"></i>
                <h4 class="text-primary">{{ $dokter->antrians->count() }}</h4>
                <p class="text-muted mb-0">Total Antrian</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check fa-2x text-success mb-2"></i>
                <h4 class="text-success">{{ $dokter->antrians->where('status', 'selesai')->count() }}</h4>
                <p class="text-muted mb-0">Antrian Selesai</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-file-medical fa-2x text-info mb-2"></i>
                <h4 class="text-info">{{ $dokter->rekamMedis->count() }}</h4>
                <p class="text-muted mb-0">Rekam Medis</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-prescription-bottle fa-2x text-warning mb-2"></i>
                <h4 class="text-warning">{{ $dokter->reseps->count() }}</h4>
                <p class="text-muted mb-0">Resep Obat</p>
            </div>
        </div>
    </div>
</div>

<!-- Riwayat Antrian Terbaru -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Riwayat Antrian Terbaru</h6>
            </div>
            <div class="card-body">
                @if($dokter->antrians->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>No. Antrian</th>
                                    <th>Nama Pasien</th>
                                    <th>Status</th>
                                    <th>Keluhan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($dokter->antrians->take(10) as $antrian)
                                <tr>
                                    <td>{{ $antrian->created_at->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge bg-primary">{{ $antrian->no_antrian }}</span></td>
                                    <td>{{ $antrian->pasien->nama }}</td>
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
                                    <td>
                                        <div class="text-truncate" style="max-width: 200px;" title="{{ $antrian->keluhan }}">
                                            {{ $antrian->keluhan ?? '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('antrian.show', $antrian) }}" 
                                           class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-list-ol fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada riwayat antrian</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
