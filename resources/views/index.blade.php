@extends('layouts.app') // Menggunakan master layout [cite: 247]

@section('content')
<div class="container mt-4">
    <h2>Manajemen Data Pakaian</h2>
    
    @if(session()->has('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('admin.pakaian.create') }}" class="btn btn-primary mb-3">Tambah Pakaian Baru</a>

    <div class="table-responsive">
        <table class="table table-striped">
            <thead>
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
                                <img src="{{ asset('storage/' . $item->gambar) }}" alt="{{ $item->nama_pakaian }}" style="width: 50px; height: 50px; object-fit: cover;">
                            @else
                                N/A
                            @endif
                        </td>
                        <td>{{ $item->nama_pakaian }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ route('admin.pakaian.edit', $item->slug) }}" class="btn btn-sm btn-warning">Edit</a>
                            
                            <form action="{{ route('admin.pakaian.destroy', $item->slug) }}" method="POST" class="d-inline">
                                @csrf 
                                @method('DELETE') // Memberitahu Laravel bahwa ini adalah request DELETE [cite: 239]
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data pakaian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-center">
        {{ $pakaian->links() }}
    </div>
</div>
@endsection