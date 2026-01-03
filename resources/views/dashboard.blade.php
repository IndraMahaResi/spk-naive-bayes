
@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row">
    <!-- Statistik Cards -->
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">{{ $totalAlternatif }}</h5>
                        <p class="card-text">Alternatif</p>
                    </div>
                    <i class="fas fa-list fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">{{ $totalKriteria }}</h5>
                        <p class="card-text">Kriteria</p>
                    </div>
                    <i class="fas fa-cogs fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">{{ $totalModels }}</h5>
                        <p class="card-text">Model</p>
                    </div>
                    <i class="fas fa-brain fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-info mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">{{ number_format($akurasiTertinggi, 2) }}%</h5>
                        <p class="card-text">Akurasi Tertinggi</p>
                    </div>
                    <i class="fas fa-chart-line fa-2x opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart Visualisasi -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Distribusi Keputusan</h5>
            </div>
            <div class="card-body">
                <canvas id="keputusanChart" height="150"></canvas>
            </div>
        </div>
    </div>
    
    <!-- Hasil Terbaru -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Hasil Terbaru</h5>
            </div>
            <div class="card-body">
                @if($hasilTerbaru->count() > 0)
                    <div class="list-group">
                        @foreach($hasilTerbaru as $hasil)
                        <div class="list-group-item">
                            <div class="d-flex w-100 justify-content-between">
                                <h6 class="mb-1">{{ $hasil->alternatif->nama_alternatif }}</h6>
                                <span class="badge bg-{{ $hasil->keputusan == 'Layak' ? 'success' : 'danger' }}">
                                    {{ $hasil->keputusan }}
                                </span>
                            </div>
                            <small class="text-muted">
                                Probabilitas: {{ number_format($hasil->probabilitas_positif * 100, 1) }}%
                            </small>
                        </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">Belum ada hasil perhitungan.</p>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2 d-md-flex">
                    <a href="{{ route('alternatif.create') }}" class="btn btn-primary me-2">
                        <i class="fas fa-plus me-1"></i> Tambah Alternatif
                    </a>
                    <a href="{{ route('kriteria.create') }}" class="btn btn-success me-2">
                        <i class="fas fa-cog me-1"></i> Kelola Kriteria
                    </a>
                    <a href="{{ route('naive-bayes.hitung.form') }}" class="btn btn-warning me-2">
                        <i class="fas fa-calculator me-1"></i> Hitung Naive Bayes
                    </a>
                    <a href="{{ route('hasil.index') }}" class="btn btn-info">
                        <i class="fas fa-chart-bar me-1"></i> Lihat Hasil
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data dari controller
    const chartData = @json($chartData);
    
    // Chart Distribusi Keputusan
    const ctx = document.getElementById('keputusanChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: chartData.labels,
            datasets: [{
                label: 'Probabilitas Layak',
                data: chartData.positif.map(p => p * 100),
                backgroundColor: 'rgba(46, 125, 50, 0.7)',
                borderColor: 'rgba(46, 125, 50, 1)',
                borderWidth: 1
            }, {
                label: 'Probabilitas Tidak Layak',
                data: chartData.negatif.map(p => p * 100),
                backgroundColor: 'rgba(244, 67, 54, 0.7)',
                borderColor: 'rgba(244, 67, 54, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Probabilitas (%)'
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Alternatif'
                    }
                }
            },
            plugins: {
                legend: {
                    position: 'top',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return `${context.dataset.label}: ${context.parsed.y.toFixed(2)}%`;
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection