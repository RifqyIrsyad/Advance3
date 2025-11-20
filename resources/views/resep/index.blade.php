@extends('layouts.app')

@section('title', 'Resep Obat - Sistem Rawat Jalan RS')
@section('page-title', 'Data Resep Obat')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('resep.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Buat Resep
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Resep Obat</h6>
    </div>
    <div class="card-body">
        <!-- Filter Status -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form method="GET" action="{{ route('resep.index') }}">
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
            <div class="col-md-6">
                <select class="form-select" onchange="filterByStatus(this.value)">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ request('status') == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="batal" {{ request('status') == 'batal' ? 'selected' : '' }}>Batal</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Resep</th>
                        <th>Nama Pasien</th>
                        <th>Dokter</th>
                        <th>Jumlah Obat</th>
                        <th>Total Harga</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reseps as $resep)
                    <tr>
                        <td>
                            <span class="badge bg-primary">{{ $resep->no_resep }}</span>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $resep->antrian->pasien->nama }}</strong><br>
                                <small class="text-muted">{{ $resep->antrian->pasien->no_rekam_medis }}</small>
                            </div>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $resep->dokter->nama }}</strong><br>
                                <small class="text-muted">{{ $resep->dokter->spesialisasi }}</small>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $resep->detailReseps->count() }} obat</span>
                        </td>
                        <td>
                            <strong>Rp {{ number_format($resep->detailReseps->sum('harga'), 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            @switch($resep->status)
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
                        </td>
                        <td>
                            <div>
                                {{ $resep->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $resep->created_at->format('H:i') }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('resep.show', $resep) }}" 
                                   class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('resep.edit', $resep) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('resep.print', $resep) }}" 
                                   class="btn btn-sm btn-outline-primary" title="Cetak" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                @if($resep->status == 'pending')
                                <button type="button" class="btn btn-sm btn-outline-success" 
                                        onclick="updateStatus({{ $resep->id }}, 'diproses')" title="Proses">
                                    <i class="fas fa-play"></i>
                                </button>
                                @endif
                                @if($resep->status == 'diproses')
                                <button type="button" class="btn btn-sm btn-outline-success" 
                                        onclick="updateStatus({{ $resep->id }}, 'selesai')" title="Selesai">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                                <form action="{{ route('resep.destroy', $resep) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus resep ini?')">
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
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-prescription-bottle fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data resep</p>
                            <a href="{{ route('resep.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Buat Resep Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($reseps->hasPages())
        <div class="d-flex justify-content-center">
            {{ $reseps->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function filterByStatus(status) {
        const url = new URL(window.location);
        if (status) {
            url.searchParams.set('status', status);
        } else {
            url.searchParams.delete('status');
        }
        window.location.href = url;
    }

    function updateStatus(resepId, status) {
        if (confirm('Apakah Anda yakin ingin mengubah status resep?')) {
            fetch(`/resep/${resepId}/status`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ status: status })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(data.message, 'success');
                    setTimeout(() => {
                        location.reload();
                    }, 1000);
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Terjadi kesalahan saat mengubah status', 'error');
            });
        }
    }

    function showNotification(message, type) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert ${alertClass} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
        alertDiv.innerHTML = `
            <i class="fas ${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        // Auto hide setelah 5 detik
        setTimeout(() => {
            if (alertDiv.parentNode) {
                alertDiv.remove();
            }
        }, 5000);
    }
</script>
@endsection
