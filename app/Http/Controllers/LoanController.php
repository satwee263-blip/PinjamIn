<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    /**
     * Form pengajuan peminjaman barang oleh Siswa.
     */
    public function create(Request $request)
    {
        $selectedItemId = $request->query('item_id');
        $selectedItem = $selectedItemId ? Item::with('category')->find($selectedItemId) : null;

        // Ambil barang yang memiliki stok > 0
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

        $loans = Loan::with(['loanDetails.item.category', 'approver', 'return'])
            ->where('user_id', $user->id)
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($startDate, function ($query, $startDate) {
                return $query->whereDate('loan_date', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                return $query->whereDate('loan_date', '<=', $endDate);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                        ->orWhere('purpose', 'like', "%{$search}%")
                        ->orWhereHas('loanDetails.item', function ($iq) use ($search) {
                            $iq->where('item_name', 'like', "%{$search}%")
                                ->orWhere('item_code', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('student.history.index', compact('loans', 'status', 'startDate', 'endDate', 'search'));
    }

    /**
     * Detail peminjaman untuk Siswa.
     */
    public function studentShow(Loan $loan)
    {
        // Pastikan siswa hanya dapat melihat pengajuan miliknya sendiri
        if ($loan->user_id !== Auth::id()) {
            abort(403, 'Anda tidak berhak melihat rincian peminjaman siswa lain.');
        }

        $loan->load(['loanDetails.item.category', 'approver', 'return.receiver']);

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

        $loans = Loan::with(['user', 'loanDetails.item.category', 'approver', 'return'])
            ->when($status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->when($startDate, function ($query, $startDate) {
                return $query->whereDate('loan_date', '>=', $startDate);
            })
            ->when($endDate, function ($query, $endDate) {
                return $query->whereDate('loan_date', '<=', $endDate);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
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
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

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
    public function adminShow(Loan $loan)
    {
        $loan->load(['user', 'loanDetails.item.category', 'approver', 'return.receiver']);

        return view('admin.loans.show', compact('loan'));
    }

    /**
     * Persetujuan pengajuan peminjaman oleh Admin (dengan Transaction & Lock).
     */
    public function approve(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status "Menunggu" (pending) yang dapat disetujui.');
        }

        DB::beginTransaction();
        try {
            // Ambil rincian barang peminjaman
            $details = $loan->loanDetails;

            foreach ($details as $detail) {
                // Lock row barang untuk mencegah race condition pengurangan stok
                $item = Item::where('id', $detail->item_id)->lockForUpdate()->first();

                if (!$item || $item->stock < $detail->quantity) {
                    DB::rollBack();
                    return back()->with('error', 'Persetujuan gagal! Stok untuk barang "' . ($item->item_name ?? 'Item') . '" tidak mencukupi (sisa: ' . ($item->stock ?? 0) . ', diminta: ' . $detail->quantity . ').');
                }

                // Kurangi stok barang
                $item->decrement('stock', $detail->quantity);
            }

            // Update status peminjaman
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
    public function reject(Request $request, Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return back()->with('error', 'Hanya pengajuan dengan status "Menunggu" (pending) yang dapat ditolak.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        DB::beginTransaction();
        try {
            $notes = $validated['reason'] ? ' (Catatan: ' . $validated['reason'] . ')' : '';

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

        $query = Loan::with(['user', 'loanDetails.item.category', 'approver', 'return.receiver'])
            ->when($status, function ($q, $status) {
                return $q->where('status', $status);
            })
            ->when($startDate, function ($q, $startDate) {
                return $q->whereDate('loan_date', '>=', $startDate);
            })
            ->when($endDate, function ($q, $endDate) {
                return $q->whereDate('loan_date', '<=', $endDate);
            })
            ->latest();

        $loans = $query->paginate(15)->withQueryString();

        // Rekapitulasi metrik untuk filter terpilih
        $totalLoans = (clone $query)->count();
        $totalItemsBorrowed = LoanDetail::whereIn('loan_id', (clone $query)->pluck('id'))->sum('quantity');

        return view('admin.reports.index', compact('loans', 'status', 'startDate', 'endDate', 'totalLoans', 'totalItemsBorrowed'));
    }
}

