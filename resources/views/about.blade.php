@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-lg-6">
            <h1 class="section-title">Tentang JusWell</h1>
            <p class="lead">JusWell adalah toko jus segar yang didirikan pada tahun 2020 dengan komitmen untuk menyediakan produk jus berkualitas tinggi yang menyehatkan dan lezat.</p>
            <p>Kami percaya bahwa kesehatan dimulai dari apa yang kita konsumsi. Oleh karena itu, kami hanya menggunakan bahan-bahan alami terbaik untuk setiap produk kami. Setiap jus dibuat dengan buah-buahan segar pilihan tanpa tambahan pemanis buatan atau pengawet.</p>
            <p>Tim kami terdiri dari ahli gizi dan barista jus berpengalaman yang memastikan setiap produk tidak hanya lezat tetapi juga memiliki nilai gizi yang optimal untuk kesehatan Anda.</p>
        </div>
        <div class="col-lg-6">
            <img src="https://images.unsplash.com/photo-1505252585461-04db1eb84625?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80" class="img-fluid rounded-3" alt="Tentang JusWell">
        </div>
    </div>
</div>

<div class="container my-5">
    <h2 class="section-title">Nilai-Nilai Kami</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-leaf fa-3x text-success mb-3"></i>
                    <h5 class="card-title">100% Alami</h5>
                    <p class="card-text">Kami hanya menggunakan bahan-bahan alami tanpa tambahan pengawet atau pemanis buatan.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-heart fa-3x text-danger mb-3"></i>
                    <h5 class="card-title">Kesehatan Prioritas</h5>
                    <p class="card-text">Setiap produk dirancang untuk memberikan manfaat kesehatan maksimal bagi konsumen.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100 text-center">
                <div class="card-body">
                    <i class="fas fa-smile fa-3x text-warning mb-3"></i>
                    <h5 class="card-title">Kepuasan Pelanggan</h5>
                    <p class="card-text">Kami berkomitmen untuk memberikan pengalaman terbaik kepada setiap pelanggan.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <h2 class="section-title">Tim Kami</h2>
    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/ceo.jpg') }}" class="card-img-top" alt="CEO">
                <div class="card-body text-center">
                    <h5 class="card-title">Muhammad Fadhilah</h5>
                    <p class="card-text">CEO & Founder</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
               <img src="{{ asset('images/pp.jpg') }}" class="card-img-top" alt="Head Nutritionist">
                <div class="card-body text-center">
                    <h5 class="card-title">Dr. Opang Jr</h5>
                    <p class="card-text">Head Nutritionist</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card h-100">
                <img src="{{ asset('images/dd.jpg') }}" class="card-img-top" alt="Head Chef">
                <div class="card-body text-center">
                    <h5 class="card-title">Dimas ShiningBoy</h5>
                    <p class="card-text">Head Juice Chef</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <div class="row">
        <div class="col-lg-6">
            <h2 class="section-title">Hubungi Kami</h2>
            <div class="mb-3">
                <i class="fas fa-map-marker-alt me-2 text-danger"></i>
                <strong>Alamat:</strong> Jl. Kesehatan No. 123, Jakarta Selatan, DKI Jakarta 
            </div>
            <div class="mb-3">
                <i class="fas fa-phone me-2 text-danger"></i>
                <strong>Telepon:</strong> +62 812-3456-7890
            </div>
            <div class="mb-3">
                <i class="fas fa-envelope me-2 text-danger"></i>
                <strong>Email:</strong> Juswell@gmail.com
            </div>
            <div class="mb-3">
                <i class="fas fa-clock me-2 text-danger"></i>
                <strong>Jam Operasional:</strong> Senin - Sabtu, 08:00 - 20:00
            </div>
        </div>
        <div class="col-lg-6">
            <div class="mapouter">
                <div class="gmap_canvas">
                    <iframe width="100%" height="300" id="gmap_canvas" src="https://maps.google.com/maps?q=jakarta&t=&z=13&ie=UTF8&iwloc=&output=embed" frameborder="0" scrolling="no" marginheight="0" marginwidth="0"></iframe>
                </div>
                <style>.mapouter{position:relative;text-align:right;height:300px;width:100%;}.gmap_canvas {overflow:hidden;background:none!important;height:300px;width:100%;}</style>
            </div>
        </div>
    </div>
</div>
@endsection