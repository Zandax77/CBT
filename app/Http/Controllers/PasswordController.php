<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public const DEFAULT_RESET_PASSWORD = 'Password123!';

    /**
     * Generate password acak 8 karakter yang mudah dibaca (tanpa karakter ambigu 0/O, 1/I/l).
     */
    public static function generateReadablePassword(): string
    {
        $chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
        $password = '';
        for ($i = 0; $i < 8; $i++) {
            $password .= $chars[random_int(0, strlen($chars) - 1)];
        }
        return $password;
    }

    /**
     * Tentukan password hasil reset sesuai mode yang dipilih.
     */
    public static function resolveResetPassword(?string $mode, ?string $manualPassword): string
    {
        if ($mode === 'manual' && !empty($manualPassword)) {
            return $manualPassword;
        }
        if ($mode === 'auto') {
            return self::generateReadablePassword();
        }
        return self::DEFAULT_RESET_PASSWORD;
    }

    /**
     * Terapkan reset password pada satu user dan simpan plain_password (kecuali admin).
     */
    public static function resetUserPassword(User $user, ?string $mode = 'default', ?string $manualPassword = null): string
    {
        $newPassword = self::resolveResetPassword($mode, $manualPassword);

        $user->password = Hash::make($newPassword);
        $user->plain_password = $user->role === 'admin' ? null : $newPassword;
        $user->save();

        return $newPassword;
    }

    /**
     * Tampilkan halaman ubah password untuk akun yang sedang login (semua role).
     */
    public function edit()
    {
        return view('profile.password', [
            'user' => auth()->user(),
        ]);
    }

    /**
     * Proses perubahan password oleh pemilik akun sendiri.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password'         => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required'         => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required'                 => 'Password baru wajib diisi.',
            'password.min'                      => 'Password baru minimal 6 karakter.',
            'password.confirmed'                => 'Konfirmasi password baru tidak cocok.',
        ]);

        /** @var User $user */
        $user = $request->user();
        $user->password = Hash::make($validated['password']);
        // Hapus plain_password ketika user mengatur sandi pribadinya sendiri
        $user->plain_password = null;
        $user->save();

        return redirect()->route('password.edit')
            ->with('success', 'Password akun Anda berhasil diperbarui.');
    }

    /**
     * Halaman manajemen & reset password seluruh akun user (khusus Admin).
     */
    public function adminIndex(Request $request)
    {
        $query = User::query();

        if ($request->filled('role')) {
            $query->where('role', $request->string('role')->toString());
        }

        if ($request->filled('kelas')) {
            $query->where('class_name', $request->string('kelas')->toString());
        }

        if ($request->filled('q')) {
            $kw = $request->string('q')->toString();
            $query->where(function ($q) use ($kw) {
                $q->where('name', 'like', "%{$kw}%")
                  ->orWhere('username', 'like', "%{$kw}%")
                  ->orWhere('student_number', 'like', "%{$kw}%")
                  ->orWhere('class_name', 'like', "%{$kw}%");
            });
        }

        $users = $query
            ->orderByRaw("CASE role WHEN 'admin' THEN 1 WHEN 'kepala_sekolah' THEN 2 WHEN 'guru' THEN 3 ELSE 4 END")
            ->orderBy('class_name')
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        $classes = User::where('role', 'siswa')
            ->whereNotNull('class_name')
            ->where('class_name', '!=', '')
            ->distinct()
            ->orderBy('class_name')
            ->pluck('class_name');

        $roleCounts = [
            'all'            => User::count(),
            'siswa'          => User::where('role', 'siswa')->count(),
            'guru'           => User::where('role', 'guru')->count(),
            'kepala_sekolah' => User::where('role', 'kepala_sekolah')->count(),
            'admin'          => User::where('role', 'admin')->count(),
        ];

        return view('admin.users-password', compact('users', 'classes', 'roleCounts'));
    }

    /**
     * Reset password satu akun user oleh Admin.
     */
    public function adminReset(Request $request, User $user)
    {
        $validated = $request->validate([
            'mode'         => ['nullable', 'in:default,auto,manual'],
            'new_password' => ['required_if:mode,manual', 'nullable', 'string', 'min:6'],
        ], [
            'new_password.required_if' => 'Password baru wajib diisi jika memilih mode manual.',
            'new_password.min'         => 'Password baru minimal 6 karakter.',
        ]);

        $mode = $validated['mode'] ?? 'default';
        $newPassword = self::resetUserPassword($user, $mode, $validated['new_password'] ?? null);

        return back()
            ->with('success', "Password akun \"{$user->name}\" berhasil direset.")
            ->with('reset_credentials', [[
                'name'       => $user->name,
                'username'   => $user->username,
                'role'       => $user->role,
                'class_name' => $user->class_name,
                'password'   => $newPassword,
            ]]);
    }

    /**
     * Reset password massal untuk beberapa akun user sekaligus oleh Admin.
     */
    public function adminBulkReset(Request $request)
    {
        $validated = $request->validate([
            'user_ids'     => ['required', 'array', 'min:1'],
            'user_ids.*'   => ['integer', 'exists:users,id'],
            'mode'         => ['nullable', 'in:default,auto,manual'],
            'new_password' => ['required_if:mode,manual', 'nullable', 'string', 'min:6'],
        ], [
            'user_ids.required'        => 'Pilih minimal 1 akun yang akan direset passwordnya.',
            'new_password.required_if' => 'Password baru wajib diisi jika memilih mode manual.',
            'new_password.min'         => 'Password baru minimal 6 karakter.',
        ]);

        $mode = $validated['mode'] ?? 'default';
        $manualPassword = $validated['new_password'] ?? null;
        $sharedPlain = $mode === 'auto' ? null : self::resolveResetPassword($mode, $manualPassword);
        $sharedHash = $sharedPlain !== null ? Hash::make($sharedPlain, ['rounds' => 10]) : null;

        $users = User::whereIn('id', $validated['user_ids'])->orderBy('name')->get();
        $credentials = [];

        foreach ($users as $user) {
            $plain = $sharedPlain ?? self::generateReadablePassword();

            $user->password = $sharedHash ?? Hash::make($plain, ['rounds' => 10]);
            $user->plain_password = $user->role === 'admin' ? null : $plain;
            $user->save();

            $credentials[] = [
                'name'       => $user->name,
                'username'   => $user->username,
                'role'       => $user->role,
                'class_name' => $user->class_name,
                'password'   => $plain,
            ];
        }

        return back()
            ->with('success', count($credentials) . ' akun pengguna berhasil direset passwordnya.')
            ->with('reset_credentials', $credentials);
    }
}
