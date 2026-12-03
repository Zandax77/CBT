@extends('layouts.app')
@section('title', 'Dashboard — ' . ($school->school_name ?: 'CBT Sekolah'))
@section('content')

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div>
        <h2 class="mb-1 fw-bold">
            @if($isKepsek ?? false)
                Dashboard Eksekutif Kepala Sekolah
            @else
                Dashboard
            @endif
        </h2>
        <p class="text-secondary mb-0">Selamat datang di Sistem Ujian Berbasis Komputer <strong>{{ $school->school_name }}</strong></p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <span class="badge {{ ($isKepsek ?? false) ? 'user-role-kepsek' : 'bg-primary' }} px-3 py-2 fs-6">
            {{ auth()->user()->name }} · {{ auth()->user()->role === 'kepala_sekolah' ? 'KEPALA SEKOLAH' : strtoupper(auth()->user()->role) }}
        </span>
    </div>
</div>

@if($student)
    {{-- ── 1. Tampilan Siswa ── --}}
    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-lg-4">
            <div class="apple-stat-card">
                <div class="ios-squircle ios-tile-blue mb-3" style="width: 52px; height: 52px;">
                    <x-ios-icon name="doc-text" size="26" />
                </div>
                <div class="apple-stat-value">{{ $exams->count() }}</div>
                <div class="apple-stat-label">Ujian Aktif</div>
            </div>
        </div>
        <div class="col-6 col-lg-4">
            <div class="apple-stat-card">
                <div class="ios-squircle ios-tile-green mb-3" style="width: 52px; height: 52px;">
                    <x-ios-icon name="check-circle" size="26" />
                </div>
                <div class="apple-stat-value">{{ $attemptCount }}</div>
                <div class="apple-stat-label">Ujian Selesai</div>
            </div>
        </div>
        <div class="col-12 col-lg-4">
            <div class="apple-stat-card">
                <div class="ios-squircle ios-tile-purple mb-3" style="width: 52px; height: 52px;">
                    <x-ios-icon name="school" size="26" />
                </div>
                <div class="apple-stat-value" style="font-size: 1.4rem; padding-top: 4px;">{{ $student->class_name ?? 'Kelas Aktif' }}</div>
                <div class="apple-stat-label">NIS: {{ $student->student_number ?? '—' }}</div>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <div class="ios-launchpad-grid">
            <a class="ios-launchpad-item" href="{{ route('attempts.index') }}" title="Buka Daftar Ujian">
                <span class="ios-squircle ios-tile-blue ios-launchpad-icon">
                    <x-ios-icon name="exam-start" size="28" />
                </span>
                <span class="ios-launchpad-label">Mulai Ujian</span>
            </a>
            <a class="ios-launchpad-item" href="{{ route('results.student') }}" title="Lihat Hasil Ujian Saya">
                <span class="ios-squircle ios-tile-orange ios-launchpad-icon">
                    <x-ios-icon name="trophy" size="28" />
                </span>
                <span class="ios-launchpad-label">Hasil Saya</span>
            </a>
            <a class="ios-launchpad-item" href="{{ route('password.edit') }}" title="Ubah Password Akun">
                <span class="ios-squircle ios-tile-slate ios-launchpad-icon">
                    <x-ios-icon name="lock" size="28" />
                </span>
                <span class="ios-launchpad-label">Ubah Sandi</span>
            </a>
            <button type="button" class="ios-launchpad-item border-0" onclick="if (window.openStudentRulesModal) window.openStudentRulesModal();" title="Baca Peraturan Penggunaan CBT">
                <span class="ios-squircle ios-tile-teal ios-launchpad-icon">
                    <x-ios-icon name="shield" size="28" />
                </span>
                <span class="ios-launchpad-label">Tata Tertib</span>
            </button>
        </div>
    </div>

    {{-- Daftar Ujian Aktif Sesuai Kelas Siswa --}}
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0">Ujian Aktif untuk Kelas Anda</h5>
                @if($student->class_name)
                    <span class="badge bg-primary">{{ $student->class_name }}</span>
                @endif
            </div>
            <a href="{{ route('attempts.index') }}" class="btn btn-sm btn-secondary">Buka Daftar Ujian →</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Nama Ujian</th>
                        <th>Mata Pelajaran</th>
                        <th>Target</th>
                        <th>Batas Waktu</th>
                        <th>Durasi</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                        <tr>
                            <td class="fw-semibold">{{ $exam->title }}</td>
                            <td><span class="badge bg-info">{{ $exam->subject }}</span></td>
                            <td><span class="badge bg-secondary">{{ $exam->getTargetBadgeLabel() }}</span></td>
                            <td class="small text-secondary">{{ $exam->ends_at->format('d/m/Y H:i') }} WIB</td>
                            <td class="small">{{ $exam->duration_minutes }} menit</td>
                            <td><span class="badge bg-success">Aktif</span></td>
                            <td class="text-end">
                                <a href="{{ route('attempts.index') }}" class="btn btn-sm btn-primary">Mulai →</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                Tidak ada ujian aktif untuk kelas Anda saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@elseif($isKepsek ?? false)
    {{-- ── 2. Tampilan Kepala Sekolah (Executive Overview & Monitoring) ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="apple-stat-card p-3">
                <div class="ios-squircle ios-tile-green mb-2" style="width: 44px; height: 44px;">
                    <x-ios-icon name="live" size="22" />
                </div>
                <div class="apple-stat-value fs-2">{{ $activeExamsCount }}</div>
                <div class="apple-stat-label">Ujian Aktif</div>
                <div class="text-secondary small mt-1" style="font-size:0.75rem;">Total {{ $examCount }} ujian</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="apple-stat-card p-3">
                <div class="ios-squircle ios-tile-blue mb-2" style="width: 44px; height: 44px;">
                    <x-ios-icon name="laptop" size="22" />
                </div>
                <div class="apple-stat-value fs-2">{{ $inProgressCount }}</div>
                <div class="apple-stat-label">Sedang Ujian</div>
                <div class="text-secondary small mt-1" style="font-size:0.75rem;">Sesi berlangsung</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="apple-stat-card p-3">
                <div class="ios-squircle ios-tile-purple mb-2" style="width: 44px; height: 44px;">
                    <x-ios-icon name="check-circle" size="22" />
                </div>
                <div class="apple-stat-value fs-2">{{ $completedCount }}</div>
                <div class="apple-stat-label">Selesai</div>
                <div class="text-secondary small mt-1" style="font-size:0.75rem;">Terkumpul</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="apple-stat-card p-3">
                <div class="ios-squircle ios-tile-orange mb-2" style="width: 44px; height: 44px;">
                    <x-ios-icon name="chart-line" size="22" />
                </div>
                <div class="apple-stat-value fs-2 font-monospace">{{ $averageScore }}</div>
                <div class="apple-stat-label">Rata-rata</div>
                <div class="text-secondary small mt-1" style="font-size:0.75rem;">Pelanggaran: <b>{{ $totalViolations }}</b></div>
            </div>
        </div>
    </div>

    {{-- Launchpad Ikon iOS Kepala Sekolah --}}
    <div class="mb-4">
        <div class="ios-launchpad-grid">
            <a class="ios-launchpad-item" href="{{ route('monitoring.index') }}" title="Buka Live Monitoring Ujian">
                <span class="ios-squircle ios-tile-blue ios-launchpad-icon">
                    <x-ios-icon name="live" size="28" />
                </span>
                <span class="ios-launchpad-label">Monitor</span>
            </a>
            <a class="ios-launchpad-item" href="{{ route('results.admin') }}" title="Hasil &amp; Rincian Ujian Siswa">
                <span class="ios-squircle ios-tile-teal ios-launchpad-icon">
                    <x-ios-icon name="clipboard" size="28" />
                </span>
                <span class="ios-launchpad-label">Hasil</span>
            </a>
            <a class="ios-launchpad-item" href="{{ route('admin.grades.index') }}" title="Rekap &amp; Ekspor Nilai">
                <span class="ios-squircle ios-tile-green ios-launchpad-icon">
                    <x-ios-icon name="chart-bar" size="28" />
                </span>
                <span class="ios-launchpad-label">Rekap</span>
            </a>
            <a class="ios-launchpad-item" href="{{ route('password.edit') }}" title="Ubah Password Akun">
                <span class="ios-squircle ios-tile-slate ios-launchpad-icon">
                    <x-ios-icon name="lock" size="28" />
                </span>
                <span class="ios-launchpad-label">Ubah Sandi</span>
            </a>
        </div>
    </div>

    {{-- Dua Panel Informasi: Ujian Terbaru & Hasil Terkini --}}
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold mb-0">Status Pelaksanaan Ujian</h5>
                    <a href="{{ route('monitoring.index') }}" class="btn btn-sm btn-secondary">Pantau Live →</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama Ujian</th>
                                <th>Target</th>
                                <th>Jadwal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($exams as $exam)
                                <tr>
                                    <td>
                                        <div class="fw-bold">{{ $exam->title }}</div>
                                        <div class="text-secondary small">{{ $exam->subject }}</div>
                                    </td>
                                    <td><span class="badge bg-primary" style="font-size:0.7rem;">{{ $exam->getTargetBadgeLabel() }}</span></td>
                                    <td>
                                        <small class="text-secondary">
                                            {{ $exam->starts_at->format('d/m/Y') }}<br>
                                            {{ $exam->starts_at->format('H:i') }} - {{ $exam->ends_at->format('H:i') }}
                                        </small>
                                    </td>
                                    <td>
                                        @if($exam->isActive())
                                            <span class="badge bg-success">Aktif</span>
                                        @elseif($exam->ends_at < now())
                                            <span class="badge bg-secondary">Selesai</span>
                                        @else
                                            <span class="badge bg-info">Terjadwal</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-3">Belum ada ujian dibuat.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                    <h5 class="fw-bold mb-0">Hasil Pengumpulan Terbaru</h5>
                    <a href="{{ route('results.admin') }}" class="btn btn-sm btn-secondary">Semua Hasil →</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Ujian</th>
                                <th class="text-center">Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAttempts as $ra)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark small">{{ $ra->user->name }}</div>
                                        <span class="badge bg-secondary" style="font-size:0.68rem;">{{ $ra->user->class_name }}</span>
                                    </td>
                                    <td>
                                        <div class="small fw-semibold text-truncate" style="max-width:130px;" title="{{ $ra->exam->title }}">
                                            {{ $ra->exam->title }}
                                        </div>
                                        <small class="text-secondary">{{ $ra->submitted_at?->format('H:i') }} WIB</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge fs-6 px-2 py-1 bg-primary font-monospace fw-bold">
                                            {{ number_format($ra->score, 1) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada nilai yang terkumpul.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

@else
    {{-- ── 3. Tampilan Admin / Guru ── --}}
    @if(auth()->user()->role === 'admin' && ($pendingTeachersCount ?? 0) > 0)
        <div class="alert alert-warning justify-content-between flex-wrap gap-2 mb-4">
            <div class="d-flex align-items-center gap-2">
                <span class="ios-squircle ios-tile-orange" style="width:36px;height:36px;">
                    <x-ios-icon name="graduationcap" size="18" />
                </span>
                <div>
                    <strong>{{ $pendingTeachersCount }} Pendaftaran Akun Guru Menunggu Aktivasi</strong>
                    <div class="small text-secondary">Guru yang mendaftar mandiri belum bisa login sebelum diaktifkan oleh Admin.</div>
                </div>
            </div>
            <a href="{{ route('admin.teachers.index', ['status' => 'pending']) }}" class="btn btn-sm btn-warning fw-semibold">
                Tinjau &amp; Aktifkan →
            </a>
        </div>
    @endif

    <div class="row g-3 g-md-4 mb-4">
        <div class="col-6 col-md-4">
            <div class="apple-stat-card">
                <div class="ios-squircle ios-tile-blue mb-3" style="width: 52px; height: 52px;">
                    <x-ios-icon name="doc-text" size="26" />
                </div>
                <div class="apple-stat-value">{{ $examCount }}</div>
                <div class="apple-stat-label">{{ ($isGuru ?? false) ? 'Ujian Saya' : 'Total Ujian' }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4">
            <div class="apple-stat-card">
                <div class="ios-squircle ios-tile-purple mb-3" style="width: 52px; height: 52px;">
                    <x-ios-icon name="users" size="26" />
                </div>
                <div class="apple-stat-value">{{ $userCount }}</div>
                <div class="apple-stat-label">{{ ($isGuru ?? false) ? 'Siswa' : 'Total Akun' }}</div>
            </div>
        </div>
        <div class="col-12 col-md-4">
            <div class="apple-stat-card">
                <div class="ios-squircle ios-tile-green mb-3" style="width: 52px; height: 52px;">
                    <x-ios-icon name="check-circle" size="26" />
                </div>
                <div class="apple-stat-value">{{ $attemptCount }}</div>
                <div class="apple-stat-label">Sesi Selesai</div>
            </div>
        </div>
    </div>

    {{-- Launchpad Ikon iOS (Ikon Dominan) --}}
    <div class="mb-4">
        <div class="ios-launchpad-grid">
            <a class="ios-launchpad-item" href="{{ route('exams.index') }}" title="Kelola Daftar &amp; Soal Ujian">
                <span class="ios-squircle ios-tile-blue ios-launchpad-icon">
                    <x-ios-icon name="doc-text" size="28" />
                </span>
                <span class="ios-launchpad-label">Ujian</span>
            </a>

            @if(auth()->user()->role === 'admin')
                <a class="ios-launchpad-item" href="{{ route('monitoring.index') }}" title="Live Monitoring Ujian">
                    <span class="ios-squircle ios-tile-green ios-launchpad-icon">
                        <x-ios-icon name="live" size="28" />
                    </span>
                    <span class="ios-launchpad-label">Monitor</span>
                </a>
                <a class="ios-launchpad-item" href="{{ route('admin.students.index') }}" title="Kelola Data Siswa &amp; Kartu Peserta">
                    <span class="ios-squircle ios-tile-indigo ios-launchpad-icon">
                        <x-ios-icon name="users" size="28" />
                    </span>
                    <span class="ios-launchpad-label">Siswa</span>
                </a>
                <a class="ios-launchpad-item" href="{{ route('admin.teachers.index') }}" title="Kelola Data Guru">
                    <span class="ios-squircle ios-tile-purple ios-launchpad-icon">
                        <x-ios-icon name="graduationcap" size="28" />
                    </span>
                    <span class="ios-launchpad-label">Guru</span>
                </a>
            @endif

            @if(auth()->user()->role === 'admin' || auth()->user()->role === 'guru')
                <a class="ios-launchpad-item" href="{{ route('results.admin') }}" title="Hasil &amp; Rilis Nilai Ujian">
                    <span class="ios-squircle ios-tile-teal ios-launchpad-icon">
                        <x-ios-icon name="clipboard" size="28" />
                    </span>
                    <span class="ios-launchpad-label">Hasil</span>
                </a>
                <a class="ios-launchpad-item" href="{{ route('admin.grades.index') }}" title="Rekap &amp; Ekspor Nilai">
                    <span class="ios-squircle ios-tile-orange ios-launchpad-icon">
                        <x-ios-icon name="chart-bar" size="28" />
                    </span>
                    <span class="ios-launchpad-label">Rekap Nilai</span>
                </a>
            @endif

            <a class="ios-launchpad-item" href="{{ route('questions.template') }}" title="Unduh Template Soal Excel">
                <span class="ios-squircle ios-tile-slate ios-launchpad-icon">
                    <x-ios-icon name="download" size="28" />
                </span>
                <span class="ios-launchpad-label">Template</span>
            </a>

            @if(auth()->user()->role === 'guru')
                <a class="ios-launchpad-item" href="{{ route('teacher.guide') }}" title="Petunjuk Lengkap Penggunaan Aplikasi untuk Guru">
                    <span class="ios-squircle ios-tile-indigo ios-launchpad-icon">
                        <x-ios-icon name="info" size="28" />
                    </span>
                    <span class="ios-launchpad-label">Petunjuk</span>
                </a>
            @endif

            @if(auth()->user()->role === 'admin')
                <a class="ios-launchpad-item" href="{{ route('admin.users.password.index') }}" title="Reset Password Akun User">
                    <span class="ios-squircle ios-tile-orange ios-launchpad-icon">
                        <x-ios-icon name="key" size="28" />
                    </span>
                    <span class="ios-launchpad-label">Reset Sandi</span>
                </a>
                <a class="ios-launchpad-item" href="{{ route('admin.school-settings.edit') }}" title="Pengaturan Identitas Sekolah">
                    <span class="ios-squircle ios-tile-red ios-launchpad-icon">
                        <x-ios-icon name="gear" size="28" />
                    </span>
                    <span class="ios-launchpad-label">Sekolah</span>
                </a>
            @endif
            <a class="ios-launchpad-item" href="{{ route('password.edit') }}" title="Ubah Password Akun Saya">
                <span class="ios-squircle ios-tile-slate ios-launchpad-icon">
                    <x-ios-icon name="lock" size="28" />
                </span>
                <span class="ios-launchpad-label">Ubah Sandi</span>
            </a>
        </div>
    </div>

    {{-- Daftar Ujian Terbaru --}}
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h5 class="fw-bold mb-0">{{ ($isGuru ?? false) ? 'Ujian Saya Terbaru' : 'Ujian Terbaru' }}</h5>
            <a href="{{ route('exams.index') }}" class="btn btn-sm btn-secondary">{{ ($isGuru ?? false) ? 'Semua Ujian Saya →' : 'Semua Ujian →' }}</a>
        </div>
        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Nama Ujian</th>
                        <th>Mata Pelajaran</th>
                        <th>Kelas</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $exam)
                        <tr>
                            <td class="fw-semibold">{{ $exam->title }}</td>
                            <td><span class="badge bg-secondary">{{ $exam->subject }}</span></td>
                            <td>{{ $exam->class_name ?: 'Semua Kelas' }}</td>
                            <td>
                                @if($exam->is_published)
                                    <span class="badge bg-success">Terbit</span>
                                @else
                                    <span class="badge bg-warning">Draft</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-3">Belum ada ujian dibuat.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

@endsection
