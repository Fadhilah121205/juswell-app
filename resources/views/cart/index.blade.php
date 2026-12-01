@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="section-title mb-0">Keranjang Belanja</h1>
    <a href="{{ route('cart.index') }}" class="btn btn-outline-info btn-sm">
        <i class="fas fa-sync-alt me-2"></i>Refresh Stok
    </a>
</div>
    
    @if($cartItems->count() > 0)
        <div class="row">
            <div class="col-md-8">
                <div class="table-responsive">
    <table class="table">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Harga</th>
                <th>Stok Tersedia</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($cartItems as $item)
                <tr class="{{ $item->product->quantity < $item->quantity ? 'table-warning' : '' }}">
                    <td>
                        <div class="d-flex align-items-center">
                            @if($item->product->image && file_exists(public_path('storage/products/' . $item->product->image)))
                                <img src="{{ asset('storage/products/' . $item->product->image) }}" class="img-thumbnail me-3" alt="{{ $item->product->name }}" style="max-width: 80px;">
                            @else
                                <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" class="img-thumbnail me-3" alt="{{ $item->product->name }}" style="max-width: 80px;">
                            @endif
                            <div>
                                <h6>{{ $item->product->name }}</h6>
                                <small class="text-muted">{{ $item->product->category->name }}</small>
                                @if($item->product->quantity < $item->quantity)
                                    <div class="text-danger small">
                                        <i class="fas fa-exclamation-triangle"></i> Stok tidak mencukupi!
                                    </div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>Rp {{ number_format($item->product->price, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $item->product->quantity < $item->quantity ? 'bg-danger' : 'bg-success' }}">
                            {{ $item->product->quantity }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('cart.update', $item->id) }}" method="POST" class="d-flex">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" class="form-control form-control-sm {{ $item->product->quantity < $item->quantity ? 'is-invalid' : '' }}" 
                                   value="{{ $item->quantity }}" min="1" max="{{ $item->product->quantity }}" style="width: 70px;">
                            @if($item->product->quantity < $item->quantity)
                                <div class="invalid-feedback">Maks: {{ $item->product->quantity }}</div>
                            @endif
                            <button type="submit" class="btn btn-sm btn-outline-primary ms-2" 
                                    {{ $item->product->quantity < $item->quantity ? 'disabled' : '' }}>
                                <i class="fas fa-sync-alt"></i>
                            </button>
                        </form>
                    </td>
                    <td>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</td>
                    <td>
                        <form action="{{ route('cart.remove', $item->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini dari keranjang?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
                
                <div class="d-flex justify-content-between mt-3">
                    <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan keranjang?')">
                        @csrf
                        @method('DELETE')
                    </form>
                    <a href="{{ route('products.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                    </a>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Ringkasan Belanja</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkir:</span>
                            <span>Rp 10.000</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <strong>Total:</strong>
                            <strong>Rp {{ number_format($total + 10000, 0, ',', '.') }}</strong>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="btn btn-primary w-100">
                            <i class="fas fa-shopping-cart me-2"></i>Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
