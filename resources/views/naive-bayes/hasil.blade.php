
@extends('layouts.app')

@section('title', 'Hasil Naive Bayes')

@section('content')
<div class="row">
    <!-- Informasi Model -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Model Naive Bayes</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <h6>Probabilitas Prior</h6>
                    <div class="progress mb-2" style="height: 25px;">
                        <div class="progress-bar bg-success" style="width: {{ $model->probabilitas_positif * 100 }}%">
                            Layak: {{ number_format($model->probabilitas_positif * 100, 2) }}%
                        </div>
                    </div>
                    <div class="progress" style="height: 25px;">
                        <div class="progress-bar bg-danger" style="width: {{ $model->probabilitas_negatif * 100 }}%">
                            Tidak Layak: {{ number_format($model->probabilitas_negatif * 100, 2) }}%
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <h6>Evaluasi Model</h6>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Akurasi</span>
                            <span class="badge bg-{{ $model->akurasi >= 80 ? 'success' : ($model->akurasi >= 60 ? 'warning' : 'danger') }}">
                                {{ number_format($model->akurasi, 2) }}%
                            </span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Precision</span>
                            <span>{{ number_format($confusionMatrix['precision'], 2) }}%</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>Recall</span>
                            <span>{{ number_format($confusionMatrix['recall'], 2) }}%</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span>F1-Score</span>
                            <span>{{ number_format($confusionMatrix['f1_score'], 2) }}</span>
                        </li>
                    </ul>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('naive-bayes.visualisasi', $model->id) }}" 
                       class="btn btn-info">
                        <i class="fas fa-chart-line me-2"></i> Visualisasi
                    </a>
                    <a href="{{ route('export.pdf') }}" class="btn btn-success">
                        <i class="fas fa-file-pdf me-2"></i> Export PDF
                    </a>
                    <a href="{{ route('export.excel') }}" class="btn btn-warning">
                        <i class="fas fa-file-excel me-2"></i> Export Excel
                    </a>
                </div>
            </div>
        </div>

        <!-- Confusion Matrix -->
        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Confusion Matrix</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th colspan="3">Predicted</th>
                        </tr>
                        <tr>
                            <th></th>
                            <th>Layak</th>
                            <th>Tidak Layak</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th>Actual Layak</th>
                            <td class="bg-success text-white">{{ $confusionMatrix['tp'] }}</td>
                            <td class="bg-danger text-white">{{ $confusionMatrix['fn'] }}</td>
                        </tr>
                        <tr>
                            <th>Actual Tidak Layak</th>
                            <td class="bg-danger text-white">{{ $confusionMatrix['fp'] }}</td>
                            <td class="bg-success text-white">{{ $confusionMatrix['tn'] }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Hasil -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Hasil Klasifikasi</h5>
                <div class="btn-group">
                    <button type="button" class="btn btn-sm btn-outline-primary" onclick="filterResults('all')">
                        Semua
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-success" onclick="filterResults('Layak')">
                        Layak
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="filterResults('Tidak Layak')">
                        Tidak Layak
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="hasilTable">
                        <thead>
                            <tr>
                                <th>Rank</th>
                                <th>Alternatif</th>
                                <th>Probabilitas Layak</th>
                                <th>Probabilitas Tidak Layak</th>
                                <th>Keputusan</th>
                                <th>Confidence</th>
                                <th>Hasil Aktual</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($hasilSpk as $index => $hasil)
                            <tr data-keputusan="{{ $hasil->keputusan }}">
                                <td>
                                    <span class="badge bg-{{ $index < 3 ? 'primary' : 'secondary' }}">
                                        {{ $index + 1 }}
                                    </span>
                                </td>
                                <td>
                                    <strong>{{ $hasil->alternatif->nama_alternatif }}</strong><br>
                                    <small class="text-muted">{{ $hasil->alternatif->kode_alternatif }}</small>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-success" 
                                             style="width: {{ $hasil->probabilitas_positif * 100 }}%">
                                            {{ number_format($hasil->probabilitas_positif * 100, 1) }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="progress" style="height: 20px;">
                                        <div class="progress-bar bg-danger" 
                                             style="width: {{ $hasil->probabilitas_negatif * 100 }}%">
                                            {{ number_format($hasil->probabilitas_negatif * 100, 1) }}%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $hasil->keputusan == 'Layak' ? 'success' : 'danger' }}">
                                        {{ $hasil->keputusan }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $hasil->confidence > 70 ? 'info' : ($hasil->confidence > 50 ? 'warning' : 'secondary') }}">
                                        {{ number_format($hasil->confidence, 1) }}%
                                    </span>
                                </td>
                                <td>
                                    @if($hasil->alternatif->hasil_aktual)
                                        <span class="badge bg-{{ $hasil->alternatif->hasil_aktual == 'Layak' ? 'success' : 'danger' }}">
                                            {{ $hasil->alternatif->hasil_aktual }}
                                        </span>
                                        @if($hasil->keputusan == $hasil->alternatif->hasil_aktual)
                                            <i class="fas fa-check text-success"></i>
                                        @else
                                            <i class="fas fa-times text-danger"></i>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $hasil->alternatif->status_training == 'training' ? 'primary' : 'info' }}">
                                        {{ $hasil->alternatif->status_training }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Summary -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Distribusi Keputusan</h6>
                                <canvas id="summaryChart" height="100"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-body">
                                <h6>Akurasi per Kategori</h6>
                                <ul class="list-group">
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Training Data</span>
                                        <span class="badge bg-primary">-</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Testing Data</span>
                                        <span class="badge bg-success">{{ number_format($model->akurasi, 2) }}%</span>
                                    </li>
                                    <li class="list-group-item d-flex justify-content-between">
                                        <span>Total Correct</span>
                                        <span class="badge bg-info">
                                            {{ $confusionMatrix['tp'] + $confusionMatrix['tn'] }}/{{ $confusionMatrix['tp'] + $confusionMatrix['tn'] + $confusionMatrix['fp'] + $confusionMatrix['fn'] }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Filter tabel
    function filterResults(keputusan) {
        const rows = document.querySelectorAll('#hasilTable tbody tr');
        rows.forEach(row => {
            if (keputusan === 'all' || row.dataset.keputusan === keputusan) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    // Chart summary
    const layakCount = {{ $hasilSpk->where('keputusan', 'Layak')->count() }};
    const tidakLayakCount = {{ $hasilSpk->where('keputusan', 'Tidak Layak')->count() }};
    
    const ctx = document.getElementById('summaryChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Layak', 'Tidak Layak'],
            datasets: [{
                data: [layakCount, tidakLayakCount],
                backgroundColor: [
                    'rgba(46, 125, 50, 0.8)',
                    'rgba(244, 67, 54, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
</script>
@endpush
@endsection