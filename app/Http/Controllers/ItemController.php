<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ItemController extends Controller
{
    /**
     * Katalog barang untuk Siswa.
     */
    public function catalog(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category');
        $availability = $request->query('availability'); // 'available', 'out_of_stock', 'all'

        $categories = Category::orderBy('category_name')->get();

        $items = Item::with('category')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('item_name', 'like', "%{$search}%")
                        ->orWhere('item_code', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->when($availability === 'available', function ($query) {
                return $query->where('stock', '>', 0);
            })
            ->when($availability === 'out_of_stock', function ($query) {
                return $query->where('stock', '<=', 0);
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('student.items.index', compact('items', 'categories', 'search', 'categoryId', 'availability'));
    }

    /**
     * Detail barang untuk Siswa.
     */
    public function show(Item $item)
    {
        $item->load('category');

        $relatedItems = Item::with('category')
            ->where('category_id', $item->category_id)
            ->where('id', '!=', $item->id)
            ->where('stock', '>', 0)
            ->take(3)
            ->get();

        return view('student.items.show', compact('item', 'relatedItems'));
    }

    /**
     * Daftar barang untuk Admin (CRUD).
     */
    public function adminIndex(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category');

        $categories = Category::orderBy('category_name')->get();

        $items = Item::with('category')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('item_name', 'like', "%{$search}%")
                        ->orWhere('item_code', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.items.index', compact('items', 'categories', 'search', 'categoryId'));
    }

    /**
     * Form tambah barang baru untuk Admin.
     */
    public function adminCreate()
    {
        $categories = Category::orderBy('category_name')->get();
        return view('admin.items.create', compact('categories'));
    }

    /**
     * Simpan barang baru oleh Admin.
     */
    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'item_name' => ['required', 'string', 'max:100'],
            'item_code' => ['required', 'string', 'max:50', 'unique:items,item_code'],
            'stock' => ['required', 'integer', 'min:0'],
            'condition' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Pilih kategori barang.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'item_name.required' => 'Nama barang wajib diisi.',
            'item_code.required' => 'Kode barang wajib diisi.',
            'item_code.unique' => 'Kode barang sudah digunakan. Gunakan kode lain.',
            'stock.required' => 'Jumlah stok barang wajib diisi.',
            'stock.min' => 'Stok tidak boleh bernilai negatif.',
            'condition.required' => 'Kondisi barang wajib dipilih.',
            'location.required' => 'Lokasi penyimpanan barang wajib diisi.',
            'image.image' => 'File yang diupload harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('items', 'public');
            $validated['image'] = $imagePath;
        }

        Item::create($validated);

        return redirect()->route('admin.items.index')
            ->with('success', 'Barang baru berhasil ditambahkan ke inventaris!');
    }

    /**
     * Tampilkan detail barang untuk Admin.
     */
    public function adminShow(Item $item)
    {
        $item->load(['category', 'loanDetails.loan.user']);

        // Riwayat peminjaman untuk barang ini
        $loanHistory = $item->loanDetails()
            ->with(['loan.user', 'loan.return'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.items.show', compact('item', 'loanHistory'));
    }

    /**
     * Form edit barang untuk Admin.
     */
    public function adminEdit(Item $item)
    {
        $categories = Category::orderBy('category_name')->get();
        return view('admin.items.edit', compact('item', 'categories'));
    }

    /**
     * Perbarui data barang oleh Admin.
     */
    public function adminUpdate(Request $request, Item $item)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'item_name' => ['required', 'string', 'max:100'],
            'item_code' => ['required', 'string', 'max:50', 'unique:items,item_code,' . $item->id],
            'stock' => ['required', 'integer', 'min:0'],
            'condition' => ['required', 'string', 'max:50'],
            'location' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'category_id.required' => 'Pilih kategori barang.',
            'item_name.required' => 'Nama barang wajib diisi.',
            'item_code.required' => 'Kode barang wajib diisi.',
            'item_code.unique' => 'Kode barang sudah digunakan.',
            'stock.required' => 'Jumlah stok barang wajib diisi.',
            'condition.required' => 'Kondisi barang wajib dipilih.',
            'location.required' => 'Lokasi penyimpanan barang wajib diisi.',
            'image.image' => 'File yang diupload harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama jika ada
            if ($item->image && Storage::disk('public')->exists($item->image)) {
                Storage::disk('public')->delete($item->image);
            }
            $imagePath = $request->file('image')->store('items', 'public');
            $validated['image'] = $imagePath;
        }

        $item->update($validated);

        return redirect()->route('admin.items.index')
            ->with('success', 'Data barang "' . $item->item_name . '" berhasil diperbarui!');
    }

    /**
     * Hapus barang oleh Admin.
     */
    public function adminDestroy(Item $item)
    {
        // Cegah penghapusan jika barang sudah memiliki riwayat peminjaman
        if ($item->loanDetails()->count() > 0) {
            return redirect()->route('admin.items.index')
                ->with('error', 'Barang "' . $item->item_name . '" tidak dapat dihapus karena tercatat dalam transaksi peminjaman.');
        }

        // Hapus file gambar jika ada
        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('admin.items.index')
            ->with('success', 'Barang berhasil dihapus dari inventaris.');
    }
}

