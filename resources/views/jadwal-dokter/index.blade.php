@extends('layouts.app')

@section('title', 'Jadwal Dokter - Sistem Rawat Jalan RS')
@section('page-title', 'Jadwal Dokter')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('jadwal-dokter.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Jadwal
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Jadwal Dokter</h6>
    </div>
    <div class="card-body">
        <!-- Filter Form -->
        <form method="GET" action="{{ route('jadwal-dokter.index') }}" class="mb-3">
            <div class="row g-3">
                <div class="col-md-3">
                    <label for="dokter_id" class="form-label">Dokter</label>
                    <select class="form-select" id="dokter_id" name="dokter_id">
                        <option value="">Semua Dokter</option>
                        @foreach($dokters as $dokter)
                            <option value="{{ $dokter->id }}" {{ request('dokter_id') == $dokter->id ? 'selected' : '' }}>
                                {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="hari" class="form-label">Hari</label>
                    <select class="form-select" id="hari" name="hari">
                        <option value="">Semua Hari</option>
                        @foreach($hariList as $hari)
                            <option value="{{ $hari }}" {{ request('hari') == $hari ? 'selected' : '' }}>
                                {{ $hari }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status_aktif" class="form-label">Status</label>
                    <select class="form-select" id="status_aktif" name="status_aktif">
                        <option value="">Semua Status</option>
                        <option value="1" {{ request('status_aktif') == '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ request('status_aktif') == '0' ? 'selected' : '' }}>Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-outline-primary">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>Dokter</th>
                        <th>Hari</th>
                        <th>Jam Mulai</th>
                        <th>Jam Selesai</th>
                        <th>Kuota Pasien</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwals as $jadwal)
                    <tr>
                        <td>
                            <strong>{{ $jadwal->dokter->nama }}</strong><br>
                            <small class="text-muted">{{ $jadwal->dokter->spesialisasi }}</small>
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $jadwal->hari }}</span>
                        </td>
                        <td>{{ $jadwal->jam_mulai ? substr($jadwal->jam_mulai, 0, 5) : '-' }}</td>
                        <td>{{ $jadwal->jam_selesai ? substr($jadwal->jam_selesai, 0, 5) : '-' }}</td>
                        <td>{{ $jadwal->kuota_pasien }} pasien</td>
                        <td>
                            @if($jadwal->status_aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('jadwal-dokter.show', $jadwal) }}" 
                                   class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('jadwal-dokter.edit', $jadwal) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('jadwal-dokter.destroy', $jadwal) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?')">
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
                            <i class="fas fa-calendar-alt fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada jadwal dokter</p>
                            <a href="{{ route('jadwal-dokter.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Tambah Jadwal Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($jadwals->hasPages())
        <div class="d-flex justify-content-center mt-3">
            {{ $jadwals->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

