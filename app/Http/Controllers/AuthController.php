<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function show()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        $data = $r->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        if (!Auth::attempt($data, $r->boolean('remember'))) {
            return back()->withErrors(['username' => 'Username atau kata sandi salah.'])->onlyInput('username');
        }

        if (!Auth::user()?->isActiveAccount()) {
            Auth::logout();
            $r->session()->invalidate();
            $r->session()->regenerateToken();

            return back()
                ->withErrors(['username' => 'Akun Anda belum aktif atau masih menunggu persetujuan Admin.'])
                ->onlyInput('username');
        }

        $r->session()->regenerate();

        if (Auth::user()?->isSiswa()) {
            $r->session()->flash('show_student_rules', true);
        }

        return redirect()->intended(route('dashboard'));
    }

    public function showTeacherRegister()
    {
        return view('auth.register-teacher');
    }

    public function registerTeacher(Request $r)
    {
        $r->merge([
            'username' => strtolower(trim((string) $r->input('username'))),
            'email'    => $r->filled('email') ? strtolower(trim((string) $r->input('email'))) : null,
        ]);

        $data = $r->validate([
            'name'     => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username', 'regex:/^[a-z0-9_]+$/'],
            'email'    => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'username.required'  => 'Username wajib diisi.',
            'username.unique'    => 'Username sudah digunakan, silakan pilih username lain.',
            'username.regex'     => 'Username hanya boleh berisi huruf kecil, angka, dan garis bawah (_).',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar pada akun lain.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        User::create([
            'name'      => trim($data['name']),
            'username'  => $data['username'],
            'email'     => $data['email'] ?? null,
            'password'  => $data['password'],
            'role'      => 'guru',
            'is_active' => false,
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran akun guru berhasil dikirim. Akun Anda akan aktif setelah diaktifkan oleh Admin.');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
