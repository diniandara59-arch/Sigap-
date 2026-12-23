@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<h3 class='mb-3'>Dashboard Laporan</h3>

<div class='row mb-4'>
    <div class='col-md-3'>
        <div class='card'><div class='card-body'>
            <div class='text-muted'>Total laporan</div>
            <h2>{{ $total }}</h2>
        </div></div>
    </div>
    <div class='col-md-3'>
        <div class='card'><div class='card-body'>
            <div class='text-muted'>Dilaporkan</div>
            <h2>{{ $perStatus['dilaporkan'] ?? 0 }}</h2>
        </div></div>
    </div>
    <div class='col-md-3'>
        <div class='card'><div class='card-body'>
            <div class='text-muted'>Diproses</div>
            <h2>{{ $perStatus['diproses'] ?? 0 }}</h2>
        </div></div>
    </div>
    <div class='col-md-3'>
        <div class='card'><div class='card-body'>
            <div class='text-muted'>Selesai</div>
            <h2>{{ $perStatus['selesai'] ?? 0 }}</h2>
        </div></div>
    </div>
</div>

<div class='row'>
    <div class='col-md-6 mb-4'>
        <div class='card'><div class='card-body'>
            <h6>Per Kategori</h6>
            <canvas id='grafikKategori'></canvas>
        </div></div>
    </div>
    <div class='col-md-6 mb-4'>
        <div class='card'><div class='card-body'>
            <h6>Per RT/RW</h6>
            <canvas id='grafikRt'></canvas>
        </div></div>
    </div>
</div>
@endsection

@push('scripts')
<script src='https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js'></script>
<script>
    new Chart(document.getElementById('grafikKategori'), {
        type: 'bar',
        data: {
            labels: @json($perKategori->keys()),
            datasets: [{ label: 'Jumlah laporan', data: @json($perKategori->values()) }]
        },
        options: { scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('grafikRt'), {
        type: 'doughnut',
         options: { aspectRatio: 2 },
        data: {
            labels: @json($perRt->keys()),
            datasets: [{ data: @json($perRt->values()) }]
        }
    });
</script>
@endpush
