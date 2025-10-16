@extends('layouts.app') 

@section('title', 'Visi & Misi Kami')

@section('content')
<div class="container py-5">
    <h1 class="text-center mb-5">Visi & Misi Toko Pakaian</h1>
    
    {{-- Bagian Visi --}}
    <section id="visi" class="mb-5">
        <h2 class="text-primary mb-3">Visi Kami 🌟</h2>
        <div class="card shadow-sm p-4">
            <p class="lead">
                Menjadi toko pakaian terdepan dan terpercaya yang menginspirasi setiap individu untuk mengekspresikan diri 
                melalui fesyen berkualitas tinggi dan berkelanjutan.
            </p>
        </div>
    </section>

    <hr>
    
    {{-- Bagian Misi --}}
    <section id="misi">
        <h2 class="text-success mb-3">Misi Kami ✅</h2>
        <div class="row">
            {{-- Misi 1 --}}
            <div class="col-md-4 mb-4">
                <div class="card h-100 p-3 border-success">
                    <h5 class="card-title">1. Kualitas Terbaik</h5>
                    <p class="card-text">
                        Menyediakan koleksi pakaian dengan kualitas bahan premium dan jahitan yang teliti, memastikan kepuasan dan daya tahan produk bagi pelanggan.
                    </p>
                </div>
            </div>
            
            {{-- Misi 2 --}}
            <div class="col-md-4 mb-4">
                <div class="card h-100 p-3 border-success">
                    <h5 class="card-title">2. Inovasi & Tren</h5>
                    <p class="card-text">
                        Selalu mengikuti dan menciptakan tren fesyen terkini, menawarkan desain yang inovatif dan relevan untuk semua segmen pasar.
                    </p>
                </div>
            </div>
            
            {{-- Misi 3 --}}
            <div class="col-md-4 mb-4">
                <div class="card h-100 p-3 border-success">
                    <h5 class="card-title">3. Pelayanan Pelanggan</h5>
                    <p class="card-text">
                        Memberikan pengalaman belanja yang luar biasa melalui pelayanan yang ramah, profesional, dan personal, baik secara daring maupun luring.
                    </p>
                </div>
            </div>

            {{-- Misi 4 (Tambahan, bisa opsional) --}}
            <div class="col-md-12 mt-3">
                <div class="card p-3 bg-light text-center">
                    <p class="mb-0">
                        *Kami juga berkomitmen untuk menerapkan prinsip keberlanjutan (sustainability) dalam rantai pasok dan produksi kami.
                    </p>
                </div>
            </div>
        </div>
    </section>
    
</div>
@endsection

@push('styles')
{{-- Anda bisa menambahkan CSS khusus di sini, misalnya untuk font atau warna --}}
<style>
    .text-primary { color: #007bff !important; } /* Biru untuk Visi */
    .text-success { color: #28a745 !important; } /* Hijau untuk Misi */
</style>
@endpush