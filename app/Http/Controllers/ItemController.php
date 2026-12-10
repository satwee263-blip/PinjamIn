<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ItemController extends Controller
{
    /**
     * Katalog barang untuk Siswa.
     */
    public function catalog(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category');
        $availability = $request->query('availability');

        $categories = Category::orderBy('category_name')->get();

        $query = Item::with('category');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        if ($availability === 'available') {
            $query->where('stock', '>', 0);
        } elseif ($availability === 'out_of_stock') {
            $query->where('stock', '<=', 0);
        }

        $items = $query->latest()->paginate(12)->withQueryString();

        return view('student.items.index', compact('items', 'categories', 'search', 'categoryId', 'availability'));
    }

    /**
     * Detail barang untuk Siswa.
     */
    public function show($id)
    {
        $item = Item::with('category')->findOrFail($id);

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

        $query = Item::with('category');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        $items = $query->latest()->paginate(10)->withQueryString();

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
    public function adminShow($id)
    {
        $item = Item::with(['category', 'loanDetails.loan.user'])->findOrFail($id);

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
    public function adminEdit($id)
    {
        $item = Item::findOrFail($id);
        $categories = Category::orderBy('category_name')->get();

        return view('admin.items.edit', compact('item', 'categories'));
    }

    /**
     * Perbarui data barang oleh Admin.
     */
    public function adminUpdate(Request $request, $id)
    {
        $item = Item::findOrFail($id);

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
    public function adminDestroy($id)
    {
        $item = Item::findOrFail($id);

        if ($item->loanDetails()->count() > 0) {
            return redirect()->route('admin.items.index')
                ->with('error', 'Barang "' . $item->item_name . '" tidak dapat dihapus karena tercatat dalam transaksi peminjaman.');
        }

        if ($item->image && Storage::disk('public')->exists($item->image)) {
            Storage::disk('public')->delete($item->image);
        }

        $item->delete();

        return redirect()->route('admin.items.index')
            ->with('success', 'Barang berhasil dihapus dari inventaris.');
    }

    /**
     * Export data barang ke file Excel (.xlsx).
     */
    public function adminExportExcel(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category');

        $query = Item::with('category');

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('item_name', 'like', "%{$search}%")
                    ->orWhere('item_code', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if (! empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }

        $items = $query->latest()->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Barang');

        // Judul Laporan
        $sheet->setCellValue('A1', 'DATA INVENTARIS BARANG SEKOLAH - PINJAMIN');
        $sheet->mergeCells('A1:H1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->setCellValue('A2', 'Diekspor pada: ' . now()->translatedFormat('d F Y, H:i') . ' WIB');
        $sheet->mergeCells('A2:H2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Kolom
        $headers = ['No', 'Kode Barang / Barcode', 'Nama Barang', 'Kategori', 'Stok', 'Kondisi', 'Lokasi Penyimpanan', 'Deskripsi'];
        $colLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        foreach ($headers as $idx => $header) {
            $cell = $colLetters[$idx] . '4';
            $sheet->setCellValue($cell, $header);
        }

        $sheet->getStyle('A4:H4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '159B68']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(24);

        // Isi Data
        $row = 5;
        foreach ($items as $index => $item) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $item->item_code);
            $sheet->setCellValue('C' . $row, $item->item_name);
            $sheet->setCellValue('D' . $row, $item->category->category_name ?? '-');
            $sheet->setCellValue('E' . $row, $item->stock);
            $sheet->setCellValue('F' . $row, $item->condition);
            $sheet->setCellValue('G' . $row, $item->location);
            $sheet->setCellValue('H' . $row, $item->description ?? '-');

            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DCEBE5']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("E{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row++;
        }

        foreach ($colLetters as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'data-barang-pinjamin-' . date('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
