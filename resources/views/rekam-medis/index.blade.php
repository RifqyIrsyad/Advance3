@extends('layouts.app')

@section('title', 'Rekam Medis - Sistem Rawat Jalan RS')
@section('page-title', 'Data Rekam Medis')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('rekam-medis.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Input Rekam Medis
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Rekam Medis</h6>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form method="GET" action="{{ route('rekam-medis.index') }}">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari berdasarkan nama pasien atau dokter...">
                        <button class="btn btn-outline-secondary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Antrian</th>
                        <th>Nama Pasien</th>
                        <th>Dokter</th>
                        <th>Keluhan</th>
                        <th>Diagnosa</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rekamMedis as $rekam)
                    <tr>
                        <td>
                            <span class="badge bg-primary">{{ $rekam->antrian->no_antrian }}</span>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $rekam->antrian->pasien->nama }}</strong><br>
                                <small class="text-muted">{{ $rekam->antrian->pasien->no_rekam_medis }}</small>
                            </div>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $rekam->dokter->nama }}</strong><br>
                                <small class="text-muted">{{ $rekam->dokter->spesialisasi }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 200px;" title="{{ $rekam->keluhan }}">
                                {{ $rekam->keluhan }}
                            </div>
                        </td>
                        <td>
                            <div class="text-truncate" style="max-width: 200px;" title="{{ $rekam->diagnosa }}">
                                {{ $rekam->diagnosa }}
                            </div>
                        </td>
                        <td>
                            <div>
                                {{ $rekam->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $rekam->created_at->format('H:i') }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('rekam-medis.show', $rekam) }}" 
                                   class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('rekam-medis.edit', $rekam) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('rekam-medis.print', $rekam) }}" 
                                   class="btn btn-sm btn-outline-primary" title="Cetak" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                <form action="{{ route('rekam-medis.destroy', $rekam) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus rekam medis ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-file-medical fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data rekam medis</p>
                            <a href="{{ route('rekam-medis.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Input Rekam Medis Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($rekamMedis->hasPages())
        <div class="d-flex justify-content-center">
            {{ $rekamMedis->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
