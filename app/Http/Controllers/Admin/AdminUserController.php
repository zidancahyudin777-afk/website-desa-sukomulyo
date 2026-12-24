<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminUserController extends Controller
{
    public function index()
    {
        $admins = User::query()
            ->where('is_admin', true)
            ->orderBy('name')
            ->paginate(15);

        return view('admin.admins.index', [
            'admins' => $admins,
        ]);
    }

    public function create()
    {
        return view('admin.admins.create', [
            'adminUser' => new User(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama administrator wajib diisi.',
            'name.max' => 'Nama administrator maksimal 100 karakter.',
            'email.required' => 'Email administrator wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $admin = new User([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
            'password' => Hash::make($validated['password']),
        ]);
        $admin->email_verified_at = now();
        $admin->is_admin = true;
        $admin->save();

        return redirect()
            ->route('admin.admins.index')
            ->with('admin_status', 'Administrator baru berhasil ditambahkan.');
    }

    public function edit(User $adminUser)
    {
        abort_unless($adminUser->is_admin, 404);

        return view('admin.admins.edit', [
            'adminUser' => $adminUser,
        ]);
    }

    public function update(Request $request, User $adminUser)
    {
        abort_unless($adminUser->is_admin, 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $adminUser->id],
        ], [
            'name.required' => 'Nama administrator wajib diisi.',
            'name.max' => 'Nama administrator maksimal 100 karakter.',
            'email.required' => 'Email administrator wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email tersebut sudah digunakan oleh akun lain.',
        ]);

        $adminUser->update([
            'name' => trim($validated['name']),
            'email' => strtolower(trim($validated['email'])),
        ]);

        return redirect()
            ->route('admin.admins.index')
            ->with('admin_status', 'Data administrator berhasil diperbarui.');
    }

    public function destroy(User $adminUser)
    {
        abort_unless($adminUser->is_admin, 404);

        if ($adminUser->id === Auth::id()) {
            return redirect()
                ->route('admin.admins.index')
                ->with('admin_error', 'Anda tidak dapat menghapus akun administrator Anda sendiri.');
        }

        if (User::where('is_admin', true)->count() <= 1) {
            return redirect()
                ->route('admin.admins.index')
                ->with('admin_error', 'Tidak dapat menghapus administrator terakhir.');
        }

        $adminUser->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('admin_status', 'Admin berhasil dihapus.');
    }

    public function resetPasswordForm(User $adminUser)
    {
        abort_unless($adminUser->is_admin, 404);

        if ($adminUser->id === Auth::id()) {
            return redirect()->route('admin.password.edit');
        }

        return view('admin.admins.reset-password', [
            'adminUser' => $adminUser,
        ]);
    }

    public function resetPassword(Request $request, User $adminUser)
    {
        abort_unless($adminUser->is_admin, 404);

        if ($adminUser->id === Auth::id()) {
            return redirect()->route('admin.password.edit');
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $adminUser->password = Hash::make($validated['password']);
        $adminUser->save();

        return redirect()
            ->route('admin.admins.index')
            ->with('admin_status', 'Password admin berhasil di-reset.');
    }
}
