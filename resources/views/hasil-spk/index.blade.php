@extends('layouts.app')

@section('title', 'Hasil SPK')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-chart-bar me-2"></i>Hasil SPK
        </h5>
        <div class="btn-group">
            <a href="{{ route('export.pdf') }}" class="btn btn-success">
                <i class="fas fa-file-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('export.excel') }}" class="btn btn-warning">
                <i class="fas fa-file-excel me-1"></i> Export Excel
            </a>
        </div>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <form method="GET" action="{{ route('hasil.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari alternatif..." value="{{ $search }}">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>

        <!-- Filter Buttons -->
        <div class="btn-group mb-3">
            <button type="button" class="btn btn-outline-primary" onclick="filterResults('all')">
                Semua ({{ $hasilSpk->total() }})
            </button>
            <button type="button" class="btn btn-outline-success" onclick="filterResults('Layak')">
                Layak (<span id="layakCount">0</span>)
            </button>
            <button type="button" class="btn btn-outline-danger" onclick="filterResults('Tidak Layak')">
                Tidak Layak (<span id="tidakLayakCount">0</span>)
            </button>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover" id="hasilTable">
                <thead>
                    <tr>
                        <th width="50">Rank</th>
                        <th>Alternatif</th>
                        <th>Probabilitas Layak</th>
                        <th>Probabilitas Tidak Layak</th>
                        <th>Keputusan</th>
                        <th>Confidence</th>
                        <th>Hasil Aktual</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($hasilSpk as $index => $hasil)
                    <tr data-keputusan="{{ $hasil->keputusan }}" data-id="{{ $hasil->id }}">
                        <td>
                            <span class="badge bg-{{ $index < 3 ? 'primary' : ($index < 10 ? 'info' : 'secondary') }}">
                                {{ ($hasilSpk->currentPage() - 1) * $hasilSpk->perPage() + $index + 1 }}
                            </span>
                        </td>
                        <td>
                            <strong>{{ $hasil->alternatif->nama_alternatif }}</strong><br>
                            <small class="text-muted">{{ $hasil->alternatif->kode_alternatif }}</small>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1" style="height: 20px;">
                                    <div class="progress-bar bg-success" 
                                         style="width: {{ $hasil->probabilitas_positif * 100 }}%">
                                    </div>
                                </div>
                                <span class="ms-2">{{ number_format($hasil->probabilitas_positif * 100, 1) }}%</span>
                            </div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div class="progress flex-grow-1" style="height: 20px;">
                                    <div class="progress-bar bg-danger" 
                                         style="width: {{ $hasil->probabilitas_negatif * 100 }}%">
                                    </div>
                                </div>
                                <span class="ms-2">{{ number_format($hasil->probabilitas_negatif * 100, 1) }}%</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-{{ $hasil->keputusan == 'Layak' ? 'success' : 'danger' }} p-2">
                                {{ $hasil->keputusan }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-{{ $hasil->confidence > 70 ? 'info' : ($hasil->confidence > 50 ? 'warning' : 'secondary') }}">
                                {{ number_format($hasil->confidence, 1) }}%
                            </span>
                            <div class="progress mt-1" style="height: 3px;">
                                <div class="progress-bar bg-info" 
                                     style="width: {{ $hasil->confidence }}%">
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($hasil->alternatif->hasil_aktual)
                                <span class="badge bg-{{ $hasil->alternatif->hasil_aktual == 'Layak' ? 'success' : 'danger' }}">
                                    {{ $hasil->alternatif->hasil_aktual }}
                                </span>
                                @if($hasil->keputusan == $hasil->alternatif->hasil_aktual)
                                    <i class="fas fa-check text-success ms-1"></i>
                                @else
                                    <i class="fas fa-times text-danger ms-1"></i>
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
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('export.detail-pdf', $hasil->id) }}" 
                                   class="btn btn-success" title="Detail PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <a href="{{ route('hasil.show', $hasil->id) }}" 
                                   class="btn btn-info" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="fas fa-chart-line fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada hasil SPK</p>
                            <p class="text-muted mb-3">Silakan lakukan perhitungan Naive Bayes terlebih dahulu</p>
                            <a href="{{ route('naive-bayes.hitung.form') }}" class="btn btn-primary">
                                <i class="fas fa-calculator me-1"></i> Hitung Naive Bayes
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($hasilSpk->hasPages())
        <div class="d-flex justify-content-between align-items-center mt-3">
            <div>
                <small class="text-muted">
                    Menampilkan {{ $hasilSpk->firstItem() }} - {{ $hasilSpk->lastItem() }} dari {{ $hasilSpk->total() }} hasil
                </small>
            </div>
            <div>
                {{ $hasilSpk->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Summary Stats -->
@if($hasilSpk->count() > 0)
<div class="row mt-4">
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="display-6 text-primary" id="totalLayak">0</h1>
                <p class="text-muted mb-0">Layak</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="display-6 text-danger" id="totalTidakLayak">0</h1>
                <p class="text-muted mb-0">Tidak Layak</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="display-6 text-success" id="rataProbabilitas">0%</h1>
                <p class="text-muted mb-0">Rata-rata Probabilitas Layak</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card">
            <div class="card-body text-center">
                <h1 class="display-6 text-info" id="rataConfidence">0%</h1>
                <p class="text-muted mb-0">Rata-rata Confidence</p>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    // Hitung statistik
    function calculateStats() {
        const rows = document.querySelectorAll('#hasilTable tbody tr[data-keputusan]');
        let layakCount = 0;
        let tidakLayakCount = 0;
        let totalProbabilitas = 0;
        let totalConfidence = 0;
        
        rows.forEach(row => {
            const keputusan = row.dataset.keputusan;
            if (keputusan === 'Layak') {
                layakCount++;
            } else {
                tidakLayakCount++;
            }
            
            // Hitung probabilitas dari progress bar
            const progressBar = row.querySelector('.progress-bar.bg-success');
            if (progressBar) {
                const width = progressBar.style.width;
                const probabilitas = parseFloat(width) || 0;
                totalProbabilitas += probabilitas;
            }
            
            // Hitung confidence dari badge
            const confidenceBadge = row.querySelector('td:nth-child(6) .badge');
            if (confidenceBadge) {
                const confidenceText = confidenceBadge.textContent.trim();
                const confidence = parseFloat(confidenceText) || 0;
                totalConfidence += confidence;
            }
        });
        
        // Update counts
        document.getElementById('layakCount').textContent = layakCount;
        document.getElementById('tidakLayakCount').textContent = tidakLayakCount;
        document.getElementById('totalLayak').textContent = layakCount;
        document.getElementById('totalTidakLayak').textContent = tidakLayakCount;
        
        // Calculate averages
        const totalRows = rows.length;
        if (totalRows > 0) {
            const avgProbabilitas = (totalProbabilitas / totalRows).toFixed(1);
            const avgConfidence = (totalConfidence / totalRows).toFixed(1);
            
            document.getElementById('rataProbabilitas').textContent = avgProbabilitas + '%';
            document.getElementById('rataConfidence').textContent = avgConfidence + '%';
        }
    }
    
    // Filter results
    function filterResults(keputusan) {
        const rows = document.querySelectorAll('#hasilTable tbody tr[data-keputusan]');
        let visibleCount = 0;
        
        rows.forEach(row => {
            if (keputusan === 'all' || row.dataset.keputusan === keputusan) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Update filter buttons
        document.querySelectorAll('.btn-group .btn').forEach(btn => {
            btn.classList.remove('active');
        });
        
        const activeBtn = document.querySelector(`.btn-group .btn:nth-child(${
            keputusan === 'all' ? 1 : keputusan === 'Layak' ? 2 : 3
        })`);
        if (activeBtn) {
            activeBtn.classList.add('active');
        }
    }
    
    // Initialize
    document.addEventListener('DOMContentLoaded', function() {
        calculateStats();
        filterResults('all');
        
        // Auto-focus search input
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.focus();
        }
    });
</script>
@endpush