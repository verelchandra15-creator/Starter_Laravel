<?php

// Mengelola CRUD (Tambah, Lihat, Ubah, Hapus) data pengguna beserta rolenya

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private array $messages = [
        'name.required' => 'Nama pengguna wajib diisi.',
        'name.max' => 'Nama pengguna maksimal 100 karakter.',
        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah terdaftar pada pengguna lain.',
        'role.required' => 'Role pengguna wajib dipilih.',
        'role.in' => 'Role yang dipilih tidak valid.',
        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 6 karakter.',
    ];

    // Menampilkan halaman daftar pengguna & form tambah user
    public function index()
    {
        $users = User::latest()->paginate(10);
        return view('users.index', compact('users'));
    }

    // Memvalidasi input lalu menyimpan user baru ke database
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,supervisor,operator',
            'password' => 'required|min:6',
        ], $this->messages);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => Hash::make($data['password']),
        ]);

        return back()->with('success', 'Pengguna baru berhasil ditambahkan.');
    }

    // Memvalidasi input lalu memperbarui data user (password opsional)
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:admin,supervisor,operator',
            'password' => 'nullable|min:6',
        ], $this->messages);

        $updateData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'role' => $data['role'],
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);
        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    // Menghapus user (dicegah jika user mencoba menghapus akunnya sendiri)
    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return back()->withErrors(['user' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
