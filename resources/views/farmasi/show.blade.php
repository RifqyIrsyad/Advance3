@extends('layouts.app')

@section('title', 'Detail Farmasi - Sistem Rawat Jalan RS')
@section('page-title', 'Detail Farmasi')

@section('page-actions')
<div class="btn-toolbar mb-2 mb-md-0">
    <div class="btn-group me-2">
        <a href="{{ route('farmasi.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i>
            Kembali
        </a>
        <a href="{{ route('farmasi.edit', $farmasi) }}" class="btn btn-warning">
            <i class="fas fa-edit me-1"></i>
            Edit
        </a>
    </div>
</div>
@endsection

@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-primary">Data Farmasi</h6>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <i class="fas fa-user-md fa-4x text-warning"></i>
                </div>
                
                <table class="table table-borderless">
                    <tr>
                        <td><strong>Nama:</strong></td>
                        <td>{{ $farmasi->name }}</td>
                    </tr>
                    <tr>
                        <td><strong>Email:</strong></td>
                        <td>{{ $farmasi->email }}</td>
                    </tr>
                    <tr>
                        <td><strong>Role:</strong></td>
                        <td><span class="badge bg-warning">{{ ucfirst($farmasi->role) }}</span></td>
                    </tr>
                    <tr>
                        <td><strong>Terdaftar:</strong></td>
                        <td>{{ $farmasi->created_at->format('d F Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td><strong>Terakhir Update:</strong></td>
                        <td>{{ $farmasi->updated_at->format('d F Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="m-0 font-weight-bold text-info">Akses Menu</h6>
            </div>
            <div class="card-body">
                <p>Farmasi dapat mengakses menu berikut:</p>
                <ul>
                    <li><i class="fas fa-prescription-bottle me-2"></i>Resep Obat</li>
                    <li><i class="fas fa-credit-card me-2"></i>Pembayaran</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

