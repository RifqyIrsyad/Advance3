@extends('layouts.app')

@section('title', 'Laporan - Sistem Rawat Jalan RS')
@section('page-title', 'Laporan')

@section('content')
<div class="row">
    <!-- Laporan Kunjungan -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-chart-line me-2"></i>
                    Laporan Kunjungan Pasien
                </h6>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Laporan kunjungan pasien berdasarkan periode tertentu. 
                    Menampilkan statistik kunjungan, data per dokter, dan grafik harian.
                </p>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('laporan.kunjungan') }}" class="btn btn-primary">
                        <i class="fas fa-eye me-2"></i>
                        Lihat Laporan Kunjungan
                    </a>
                </div>
                
                <div class="mt-4">
                    <h6 class="text-muted">Fitur Laporan Kunjungan:</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Total kunjungan per periode</li>
                        <li><i class="fas fa-check text-success me-2"></i>Kunjungan per dokter</li>
                        <li><i class="fas fa-check text-success me-2"></i>Grafik kunjungan harian</li>
                        <li><i class="fas fa-check text-success me-2"></i>Status kunjungan (selesai/batal)</li>
                        <li><i class="fas fa-check text-success me-2"></i>Export ke PDF</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Obat -->
    <div class="col-lg-6 mb-4">
        <div class="card h-100">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-pills me-2"></i>
                    Laporan Penggunaan Obat
                </h6>
            </div>
            <div class="card-body">
                <p class="text-muted mb-4">
                    Laporan penggunaan obat berdasarkan periode tertentu. 
                    Menampilkan statistik obat, obat populer, dan analisis per dokter.
                </p>
                
                <div class="d-grid gap-2">
                    <a href="{{ route('laporan.obat') }}" class="btn btn-primary">
                        <i class="fas fa-eye me-2"></i>
                        Lihat Laporan Obat
                    </a>
                </div>
                
                <div class="mt-4">
                    <h6 class="text-muted">Fitur Laporan Obat:</h6>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Total penggunaan obat</li>
                        <li><i class="fas fa-check text-success me-2"></i>Obat paling populer</li>
                        <li><i class="fas fa-check text-success me-2"></i>Analisis per dokter</li>
                        <li><i class="fas fa-check text-success me-2"></i>Total nilai obat</li>
                        <li><i class="fas fa-check text-success me-2"></i>Export ke PDF</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Cepat -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-tachometer-alt me-2"></i>
                    Statistik Cepat
                </h6>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 text-center">
                        <div class="border-end">
                            <h4 class="text-primary">{{ \App\Models\Antrian::hariIni()->count() }}</h4>
                            <small class="text-muted">Kunjungan Hari Ini</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="border-end">
                            <h4 class="text-success">{{ \App\Models\Antrian::hariIni()->status('selesai')->count() }}</h4>
                            <small class="text-muted">Selesai Hari Ini</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <div class="border-end">
                            <h4 class="text-info">{{ \App\Models\Resep::whereDate('created_at', today())->count() }}</h4>
                            <small class="text-muted">Resep Hari Ini</small>
                        </div>
                    </div>
                    <div class="col-md-3 text-center">
                        <h4 class="text-warning">Rp {{ number_format(\App\Models\Pembayaran::whereDate('created_at', today())->where('status', 'lunas')->sum('total_biaya'), 0, ',', '.') }}</h4>
                        <small class="text-muted">Pendapatan Hari Ini</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Laporan Periode Custom -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-calendar-alt me-2"></i>
                    Laporan Periode Custom
                </h6>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('laporan.kunjungan') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" 
                               value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" 
                               value="{{ now()->endOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>
                                Lihat Laporan Kunjungan
                            </button>
                        </div>
                    </div>
                </form>
                
                <hr>
                
                <form method="GET" action="{{ route('laporan.obat') }}" class="row g-3">
                    <div class="col-md-4">
                        <label for="start_date_obat" class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="start_date_obat" name="start_date" 
                               value="{{ now()->startOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <label for="end_date_obat" class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="end_date_obat" name="end_date" 
                               value="{{ now()->endOfMonth()->format('Y-m-d') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <div class="d-grid">
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-pills me-1"></i>
                                Lihat Laporan Obat
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
