<?php

// Namespace controller kategori
// Menandakan file ini adalah controller di folder App\Http\Controllers
namespace App\Http\Controllers;

// Import model Category untuk akses tabel categories di database
use App\Models\Category;

// Import Request untuk mengambil data dari form (input user)
use Illuminate\Http\Request;

// Controller untuk mengelola fitur Category (CRUD)
class CategoryController extends Controller
{
    /**
     * Menampilkan halaman daftar kategori
     */
    public function index()
    {
        // Mengambil semua data kategori dari database
        // Diurutkan dari data terbaru
        $categories = Category::latest()->get();

        // Mengirim data categories ke view categories.index
        return view('categories.index', compact('categories'));
    }

    /**
     * Menyimpan data kategori baru
     */
    public function store(Request $request)
    {
        // Validasi input dari form
        // name dan type wajib diisi
        $request->validate([
            'name' => 'required',
            'type' => 'required'
        ]);

        // Menyimpan data kategori ke database
        // $request->all() mengambil semua input dari form
        Category::create($request->all());

        // Kembali ke halaman sebelumnya setelah data disimpan
        return redirect()->back();
    }

    /**
     * Mengupdate data kategori
     */
    public function update(Request $request, Category $category)
    {
        // Mengupdate data kategori berdasarkan ID yang dipilih
        // Data diambil dari input form
        $category->update($request->all());

        // Kembali ke halaman sebelumnya setelah update
        return redirect()->back();
    }

    /**
     * Menghapus data kategori
     */
    public function destroy(Category $category)
    {
        // Menghapus data kategori dari database
        $category->delete();

        // Kembali ke halaman sebelumnya setelah data dihapus
        return redirect()->back();
    }
}
