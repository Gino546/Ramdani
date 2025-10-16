@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Edit Pakaian: **{{ $pakaian->nama_pakaian }}**</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.pakaian.update', $pakaian->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT') <div class="mb-3">
                            <label for="nama_pakaian" class="form-label">Nama Pakaian <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_pakaian') is-invalid @enderror" id="nama_pakaian" name="nama_pakaian" 
                                value="{{ old('nama_pakaian', $pakaian->nama_pakaian) }}" required>
                            @error('nama_pakaian')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="jenis" class="form-label">Jenis <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('jenis') is-invalid @enderror" id="jenis" name="jenis" value="{{ old('jenis', $pakaian->jenis) }}" required>
                            @error('jenis')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga (Rp) <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga', $pakaian->harga) }}" required>
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('deskripsi') is-invalid @enderror" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $pakaian->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Ganti Gambar Pakaian</label>
                            
                            @if($pakaian->gambar)
                                <div class="mb-2">
                                    <p class="mb-1 text-muted">Gambar Saat Ini:</p>
                                    <img src="{{ asset('storage/' . $pakaian->gambar) }}" class="img-thumbnail" style="max-height: 150px; object-fit: cover;">
                                </div>
                            @endif

                            <input class="form-control @error('gambar') is-invalid @enderror" type="file" id="gambar" name="gambar">
                            <div class="form-text">Pilih file baru untuk mengganti gambar. Max 2MB.</div>
                            @error('gambar')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr>
                        <button type="submit" class="btn btn-warning me-2">Update Data Pakaian</button>
                        <a href="{{ route('admin.pakaian.index') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>
        </div>
    </div> 
</div>
@endsection