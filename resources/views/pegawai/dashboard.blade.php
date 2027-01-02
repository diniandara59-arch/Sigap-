@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Laporan</h3>
        <small class="text-muted">Ringkasan statistik laporan warga berdasarkan status, kategori, dan wilayah RT/RW.</small>
    </div>
    <a href="{{ route('pegawai.laporan.index') }}" class="btn btn-primary">
        Lihat Semua Laporan &rarr;
    </a>
</div>

{{-- Kartu Statistik (KPI) --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm border-start border-4 border-primary h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Total Laporan</div>
                <div class="fs-2 fw-bold text-primary mt-1">{{ $total }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm border-start border-4 border-secondary h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Dilaporkan</div>
                <div class="fs-2 fw-bold text-secondary mt-1">{{ $perStatus['dilaporkan'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm border-start border-4 border-warning h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Diproses</div>
                <div class="fs-2 fw-bold text-warning mt-1">{{ $perStatus['diproses'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="card border-0 shadow-sm border-start border-4 border-success h-100">
            <div class="card-body">
                <div class="text-muted small fw-semibold text-uppercase">Selesai</div>
                <div class="fs-2 fw-bold text-success mt-1">{{ $perStatus['selesai'] ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>

{{-- Grafik --}}
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Distribusi Laporan per Kategori</h6>
                <div style="position: relative; height: 280px;">
                    <canvas id="grafikKategori"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3">Distribusi Laporan per RT/RW</h6>
                <div style="position: relative; height: 280px;">
                    <canvas id="grafikRt"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    new Chart(document.getElementById('grafikKategori'), {
        type: 'bar',
        data: {
            labels: @json($perKategori->keys()),
            datasets: [{
                label: 'Jumlah Laporan',
                data: @json($perKategori->values()),
                backgroundColor: '#0d6efd',
                borderRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 }
                }
            }
        }
    });

    new Chart(document.getElementById('grafikRt'), {
        type: 'doughnut',
        data: {
            labels: @json($perRt->keys()),
            datasets: [{
                data: @json($perRt->values()),
                backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#0dcaf0', '#6c757d', '#dc3545', '#6610f2']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush
