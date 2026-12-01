@extends('layouts.app')
@section('title', 'Reset Password Akun User — ' . ($school->school_name ?: 'CBT Sekolah'))
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div class="d-flex align-items-center gap-3">
        <div class="ios-squircle ios-tile-orange" style="width:46px;height:46px;">
            <x-ios-icon name="key" size="24" />
        </div>
        <div>
            <h2 class="mb-0 fw-bold">Reset Password Akun</h2>
            <p class="text-secondary small mb-0">Atur ulang kata sandi akun siswa, guru, kepala sekolah, maupun admin secara satuan atau massal</p>
        </div>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-sm btn-secondary" title="Kembali ke Dashboard">
        <x-ios-icon name="chevron-left" size="16" /> <span>Kembali</span>
    </a>
</div>

{{-- Hasil Reset Password Baru --}}
@include('partials.reset-credentials-alert')

{{-- Filter Role & Pencarian --}}
<div class="card p-4 mb-4">
    <div class="d-flex flex-wrap gap-2 mb-3">
        @php $activeRole = request('role', ''); @endphp
        <a href="{{ route('admin.users.password.index', request()->only(['q'])) }}"
           class="btn btn-sm {{ $activeRole === '' ? 'btn-primary' : 'btn-secondary' }}">
            Semua <span class="badge bg-white text-dark ms-1">{{ $roleCounts['all'] }}</span>
        </a>
        <a href="{{ route('admin.users.password.index', array_merge(request()->only(['q', 'kelas']), ['role' => 'siswa'])) }}"
           class="btn btn-sm {{ $activeRole === 'siswa' ? 'btn-primary' : 'btn-secondary' }}">
            <x-ios-icon name="users" size="14" /> Siswa <span class="badge bg-white text-dark ms-1">{{ $roleCounts['siswa'] }}</span>
        </a>
        <a href="{{ route('admin.users.password.index', array_merge(request()->only(['q']), ['role' => 'guru'])) }}"
           class="btn btn-sm {{ $activeRole === 'guru' ? 'btn-primary' : 'btn-secondary' }}">
            <x-ios-icon name="graduationcap" size="14" /> Guru <span class="badge bg-white text-dark ms-1">{{ $roleCounts['guru'] }}</span>
        </a>
        <a href="{{ route('admin.users.password.index', array_merge(request()->only(['q']), ['role' => 'kepala_sekolah'])) }}"
           class="btn btn-sm {{ $activeRole === 'kepala_sekolah' ? 'btn-primary' : 'btn-secondary' }}">
            <x-ios-icon name="person" size="14" /> Kepsek <span class="badge bg-white text-dark ms-1">{{ $roleCounts['kepala_sekolah'] }}</span>
        </a>
        <a href="{{ route('admin.users.password.index', array_merge(request()->only(['q']), ['role' => 'admin'])) }}"
           class="btn btn-sm {{ $activeRole === 'admin' ? 'btn-primary' : 'btn-secondary' }}">
            <x-ios-icon name="shield" size="14" /> Admin <span class="badge bg-white text-dark ms-1">{{ $roleCounts['admin'] }}</span>
        </a>
    </div>

    <form method="GET" action="{{ route('admin.users.password.index') }}" class="row g-2 align-items-end">
        @if(request()->filled('role'))
            <input type="hidden" name="role" value="{{ request('role') }}">
        @endif
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Cari Akun</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nama, username, NIS, atau kelas...">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Filter Kelas (Siswa)</label>
            <select name="kelas" class="form-select">
                <option value="">Semua Kelas</option>
                @foreach($classes as $cls)
                    <option value="{{ $cls }}" @selected(request('kelas') === $cls)>{{ $cls }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-primary flex-grow-1" title="Cari">
                <x-ios-icon name="search" size="16" /> <span>Cari</span>
            </button>
            <a href="{{ route('admin.users.password.index') }}" class="btn btn-secondary" title="Reset Filter">
                <x-ios-icon name="refresh" size="16" />
            </a>
        </div>
    </form>
</div>

{{-- Tabel Daftar Akun + Reset Massal --}}
<div class="card p-4">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <h5 class="fw-bold mb-0">Daftar Akun Pengguna</h5>
            <span class="badge bg-secondary">{{ $users->total() }} akun</span>
        </div>
        <button type="button" class="btn btn-sm btn-warning fw-semibold" id="btnOpenBulkReset" disabled onclick="openBulkResetModal()">
            <x-ios-icon name="key" size="15" />
            <span>Reset Massal (<span id="selectedResetCount">0</span>)</span>
        </button>
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width:40px" class="text-center">
                        <input type="checkbox" class="form-check-input" id="checkAllUsers" onclick="toggleAllResetUsers(this)">
                    </th>
                    <th style="width:50px" class="text-center">No.</th>
                    <th>Nama Pengguna</th>
                    <th>Username</th>
                    <th>Role / Kelas</th>
                    <th>Status Password</th>
                    <th class="text-center" style="width:1%; white-space:nowrap;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td class="text-center">
                        <input type="checkbox" value="{{ $u->id }}" class="form-check-input reset-user-checkbox" onclick="updateBulkResetState()">
                    </td>
                    <td class="text-center text-secondary fw-bold">{{ $users->firstItem() + $loop->index }}</td>
                    <td>
                        <div class="fw-bold text-dark">{{ $u->name }}</div>
                        @if($u->student_number)
                            <div class="text-secondary small">NIS: {{ $u->student_number }}</div>
                        @endif
                    </td>
                    <td><code>{{ $u->username }}</code></td>
                    <td>
                        @if($u->role === 'admin')
                            <span class="badge bg-danger">ADMIN</span>
                        @elseif($u->role === 'kepala_sekolah')
                            <span class="badge user-role-kepsek">KEPALA SEKOLAH</span>
                        @elseif($u->role === 'guru')
                            <span class="badge bg-info">GURU</span>
                        @else
                            <span class="badge bg-primary">SISWA</span>
                            @if($u->class_name)
                                <span class="badge bg-secondary ms-1">{{ $u->class_name }}</span>
                            @endif
                        @endif
                    </td>
                    <td>
                        @if($u->plain_password)
                            <div class="d-inline-flex align-items-center gap-1">
                                <code class="px-2 py-1 rounded bg-light border text-dark small plain-pwd-mask" data-plain="{{ $u->plain_password }}">••••••••</code>
                                <button type="button" class="btn-action btn-action-secondary btn-action-icon" onclick="toggleRowPwd(this)" title="Lihat Password Default/Reset">
                                    <x-ios-icon name="eye" size="13" />
                                </button>
                            </div>
                        @else
                            <span class="badge bg-secondary-subtle text-secondary border d-inline-flex align-items-center gap-1">
                                <x-ios-icon name="lock" size="12" /> Sandi Pribadi
                            </span>
                        @endif
                    </td>
                    <td class="text-center" style="white-space: nowrap;">
                        <div class="table-action-group justify-content-center">
                            <button type="button" class="btn-action btn-action-warning"
                                    onclick='openSingleResetModal({{ $u->id }}, @json($u->name), @json($u->username), @json(route("admin.users.password.reset", $u)))'
                                    title="Reset Password {{ $u->name }}">
                                <x-ios-icon name="key" size="14" /> <span>Reset</span>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted py-5">
                        <div class="ios-squircle ios-tile-slate mx-auto mb-2" style="width:48px;height:48px;">
                            <x-ios-icon name="users" size="24" />
                        </div>
                        <div class="mt-2 small">Tidak ada akun pengguna yang sesuai dengan filter.</div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($users->hasPages())
    <div class="mt-3">
        {{ $users->links() }}
    </div>
    @endif
</div>

{{-- Modal Reset Password Tunggal --}}
<div class="modal fade" id="singleResetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card p-3">
            <div class="modal-header border-0 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="ios-squircle ios-tile-orange" style="width:36px;height:36px;">
                        <x-ios-icon name="key" size="18" />
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Reset Password Akun</h5>
                        <div class="small text-secondary"><span id="singleResetName"></span> (<code id="singleResetUsername"></code>)</div>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" id="singleResetForm" action="">
                @csrf
                <div class="modal-body pt-2">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Metode Reset Password</label>
                        <div class="d-flex flex-column gap-2">
                            <div class="glass-well p-3">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="radio" name="mode" id="singleModeAuto" value="default" checked onchange="toggleSingleManualInput()">
                                    <label class="form-check-label fw-semibold ms-1" for="singleModeAuto" style="cursor:pointer;">
                                        Password Default (<code>Password123!</code>)
                                        <span class="d-block small text-secondary fw-normal">Reset cepat ke sandi bawaan sistem <strong>Password123!</strong>.</span>
                                    </label>
                                </div>
                            </div>
                            <div class="glass-well p-3">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="radio" name="mode" id="singleModeManual" value="manual" onchange="toggleSingleManualInput()">
                                    <label class="form-check-label fw-semibold ms-1" for="singleModeManual" style="cursor:pointer;">
                                        Tentukan Sendiri (Manual)
                                        <span class="d-block small text-secondary fw-normal">Ketik kata sandi baru secara manual (minimal 6 karakter).</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2 d-none" id="singleManualInputWrap">
                        <label class="form-label small fw-semibold" for="singleNewPassword">Password Baru</label>
                        <input type="text" name="new_password" id="singleNewPassword" class="form-control" placeholder="Minimal 6 karakter..." minlength="6" autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4">
                        <x-ios-icon name="check" size="16" /> <span>Reset Sekarang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Reset Password Massal --}}
