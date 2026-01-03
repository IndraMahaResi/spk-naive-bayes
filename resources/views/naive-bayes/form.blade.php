
@extends('layouts.app')

@section('title', 'Hitung Naive Bayes')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Parameter Perhitungan Naive Bayes</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('naive-bayes.hitung') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="metode_normalisasi" class="form-label">Metode Normalisasi</label>
                        <select class="form-select" id="metode_normalisasi" name="metode_normalisasi" required>
                            <option value="">Pilih Metode</option>
                            <option value="minmax">Min-Max Normalization</option>
                            <option value="zscore">Z-Score Normalization</option>
                        </select>
                        <div class="form-text">
                            <strong>Min-Max:</strong> Skala data ke range [0,1]<br>
                            <strong>Z-Score:</strong> Berdasarkan mean dan standard deviation
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="training_ratio" class="form-label">
                            Rasio Data Training ({{ number_format($alternatifCount) }} total alternatif)
                        </label>
                        <input type="range" class="form-range" id="training_ratio" 
                               name="training_ratio" min="0.1" max="0.9" step="0.1" value="0.7"
                               oninput="document.getElementById('ratioValue').textContent = this.value">
                        <div class="d-flex justify-content-between">
                            <small>10%</small>
                            <span id="ratioValue" class="badge bg-primary">0.7</span>
                            <small>90%</small>
                        </div>
                        <div class="form-text">
                            Data training: <span id="trainingCount">0</span> alternatif | 
                            Data testing: <span id="testingCount">0</span> alternatif
                        </div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="laplace_smoothing" 
                               name="laplace_smoothing" value="1" checked>
                        <label class="form-check-label" for="laplace_smoothing">
                            Gunakan Laplace Smoothing
                        </label>
                        <div class="form-text">
                            Mencegah probabilitas nol dengan menambahkan 1 ke setiap count
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hasil Aktual Training Data</label>
                        <div class="alert alert-info">
                            Pastikan Anda telah mengisi hasil aktual untuk data training di halaman alternatif.
                            Hasil aktual digunakan untuk menghitung akurasi model.
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-calculator me-2"></i> Mulai Perhitungan
                        </button>
                        <a href="{{ route('naive-bayes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-history me-2"></i> Lihat Model Sebelumnya
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Statistik Data -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Statistik Data Saat Ini</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6>Distribusi Hasil Aktual</h6>
                        <canvas id="distribusiChart" height="100"></canvas>
                    </div>
                    <div class="col-md-6">
                        <h6>Informasi Data</h6>
                        <ul class="list-group">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Total Alternatif</span>
                                <span class="badge bg-primary">{{ $alternatifCount }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Dengan Hasil Aktual</span>
                                <span class="badge bg-success">{{ $alternatifWithResult }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Tanpa Hasil Aktual</span>
                                <span class="badge bg-warning">{{ $alternatifCount - $alternatifWithResult }}</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Jumlah Kriteria</span>
                                <span class="badge bg-info">{{ $kriteriaCount }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data dari controller
    const alternatifCount = {{ $alternatifCount }};
    const layakCount = {{ $layakCount }};
    const tidakLayakCount = {{ $tidakLayakCount }};
    
    // Update training/testing count
    function updateCounts() {
        const ratio = parseFloat(document.getElementById('training_ratio').value);
        const trainingCount = Math.ceil(alternatifCount * ratio);
        const testingCount = alternatifCount - trainingCount;
        
        document.getElementById('trainingCount').textContent = trainingCount;
        document.getElementById('testingCount').textContent = testingCount;
    }
    
    // Inisialisasi
    updateCounts();
    document.getElementById('training_ratio').addEventListener('input', updateCounts);
    
    // Chart distribusi hasil aktual
    const ctx = document.getElementById('distribusiChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Layak', 'Tidak Layak'],
            datasets: [{
                data: [layakCount, tidakLayakCount],
                backgroundColor: [
                    'rgba(46, 125, 50, 0.8)',
                    'rgba(244, 67, 54, 0.8)'
                ],
                borderColor: [
                    'rgba(46, 125, 50, 1)',
                    'rgba(244, 67, 54, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const percentage = Math.round((value / alternatifCount) * 100);
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection