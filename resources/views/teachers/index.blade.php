@extends('layouts.app')
@section('title', 'Pengelolaan Guru')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <h2 class="mb-0 fw-bold">Pengelolaan Guru</h2>
        <p class="text-secondary small mb-0">Kelola akun guru pengampu, pembuatan ujian, dan hak akses soal</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.teachers.create') }}" class="btn btn-primary" title="Tambah Guru Baru">
            <x-ios-icon name="plus" size="18" /> <span>Tambah</span>
        </a>
        <a href="{{ route('admin.teachers.template') }}" class="btn btn-outline-success" title="Unduh Template Excel">
            <x-ios-icon name="download" size="17" /> <span>Template</span>
        </a>
    </div>
</div>

{{-- Tampilkan kredensial hasil reset password atau import --}}
@include('partials.reset-credentials-alert')

@if(session('import_credentials'))
    <div class="alert alert-warning mb-4 flex-column align-items-start">
        <div class="d-flex align-items-center gap-2 mb-2">
            <span class="fs-4">⚠️</span>
            <strong>Simpan data berikut sekarang! Username &amp; password tidak dapat dilihat lagi setelah halaman ditutup.</strong>
        </div>
        <div class="table-responsive w-100 mt-2">
            <table class="table table-sm bg-white rounded-3 mb-0">
                <thead>
                    <tr>
                        <th style="width:50px">No.</th>
                        <th>Nama Lengkap</th>
                        <th>Username Login</th>
                        <th>Password</th>
                        <th>Email</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach(session('import_credentials') as $index => $cred)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="fw-bold">{{ $cred['nama'] }}</td>
                            <td><code>{{ $cred['username'] }}</code></td>
                            <td><code class="text-danger fw-bold">{{ $cred['password'] }}</code></td>
                            <td>{{ $cred['email'] ?: '—' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <small class="text-secondary mt-2">Salin atau catat tabel ini dan bagikan secara langsung kepada guru yang bersangkutan.</small>
    </div>
@endif

{{-- Card Impor Excel --}}
<div class="card p-4 mb-4">
    <div class="d-flex align-items-center gap-2 mb-2">
        <div class="ios-squircle ios-tile-green" style="width:36px;height:36px;">
            <x-ios-icon name="upload" size="18" />
        </div>
        <h5 class="fw-bold mb-0">Impor Akun Guru dari Excel</h5>
    </div>
    <p class="text-secondary small mb-3">
        Unggah file Excel dengan kolom <strong>nama</strong> (wajib), <strong>username</strong>, <strong>password</strong> (minimal 8 karakter), dan <strong>email</strong>.
    </p>
    <form method="POST" action="{{ route('admin.teachers.import') }}" enctype="multipart/form-data" class="glass-well p-3">
        @csrf
        <div class="row g-2 align-items-end">
            <div class="col-md-9">
                <label class="form-label small fw-semibold">Pilih File Spreadsheet (.xlsx, .xls)</label>
                <input type="file" name="file" class="form-control form-control-sm" accept=".xlsx,.xls" required>
            </div>
            <div class="col-md-3">
                <button class="btn btn-success btn-sm w-100">
                    <x-ios-icon name="upload" size="15" /> <span>Impor</span>
                </button>
            </div>
        </div>
        @error('file')
            <div class="text-danger small mt-2">{!! nl2br(e($message)) !!}</div>
        @enderror
    </form>
</div>

{{-- Filter Status & Pencarian --}}
<div class="card p-4 mb-4">
    <div class="d-flex flex-wrap gap-2 mb-3">
        @php $activeStatus = request('status', ''); @endphp
        <a href="{{ route('admin.teachers.index', request()->only(['q'])) }}"
           class="btn btn-sm {{ $activeStatus === '' ? 'btn-primary' : 'btn-secondary' }}">
            Semua <span class="badge bg-white text-dark ms-1">{{ $totalCount }}</span>
        </a>
        <a href="{{ route('admin.teachers.index', array_merge(request()->only(['q']), ['status' => 'pending'])) }}"
           class="btn btn-sm {{ $activeStatus === 'pending' ? 'btn-warning text-dark fw-semibold' : 'btn-secondary' }}">
            <x-ios-icon name="clock" size="14" /> Menunggu Aktivasi
            <span class="badge {{ $pendingCount > 0 ? 'bg-danger text-white' : 'bg-white text-dark' }} ms-1">{{ $pendingCount }}</span>
        </a>
        <a href="{{ route('admin.teachers.index', array_merge(request()->only(['q']), ['status' => 'active'])) }}"
           class="btn btn-sm {{ $activeStatus === 'active' ? 'btn-success' : 'btn-secondary' }}">
            <x-ios-icon name="check-circle" size="14" /> Aktif
            <span class="badge bg-white text-dark ms-1">{{ $activeCount }}</span>
        </a>
    </div>

    <form method="GET" class="row g-2 align-items-end">
        @if(request()->filled('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="col-md-9">
            <label class="form-label small fw-semibold">Cari Guru</label>
            <input type="text" name="q" class="form-control" value="{{ request('q') }}"
                placeholder="Cari berdasarkan nama, username, atau email...">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-primary flex-grow-1" title="Cari"><x-ios-icon name="search" size="16" /> <span>Cari</span></button>
            <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary" title="Reset"><x-ios-icon name="refresh" size="16" /></a>
        </div>
    </form>
</div>

{{-- Tabel Guru dengan Form Hapus Massal --}}
<div class="card p-4">
    <form method="POST" action="{{ route('admin.teachers.bulk_destroy') }}" id="bulkTeacherForm"
          onsubmit="return confirm('Apakah Anda yakin ingin menghapus seluruh akun guru yang dipilih? Seluruh ujian yang dibuat oleh guru tersebut dan riwayat pengerjaannya akan ikut dihapus secara permanen.')">
        @csrf
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-2">
                <h5 class="fw-bold mb-0">Daftar Guru Terdaftar</h5>
                <span class="badge bg-secondary">{{ $teachers->total() }} guru</span>
            </div>
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm btn-outline-success" id="btnBulkActivateTeachers" disabled
                        onclick="submitBulkActivateTeachers()" title="Aktifkan Guru Terpilih">
                    <x-ios-icon name="check-circle" size="15" /> <span>Aktifkan (<span id="selectedActivateCountTeachers">0</span>)</span>
                </button>
                <button type="submit" class="btn btn-sm btn-outline-danger" id="btnBulkDeleteTeachers" disabled title="Hapus Guru Terpilih">
                    <x-ios-icon name="trash" size="15" /> <span>Hapus (<span id="selectedCountTeachers">0</span>)</span>
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:40px" class="text-center">
                            <input type="checkbox" class="form-check-input" id="checkAllTeachers" onclick="toggleAllTeachers(this)">
                        </th>
                        <th style="width:50px" class="text-center">No.</th>
                        <th>Nama Lengkap</th>
                        <th>Username Login</th>
                        <th class="text-center">Status Akun</th>
                        <th class="text-center" style="width: 1%; white-space: nowrap;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" name="teacher_ids[]" value="{{ $teacher->id }}" class="form-check-input teacher-checkbox" onclick="updateBulkDeleteTeachersState()">
                            </td>
                            <td class="text-center text-secondary fw-bold">{{ $teachers->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-bold text-dark">{{ $teacher->name }}</div>
                                @if($teacher->email)
                                    <div class="small text-secondary">{{ $teacher->email }}</div>
                                @endif
                            </td>
                            <td><code>{{ $teacher->username }}</code></td>
                            <td class="text-center">
                                @if($teacher->isActiveAccount())
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        ✓ Aktif
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                        ⏳ Menunggu Aktivasi
                                    </span>
                                @endif
                            </td>
                            <td class="text-center" style="white-space: nowrap;">
                                <div class="table-action-group justify-content-center">
                                    @if(!$teacher->isActiveAccount())
                                        <button type="button" class="btn-action btn-action-success"
                                            onclick='submitTeacherStatusToggle(@json(route("admin.teachers.activate", $teacher)), @json("Aktifkan akun guru \"" . $teacher->name . "\" sekarang?"))'
                                            title="Aktifkan Akun Guru" aria-label="Aktifkan">
                                            <x-ios-icon name="check" size="14" /> <span>Aktifkan</span>
                                        </button>
                                    @else
                                        <button type="button" class="btn-action btn-action-secondary btn-action-icon"
                                            onclick='submitTeacherStatusToggle(@json(route("admin.teachers.deactivate", $teacher)), @json("Nonaktifkan akun guru \"" . $teacher->name . "\"?"))'
                                            title="Nonaktifkan Akun Guru" aria-label="Nonaktifkan">
                                            <x-ios-icon name="xmark" size="14" />
                                        </button>
                                    @endif
                                    <button type="button" class="btn-action btn-action-warning btn-action-icon"
                                        onclick='confirmSingleResetTeacher(@json($teacher->name), @json(route("admin.users.password.reset", $teacher)))' title="Reset Password Guru" aria-label="Reset Password">
                                        <x-ios-icon name="key" size="14" />
                                    </button>
                                    <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn-action btn-action-secondary btn-action-icon" title="Edit Data Guru" aria-label="Edit">
                                        <x-ios-icon name="pencil" size="14" />
                                    </a>
                                    <button type="button" class="btn-action btn-action-danger btn-action-icon"
                                        onclick="confirmSingleDeleteTeacher('{{ $teacher->id }}', '{{ addslashes($teacher->name) }}')" title="Hapus Guru" aria-label="Hapus">
                                        <x-ios-icon name="trash" size="14" />
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <div class="ios-squircle ios-tile-slate mx-auto mb-2" style="width:48px;height:48px;">
                                    <x-ios-icon name="graduationcap" size="24" />
                                </div>
                                <div class="mt-2 small">Belum ada data guru terdaftar.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </form>

    {{-- Form Single Delete, Toggle Status & Reset Password tersembunyi agar tidak bertabrakan dengan form bulk --}}
    <form id="singleDeleteTeacherForm" method="POST" style="display:none;">
        @csrf
        @method('DELETE')
    </form>
    <form id="singleResetTeacherForm" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="mode" value="default">
    </form>
    <form id="singleToggleTeacherActiveForm" method="POST" style="display:none;">
        @csrf
    </form>
    <form id="bulkActivateTeachersForm" method="POST" action="{{ route('admin.teachers.bulk_activate') }}" style="display:none;">
        @csrf
        <div id="bulkActivateTeacherInputs"></div>
    </form>

    @if($teachers->hasPages())
    <div class="mt-3">
        {{ $teachers->links() }}
    </div>
    @endif
</div>

@push('scripts')
<script>
function toggleAllTeachers(master) {
    const checkboxes = document.querySelectorAll('.teacher-checkbox');
    checkboxes.forEach(cb => cb.checked = master.checked);
    updateBulkDeleteTeachersState();
}

function updateBulkDeleteTeachersState() {
    const checkboxes = document.querySelectorAll('.teacher-checkbox:checked');
    const totalCheckboxes = document.querySelectorAll('.teacher-checkbox');
    const master = document.getElementById('checkAllTeachers');
    const btn = document.getElementById('btnBulkDeleteTeachers');
    const btnAct = document.getElementById('btnBulkActivateTeachers');
    const countSpan = document.getElementById('selectedCountTeachers');
    const countActSpan = document.getElementById('selectedActivateCountTeachers');

    if (countSpan) countSpan.textContent = checkboxes.length;
    if (countActSpan) countActSpan.textContent = checkboxes.length;
    if (btn) btn.disabled = checkboxes.length === 0;
    if (btnAct) btnAct.disabled = checkboxes.length === 0;
    if (master && totalCheckboxes.length > 0) {
        master.checked = checkboxes.length === totalCheckboxes.length;
    }
}

function submitTeacherStatusToggle(actionUrl, message) {
    if (confirm(message)) {
        const form = document.getElementById('singleToggleTeacherActiveForm');
        form.action = actionUrl;
        form.submit();
    }
}

function submitBulkActivateTeachers() {
    const checked = document.querySelectorAll('.teacher-checkbox:checked');
    if (checked.length === 0) return;
    if (!confirm('Aktifkan ' + checked.length + ' akun guru terpilih?')) return;

    const container = document.getElementById('bulkActivateTeacherInputs');
    container.innerHTML = '';
    checked.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'teacher_ids[]';
        input.value = cb.value;
        container.appendChild(input);
    });
    document.getElementById('bulkActivateTeachersForm').submit();
}

function confirmSingleDeleteTeacher(id, name) {
    if (confirm('Yakin menghapus akun guru ' + name + '? Semua ujian yang dibuat beserta riwayat pengerjaannya akan ikut terhapus.')) {
        const form = document.getElementById('singleDeleteTeacherForm');
        form.action = '{{ url("/admin/guru") }}/' + id;
        form.submit();
    }
}

function confirmSingleResetTeacher(name, actionUrl) {
    if (confirm('Reset password untuk guru "' + name + '" menjadi default (Password123!)?')) {
        const form = document.getElementById('singleResetTeacherForm');
        form.action = actionUrl;
        form.submit();
    }
}
</script>
@endpush

@endsection
