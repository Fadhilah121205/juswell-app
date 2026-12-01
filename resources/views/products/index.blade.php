@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title mb-0">Produk Kami</h1>
        @if(auth()->check() && auth()->user()->is_admin)
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Tambah Produk</a>
        @endif
    </div>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('products.index') }}" method="GET" class="d-flex">
                <input class="form-control me-2" type="search" name="search" placeholder="Cari produk..." value="{{ request('search') }}">
                <button class="btn btn-outline-primary" type="submit">Cari</button>
            </form>
        </div>
        <div class="col-md-6 text-end">
            <div class="dropdown">
                <button class="btn btn-outline-primary dropdown-toggle" type="button" id="sortDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    Urutkan
                </button>
                <ul class="dropdown-menu" aria-labelledby="sortDropdown">
                    <li><a class="dropdown-item" href="?sort=price_asc">Harga Terendah</a></li>
                    <li><a class="dropdown-item" href="?sort=price_desc">Harga Tertinggi</a></li>
                    <li><a class="dropdown-item" href="?sort=name_asc">Nama A-Z</a></li>
                    <li><a class="dropdown-item" href="?sort=name_desc">Nama Z-A</a></li>
                </ul>
            </div>
        </div>
    </div>
    
    <div class="row">
        @forelse($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    @if($product->image && file_exists(public_path('storage/products/' . $product->image)))
                        <img src="{{ asset('storage/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @if($product->quantity > 0)
                                @if(auth()->check() && !auth()->user()->is_admin)
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-cart-plus"></i> Tambah
                                        </button>
                                    </form>
                                @endif
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Stok: {{ $product->quantity }}</small>
                            <div>
                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                @if(auth()->check() && auth()->user()->is_admin)
                                    <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?')">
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
                <div class="alert alert-info">Tidak ada produk yang ditemukan.</div>
            </div>
        @endforelse
    </div>
    
    <div class="d-flex justify-content-center">
    </div>
</div>
@endsection