<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar kategori barang.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Category::withCount('items');

        if (! empty($search)) {
            $query->where('category_name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $categories = $query->latest()->paginate(10)->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    /**
     * Simpan kategori baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:100', 'unique:categories,category_name'],
            'description' => ['nullable', 'string'],
        ], [
            'category_name.required' => 'Nama kategori wajib diisi.',
            'category_name.unique' => 'Nama kategori sudah ada.',
            'category_name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        Category::create($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori barang berhasil ditambahkan!');
    }

    /**
     * Perbarui data kategori.
     */
    public function update(Request $request, $id)
    {
        $category = Category::findOrFail($id);

        $validated = $request->validate([
            'category_name' => ['required', 'string', 'max:100', 'unique:categories,category_name,' . $category->id],
            'description' => ['nullable', 'string'],
        ], [
            'category_name.required' => 'Nama kategori wajib diisi.',
            'category_name.unique' => 'Nama kategori sudah digunakan oleh kategori lain.',
            'category_name.max' => 'Nama kategori maksimal 100 karakter.',
        ]);

        $category->update($validated);

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori barang berhasil diperbarui!');
    }

    /**
     * Hapus kategori barang.
     */
    public function destroy($id)
    {
        $category = Category::findOrFail($id);

        // Cegah penghapusan jika kategori masih memiliki relasi barang
        if ($category->items()->count() > 0) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Kategori "' . $category->category_name . '" tidak dapat dihapus karena masih digunakan oleh ' . $category->items()->count() . ' barang.');
        }

        $category->delete();

        return redirect()->route('admin.categories.index')
            ->with('success', 'Kategori barang berhasil dihapus.');
    }
}
