@extends('layouts.app')

@section('title', 'Detail Pasien - Sistem Rawat Jalan RS')
@section('page-title', 'Detail Pasien')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('pasien.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('pasien.edit', $pasien) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>
            Edit
        </a>
        <a href="{{ route('pasien.kartu', $pasien) }}" class="btn btn-primary" target="_blank">
            <i class="fas fa-print me-1"></i>
            Cetak Kartu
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
                    <i class="fas fa-user-circle fa-5x text-primary"></i>
                </div>
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>No. Rekam Medis:</strong></td>
                        <td><span class="badge bg-primary">{{ $pasien->no_rekam_medis }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $pasien->nama }}</td>
                    </tr>
                    <tr>
                        <td><strong>NIK:</strong></td>
                        <td>{{ $pasien->nik }}</td>
                    </tr>
                    <tr>
                        <td><strong>Jenis Kelamin:</strong></td>
                        <td>
                            @if($pasien->jenis_kelamin == 'L')
                                <i class="fas fa-male text-primary"></i> Laki-laki
                            @else
                                <i class="fas fa-female text-pink"></i> Perempuan
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>Tanggal Lahir:</strong></td>
                        <td>{{ $pasien->tanggal_lahir->format('d F Y') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Umur:</strong></td>
                        <td>{{ $pasien->umur }} tahun</td>
                    </tr>
                    <tr>
                        <td><strong>No. BPJS:</strong></td>
                        <td>
                            @if($pasien->no_bpjs)
                                <span class="badge bg-success">{{ $pasien->no_bpjs }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td><strong>No. Telepon:</strong></td>
                        <td>{{ $pasien->no_telepon ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td><strong>Alamat:</strong></td>
                        <td>{{ $pasien->alamat }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Riwayat Kunjungan -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Riwayat Kunjungan</h6>
            </div>
            <div class="card-body">
                @if($pasien->antrians->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>No. Antrian</th>
                                    <th>Dokter</th>
                                    <th>Status</th>
                                    <th>Keluhan</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pasien->antrians as $antrian)
                                <tr>
                                    <td>{{ $antrian->created_at->format('d/m/Y H:i') }}</td>
                                    <td><span class="badge bg-primary">{{ $antrian->no_antrian }}</span></td>
                                    <td>{{ $antrian->dokter->nama }}</td>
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
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('antrian.show', $antrian) }}" 
                                               class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @if($antrian->rekamMedis)
                                            <a href="{{ route('rekam-medis.show', $antrian->rekamMedis) }}" 
                                               class="btn btn-sm btn-outline-primary" title="Rekam Medis">
                                                <i class="fas fa-file-medical"></i>
                                            </a>
                                            @endif
                                            @if($antrian->resep)
                                            <a href="{{ route('resep.show', $antrian->resep) }}" 
                                               class="btn btn-sm btn-outline-success" title="Resep">
                                                <i class="fas fa-prescription-bottle"></i>
                                            </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-list-ol fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada riwayat kunjungan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
