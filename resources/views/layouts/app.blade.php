<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', $school->school_name ?: 'CBT Sekolah')</title>

    <!-- PWA & Mobile Web App Meta Tags (Android & iOS) -->
    <meta name="theme-color" content="#0071e3">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="{{ $school->school_name ?: 'CBT Sekolah' }}">
    <meta name="mobile-web-app-capable" content="yes">

    <link rel="manifest" href="/manifest.json?v=3">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=3">
    <link rel="apple-touch-icon" sizes="192x192" href="/icons/icon-192.png?v=3">
    <link rel="icon" type="image/png" sizes="64x64" href="/favicon.png?v=3">
    <link rel="icon" type="image/png" sizes="192x192" href="/icons/icon-192.png?v=3">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Apple Liquid Glass Styling -->
    <link href="/css/liquid-glass.css?v={{ file_exists(public_path('css/liquid-glass.css')) ? filemtime(public_path('css/liquid-glass.css')) : time() }}" rel="stylesheet">
</head>
<body>

{{-- Ambient Liquid Glow Aura --}}
<div class="liquid-glow-container" aria-hidden="true">
    <div class="liquid-glow-orb liquid-glow-orb-1"></div>
    <div class="liquid-glow-orb liquid-glow-orb-2"></div>
    <div class="liquid-glow-orb liquid-glow-orb-3"></div>
</div>

{{-- Apple Floating Liquid Glass Navigation Bar --}}
<header class="apple-glass-nav">
    <nav class="navbar navbar-expand-xl apple-glass-nav-bar py-1">
        <div class="container-fluid px-1">
            @include('partials.school-brand', ['brandClass' => 'navbar-brand me-2 flex-shrink-0'])
            
            <button class="navbar-toggler border-0 shadow-none px-2 py-1" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain" aria-controls="navbarMain" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon" style="filter: brightness(0.2);"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMain">
                @auth
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 align-items-lg-center">
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                               href="{{ route('dashboard') }}" title="Dashboard">
                                <x-ios-icon name="dashboard" size="18" />
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('exams.*') ? 'active' : '' }}"
                               href="{{ route('exams.index') }}" title="Kelola Ujian">
                                <x-ios-icon name="doc-text" size="18" />
                                <span>Ujian</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('monitoring.*') ? 'active' : '' }}"
                               href="{{ route('monitoring.index') }}" title="Monitoring Langsung">
                                <x-ios-icon name="live" size="18" />
                                <span>Monitor</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="apple-nav-link dropdown-toggle {{ request()->routeIs('admin.students.*', 'admin.teachers.*', 'admin.users.password.*') ? 'active' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Pengguna">
                                <x-ios-icon name="users" size="18" />
                                <span>Pengguna</span>
                            </a>
                            <ul class="dropdown-menu apple-glass-dropdown shadow-lg">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('admin.students.*') ? 'active' : '' }}"
                                       href="{{ route('admin.students.index') }}">
                                        <span class="ios-squircle ios-tile-blue" style="width:26px;height:26px;"><x-ios-icon name="users" size="14" /></span>
                                        <span>Siswa</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('admin.teachers.*') ? 'active' : '' }}"
                                       href="{{ route('admin.teachers.index') }}">
                                        <span class="ios-squircle ios-tile-purple" style="width:26px;height:26px;"><x-ios-icon name="graduationcap" size="14" /></span>
                                        <span>Guru</span>
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1 opacity-10"></li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('admin.users.password.*') ? 'active' : '' }}"
                                       href="{{ route('admin.users.password.index') }}">
                                        <span class="ios-squircle ios-tile-orange" style="width:26px;height:26px;"><x-ios-icon name="key" size="14" /></span>
                                        <span>Reset Password</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="apple-nav-link dropdown-toggle {{ request()->routeIs('results.admin', 'admin.grades.*') ? 'active' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Nilai &amp; Hasil">
                                <x-ios-icon name="chart-bar" size="18" />
                                <span>Nilai</span>
                            </a>
                            <ul class="dropdown-menu apple-glass-dropdown shadow-lg">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('results.admin') ? 'active' : '' }}"
                                       href="{{ route('results.admin') }}">
                                        <span class="ios-squircle ios-tile-teal" style="width:26px;height:26px;"><x-ios-icon name="clipboard" size="14" /></span>
                                        <span>Hasil Ujian</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}"
                                       href="{{ route('admin.grades.index') }}">
                                        <span class="ios-squircle ios-tile-green" style="width:26px;height:26px;"><x-ios-icon name="chart-line" size="14" /></span>
                                        <span>Rekap Nilai</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('admin.school-settings.*') ? 'active' : '' }}"
                               href="{{ route('admin.school-settings.edit') }}" title="Pengaturan Sekolah">
                                <x-ios-icon name="gear" size="18" />
                                <span>Sekolah</span>
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->role === 'kepala_sekolah')
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                               href="{{ route('dashboard') }}">
                                <x-ios-icon name="dashboard" size="18" />
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('monitoring.*') ? 'active' : '' }}"
                               href="{{ route('monitoring.index') }}">
                                <x-ios-icon name="live" size="18" />
                                <span>Monitor</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="apple-nav-link dropdown-toggle {{ request()->routeIs('results.admin', 'admin.grades.*') ? 'active' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <x-ios-icon name="chart-bar" size="18" />
                                <span>Nilai</span>
                            </a>
                            <ul class="dropdown-menu apple-glass-dropdown shadow-lg">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('results.admin') ? 'active' : '' }}"
                                       href="{{ route('results.admin') }}">
                                        <span class="ios-squircle ios-tile-teal" style="width:26px;height:26px;"><x-ios-icon name="clipboard" size="14" /></span>
                                        <span>Hasil Ujian</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}"
                                       href="{{ route('admin.grades.index') }}">
                                        <span class="ios-squircle ios-tile-green" style="width:26px;height:26px;"><x-ios-icon name="chart-line" size="14" /></span>
                                        <span>Rekap Nilai</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @endif
                    @if(auth()->user()->role === 'guru')
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                               href="{{ route('dashboard') }}">
                                <x-ios-icon name="dashboard" size="18" />
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('exams.*') ? 'active' : '' }}"
                               href="{{ route('exams.index') }}">
                                <x-ios-icon name="doc-text" size="18" />
                                <span>Ujian</span>
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="apple-nav-link dropdown-toggle {{ request()->routeIs('results.admin', 'admin.grades.*') ? 'active' : '' }}"
                               href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <x-ios-icon name="chart-bar" size="18" />
                                <span>Nilai</span>
                            </a>
                            <ul class="dropdown-menu apple-glass-dropdown shadow-lg">
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('results.admin') ? 'active' : '' }}"
                                       href="{{ route('results.admin') }}">
                                        <span class="ios-squircle ios-tile-teal" style="width:26px;height:26px;"><x-ios-icon name="clipboard" size="14" /></span>
                                        <span>Hasil Ujian</span>
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item d-flex align-items-center gap-2 {{ request()->routeIs('admin.grades.*') ? 'active' : '' }}"
                                       href="{{ route('admin.grades.index') }}">
                                        <span class="ios-squircle ios-tile-green" style="width:26px;height:26px;"><x-ios-icon name="chart-line" size="14" /></span>
                                        <span>Rekap Nilai</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('teacher.guide') ? 'active' : '' }}"
                               href="{{ route('teacher.guide') }}" title="Petunjuk Penggunaan Aplikasi">
                                <x-ios-icon name="info" size="18" />
                                <span>Petunjuk</span>
                            </a>
                        </li>
                    @endif
                    @if(auth()->user()->role === 'siswa')
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                               href="{{ route('dashboard') }}">
                                <x-ios-icon name="home" size="18" />
                                <span>Beranda</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('attempts.*') ? 'active' : '' }}"
                               href="{{ route('attempts.index') }}">
                                <x-ios-icon name="exam-start" size="18" />
                                <span>Ujian</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="apple-nav-link {{ request()->routeIs('results.student') ? 'active' : '' }}"
                               href="{{ route('results.student') }}">
                                <x-ios-icon name="trophy" size="18" />
                                <span>Hasil</span>
                            </a>
                        </li>
                    @endif
                </ul>
                @endauth

                <div class="d-flex align-items-center gap-2 ms-auto mt-2 mt-xl-0 flex-wrap flex-xl-nowrap nav-user-actions">
                    <button type="button" class="btn btn-sm btn-pwa-install-nav d-none" title="Pasang Aplikasi CBT">
                        <x-ios-icon name="app-install" size="17" />
                        <span class="d-none d-sm-inline">Pasang</span>
                    </button>
                    @auth
                        <a href="{{ route('password.edit') }}"
                           class="user-glass-pill text-decoration-none flex-grow-1 flex-xl-grow-0 {{ request()->routeIs('password.*') ? 'border-primary' : '' }}"
                           title="Klik untuk ubah password akun Anda">
                            <span class="ios-squircle ios-tile-blue" style="width:22px;height:22px;border-radius:50%;">
                                <x-ios-icon name="person" size="13" />
                            </span>
                            <span class="user-name-text">{{ auth()->user()->name }}</span>
                            <span class="user-role-badge {{ auth()->user()->role === 'kepala_sekolah' ? 'user-role-kepsek' : '' }}">
                                {{ auth()->user()->role === 'kepala_sekolah' ? 'KEPSEK' : strtoupper(auth()->user()->role) }}
                            </span>
                            <x-ios-icon name="key" size="13" class="text-secondary ms-1" />
                        </a>
                        <form method="post" action="{{ route('logout') }}" class="m-0 flex-shrink-0">
                            @csrf
                            <button class="btn btn-nav-logout btn-outline-danger" title="Keluar dari akun" aria-label="Keluar">
                                <x-ios-icon name="logout" size="17" />
                                <span class="d-xl-none d-xxl-inline">Keluar</span>
                            </button>
                        </form>
                    @else
                        @if(!request()->routeIs('login'))
                            <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Masuk</a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </nav>
</header>

<main class="container-fluid py-2" style="max-width: 1380px;">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <span class="ios-squircle ios-tile-green" style="width:32px;height:32px;border-radius:10px;">
                <x-ios-icon name="check" size="18" />
            </span>
            <div class="flex-grow-1">{{ session('success') }}</div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <span class="ios-squircle ios-tile-blue" style="width:32px;height:32px;border-radius:10px;">
                <x-ios-icon name="info" size="18" />
            </span>
            <div class="flex-grow-1">{{ session('info') }}</div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <span class="ios-squircle ios-tile-red" style="width:32px;height:32px;border-radius:10px;">
                <x-ios-icon name="warning" size="18" />
            </span>
            <div class="flex-grow-1">
                <strong>Periksa kembali:</strong>
                <ul class="mb-0 mt-1 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close shadow-none" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</main>

@include('partials.pwa-install')
@include('partials.student-rules-modal')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
        navigator.serviceWorker.register('/sw.js').catch(() => {});
    });
}
</script>
@stack('scripts')
</body>
</html>
