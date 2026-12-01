@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="container my-5">
    <h1 class="section-title">{{ $category->name }}</h1>
    <p class="lead">{{ $category->description }}</p>
    
    <div class="row mb-4">
        <div class="col-md-6">
            <form action="{{ route('categories.show', $category->id) }}" method="GET" class="d-flex">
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
                    @if($product->image)
                        <img src="{{ asset('storage/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
                    @else
                        <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" class="card-img-top" alt="{{ $product->name }}">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                            @if($product->quantity > 0)
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="btn btn-primary btn-sm">
                                        <i class="fas fa-cart-plus"></i> Tambah
                                    </button>
                                </form>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </div>
                    </div>
                    <div class="card-footer bg-transparent">
                        <small class="text-muted">Stok: {{ $product->quantity }}</small>
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-outline-primary float-end">Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info">Tidak ada produk dalam kategori ini.</div>
            </div>
        @endforelse
    </div>
    
    <div class="d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection