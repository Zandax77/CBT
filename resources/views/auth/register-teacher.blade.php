@extends('layouts.app')

@section('title', 'Pendaftaran Akun Guru — ' . ($school->school_name ?: 'CBT Sekolah'))

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: calc(80vh - 100px);">
    <div class="col-12 col-sm-10 col-md-8 col-lg-5">
        <div class="card glass-card p-4 p-md-5">
            <div class="text-center mb-4">
                <div class="ios-squircle ios-tile-purple mx-auto mb-3" style="width: 56px; height: 56px;">
                    <x-ios-icon name="graduationcap" size="28" />
                </div>
                <h3 class="h4 mb-1 fw-bold" style="letter-spacing: -0.025em;">Pendaftaran Akun Guru</h3>
                <p class="text-secondary small mb-0">
                    {{ $school->school_name ?: 'CBT Sekolah' }} · Akun akan aktif setelah disetujui Admin
                </p>
            </div>

            <div class="alert alert-info py-2 px-3 small mb-4">
                <span class="ios-squircle ios-tile-blue" style="width:26px;height:26px;border-radius:8px;">
                    <x-ios-icon name="info" size="14" />
                </span>
                <div>
                    Setelah mendaftar, silakan tunggu <strong>aktivasi oleh Admin/Operator</strong> sebelum masuk ke aplikasi.
                </div>
            </div>

            <form method="post" action="{{ route('register.teacher.post') }}" class="d-flex flex-column gap-3">
                @csrf

                <div>
                    <label class="form-label" for="name">Nama Lengkap &amp; Gelar</label>
                    <input class="form-control @error('name') is-invalid @enderror"
                           type="text"
                           id="name"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           autofocus
                           maxlength="255"
                           placeholder="Contoh: Budi Santoso, S.Pd">
                    @error('name')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="form-label" for="username">Username Login</label>
                    <input class="form-control @error('username') is-invalid @enderror"
                           type="text"
                           id="username"
                           name="username"
                           value="{{ old('username') }}"
                           required
                           maxlength="50"
                           pattern="[a-z0-9_]+"
                           autocomplete="username"
                           placeholder="Contoh: guru_budi">
                    <small class="text-secondary">Hanya huruf kecil, angka, dan garis bawah (_).</small>
                    @error('username')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="form-label" for="email">Email <span class="text-secondary fw-normal">(Opsional)</span></label>
                    <input class="form-control @error('email') is-invalid @enderror"
                           type="email"
                           id="email"
                           name="email"
                           value="{{ old('email') }}"
                           maxlength="255"
                           autocomplete="email"
                           placeholder="nama@sekolah.sch.id">
                    @error('email')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="form-label" for="password">Kata Sandi</label>
                    <input class="form-control @error('password') is-invalid @enderror"
                           type="password"
                           id="password"
                           name="password"
                           required
                           minlength="8"
                           autocomplete="new-password"
                           placeholder="Minimal 8 karakter">
                    @error('password')
                        <div class="text-danger small mt-1 fw-medium">{{ $message }}</div>
                    @enderror
                </div>

                <div>
                    <label class="form-label" for="password_confirmation">Konfirmasi Kata Sandi</label>
                    <input class="form-control"
                           type="password"
                           id="password_confirmation"
                           name="password_confirmation"
                           required
                           minlength="8"
                           autocomplete="new-password"
                           placeholder="Ulangi kata sandi">
                </div>

                <div class="pt-2">
                    <button class="btn btn-primary w-100 py-2 fs-6">
                        Daftar Akun Guru
                    </button>
                </div>
            </form>

            <div class="text-center mt-4 pt-3 border-top small" style="border-color: rgba(0,0,0,0.06) !important;">
                <span class="text-secondary">Sudah memiliki akun aktif?</span>
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none ms-1">Masuk di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
