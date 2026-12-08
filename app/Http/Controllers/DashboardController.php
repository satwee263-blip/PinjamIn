<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use App\Models\Loan;
use App\Models\LoanReturn;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Dashboard untuk Siswa.
     */
    public function studentDashboard()
    {
        $user = Auth::user();

        $totalLoans = Loan::where('user_id', $user->id)->count();
        $pendingLoans = Loan::where('user_id', $user->id)->where('status', 'pending')->count();
        $approvedLoans = Loan::where('user_id', $user->id)->where('status', 'approved')->count();
        $returnedLoans = Loan::where('user_id', $user->id)->where('status', 'returned')->count();

        // Barang yang harus segera dikembalikan (status approved, diurutkan tanggal batas kembali)
        $dueSoonLoans = Loan::with(['loanDetails.item'])
            ->where('user_id', $user->id)
            ->where('status', 'approved')
            ->orderBy('due_date', 'asc')
            ->get();

        // Riwayat peminjaman terbaru
        $recentLoans = Loan::with(['loanDetails.item', 'approver', 'return'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        // Katalog cuplikan barang tersedia
        $featuredItems = Item::with('category')
            ->where('stock', '>', 0)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('student.dashboard.index', compact(
            'user',
            'totalLoans',
            'pendingLoans',
            'approvedLoans',
            'returnedLoans',
            'dueSoonLoans',
            'recentLoans',
            'featuredItems'
        ));
    }

    /**
     * Dashboard untuk Admin.
     */
    public function adminDashboard()
    {
        $totalItems = Item::count();
        $totalCategories = Category::count();
        $totalStudents = User::where('role', 'siswa')->count();
        $totalLoans = Loan::count();

        $pendingLoansCount = Loan::where('status', 'pending')->count();
        $activeLoansCount = Loan::where('status', 'approved')->count();
        $returnedLoansCount = Loan::where('status', 'returned')->count();
        $rejectedLoansCount = Loan::where('status', 'rejected')->count();

        // Pengajuan terbaru (terutama pending yang butuh review admin)
        $recentApplications = Loan::with(['user', 'loanDetails.item'])
            ->latest()
            ->take(8)
            ->get();

        // Barang dengan stok sedikit (kurang dari sama dengan 4)
        $lowStockItems = Item::with('category')
            ->where('stock', '<=', 4)
            ->orderBy('stock', 'asc')
            ->take(5)
            ->get();

        return view('admin.dashboard.index', compact(
            'totalItems',
            'totalCategories',
            'totalStudents',
            'totalLoans',
            'pendingLoansCount',
            'activeLoansCount',
            'returnedLoansCount',
            'rejectedLoansCount',
            'recentApplications',
            'lowStockItems'
        ));
    }
}