<div class="modal fade" id="bulkResetModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card p-3">
            <div class="modal-header border-0 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="ios-squircle ios-tile-orange" style="width:36px;height:36px;">
                        <x-ios-icon name="key" size="18" />
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Reset Password Massal</h5>
                        <div class="small text-secondary"><span id="bulkModalCount">0</span> akun terpilih akan direset</div>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" id="bulkResetForm" action="{{ route('admin.users.password.bulk_reset') }}">
                @csrf
                <div id="bulkHiddenUserInputs"></div>
                <div class="modal-body pt-2">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Metode Reset Massal</label>
                        <div class="d-flex flex-column gap-2">
                            <div class="glass-well p-3">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="radio" name="mode" id="bulkModeAuto" value="default" checked onchange="toggleBulkManualInput()">
                                    <label class="form-check-label fw-semibold ms-1" for="bulkModeAuto" style="cursor:pointer;">
                                        Password Default (<code>Password123!</code>)
                                    </label>
                                </div>
                            </div>
                            <div class="glass-well p-3">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="radio" name="mode" id="bulkModeManual" value="manual" onchange="toggleBulkManualInput()">
                                    <label class="form-check-label fw-semibold ms-1" for="bulkModeManual" style="cursor:pointer;">
                                        Samakan Satu Password untuk Semua
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2 d-none" id="bulkManualInputWrap">
                        <label class="form-label small fw-semibold" for="bulkNewPassword">Password Baru Bersama</label>
                        <input type="text" name="new_password" id="bulkNewPassword" class="form-control" placeholder="Minimal 6 karakter..." minlength="6" autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-danger px-4">
                        <x-ios-icon name="check" size="16" /> <span>Reset Semua Terpilih</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleRowPwd(btn) {
    const mask = btn.parentElement.querySelector('.plain-pwd-mask');
    if (!mask) return;
    if (mask.textContent === '••••••••') {
        mask.textContent = mask.dataset.plain || '';
    } else {
        mask.textContent = '••••••••';
    }
}

