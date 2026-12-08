<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Tampilkan daftar seluruh pengguna (Siswa & Admin).
     */
    public function index(Request $request)
    {
        $role = $request->query('role');
        $search = $request->query('search');

        $users = User::withCount(['loans', 'approvedLoans', 'receivedReturns'])
            ->when($role, function ($query, $role) {
                return $query->where('role', $role);
            })
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $adminCount = User::where('role', 'admin')->count();
        $studentCount = User::where('role', 'siswa')->count();

        return view('admin.users.index', compact('users', 'role', 'search', 'adminCount', 'studentCount'));
    }

    /**
     * Simpan pengguna baru oleh Admin.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role' => ['required', 'in:admin,siswa'],
            'nis' => ['nullable', 'required_if:role,siswa', 'string', 'max:30', 'unique:users,nis'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'role.required' => 'Peran (role) wajib dipilih.',
            'nis.required_if' => 'NIS wajib diisi untuk akun siswa.',
            'nis.unique' => 'NIS sudah digunakan oleh pengguna lain.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        User::create([
            'name' => $validated['name'],
            'role' => $validated['role'],
            'nis' => $validated['role'] === 'siswa' ? $validated['nis'] : null,
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    /**
     * Perbarui data pengguna oleh Admin.
     */
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role' => ['required', 'in:admin,siswa'],
            'nis' => ['nullable', 'required_if:role,siswa', 'string', 'max:30', 'unique:users,nis,' . $user->id],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email,' . $user->id],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama pengguna wajib diisi.',
            'nis.required_if' => 'NIS wajib diisi untuk akun siswa.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 karakter jika ingin diubah.',
        ]);

        $updateData = [
            'name' => $validated['name'],
            'role' => $validated['role'],
            'nis' => $validated['role'] === 'siswa' ? $validated['nis'] : null,
            'email' => $validated['email'],
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna "' . $user->name . '" berhasil diperbarui.');
    }

    /**
     * Hapus akun pengguna oleh Admin.
     */
    public function destroy(User $user)
    {
        // Cegah admin menghapus dirinya sendiri
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri yang sedang aktif digunakan.');
        }

        // Cegah hapus jika pengguna memiliki riwayat transaksi peminjaman
        if ($user->loans()->count() > 0) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Pengguna tidak dapat dihapus karena memiliki riwayat pengajuan peminjaman.');
        }

        if ($user->approvedLoans()->count() > 0 || $user->receivedReturns()->count() > 0) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Akun admin tidak dapat dihapus karena tercatat sebagai approver atau penerima pengembalian barang.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}

