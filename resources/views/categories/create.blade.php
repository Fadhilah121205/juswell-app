@extends('layouts.app')

@section('title', 'Tambah Kategori')

@section('content')
<div class="container my-5">
    <h1 class="section-title">Tambah Kategori Baru</h1>
    
    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Kategori</label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="mb-3">
                    <label for="description" class="form-label">Deskripsi</label>
                    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Tips</h5>
                    <ul class="list-unstyled">
                        <li><i class="fas fa-check text-success me-2"></i>Gunakan nama kategori yang jelas</li>
                        <li><i class="fas fa-check text-success me-2"></i>Buat deskripsi yang informatif</li>
                        <li><i class="fas fa-check text-success me-2"></i>Pastikan nama kategori unik</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection