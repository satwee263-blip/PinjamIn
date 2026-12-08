<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanReturn;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    /**
     * Tampilkan daftar pengembalian dan peminjaman yang sedang aktif.
     */
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'active'); // 'active' (perlu dikembalikan) atau 'history' (sudah kembali)
        $search = $request->query('search');

        // Peminjaman aktif yang berstatus approved dan menunggu pengembalian
        $activeLoans = Loan::with(['user', 'loanDetails.item'])
            ->where('status', 'approved')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('nis', 'like', "%{$search}%");
                        })
                        ->orWhereHas('loanDetails.item', function ($iq) use ($search) {
                            $iq->where('item_name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('due_date', 'asc')
            ->paginate(10, ['*'], 'active_page')
            ->withQueryString();

        // Riwayat pengembalian barang yang sudah selesai dicatat
        $returnedRecords = LoanReturn::with(['loan.user', 'loan.loanDetails.item', 'receiver'])
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('id', 'like', "%{$search}%")
                        ->orWhere('condition', 'like', "%{$search}%")
                        ->orWhere('notes', 'like', "%{$search}%")
                        ->orWhereHas('loan.user', function ($uq) use ($search) {
                            $uq->where('name', 'like', "%{$search}%")
                                ->orWhere('nis', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('return_date')
            ->paginate(10, ['*'], 'history_page')
            ->withQueryString();

        return view('admin.returns.index', compact('activeLoans', 'returnedRecords', 'tab', 'search'));
    }

    /**
     * Form pencatatan pengembalian untuk pinjaman yang disetujui.
     */
    public function create(Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return redirect()->route('admin.returns.index')
                ->with('error', 'Hanya peminjaman dengan status "Disetujui" (aktif) yang dapat diproses pengembaliannya.');
        }

        if ($loan->return) {
            return redirect()->route('admin.returns.index')
                ->with('error', 'Peminjaman ini sudah memiliki catatan pengembalian.');
        }

        $loan->load(['user', 'loanDetails.item.category', 'approver']);

        return view('admin.returns.create', compact('loan'));
    }

    /**
     * Simpan proses pengembalian dan kembalikan stok barang ke inventaris.
     */
    public function store(Request $request, Loan $loan)
    {
        if ($loan->status !== 'approved') {
            return redirect()->route('admin.returns.index')
                ->with('error', 'Peminjaman ini bukan berstatus disetujui/aktif.');
        }

        $validated = $request->validate([
            'return_date' => ['required', 'date'],
            'condition' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'return_date.required' => 'Tanggal pengembalian barang wajib diisi.',
            'condition.required' => 'Kondisi barang saat kembali wajib dipilih.',
        ]);

        DB::beginTransaction();
        try {
            // Kunci row loan untuk mencegah double return submit
            $lockedLoan = Loan::where('id', $loan->id)->lockForUpdate()->first();

            if ($lockedLoan->status === 'returned' || $lockedLoan->return) {
                DB::rollBack();
                return redirect()->route('admin.returns.index')
                    ->with('error', 'Pengembalian untuk peminjaman ini sudah tercatat sebelumnya. Stok tidak ditambah ulang.');
            }

            // Kembalikan stok untuk setiap barang
            foreach ($lockedLoan->loanDetails as $detail) {
                $item = Item::where('id', $detail->item_id)->lockForUpdate()->first();
                if ($item) {
                    $item->increment('stock', $detail->quantity);
                }
            }

            // Buat record pengembalian
            $returnRecord = LoanReturn::create([
                'loan_id' => $lockedLoan->id,
                'received_by' => Auth::id(),
                'return_date' => $validated['return_date'],
                'condition' => $validated['condition'],
                'notes' => $validated['notes'] ?? null,
            ]);

            // Perbarui status peminjaman menjadi returned
            $lockedLoan->update([
                'status' => 'returned',
            ]);

            DB::commit();

            return redirect()->route('admin.returns.index', ['tab' => 'history'])
                ->with('success', 'Pengembalian barang untuk peminjaman #' . str_pad($loan->id, 4, '0', STR_PAD_LEFT) . ' berhasil dicatat dan stok telah dikembalikan!');
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan detail bukti pengembalian barang.
     */
    public function show(LoanReturn $returnRecord)
    {
        $returnRecord->load(['loan.user', 'loan.loanDetails.item.category', 'receiver']);

        return view('admin.returns.show', compact('returnRecord'));
    }
}

