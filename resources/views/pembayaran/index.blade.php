@extends('layouts.app')

@section('title', 'Pembayaran - Sistem Rawat Jalan RS')
@section('page-title', 'Data Pembayaran')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Buat Pembayaran
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h6 class="m-0 font-weight-bold text-primary">Daftar Pembayaran</h6>
    </div>
    <div class="card-body">
        <!-- Filter Status -->
        <div class="row mb-3">
            <div class="col-md-6">
                <form method="GET" action="{{ route('pembayaran.index') }}">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" 
                               value="{{ request('search') }}" 
                               placeholder="Cari berdasarkan nama pasien atau no. transaksi...">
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
                    <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="gagal" {{ request('status') == 'gagal' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-light">
                    <tr>
                        <th>No. Transaksi</th>
                        <th>Nama Pasien</th>
                        <th>Dokter</th>
                        <th>Jenis Pembayaran</th>
                        <th>Total Biaya</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pembayarans as $pembayaran)
                    <tr>
                        <td>
                            <span class="badge bg-primary">{{ $pembayaran->no_transaksi }}</span>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $pembayaran->resep->antrian->pasien->nama }}</strong><br>
                                <small class="text-muted">{{ $pembayaran->resep->antrian->pasien->no_rekam_medis }}</small>
                            </div>
                        </td>
                        <td>
                            <div>
                                <strong>{{ $pembayaran->resep->dokter->nama }}</strong><br>
                                <small class="text-muted">{{ $pembayaran->resep->dokter->spesialisasi }}</small>
                            </div>
                        </td>
                        <td>
                            @if($pembayaran->jenis_pembayaran == 'bpjs')
                                <span class="badge bg-success">BPJS</span>
                            @else
                                <span class="badge bg-warning">Mandiri</span>
                            @endif
                        </td>
                        <td>
                            <strong>Rp {{ number_format($pembayaran->total_biaya, 0, ',', '.') }}</strong>
                        </td>
                        <td>
                            @switch($pembayaran->status)
                                @case('pending')
                                    <span class="badge bg-warning">Pending</span>
                                    @break
                                @case('lunas')
                                    <span class="badge bg-success">Lunas</span>
                                    @break
                                @case('gagal')
                                    <span class="badge bg-danger">Gagal</span>
                                    @break
                            @endswitch
                        </td>
                        <td>
                            <div>
                                {{ $pembayaran->created_at->format('d/m/Y') }}<br>
                                <small class="text-muted">{{ $pembayaran->created_at->format('H:i') }}</small>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('pembayaran.show', $pembayaran) }}" 
                                   class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('pembayaran.edit', $pembayaran) }}" 
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="{{ route('pembayaran.print', $pembayaran) }}" 
                                   class="btn btn-sm btn-outline-primary" title="Cetak Struk" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                                @if($pembayaran->status == 'pending')
                                <button type="button" class="btn btn-sm btn-outline-success" 
                                        onclick="updateStatus({{ $pembayaran->id }}, 'lunas')" title="Konfirmasi Bayar">
                                    <i class="fas fa-check"></i>
                                </button>
                                @endif
                                <form action="{{ route('pembayaran.destroy', $pembayaran) }}" 
                                      method="POST" class="d-inline"
                                      onsubmit="return confirm('Apakah Anda yakin ingin menghapus pembayaran ini?')">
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
                            <i class="fas fa-credit-card fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data pembayaran</p>
                            <a href="{{ route('pembayaran.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                Buat Pembayaran Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pembayarans->hasPages())
        <div class="d-flex justify-content-center">
            {{ $pembayarans->links() }}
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

    function updateStatus(pembayaranId, status) {
        if (confirm('Apakah Anda yakin ingin mengubah status pembayaran?')) {
            fetch(`/pembayaran/${pembayaranId}/status`, {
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
