@extends('layouts.app') 

@section('content')
<div class="container mt-5">
    <h2>Manajemen Data Pakaian (CRUD)</h2>
    <p class="text-muted">Kelola data produk pakaian Anda.</p>
    
    @if(session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.pakaian.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> Tambah Pakaian Baru
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Gambar</th>
                            <th>Nama Pakaian</th>
                            <th>Jenis</th>
                            <th>Harga</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pakaian as $item)
                            <tr>
                                <td>
                                    @if($item->gambar)
                                        <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_pakaian }}" class="rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    @else
                                        <span class="text-muted">Tidak Ada Gambar</span>
                                    @endif
                                </td>
                                <td>{{ $item->nama_pakaian }}</td>
                                <td>{{ $item->jenis }}</td>
                                <td>**Rp {{ number_format($item->harga, 0, ',', '.') }}**</td>
                                <td>
                                    <a href="{{ route('admin.pakaian.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                     <form action="{{ route('admin.pakaian.destroy', $item->id) }}" method="POST" class="d-inline">
                                      @csrf
                                       @method('DELETE')
                                     <button class="btn btn-sm btn-danger">Hapus</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <p class="text-muted mb-0">Belum ada data pakaian yang tercatat.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-3">
                {{ $pakaian->links() }}
            </div>
        </div>
    </div>
</div>
@endsection