function openSingleResetModal(userId, name, username, actionUrl) {
    document.getElementById('singleResetName').textContent = name;
    document.getElementById('singleResetUsername').textContent = username;
    document.getElementById('singleResetForm').action = actionUrl;
    document.getElementById('singleModeAuto').checked = true;
    document.getElementById('singleNewPassword').value = '';
    toggleSingleManualInput();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('singleResetModal')).show();
}

function toggleSingleManualInput() {
    const isManual = document.getElementById('singleModeManual').checked;
    const wrap = document.getElementById('singleManualInputWrap');
    const input = document.getElementById('singleNewPassword');
    wrap.classList.toggle('d-none', !isManual);
    input.required = isManual;
}

function toggleAllResetUsers(master) {
    document.querySelectorAll('.reset-user-checkbox').forEach(cb => {
        cb.checked = master.checked;
    });
    updateBulkResetState();
}

function updateBulkResetState() {
    const checked = document.querySelectorAll('.reset-user-checkbox:checked');
    const all = document.querySelectorAll('.reset-user-checkbox');
    document.getElementById('selectedResetCount').textContent = checked.length;
    document.getElementById('btnOpenBulkReset').disabled = (checked.length === 0);
    const checkAll = document.getElementById('checkAllUsers');
    if (checkAll) {
        checkAll.checked = (all.length > 0 && checked.length === all.length);
    }
}

function openBulkResetModal() {
    const checked = document.querySelectorAll('.reset-user-checkbox:checked');
    const container = document.getElementById('bulkHiddenUserInputs');
    container.innerHTML = '';
    checked.forEach(cb => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'user_ids[]';
        input.value = cb.value;
        container.appendChild(input);
    });
    document.getElementById('bulkModalCount').textContent = checked.length;
    document.getElementById('bulkModeAuto').checked = true;
    document.getElementById('bulkNewPassword').value = '';
    toggleBulkManualInput();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('bulkResetModal')).show();
}

function toggleBulkManualInput() {
    const isManual = document.getElementById('bulkModeManual').checked;
    const wrap = document.getElementById('bulkManualInputWrap');
    const input = document.getElementById('bulkNewPassword');
    wrap.classList.toggle('d-none', !isManual);
    input.required = isManual;
}
</script>
@endpush
@endsection
