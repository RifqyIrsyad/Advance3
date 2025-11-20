@extends('layouts.app')

@section('title', 'Laporan Kunjungan - Sistem Rawat Jalan RS')
@section('page-title', 'Laporan Kunjungan Pasien')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-1"></i>
            Cetak
        </button>
    </div>
</div>
@endsection

@section('content')
<!-- Filter Periode -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Filter Periode</h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('laporan.kunjungan') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="{{ $startDate }}">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="{{ $endDate }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>
                                Filter
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Statistik -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                <h4 class="text-primary">{{ $totalKunjungan }}</h4>
                <p class="text-muted mb-0">Total Kunjungan</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-check-circle fa-2x text-success mb-2"></i>
                <h4 class="text-success">{{ $kunjunganSelesai }}</h4>
                <p class="text-muted mb-0">Selesai</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-times-circle fa-2x text-danger mb-2"></i>
                <h4 class="text-danger">{{ $kunjunganBatal }}</h4>
                <p class="text-muted mb-0">Batal</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center">
            <div class="card-body">
                <i class="fas fa-percentage fa-2x text-info mb-2"></i>
                <h4 class="text-info">{{ $totalKunjungan > 0 ? round(($kunjunganSelesai / $totalKunjungan) * 100, 1) : 0 }}%</h4>
                <p class="text-muted mb-0">Tingkat Selesai</p>
            </div>
        </div>
    </div>
</div>

<!-- Kunjungan per Dokter -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Kunjungan per Dokter</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Dokter</th>
                                <th>Spesialisasi</th>
                                <th>Total Kunjungan</th>
                                <th>Persentase</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kunjunganPerDokter as $dokter => $jumlah)
                            <tr>
                                <td><strong>{{ $dokter }}</strong></td>
                                <td>
                                    @php
                                        $dokterData = \App\Models\Dokter::where('nama', $dokter)->first();
                                    @endphp
                                    @if($dokterData)
                                        <span class="badge bg-info">{{ $dokterData->spesialisasi }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td><span class="badge bg-primary">{{ $jumlah }}</span></td>
                                <td>{{ $totalKunjungan > 0 ? round(($jumlah / $totalKunjungan) * 100, 1) : 0 }}%</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Grafik Kunjungan Harian -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Grafik Kunjungan Harian</h6>
            </div>
            <div class="card-body">
                <canvas id="kunjunganChart" height="100"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Detail Kunjungan -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Detail Kunjungan</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>No. Antrian</th>
                                <th>Nama Pasien</th>
                                <th>Dokter</th>
                                <th>Status</th>
                                <th>Keluhan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($kunjungans as $kunjungan)
                            <tr>
                                <td>{{ $kunjungan->tanggal->format('d/m/Y') }}</td>
                                <td><span class="badge bg-primary">{{ $kunjungan->no_antrian }}</span></td>
                                <td>{{ $kunjungan->pasien->nama }}</td>
                                <td>{{ $kunjungan->dokter->nama }}</td>
                                <td>
                                    @switch($kunjungan->status)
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
                                <td>{{ $kunjungan->keluhan ?? '-' }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                                    <p class="text-muted">Tidak ada data kunjungan untuk periode ini</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Grafik Kunjungan Harian
    const ctx = document.getElementById('kunjunganChart').getContext('2d');
    const kunjunganData = @json($kunjunganPerHari);
    
    const labels = Object.keys(kunjunganData);
    const data = Object.values(kunjunganData);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Kunjungan',
                data: data,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
@endsection
