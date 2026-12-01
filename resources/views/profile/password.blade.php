@extends('layouts.app')
@section('title', 'Ubah Password Akun — ' . ($school->school_name ?: 'CBT Sekolah'))
@section('content')

<div class="container py-2" style="max-width: 560px;">
    <div class="d-flex align-items-center justify-content-between gap-3 mb-4 flex-wrap">
        <div class="d-flex align-items-center gap-3">
            <div class="ios-squircle ios-tile-blue" style="width:48px;height:48px;">
                <x-ios-icon name="lock" size="24" />
            </div>
            <div>
                <h2 class="mb-0 fw-bold">Ubah Password</h2>
                <p class="text-secondary small mb-0">Perbarui kata sandi akun Anda untuk menjaga keamanan login</p>
            </div>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary" title="Kembali ke Dashboard">
            <x-ios-icon name="chevron-left" size="16" /> <span>Kembali</span>
        </a>
    </div>

    {{-- Kartu Identitas Akun --}}
    <div class="card p-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="ios-squircle ios-tile-indigo" style="width:46px;height:46px;border-radius:50%;">
                <x-ios-icon name="person" size="22" />
            </div>
            <div class="flex-grow-1 min-w-0">
                <div class="fw-bold text-dark text-truncate">{{ $user->name }}</div>
                <div class="text-secondary small d-flex align-items-center gap-2 flex-wrap">
                    <span>Username: <code>{{ $user->username }}</code></span>
                    @if($user->class_name)
                        <span>· Kelas: <strong>{{ $user->class_name }}</strong></span>
                    @endif
                </div>
            </div>
            <span class="user-role-badge {{ $user->role === 'kepala_sekolah' ? 'user-role-kepsek' : '' }}">
                {{ $user->role === 'kepala_sekolah' ? 'KEPSEK' : strtoupper($user->role) }}
            </span>
        </div>
    </div>

    {{-- Form Ubah Password --}}
    <div class="card p-4 p-md-5">
        <form method="POST" action="{{ route('password.update') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold" for="current_password">Password Saat Ini <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="current_password" id="current_password"
                           class="form-control @error('current_password') is-invalid @enderror"
                           placeholder="Masukkan password Anda sekarang" required autocomplete="current-password">
                    <button type="button" class="btn btn-secondary px-3" onclick="togglePwdVisibility('current_password', this)" title="Tampilkan/Sembunyikan">
                        <x-ios-icon name="eye" size="17" />
                    </button>
                </div>
                @error('current_password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold" for="password">Password Baru <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="password" id="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Minimal 6 karakter" minlength="6" required autocomplete="new-password">
                    <button type="button" class="btn btn-secondary px-3" onclick="togglePwdVisibility('password', this)" title="Tampilkan/Sembunyikan">
                        <x-ios-icon name="eye" size="17" />
                    </button>
                </div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold" for="password_confirmation">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                <div class="input-group">
                    <input type="password" name="password_confirmation" id="password_confirmation"
                           class="form-control"
                           placeholder="Ketik ulang password baru" minlength="6" required autocomplete="new-password">
                    <button type="button" class="btn btn-secondary px-3" onclick="togglePwdVisibility('password_confirmation', this)" title="Tampilkan/Sembunyikan">
                        <x-ios-icon name="eye" size="17" />
                    </button>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1 py-2">
                    <x-ios-icon name="check-circle" size="18" />
                    <span>Simpan Password Baru</span>
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function togglePwdVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';
    btn.classList.toggle('btn-primary', isPassword);
    btn.classList.toggle('btn-secondary', !isPassword);
}
</script>
@endpush
@endsection
