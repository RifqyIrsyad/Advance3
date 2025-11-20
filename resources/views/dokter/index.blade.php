@extends('layouts.app')

@section('title', 'Data Dokter - Sistem Rawat Jalan RS')
@section('page-title', 'Data Dokter')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('dokter.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Tambah Dokter
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Dokter</h6>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form method="GET" action="{{ route('dokter.index') }}">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari berdasarkan nama atau spesialisasi...">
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
                        <th>Nama</th>
                        <th>Spesialisasi</th>
                        <th>No. SIP</th>
                        <th>No. Telepon</th>
                        <th>Status</th>
                        <th>Jadwal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dokters as $dokter)
                    <tr>
                        <td>
                            <div>
                                <strong>{{ $dokter->nama }}</strong><br>
                                <small class="text-muted">{{ $dokter->alamat ?? '-' }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $dokter->spesialisasi }}</span>
                        </td>
                        <td>{{ $dokter->no_sip }}</td>
                        <td>{{ $dokter->no_telepon ?? '-' }}</td>
                        <td>
                            @if($dokter->status_aktif)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-primary">{{ $dokter->jadwals->count() }} jadwal</span>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('dokter.show', $dokter) }}" 
                                   class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('dokter.edit', $dokter) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('dokter.toggle-status', $dokter) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm {{ $dokter->status_aktif ? 'btn-outline-danger' : 'btn-outline-success' }}" 
                                            title="{{ $dokter->status_aktif ? 'Nonaktifkan' : 'Aktifkan' }}"
                                            onsubmit="return confirm('Apakah Anda yakin ingin mengubah status dokter ini?')">
                                        <i class="fas fa-{{ $dokter->status_aktif ? 'times' : 'check' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('dokter.destroy', $dokter) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus data dokter ini?')">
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
                            <i class="fas fa-user-md fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data dokter</p>
                            <a href="{{ route('dokter.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Tambah Dokter Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($dokters->hasPages())
        <div class="d-flex justify-content-center">
            {{ $dokters->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
