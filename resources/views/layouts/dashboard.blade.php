@extends('layouts.app')

@section('header_custom')
{{-- Header Biru khusus Dashboard Apotek --}}
<div class="iq-navbar-header" style="height: 215px;">
    <div class="container-fluid iq-container">
        <div class="row">
            <div class="col-md-12">
                <div class="flex-wrap d-flex justify-content-between align-items-center" style="padding-top: 60px;">
                    <div class="text-white">
                        <h1 class="text-white mb-2" style="font-weight: 800;">Apotek Arum 👋</h1>
                        <p class="text-white opacity-75">Selamat datang di Sistem Informasi Manajemen Obat & Transaksi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="iq-header-img">
        <img src="{{ asset('assets/images/dashboard/top-header.png') }}" alt="header" class="theme-color-default-img img-fluid w-100 h-100">
    </div>
</div>
@endsection

@section('content')
{{-- Card Statistik Utama --}}
<div class="row mt-n10">
    {{-- Card Total Obat --}}
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 fw-bold text-secondary text-uppercase small">Total Obat</p>
                        <h2 class="mb-0 fw-bold text-dark">{{ number_format($total_obat ?? 0) }}</h2>
                    </div>
                    <div class="rounded-circle p-3" style="background: rgba(58, 87, 232, 0.1);">
                        <i class="fas fa-pills fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Stok Menipis --}}
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 fw-bold text-secondary text-uppercase small">Stok Menipis</p>
                        <h2 class="mb-0 fw-bold text-danger">{{ number_format($stok_kritis ?? 0) }}</h2>
                    </div>
                    <div class="rounded-circle p-3" style="background: rgba(192, 50, 33, 0.1);">
                        <i class="fas fa-exclamation-triangle fa-2x text-danger"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Supplier --}}
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 fw-bold text-secondary text-uppercase small">Supplier</p>
                        <h2 class="mb-0 fw-bold text-dark">{{ number_format($total_supplier ?? 0) }}</h2>
                    </div>
                    <div class="rounded-circle p-3" style="background: rgba(25, 135, 84, 0.1);">
                        <i class="fas fa-truck fa-2x text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Pelanggan --}}
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <p class="mb-1 fw-bold text-secondary text-uppercase small">Pelanggan</p>
                        <h2 class="mb-0 fw-bold text-dark">{{ number_format($total_pelanggan ?? 0) }}</h2>
                    </div>
                    <div class="rounded-circle p-3" style="background: rgba(8, 177, 186, 0.1);">
                        <i class="fas fa-users fa-2x text-info"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Grafik Stok Kategori --}}
    <div class="col-lg-8 mb-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header border-0 bg-transparent pt-4 px-4">
                <h4 class="card-title fw-bold">Statistik Kategori Obat</h4>
            </div>
            <div class="card-body px-4 pb-4">
                <div id="chart-obat"></div>
            </div>
        </div>
    </div>

    {{-- Profile Card (Guest Mode) --}}
    <div class="col-lg-4 mb-4">
        <div class="card border-0 shadow-sm rounded-4 text-center p-4 bg-white">
            <img src="{{ asset('assets/images/avatars/01.png') }}" class="rounded-circle img-thumbnail mb-3 mx-auto" style="width: 100px; height: 100px; object-fit: cover;">
            <h5 class="fw-bold mb-0 text-dark">Administrator</h5>
            <p class="text-muted small text-capitalize">Petugas Apotek</p>
            <hr>
            <div class="text-start">
                <p class="small mb-1"><b>Status:</b> <span class="badge bg-success">Online</span></p>
                <p class="small"><b>Versi:</b> 1.0 (Ujikom)</p>
            </div>
        </div>
    </div>
</div>

<style>
    .mt-n10 { margin-top: -4rem !important; }
</style>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var options = {
            series: [44, 55, 13, 33], // Kamu bisa ganti ini dengan data asli dari database nanti
            chart: { type: 'donut', height: 350 },
            labels: ['Tablet', 'Sirup', 'Kapsul', 'Lainnya'],
            colors: ['#3a57e8', '#08B1BA', '#f16a1b', '#c03221'],
            plotOptions: { 
                pie: { 
                    donut: { 
                        size: '75%', 
                        labels: { 
                            show: true, 
                            total: { show: true, label: 'Total Item' } 
                        } 
                    } 
                } 
            },
            legend: { position: 'bottom' }
        };
        var chart = new ApexCharts(document.querySelector("#chart-obat"), options);
        chart.render();
    });
</script>
@endpush