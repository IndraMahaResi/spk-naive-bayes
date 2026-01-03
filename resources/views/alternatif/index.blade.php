
@extends('layouts.app')

@section('title', 'Data Alternatif')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Data Alternatif</h5>
        <a href="{{ route('alternatif.create') }}" class="btn btn-primary">
            Tambah Alternatif
        </a>
    </div>
    <div class="card-body">
        <!-- Search Form -->
        <form method="GET" action="{{ route('alternatif.index') }}" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" 
                       placeholder="Cari alternatif..." value="{{ $search }}">
                <button class="btn btn-outline-primary" type="submit">Cari</button>
            </div>
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Alternatif</th>
                        <th>Deskripsi</th>
                        <th>Tanggal Input</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($alternatifs as $alternatif)
                    <tr>
                        <td>{{ $alternatif->kode_alternatif }}</td>
                        <td>{{ $alternatif->nama_alternatif }}</td>
                        <td>{{ Str::limit($alternatif->deskripsi, 50) }}</td>
                        <td>{{ $alternatif->created_at->format('d/m/Y') }}</td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('alternatif.edit', $alternatif) }}" 
                                   class="btn btn-sm btn-warning">Edit</a>
                                <form action="{{ route('alternatif.destroy', $alternatif) }}" 
                                      method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger" 
                                            onclick="return confirm('Hapus alternatif?')">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data alternatif</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center">
            {{ $alternatifs->links() }}
        </div>
    </div>
</div>
@endsection