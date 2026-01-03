@extends('layouts.app')

@section('title', 'Edit Kriteria')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Kriteria: {{ $kriteria->kode_kriteria }}
                </h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('kriteria.update', $kriteria) }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="kode_kriteria" class="form-label">Kode Kriteria *</label>
                            <input type="text" class="form-control @error('kode_kriteria') is-invalid @enderror" 
                                   id="kode_kriteria" name="kode_kriteria" 
                                   value="{{ old('kode_kriteria', $kriteria->kode_kriteria) }}" required>
                            @error('kode_kriteria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="nama_kriteria" class="form-label">Nama Kriteria *</label>
                            <input type="text" class="form-control @error('nama_kriteria') is-invalid @enderror" 
                                   id="nama_kriteria" name="nama_kriteria" 
                                   value="{{ old('nama_kriteria', $kriteria->nama_kriteria) }}" required>
                            @error('nama_kriteria')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="jenis" class="form-label">Jenis Kriteria *</label>
                            <select class="form-select @error('jenis') is-invalid @enderror" 
                                    id="jenis" name="jenis" required>
                                <option value="benefit" {{ old('jenis', $kriteria->jenis) == 'benefit' ? 'selected' : '' }}>
                                    Benefit (Semakin besar semakin baik)
                                </option>
                                <option value="cost" {{ old('jenis', $kriteria->jenis) == 'cost' ? 'selected' : '' }}>
                                    Cost (Semakin kecil semakin baik)
                                </option>
                            </select>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="bobot" class="form-label">Bobot *</label>
                            <div class="input-group">
                                <input type="number" step="0.001" min="0.001" max="1"
                                       class="form-control @error('bobot') is-invalid @enderror" 
                                       id="bobot" name="bobot" 
                                       value="{{ old('bobot', $kriteria->bobot) }}" required>
                                <span class="input-group-text">/ 1.000</span>
                            </div>
                            @error('bobot')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Total bobot semua kriteria harus = 1.000</small>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="min" class="form-label">Nilai Minimum</label>
                            <input type="number" step="0.01" 
                                   class="form-control @error('min') is-invalid @enderror" 
                                   id="min" name="min" 
                                   value="{{ old('min', $kriteria->min) }}">
                            @error('min')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="max" class="form-label">Nilai Maksimum</label>
                            <input type="number" step="0.01" 
                                   class="form-control @error('max') is-invalid @enderror" 
                                   id="max" name="max" 
                                   value="{{ old('max', $kriteria->max) }}">
                            @error('max')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="keterangan" class="form-label">Keterangan</label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror" 
                                  id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $kriteria->keterangan) }}</textarea>
                        @error('keterangan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i> Update
                        </button>
                        <a href="{{ route('kriteria.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection