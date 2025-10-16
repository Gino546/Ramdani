<?php

namespace App\Http\Controllers;

use App\Models\Pakaian; // Import Model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminPakaianController extends Controller
{
    /**
     * Menampilkan daftar pakaian dengan paginasi. (READ)
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Mengubah $Pakaian menjadi $pakaian untuk konsistensi casing (menggunakan 'p' kecil)
        $pakaian = Pakaian::paginate(10); 
        
        // Mengirimkan tampilan di folder admin.pakaian.index dan membawa variabel $pakaian
        return view('admin.pakaian.index', compact('pakaian')); 
    }

    /**
     * Menampilkan form untuk menambah data pakaian baru. (CREATE)
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('admin.pakaian.create'); // Mengembalikan tampilan form
    }

    /**
     * Menyimpan data pakaian baru ke database. (STORE)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request) 
    {
        // Validasi data
        $validatedData = $request->validate([
            'nama_pakaian' => 'required|max:255',
            'jenis' => 'required',
            'harga' => 'required|integer',
            'deskripsi' => 'required',
            'gambar' => 'image|file|max:2048' 
        ]);

        // Handle Upload Gambar
        if ($request->file('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')->store('pakaian-gambar', 'public');
        }

        // Buat Slug unik
        $validatedData['slug'] = Str::slug($validatedData['nama_pakaian'] . '-' . now()->timestamp);

        Pakaian::create($validatedData); // Create item di database

        // Redirect ke index dengan pesan sukses
        return redirect()->route('admin.pakaian.index')->with('success', 'Data Pakaian berhasil ditambahkan!');
    }

    /**
     * Menampilkan form untuk mengedit data pakaian tertentu. (EDIT)
     *
     * @param  \App\Models\Pakaian  $pakaian
     * @return \Illuminate\View\View
     */
     public function edit(Pakaian $pakaian)
    {
        // Parameter $pakaian otomatis di-resolve oleh Laravel
        // (Route Model Binding), jadi $pakaian berisi data yang sudah ditemukan.
        
        // Cek jika data tidak ditemukan (walaupun jarang terjadi jika menggunakan Route Model Binding)
        if (!$pakaian) {
            return redirect()->route('admin.pakaian.index')->with('error', 'Data pakaian tidak ditemukan!');
        }
        
        // Arahkan ke view 'admin.pakaian.edit' dan kirimkan data $pakaian
        return view('admin.pakaian.edit', compact('pakaian'));
    }
    public function update(Request $request, Pakaian $pakaian)
    {
        $rules = [
            'nama_pakaian' => 'required|max:255',
            'jenis' => 'required',
            'harga' => 'required|integer',
            'deskripsi' => 'required',
            'gambar' => 'image|file|max:2048' // Tidak ada required pada gambar
        ];

        $validatedData = $request->validate($rules); // Menjalankan proses validasi

        // Handle Update Slug: Hanya perbarui jika nama pakaian berubah
        if ($request->nama_pakaian !== $pakaian->nama_pakaian) {
            $validatedData['slug'] = Str::slug($validatedData['nama_pakaian'] . '-' . now()->timestamp);
        } else {
            // Jaga slug lama jika nama pakaian tidak berubah
            $validatedData['slug'] = $pakaian->slug;
        }

        // Handle Update Gambar
        if ($request->file('gambar')) {
            // Hapus gambar lama jika ada
            if ($pakaian->gambar) {
                Storage::disk('public')->delete($pakaian->gambar); 
            }
            // Simpan gambar baru
            $validatedData['gambar'] = $request->file('gambar')->store('pakaian-gambar', 'public'); 
        }

        // Penting: Pastikan Anda tidak secara tidak sengaja menimpa kolom 'gambar' jika tidak ada file baru di-upload.
        // Karena 'gambar' tidak ada di $rules (tidak required), jika tidak ada file baru, validatedData tidak memiliki key 'gambar'.
        // Ini adalah perilaku yang benar, tapi perlu dipastikan kolom 'gambar' di database tidak terhapus.
        // Karena Anda menggunakan $pakaian->update($validatedData), kolom yang tidak ada di $validatedData akan diabaikan,
        // sehingga kolom 'gambar' lama akan tetap utuh jika tidak ada file baru diupload. Ini sudah benar.

        $pakaian->update($validatedData); // Memperbarui data item di database

        // Redirect kembali ke halaman index dengan pesan sukses
        return redirect()->route('admin.pakaian.index')->with('success', 'Data Pakaian berhasil diperbarui!');
    }

    /** 
     * Menghapus data pakaian dan file gambar terkait. (DESTROY)
     *
     * @param  \App\Models\Pakaian  $pakaian
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Pakaian $pakaian)
    {
        try {
            // Hapus data dari database
            $pakaian->delete();
            
            // Redirect kembali ke halaman daftar dengan pesan sukses
            return redirect()->route('admin.pakaian.index')->with('success', 'Data pakaian berhasil dihapus.');
            
        } catch (\Exception $e) {
            // Tangani error saat penghapusan, misalnya karena Foreign Key Constraint
            return redirect()->route('admin.pakaian.index')->with('error', 'Gagal menghapus data pakaian: ' . $e->getMessage());
        }
    }
}