@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            @if($product->image)
                <img src="{{ asset('storage/products/' . $product->image) }}" class="img-fluid rounded-3" alt="{{ $product->name }}">
            @else
                <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" class="img-fluid rounded-3" alt="{{ $product->name }}">
            @endif
        </div>
        <div class="col-md-6">
            <h1 class="section-title">{{ $product->name }}</h1>
            <p class="text-muted">Kategori: {{ $product->category->name }}</p>
            <p>{{ $product->description }}</p>
            <div class="d-flex align-items-center mb-3">
                <h3 class="product-price me-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h3>
                <span class="badge bg-success">Stok: {{ $product->quantity }}</span>
            </div>
            
            @if($product->quantity > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="mb-4">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="input-group mb-3">
                        <input type="number" name="quantity" class="form-control" value="1" min="1" max="{{ $product->quantity }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                </form>
            @else
                <div class="alert alert-danger">Produk sedang habis</div>
            @endif
            
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Informasi Produk</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td>Kategori</td>
                            <td>{{ $product->category->name }}</td>
                        </tr>
                        <tr>
                            <td>Stok</td>
                            <td>{{ $product->quantity }}</td>
                        </tr>
                        <tr>
                            <td>Status</td>
                            <td>
                                @if($product->is_available)
                                    <span class="badge bg-success">Tersedia</span>
                                @else
                                    <span class="badge bg-danger">Tidak Tersedia</span>
                                @endif
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-5">
        <div class="col-12">
            <h3 class="section-title">Produk Terkait</h3>
            <div class="row">
                @foreach($product->category->products()->where('id', '!=', $product->id)->take(4)->get() as $relatedProduct)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100">
                            @if($product->image && file_exists(public_path('storage/products/' . $product->image)))
    <img src="{{ asset('storage/products/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}">
@else
    <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80" class="card-img-top" alt="{{ $product->name }}">
@endif
                            <div class="card-body">
                                <h6 class="card-title">{{ $relatedProduct->name }}</h6>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="product-price">Rp {{ number_format($relatedProduct->price, 0, ',', '.') }}</span>
                                    <a href="{{ route('products.show', $relatedProduct->id) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection