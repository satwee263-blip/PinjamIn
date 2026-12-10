<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class LoanController extends Controller
{
    /**
     * Form pengajuan peminjaman barang oleh Siswa.
     */
    public function create(Request $request)
    {
        $selectedItemId = $request->query('item_id');
        $selectedItem = $selectedItemId ? Item::with('category')->find($selectedItemId) : null;

        $availableItems = Item::with('category')
            ->where('stock', '>', 0)
            ->orderBy('item_name')
            ->get();

        return view('student.loans.create', compact('availableItems', 'selectedItem', 'selectedItemId'));
    }

    /**
     * Simpan pengajuan peminjaman baru oleh Siswa.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'item_id' => ['required', 'exists:items,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'loan_date' => ['required', 'date', 'after_or_equal:today'],
            'due_date' => ['required', 'date', 'after_or_equal:loan_date'],
            'purpose' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'item_id.required' => 'Pilih barang yang ingin dipinjam.',
            'item_id.exists' => 'Barang yang dipilih tidak valid.',
            'quantity.required' => 'Jumlah barang wajib diisi.',
            'quantity.min' => 'Jumlah barang yang dipinjam minimal 1.',
            'loan_date.required' => 'Tanggal peminjaman wajib diisi.',
            'loan_date.after_or_equal' => 'Tanggal peminjaman tidak boleh tanggal yang sudah lewat.',
            'due_date.required' => 'Tanggal rencana pengembalian wajib diisi.',
            'due_date.after_or_equal' => 'Tanggal pengembalian tidak boleh sebelum tanggal peminjaman.',
            'purpose.required' => 'Keperluan peminjaman wajib diisi.',
            'purpose.min' => 'Jelaskan keperluan peminjaman minimal 5 karakter.',
        ]);

        $item = Item::findOrFail($validated['item_id']);

        if ($item->stock < $validated['quantity']) {
            return back()->withInput()->withErrors([
                'quantity' => 'Stok barang tidak mencukupi. Stok tersedia saat ini: ' . $item->stock . ' unit.',
            ]);
        }

        DB::beginTransaction();
        try {
            $loan = Loan::create([
                'user_id' => Auth::id(),
                'approved_by' => null,
                'loan_date' => $validated['loan_date'],
                'due_date' => $validated['due_date'],
                'status' => 'pending',
                'purpose' => $validated['purpose'],
            ]);

            LoanDetail::create([
                'loan_id' => $loan->id,
                'item_id' => $item->id,
                'quantity' => $validated['quantity'],
            ]);

            DB::commit();

            return redirect()->route('student.loans.history')
                ->with('success', 'Pengajuan peminjaman berhasil dikirim! Silakan menunggu persetujuan admin.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Terjadi kesalahan sistem saat membuat pengajuan: ' . $e->getMessage());
        }
    }

    /**
     * Riwayat peminjaman untuk Siswa.
     */
    public function studentHistory(Request $request)
    {
        $user = Auth::user();
        $status = $request->query('status');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $search = $request->query('search');

        $query = Loan::with(['loanDetails.item.category', 'approver', 'return'])
            ->where('user_id', $user->id);

        if (! empty($status)) {
            $query->where('status', $status);
        }

        if (! empty($startDate)) {
            $query->whereDate('loan_date', '>=', $startDate);
        }

        if (! empty($endDate)) {
            $query->whereDate('loan_date', '<=', $endDate);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhereHas('loanDetails.item', function ($iq) use ($search) {
                        $iq->where('item_name', 'like', "%{$search}%")
                            ->orWhere('item_code', 'like', "%{$search}%");
                    });
            });
        }

        $loans = $query->latest()->paginate(10)->withQueryString();

        return view('student.history.index', compact('loans', 'status', 'startDate', 'endDate', 'search'));
    }

    /**
     * Detail peminjaman untuk Siswa.
     */
    public function studentShow($id)
    {
        $loan = Loan::with(['loanDetails.item.category', 'approver', 'return.receiver'])->findOrFail($id);

        // Pastikan siswa hanya dapat melihat pengajuan miliknya sendiri
        if ($loan->user_id !== Auth::id()) {
            return redirect()->route('student.loans.history')
                ->with('error', 'Anda tidak memiliki izin akses untuk melihat peminjaman siswa lain.');
        }

        return view('student.loans.show', compact('loan'));
    }

    /**
     * Seluruh pengajuan peminjaman untuk Admin.
     */
    public function adminIndex(Request $request)
    {
        $status = $request->query('status');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $search = $request->query('search');

        $query = Loan::with(['user', 'loanDetails.item.category', 'approver', 'return']);

        if (! empty($status)) {
            $query->where('status', $status);
        }

        if (! empty($startDate)) {
            $query->whereDate('loan_date', '>=', $startDate);
        }

        if (! empty($endDate)) {
            $query->whereDate('loan_date', '<=', $endDate);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%");
                    })
                    ->orWhereHas('loanDetails.item', function ($iq) use ($search) {
                        $iq->where('item_name', 'like', "%{$search}%")
                            ->orWhere('item_code', 'like', "%{$search}%");
                    });
            });
        }

        $loans = $query->latest()->paginate(12); 

        $counts = [
            'all' => Loan::count(),
            'pending' => Loan::where('status', 'pending')->count(),
            'approved' => Loan::where('status', 'approved')->count(),
            'returned' => Loan::where('status', 'returned')->count(),
            'rejected' => Loan::where('status', 'rejected')->count(),
        ];

        return view('admin.loans.index', compact('loans', 'status', 'startDate', 'endDate', 'search', 'counts'));
    }

    /**
     * Detail peminjaman untuk Admin.
     */
    public function adminShow($id)
    {
        $loan = Loan::with(['user', 'loanDetails.item.category', 'approver', 'return.receiver'])->findOrFail($id);

        return view('admin.loans.show', compact('loan'));
    }

    /**
     * Persetujuan pengajuan peminjaman oleh Admin (dengan Transaction & Lock).
     */
    public function approve($id)
    {
        $loan = Loan::with('loanDetails')->findOrFail($id);

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status "Menunggu" (pending) yang dapat disetujui.');
        }

        DB::beginTransaction();
        try {
            foreach ($loan->loanDetails as $detail) {
                // Lock row barang untuk mencegah race condition pengurangan stok
                $item = Item::where('id', $detail->item_id)->lockForUpdate()->first();

                if (! $item || $item->stock < $detail->quantity) {
                    DB::rollBack();

                    return back()->with('error', 'Persetujuan gagal! Stok untuk barang "' . ($item->item_name ?? 'Item') . '" tidak mencukupi (sisa: ' . ($item->stock ?? 0) . ', diminta: ' . $detail->quantity . ').');
                }

                $item->decrement('stock', $detail->quantity);
            }

            $loan->update([
                'status' => 'approved',
                'approved_by' => Auth::id(),
            ]);

            DB::commit();

            return back()->with('success', 'Pengajuan peminjaman #' . str_pad($loan->id, 4, '0', STR_PAD_LEFT) . ' berhasil disetujui dan stok barang telah dikurangi.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses persetujuan: ' . $e->getMessage());
        }
    }

    /**
     * Penolakan pengajuan peminjaman oleh Admin.
     */
    public function reject(Request $request, $id)
    {
        $loan = Loan::findOrFail($id);

        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status "Menunggu" (pending) yang dapat ditolak.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        DB::beginTransaction();
        try {
            $notes = ! empty($validated['reason']) ? ' (Catatan: ' . $validated['reason'] . ')' : '';

            $loan->update([
                'status' => 'rejected',
                'approved_by' => Auth::id(),
                'purpose' => $loan->purpose . $notes,
            ]);

            DB::commit();

            return back()->with('success', 'Pengajuan peminjaman #' . str_pad($loan->id, 4, '0', STR_PAD_LEFT) . ' telah ditolak.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->with('error', 'Gagal memproses penolakan: ' . $e->getMessage());
        }
    }

    /**
     * Laporan peminjaman untuk Admin.
     */
    public function adminReport(Request $request)
    {
        $status = $request->query('status');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $query = Loan::with(['user', 'loanDetails.item.category', 'approver', 'return.receiver']);

        if (! empty($status)) {
            $query->where('status', $status);
        }

        if (! empty($startDate)) {
            $query->whereDate('loan_date', '>=', $startDate);
        }

        if (! empty($endDate)) {
            $query->whereDate('loan_date', '<=', $endDate);
        }

        $totalLoans = (clone $query)->count();
        $totalItemsBorrowed = LoanDetail::whereIn('loan_id', (clone $query)->pluck('id'))->sum('quantity');

        $loans = $query->latest()->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('loans', 'status', 'startDate', 'endDate', 'totalLoans', 'totalItemsBorrowed'));
    }

    /**
     * Export data peminjaman ke file Excel (.xlsx).
     */
    public function adminExportExcel(Request $request)
    {
        $status = $request->query('status');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $search = $request->query('search');

        $query = Loan::with(['user', 'loanDetails.item.category', 'approver', 'return.receiver']);

        if (! empty($status)) {
            $query->where('status', $status);
        }

        if (! empty($startDate)) {
            $query->whereDate('loan_date', '>=', $startDate);
        }

        if (! empty($endDate)) {
            $query->whereDate('loan_date', '<=', $endDate);
        }

        if (! empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('purpose', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('nis', 'like', "%{$search}%");
                    })
                    ->orWhereHas('loanDetails.item', function ($iq) use ($search) {
                        $iq->where('item_name', 'like', "%{$search}%")
                            ->orWhere('item_code', 'like', "%{$search}%");
                    });
            });
        }

        $loans = $query->latest()->get();

        $spreadsheet = new Spreadsheet;
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Peminjaman');

        // Judul Laporan
        $sheet->setCellValue('A1', 'LAPORAN DATA PEMINJAMAN BARANG SEKOLAH - PINJAMIN');
        $sheet->mergeCells('A1:K1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $periodeText = 'Periode: ' . ($startDate ?: 'Awal') . ' s/d ' . ($endDate ?: 'Sekarang');
        if (! empty($status)) {
            $periodeText .= ' | Status: ' . strtoupper($status);
        }
        $sheet->setCellValue('A2', $periodeText);
        $sheet->mergeCells('A2:K2');
        $sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        // Header Kolom
        $headers = [
            'No',
            'No. Peminjaman',
            'Nama Peminjam',
            'NIS',
            'Barang & Jumlah',
            'Tanggal Pinjam',
            'Batas Kembali',
            'Status',
            'Tanggal Kembali',
            'Petugas Verifikator',
            'Keperluan',
        ];
        $colLetters = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H', 'I', 'J', 'K'];

        foreach ($headers as $idx => $header) {
            $sheet->setCellValue($colLetters[$idx] . '4', $header);
        }

        $sheet->getStyle('A4:K4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '159B68']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'CCCCCC']]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(24);

        $statusLabels = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui (Dipinjam)',
            'returned' => 'Sudah Dikembalikan',
            'rejected' => 'Ditolak',
        ];

        $row = 5;
        foreach ($loans as $index => $loan) {
            $itemsList = $loan->loanDetails->map(function ($detail) {
                $name = $detail->item->item_name ?? 'Barang';
                $code = $detail->item->item_code ?? '-';

                return "{$name} [{$code}] ({$detail->quantity} unit)";
            })->implode(', ');

            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, '#' . str_pad($loan->id, 4, '0', STR_PAD_LEFT));
            $sheet->setCellValue('C' . $row, $loan->user->name ?? '-');
            $sheet->setCellValue('D' . $row, $loan->user->nis ?? '-');
            $sheet->setCellValue('E' . $row, $itemsList ?: '-');
            $sheet->setCellValue('F' . $row, $loan->loan_date ? $loan->loan_date->format('d-m-Y') : '-');
            $sheet->setCellValue('G' . $row, $loan->due_date ? $loan->due_date->format('d-m-Y') : '-');
            $sheet->setCellValue('H' . $row, $statusLabels[$loan->status] ?? $loan->status);
            $sheet->setCellValue('I' . $row, $loan->return && $loan->return->return_date ? $loan->return->return_date->format('d-m-Y') : '-');
            $sheet->setCellValue('J' . $row, $loan->approver->name ?? '-');
            $sheet->setCellValue('K' . $row, $loan->purpose);

            $sheet->getStyle("A{$row}:K{$row}")->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DCEBE5']]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
            $sheet->getStyle("A{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("B{$row}")->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $row++;
        }

        foreach ($colLetters as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $filename = 'data-peminjaman-pinjamin-' . date('Y-m-d') . '.xlsx';

        return response()->streamDownload(function () use ($spreadsheet) {
            $writer = new Xlsx($spreadsheet);
            $writer->save('php://output');
        }, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
