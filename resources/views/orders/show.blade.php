@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="section-title mb-0">Detail Pesanan</h1>
        <div>
            <span class="badge bg-primary fs-6">{{ $order->order_number }}</span>
        </div>
    </div>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Informasi Pesanan</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Tanggal Pesanan:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                            <p><strong>Status:</strong> 
                                @switch($order->status)
                                    @case('pending')
                                        <span class="badge bg-warning">Menunggu</span>
                                        @break
                                    @case('processing')
                                        <span class="badge bg-info">Diproses</span>
                                        @break
                                    @case('completed')
                                        <span class="badge bg-success">Selesai</span>
                                        @break
                                    @case('cancelled')
                                        <span class="badge bg-danger">Dibatalkan</span>
                                        @break
                                @endswitch
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Alamat Pengiriman:</strong> {{ $order->shipping_address }}</p>
                            <p><strong>Nomor Telepon:</strong> {{ $order->phone_number }}</p>
                        </div>
                    </div>
                    @if($order->notes)
                        <p><strong>Catatan:</strong> {{ $order->notes }}</p>
                    @endif
                </div>
            </div>
            
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Produk yang Dipesan</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Jumlah</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orderItems as $item)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($item->product->image)
                                                    <img src="{{ asset('storage/products/' . $item->product->image) }}" class="img-thumbnail me-3" alt="{{ $item->product->name }}" style="max-width: 50px;">
                                                @else
                                                    <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" class="img-thumbnail me-3" alt="{{ $item->product->name }}" style="max-width: 50px;">
                                                @endif
                                                <div>
                                                    <h6>{{ $item->product->name }}</h6>
                                                    <small class="text-muted">{{ $item->product->category->name }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            @if($order->payment)
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Pembayaran</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Metode Pembayaran:</strong> {{ $order->payment->payment_method }}</p>
                                <p><strong>Status Pembayaran:</strong> 
                                    @switch($order->payment->status)
                                        @case('pending')
                                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                                            @break
                                        @case('verified')
                                            <span class="badge bg-success">Terverifikasi</span>
                                            @break
                                        @case('rejected')
                                            <span class="badge bg-danger">Ditolak</span>
                                            @break
                                    @endswitch
                                </p>
                            </div>
                            <div class="col-md-6">
                                @if($order->payment->proof_image)
                                    <p><strong>Bukti Pembayaran:</strong></p>
                                    <img src="{{ asset('storage/payments/' . $order->payment->proof_image) }}" class="img-thumbnail" alt="Bukti Pembayaran" style="max-width: 200px;">
                                @endif
                                @if($order->payment->notes)
                                    <p><strong>Catatan Pembayaran:</strong> {{ $order->payment->notes }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Ringkasan Pembayaran</h5>
                    <hr>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Subtotal:</span>
                        <span>Rp {{ number_format($order->total_amount - 10000, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ongkir:</span>
                        <span>Rp 10.000</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                    </div>
                    
                    @if(!$order->payment)
                        <a href="{{ route('payment.create', $order->id) }}" class="btn btn-primary w-100">
                            <i class="fas fa-credit-card me-2"></i>Bayar Sekarang
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection