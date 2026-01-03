@extends('layouts.app')

@section('title', 'Data Kriteria')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-cogs me-2"></i>Data Kriteria
        </h5>
        <div class="btn-group">
            <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-1"></i> Tambah Kriteria
            </a>
            <button type="button" class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#normalizeModal">
                <i class="fas fa-balance-scale me-1"></i> Normalisasi Bobot
            </button>
        </div>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <form method="GET" action="{{ route('kriteria.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari kriteria..." value="{{ $search }}">
                <button class="btn btn-outline-primary" type="submit">
                    <i class="fas fa-search"></i> Cari
                </button>
            </div>
        </form>

        <!-- Total Bobot Info -->
        <div class="alert alert-info d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-info-circle me-2"></i>
                <strong>Total Bobot:</strong> {{ number_format($totalBobot, 3) }} / 1.000
            </div>
            <div class="progress" style="width: 200px; height: 20px;">
                <div class="progress-bar {{ $totalBobot == 1 ? 'bg-success' : ($totalBobot > 1 ? 'bg-danger' : 'bg-warning') }}" 
                     style="width: {{ min($totalBobot * 100, 100) }}%">
                    {{ number_format($totalBobot * 100, 1) }}%
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode</th>
                        <th>Nama Kriteria</th>
                        <th>Jenis</th>
                        <th>Bobot</th>
                        <th>Keterangan</th>
                        <th>Range</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kriterias as $index => $kriteria)
                    <tr>
                        <td>{{ ($kriterias->currentPage() - 1) * $kriterias->perPage() + $index + 1 }}</td>
                        <td>
                            <span class="badge bg-primary">{{ $kriteria->kode_kriteria }}</span>
                        </td>
                        <td>
                            <strong>{{ $kriteria->nama_kriteria }}</strong>
                        </td>
                        <td>
                            <span class="badge bg-{{ $kriteria->jenis == 'benefit' ? 'success' : 'danger' }}">
                                {{ $kriteria->jenis }}
                            </span>
                        </td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-info" style="width: {{ $kriteria->bobot * 100 }}%">
                                    {{ number_format($kriteria->bobot, 3) }}
                                </div>
                            </div>
                            <small class="text-muted">{{ number_format($kriteria->bobot * 100, 1) }}%</small>
                        </td>
                        <td>
                            @if($kriteria->keterangan)
                                <small>{{ Str::limit($kriteria->keterangan, 50) }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            @if($kriteria->min && $kriteria->max)
                                <small>{{ $kriteria->min }} - {{ $kriteria->max }}</small>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('kriteria.edit', $kriteria) }}" 
                                   class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <button type="button" class="btn btn-danger" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#deleteModal{{ $kriteria->id }}">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>

                            <!-- Delete Modal -->
                            <div class="modal fade" id="deleteModal{{ $kriteria->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Hapus Kriteria</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>Apakah Anda yakin ingin menghapus kriteria:</p>
                                            <p><strong>{{ $kriteria->kode_kriteria }} - {{ $kriteria->nama_kriteria }}</strong></p>
                                            <p class="text-danger">
                                                <i class="fas fa-exclamation-triangle"></i>
                                                Data yang dihapus tidak dapat dikembalikan!
                                            </p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('kriteria.destroy', $kriteria) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data kriteria</p>
                            <a href="{{ route('kriteria.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i> Tambah Kriteria Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $kriterias->links() }}
        </div>
    </div>
</div>

<!-- Normalize Modal -->
<div class="modal fade" id="normalizeModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-balance-scale me-2"></i>Normalisasi Bobot
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Normalisasi bobot akan membagi setiap bobot dengan total bobot saat ini:</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Total bobot saat ini:</strong> {{ number_format($totalBobot, 3) }}
                </div>
                <p>Setelah normalisasi, total bobot akan menjadi tepat 1.000</p>
                <p class="text-muted">
                    <small>
                        Rumus: Bobot baru = Bobot lama / Total bobot
                    </small>
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('kriteria.normalize') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-warning">Lakukan Normalisasi</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Auto-focus search input
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.focus();
        }
    });
</script>
@endpush