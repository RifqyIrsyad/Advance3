@extends('layouts.app')

@section('title', 'Antrian - Sistem Rawat Jalan RS')
@section('page-title', 'Manajemen Antrian')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('antrian.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i>
            Daftar Antrian
        </a>
        <a href="{{ route('antrian.display') }}" class="btn btn-info" target="_blank">
            <i class="fas fa-tv me-1"></i>
            Display Antrian
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <!-- Filter dan Panggil Antrian -->
    <div class="col-lg-4 mb-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Panggil Antrian</h6>
            </div>
            <div class="card-body">
                <form id="panggilForm">
                    @csrf
                    <div class="mb-3">
                        <label for="dokter_id" class="form-label">Dokter ({{ $hariIni }})</label>
                        <select class="form-select" id="dokter_id" name="dokter_id" 
                                {{ $doktersHariIni->isEmpty() ? 'disabled' : '' }} required>
                            <option value="">Pilih Dokter</option>
                            @forelse($doktersHariIni as $dokter)
                                @php
                                    $jadwal = $dokter->jadwals->first();
                                    $jamPraktek = $jadwal ? substr($jadwal->jam_mulai, 0, 5) . ' - ' . substr($jadwal->jam_selesai, 0, 5) : '';
                                @endphp
                                <option value="{{ $dokter->id }}">
                                    {{ $dokter->nama }} - {{ $dokter->spesialisasi }}
                                    @if($jamPraktek)
                                        ({{ $jamPraktek }})
                                    @endif
                                </option>
                            @empty
                                <option value="" disabled>Tidak ada dokter dengan jadwal aktif hari ini</option>
                            @endforelse
                        </select>
                        @if($doktersHariIni->isEmpty())
                            <small class="text-danger d-block mt-2">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Tidak ada dokter yang berpraktik pada hari {{ $hariIni }}. Tambahkan jadwal dokter terlebih dahulu.
                            </small>
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label for="loket" class="form-label">Loket</label>
                        <select class="form-select" id="loket" name="loket" required>
                            <option value="">Pilih Loket</option>
                            <option value="1">Loket 1</option>
                            <option value="2">Loket 2</option>
                            <option value="3">Loket 3</option>
                            <option value="4">Loket 4</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="btn btn-success w-100" {{ $doktersHariIni->isEmpty() ? 'disabled' : '' }}>
                        <i class="fas fa-bell me-1"></i>
                        Panggil Antrian Berikutnya
                    </button>
                </form>
            </div>
        </div>

        <!-- Statistik Antrian -->
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Statistik Hari Ini</h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-4">
                        <div class="border-end">
                            <h4 class="text-warning">{{ $statMenunggu }}</h4>
                            <small class="text-muted">Menunggu</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="border-end">
                            <h4 class="text-info">{{ $statMenungguPembayaran }}</h4>
                            <small class="text-muted">Menunggu Pembayaran</small>
                        </div>
                    </div>
                    <div class="col-4">
                        <h4 class="text-success">{{ $statSelesai }}</h4>
                        <small class="text-muted">Selesai</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Daftar Antrian -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Daftar Antrian Hari Ini</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>No. Antrian</th>
                                <th>Nama Pasien</th>
                                <th>Dokter</th>
                                <th>Status</th>
                                <th>Loket</th>
                                <th>Waktu Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($antrians as $antrian)
                            <tr>
                                <td>
                                    <span class="badge bg-primary fs-6">{{ $antrian->no_antrian }}</span>
                                </td>
                                <td>{{ $antrian->pasien->nama }}</td>
                                <td>{{ $antrian->dokter->nama }}</td>
                                <td>
                                    @switch($antrian->status)
                                        @case('menunggu')
                                            <span class="badge bg-warning">Menunggu</span>
                                            @break
                                        @case('dipanggil')
                                            @if($antrian->resep && (!$antrian->resep->pembayaran || $antrian->resep->pembayaran->status !== 'lunas'))
                                                <span class="badge bg-secondary">Menunggu Pembayaran</span>
                                            @else
                                                <span class="badge bg-info">Dipanggil</span>
                                            @endif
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
                                    @if($antrian->loket)
                                        <span class="badge bg-secondary">Loket {{ $antrian->loket }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $antrian->created_at->format('H:i') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('antrian.show', $antrian) }}" 
                                           class="btn btn-sm btn-outline-info" title="Lihat Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        @if($antrian->status == 'menunggu')
                                        <a href="{{ route('antrian.edit', $antrian) }}" 
                                           class="btn btn-sm btn-outline-warning" title="Edit & Panggil">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-list-ol fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Belum ada antrian hari ini</p>
                                    <a href="{{ route('antrian.create') }}" class="btn btn-primary">
                                        <i class="fas fa-plus me-1"></i>
                                        Daftar Antrian Pertama
                                    </a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($antrians->hasPages())
                <div class="d-flex justify-content-center">
                    {{ $antrians->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Panggil Antrian
    document.getElementById('panggilForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
    const dokterId = formData.get('dokter_id');
    
    if (!dokterId) {
        alert('Pilih dokter yang memiliki jadwal aktif hari ini terlebih dahulu.');
        return;
    }
        
        fetch('{{ route("antrian.panggil") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Tampilkan notifikasi sukses
                showNotification(data.message, 'success');
                
                // Reload halaman setelah 2 detik
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                showNotification(data.message, 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showNotification('Terjadi kesalahan saat memanggil antrian', 'error');
        });
    });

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

    // Auto refresh setiap 30 detik
    setInterval(() => {
        location.reload();
    }, 30000);
</script>
@endsection
