@extends('layouts.app')

@section('title', 'Pembayaran')

@section('content')
<div class="container my-5">
    <h1 class="section-title">Pembayaran</h1>
    
    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('payment.store', $order->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Informasi Pesanan</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>No. Pesanan:</strong> {{ $order->order_number }}</p>
                                <p><strong>Tanggal Pesanan:</strong> {{ $order->created_at->format('d M Y') }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Total Pembayaran:</strong> <span class="text-danger">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h5 class="card-title">Metode Pembayaran</h5>
                        
                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="transfer" value="Transfer Bank" checked>
                                <label class="form-check-label" for="transfer">
                                    Transfer Bank
                                </label>
                            </div>
                            <div class="ms-4 mb-3">
                                <small class="text-muted">
                                    <strong>BCA</strong><br>
                                    No. Rekening: 1234567890<br>
                                    Atas Nama: PT JusWell Indonesia
                                </small>
                            </div>
                            
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="ewallet" value="E-Wallet">
                                <label class="form-check-label" for="ewallet">
                                    E-Wallet (GoPay, OVO, Dana)
                                </label>
                            </div>
                            <div class="ms-4 mb-3">
                                <small class="text-muted">
                                    <strong>GoPay</strong><br>
                                    No. Telepon: 0812-3456-7890<br>
                                    Atas Nama: JusWell
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Upload Bukti Pembayaran</h5>
                        
                        <div class="mb-3">
                            <label for="proof_image" class="form-label">Bukti Pembayaran</label>
                            <input type="file" class="form-control @error('proof_image') is-invalid @enderror" id="proof_image" name="proof_image" accept="image/*" required>
                            @error('proof_image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">Format: JPEG, PNG, JPG, GIF. Maksimal: 2MB</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan (Opsional)</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="2">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('orders.show', $order->id) }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-upload me-2"></i>Upload Bukti Pembayaran
                            </button>
                        </div>
                    </div>
                </div>
            </form>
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
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>Pembayaran akan diverifikasi dalam 1x24 jam. Anda akan menerima notifikasi setelah pembayaran diverifikasi.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection