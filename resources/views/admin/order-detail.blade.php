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
                            <p><strong>Pelanggan:</strong> {{ $order->user->name }}</p>
                            <p><strong>Email:</strong> {{ $order->user->email }}</p>
                            <p><strong>Tanggal Pesanan:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Alamat Pengiriman:</strong> {{ $order->shipping_address }}</p>
                            <p><strong>Nomor Telepon:</strong> {{ $order->phone_number }}</p>
                            @if($order->notes)
                                <p><strong>Catatan:</strong> {{ $order->notes }}</p>
                            @endif
                        </div>
                    </div>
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
                                @foreach($order->orderItems as $item)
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
                                <p><strong>Jumlah:</strong> Rp {{ number_format($order->payment->amount, 0, ',', '.') }}</p>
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
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">Update Status Pesanan</h5>
                    <form action="{{ route('admin.orders.update.status', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="mb-3">
                            <label for="status" class="form-label">Status Pesanan</label>
                            <select class="form-select" id="status" name="status" required>
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Menunggu</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Update Status</button>
                    </form>
                </div>
            </div>
            
            @if($order->payment)
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Update Status Pembayaran</h5>
                        <form action="{{ route('admin.payments.update.status', $order->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="payment_status" class="form-label">Status Pembayaran</label>
                                <select class="form-select" id="payment_status" name="payment_status" required>
                                    <option value="pending" {{ $order->payment->status == 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                                    <option value="verified" {{ $order->payment->status == 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                                    <option value="rejected" {{ $order->payment->status == 'rejected' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-success w-100">Update Status Pembayaran</button>
                        </form>
                    </div>
                </div>
            @endif
            
            <div class="card mt-4">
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
                </div>
            </div>
        </div>
    </div>
</div>
@endsection