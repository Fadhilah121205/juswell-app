@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title mb-0">Kategori Produk</h1>
        @if(auth()->check() && auth()->user()->is_admin)
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">Tambah Kategori</a>
        @endif
    </div>
    
    <div class="row">
        @forelse($categories as $category)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text">{{ $category->description }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="badge bg-primary">{{ $category->products()->count() }} Produk</span>
                            <div>
                                <a href="{{ route('categories.show', $category->id) }}" class="btn btn-sm btn-outline-primary">Lihat</a>
                                @if(auth()->check() && auth()->user()->is_admin)
                                    <a href="{{ route('admin.categories.edit', $category->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                    <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Tidak ada kategori yang ditemukan.</div>
            </div>
        @endforelse
    </div>
    
    <div class="d-flex justify-content-center">
        {{ $categories->links() }}
    </div>
</div>
@endsection