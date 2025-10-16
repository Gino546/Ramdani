@extends('layouts.app')

@section('content')
<div class="container text-center">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Selamat Datang di Toko Pakaian</h1>
            <p class="col-md-8 fs-4 mx-auto">Toko online sederhana berbasis Laravel dan Bootstrap. Silahkan kunjungi halaman **Admin CRUD** untuk mencoba fungsionalitas CRUD.</p>
            <a href="{{ route('admin.pakaian.index') }}" class="btn btn-primary btn-lg" type="button">Mulai Kelola Data Pakaian</a>
        </div>
    </div>
</div>
@endsection