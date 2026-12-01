@extends('layouts.app')
@section('title', 'Monitoring Kegiatan Ujian — ' . ($school->school_name ?: 'CBT Sekolah'))
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <div class="d-flex align-items-center gap-2">
            <h2 class="mb-0 fw-bold">Monitoring Kegiatan Ujian</h2>
            <span class="badge bg-success d-inline-flex align-items-center gap-1 px-3 py-1" style="font-size:0.75rem;">
                <span class="live-dot"></span> LIVE MONITOR
            </span>
        </div>
        <p class="text-secondary small mb-0">Pantau jalannya ujian, kehadiran peserta, status pengerjaan, dan integritas pelaksanaan CBT secara langsung</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <label class="auto-refresh-pill user-glass-pill m-0" for="autoRefreshToggle" style="cursor: pointer;">
            <span class="form-check form-switch m-0 p-0 d-inline-flex align-items-center" style="min-height: auto;">
                <input class="form-check-input m-0 monitoring-switch-input" type="checkbox" id="autoRefreshToggle" checked style="cursor: pointer;">
            </span>
            <span class="small fw-semibold text-secondary text-nowrap user-select-none">
                Auto-Refresh (<span id="refreshTimer">15</span>s)
            </span>
        </label>
        <button type="button" id="btnManualRefresh" class="btn btn-sm btn-secondary d-inline-flex align-items-center gap-1" style="height: 36px;" onclick="refreshMonitoringData(true)" title="Segarkan Data">
            <span id="refreshSpinIcon" class="d-inline-flex align-items-center"><x-ios-icon name="refresh" size="16" /></span>
            <span class="d-none d-sm-inline">Segarkan</span>
        </button>
    </div>
</div>

{{-- ── 1. KPI / Ringkasan Global Aktivitas ── --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="apple-stat-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="ios-squircle ios-tile-green" style="width:42px;height:42px;">
                    <x-ios-icon name="live" size="21" />
                </div>
                <span class="badge bg-success" style="font-size:0.68rem;">Aktif</span>
            </div>
            <div class="apple-stat-value fs-3" id="kpiActiveExams">{{ $globalStats['active_exams'] }}</div>
            <div class="apple-stat-label">Ujian Berlangsung</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="apple-stat-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="ios-squircle ios-tile-blue" style="width:42px;height:42px;">
                    <x-ios-icon name="laptop" size="21" />
                </div>
                <span class="badge bg-primary" style="font-size:0.68rem;">Online</span>
            </div>
            <div class="apple-stat-value fs-3" id="kpiStudentsOnline">{{ $globalStats['students_online'] }}</div>
            <div class="apple-stat-label">Sedang Ujian</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="apple-stat-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="ios-squircle ios-tile-purple" style="width:42px;height:42px;">
                    <x-ios-icon name="check-circle" size="21" />
                </div>
                <span class="badge bg-secondary" style="font-size:0.68rem;">Selesai</span>
            </div>
            <div class="apple-stat-value fs-3" id="kpiTotalSubmitted">{{ $globalStats['total_submitted'] }}</div>
            <div class="apple-stat-label">Terkumpul</div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="apple-stat-card p-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="ios-squircle ios-tile-red" style="width:42px;height:42px;">
                    <x-ios-icon name="warning" size="21" />
                </div>
                <span class="badge bg-danger" style="font-size:0.68rem;">Integritas</span>
            </div>
            <div class="apple-stat-value fs-3" id="kpiTotalViolations">{{ $globalStats['total_violations'] }}</div>
            <div class="apple-stat-label">Pelanggaran</div>
        </div>
    </div>
</div>

{{-- ── 2. Pemilihan Ujian yang Dipantau ── --}}
<div class="card p-4 mb-4">
    <form method="GET" action="{{ route('monitoring.index') }}" id="examSelectForm" class="row g-3 align-items-center">
        <div class="col-md-7">
            <label class="form-label small fw-bold mb-1" for="select_exam">Pilih Ujian untuk Dipantau:</label>
            <select name="exam_id" id="select_exam" class="form-select" onchange="document.getElementById('examSelectForm').submit()">
                @forelse($exams as $ex)
                    <option value="{{ $ex->id }}" @selected($selectedExam && $selectedExam->id == $ex->id)>
                        {{ $ex->isActive() ? '[AKTIF] ' : ($ex->ends_at < now() ? '[SELESAI] ' : '[TERJADWAL] ') }}
                        {{ $ex->title }} &mdash; {{ $ex->subject }} ({{ $ex->getTargetBadgeLabel() }})
                    </option>
                @empty
                    <option value="">Belum ada ujian yang dipublikasikan</option>
                @endforelse
            </select>
        </div>
        <div class="col-md-5 d-flex gap-2 justify-content-md-end mt-3 mt-md-auto">
            @if($selectedExam)
                <a href="{{ route('admin.grades.index', ['exam_id' => $selectedExam->id]) }}" class="btn btn-sm btn-outline-success" title="Rekap Nilai Ujian">
                    <x-ios-icon name="chart-bar" size="16" /> <span>Rekap</span>
                </a>
                <a href="{{ route('results.admin', ['exam_id' => $selectedExam->id]) }}" class="btn btn-sm btn-outline-primary" title="Hasil &amp; Rilis Nilai">
                    <x-ios-icon name="clipboard" size="16" /> <span>Hasil</span>
                </a>
            @endif
        </div>
    </form>

    @if($selectedExam)
    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: rgba(0,0,0,0.06) !important;">
        <div class="d-flex align-items-center gap-3 flex-wrap">
            <div>
                <span class="text-secondary small">Jadwal:</span>
                <span class="fw-semibold small ms-1">{{ $selectedExam->starts_at->format('d/m/Y H:i') }} - {{ $selectedExam->ends_at->format('H:i') }} WIB</span>
            </div>
            <div>
                <span class="text-secondary small">Durasi:</span>
                <span class="fw-semibold small ms-1">{{ $selectedExam->duration_minutes }} Menit</span>
            </div>
            <div>
                <span class="text-secondary small">Token:</span>
                <code class="px-2 py-0 rounded ms-1" style="background:rgba(0,113,227,0.08); color:var(--apple-blue); font-weight:700;">{{ $selectedExam->token }}</code>
            </div>
        </div>
        <div id="examStatusBadgeWrap">
            @if($selectedExam->isActive())
                <span class="badge bg-success" id="examStatusBadge">🟢 Ujian Sedang Berlangsung</span>
            @elseif($selectedExam->ends_at < now())
                <span class="badge bg-secondary" id="examStatusBadge">⚪ Ujian Telah Selesai</span>
            @else
                <span class="badge bg-info" id="examStatusBadge">🔵 Ujian Belum Dimulai</span>
            @endif
        </div>
    </div>
    @endif
</div>

@if($selectedExam)
{{-- ── 3. Metrik Statistik Ujian Terpilih ── --}}
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card p-3 h-100">
            <h6 class="fw-bold mb-2">Statistik Partisipasi &amp; Kehadiran Peserta</h6>
            <div class="row g-2 text-center my-auto">
                <div class="col-6 col-sm-3">
                    <div class="glass-well p-2">
                        <div class="fs-4 fw-bold text-dark" id="statEligible">{{ $stats['total_eligible'] }}</div>
                        <div class="text-secondary" style="font-size:0.72rem;">Peserta Terdaftar</div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="glass-well p-2" style="background:rgba(0,113,227,0.06);">
                        <div class="fs-4 fw-bold text-primary" id="statInProgress">{{ $stats['in_progress_count'] }}</div>
                        <div class="text-secondary" style="font-size:0.72rem;">Sedang Mengerjakan</div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="glass-well p-2" style="background:rgba(52,199,89,0.06);">
                        <div class="fs-4 fw-bold text-success" id="statSubmitted">{{ $stats['submitted_count'] }}</div>
                        <div class="text-secondary" style="font-size:0.72rem;">Sudah Selesai</div>
                    </div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="glass-well p-2">
                        <div class="fs-4 fw-bold text-muted" id="statUnstarted">{{ $stats['unstarted_count'] }}</div>
                        <div class="text-secondary" style="font-size:0.72rem;">Belum Mulai</div>
                    </div>
                </div>
            </div>

            @php
                $participationPercent = $stats['total_eligible'] > 0 ? round(($stats['started_count'] / $stats['total_eligible']) * 100) : 0;
            @endphp
            <div class="mt-3">
                <div class="d-flex justify-content-between small text-secondary mb-1 flex-wrap gap-1">
                    <span>Tingkat Kehadiran: <b id="statParticipationPercent">{{ $participationPercent }}%</b></span>
                    <span id="statStartedCountText">{{ $stats['started_count'] }} dari {{ $stats['total_eligible'] }} Siswa Telah Masuk</span>
                </div>
                <div class="progress" style="height: 7px; background: rgba(0,0,0,0.06); border-radius: 9999px;">
                    <div class="progress-bar bg-success" id="statParticipationBar" role="progressbar" style="width: {{ $participationPercent }}%; border-radius: 9999px; transition: width 0.35s ease;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card p-3 h-100">
            <h6 class="fw-bold mb-2">Evaluasi Nilai &amp; Integritas</h6>
            <div class="d-flex flex-column justify-content-between h-100">
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: rgba(0,0,0,0.05) !important;">
                    <span class="small text-secondary">Rata-rata Nilai:</span>
                    <span class="fw-bold fs-5 text-dark font-monospace" id="statAvgScore">{{ number_format($stats['avg_score'], 2) }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="border-color: rgba(0,0,0,0.05) !important;">
                    <span class="small text-secondary">Nilai Tertinggi / Terendah:</span>
                    <span class="small fw-bold"><span class="text-success" id="statMaxScore">{{ $stats['max_score'] }}</span> / <span class="text-danger" id="statMinScore">{{ $stats['min_score'] }}</span></span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-2" style="border-color: rgba(0,0,0,0.05) !important;">
                    <span class="small text-secondary">Pelanggaran / Submit Paksa:</span>
                    <span class="badge {{ $stats['violations_count'] > 0 ? 'bg-danger' : 'bg-secondary' }}" id="statViolationsBadge">
                        {{ $stats['violations_count'] }} / {{ $stats['force_submitted_count'] }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ── 4. Tabel Pemantauan Peserta Real-Time ── --}}
<div class="card p-4">
    {{-- Filter Bar --}}
    <form method="GET" action="{{ route('monitoring.index') }}" class="row g-2 align-items-end mb-3">
        <input type="hidden" name="exam_id" value="{{ $selectedExam->id }}">
        
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Filter Status Pengerjaan</label>
            <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Status Peserta</option>
                <option value="in_progress" @selected(request('status') === 'in_progress')>🟢 Sedang Mengerjakan</option>
                <option value="submitted" @selected(request('status') === 'submitted')>🔵 Selesai Mengumpulkan</option>
                <option value="violations" @selected(request('status') === 'violations')>⚠️ Ada Pelanggaran</option>
                <option value="force_submitted" @selected(request('status') === 'force_submitted')>🔴 Dihentikan Paksa</option>
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label small fw-semibold">Filter Kelas</label>
            <select name="kelas" class="form-select form-select-sm" onchange="this.form.submit()">
                <option value="">Semua Kelas</option>
                @foreach($classes as $c)
                    <option value="{{ $c }}" @selected(request('kelas') === $c)>{{ $c }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label small fw-semibold">Cari Siswa</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Nama / Nomor Induk...">
        </div>

        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary flex-grow-1" title="Cari Siswa">
                <x-ios-icon name="search" size="15" />
                <span>Cari</span>
            </button>
            <a href="{{ route('monitoring.index', ['exam_id' => $selectedExam->id]) }}" class="btn btn-sm btn-secondary" title="Reset Filter">
                <x-ios-icon name="refresh" size="15" />
            </a>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 40px;" class="text-center">No.</th>
                    <th>Nama Peserta</th>
                    <th>Kelas</th>
                    <th>Waktu Mulai</th>
                    <th>Status Pengerjaan</th>
                    <th>Integritas &amp; Pelanggaran</th>
                    <th class="text-center">Nilai</th>
                </tr>
            </thead>
            @php
                $initialRowsHtml = view('monitoring._table_rows', compact('attempts'))->render();
                $initialPaginationHtml = $attempts->hasPages() ? $attempts->links()->toHtml() : '';
            @endphp
            <tbody id="monitoringTableBody">
                {!! $initialRowsHtml !!}
            </tbody>
        </table>
    </div>

    <div class="mt-3 {{ $attempts->hasPages() ? '' : 'd-none' }}" id="monitoringPagination">
        {!! $initialPaginationHtml !!}
    </div>
</div>
@endif

{{-- Modal Detail Log Pelanggaran --}}
<div class="modal fade" id="violationModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card p-3" style="border-radius:20px;">
            <div class="modal-header border-0 pb-2">
                <h5 class="modal-title fw-bold">⚠️ Rincian Pelanggaran Ujian</h5>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-0">
                <p class="small text-secondary mb-3">Peserta: <strong id="violatorName" class="text-dark"></strong></p>
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr>
                                <th style="width:50px;">No.</th>
                                <th>Waktu Kejadian</th>
                                <th>Jenis Pelanggaran</th>
                            </tr>
                        </thead>
                        <tbody id="violationListBody">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 pt-2">
                <button type="button" class="btn btn-sm btn-secondary w-100" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Partial Flicker-Free Auto-Refresh Functionality
const refreshInterval = 15;
let timerSeconds = refreshInterval;
let isRefreshing = false;
let lastTableHash = @json(isset($initialRowsHtml) ? md5($initialRowsHtml) : null);
let lastPaginationHash = @json(isset($initialPaginationHtml) ? md5($initialPaginationHtml) : null);

const timerElement = document.getElementById('refreshTimer');
const toggleElement = document.getElementById('autoRefreshToggle');
const spinIcon = document.getElementById('refreshSpinIcon');
const manualRefreshBtn = document.getElementById('btnManualRefresh');

// Restore toggle preference if saved
try {
    const savedAuto = localStorage.getItem('cbt_monitoring_auto_refresh');
    if (savedAuto !== null && toggleElement) {
        toggleElement.checked = (savedAuto === '1');
    }
} catch (_) {}

function setTextIfChanged(id, newValue) {
    const el = document.getElementById(id);
    if (!el) return;
    const strVal = String(newValue);
    if (el.textContent.trim() !== strVal) {
        el.textContent = strVal;
    }
}

function updateExamStatusBadge(status) {
    const badge = document.getElementById('examStatusBadge');
    if (!badge || !status) return;
    let cls = 'badge bg-info';
    let text = '🔵 Ujian Belum Dimulai';
    if (status === 'active') {
        cls = 'badge bg-success';
        text = '🟢 Ujian Sedang Berlangsung';
    } else if (status === 'ended') {
        cls = 'badge bg-secondary';
        text = '⚪ Ujian Telah Selesai';
    }
    if (badge.className !== cls) badge.className = cls;
    if (badge.textContent.trim() !== text) badge.textContent = text;
}

async function refreshMonitoringData(isManual = false) {
    if (isRefreshing) return;
    isRefreshing = true;

    if (spinIcon) spinIcon.classList.add('spin-refresh');
    if (isManual && manualRefreshBtn) manualRefreshBtn.disabled = true;

    try {
        const url = new URL(window.location.href);
        url.searchParams.set('_partial', '1');
        url.searchParams.set('_t', Date.now().toString());

        const res = await fetch(url.toString(), {
            method: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            cache: 'no-store'
        });

        if (!res.ok) throw new Error('HTTP ' + res.status);
        const data = await res.json();

        // 1. Update Global KPI Cards
        if (data.globalStats) {
            setTextIfChanged('kpiActiveExams', data.globalStats.active_exams);
            setTextIfChanged('kpiStudentsOnline', data.globalStats.students_online);
            setTextIfChanged('kpiTotalSubmitted', data.globalStats.total_submitted);
            setTextIfChanged('kpiTotalViolations', data.globalStats.total_violations);
        }

        // 2. Update Selected Exam Stats & Table
        if (data.selectedExamId && data.stats) {
            updateExamStatusBadge(data.examStatus);

            setTextIfChanged('statEligible', data.stats.total_eligible);
            setTextIfChanged('statInProgress', data.stats.in_progress_count);
            setTextIfChanged('statSubmitted', data.stats.submitted_count);
            setTextIfChanged('statUnstarted', data.stats.unstarted_count);

            const pct = data.stats.participation_percent ?? 0;
            setTextIfChanged('statParticipationPercent', pct + '%');
            setTextIfChanged('statStartedCountText', `${data.stats.started_count} dari ${data.stats.total_eligible} Siswa Telah Masuk`);

            const bar = document.getElementById('statParticipationBar');
            if (bar && bar.style.width !== pct + '%') {
                bar.style.width = pct + '%';
            }

            setTextIfChanged('statAvgScore', data.stats.avg_score_formatted ?? '0.00');
            setTextIfChanged('statMaxScore', data.stats.max_score);
            setTextIfChanged('statMinScore', data.stats.min_score);

            const vBadge = document.getElementById('statViolationsBadge');
            if (vBadge) {
                const vText = `${data.stats.violations_count} / ${data.stats.force_submitted_count}`;
                const vCls = 'badge ' + (data.stats.violations_count > 0 ? 'bg-danger' : 'bg-secondary');
                if (vBadge.className !== vCls) vBadge.className = vCls;
                if (vBadge.textContent.trim() !== vText) vBadge.textContent = vText;
            }

            // 3. Patch Table Body ONLY if content actually changed (zero flicker)
            const tbody = document.getElementById('monitoringTableBody');
            if (tbody && typeof data.tableRowsHtml === 'string' && data.tableHash !== lastTableHash) {
                tbody.innerHTML = data.tableRowsHtml;
                lastTableHash = data.tableHash;
            }

            // 4. Patch Pagination ONLY if changed
            const pagWrap = document.getElementById('monitoringPagination');
            if (pagWrap && typeof data.paginationHtml === 'string' && data.paginationHash !== lastPaginationHash) {
                pagWrap.innerHTML = data.paginationHtml;
                pagWrap.classList.toggle('d-none', data.paginationHtml.trim() === '');
                lastPaginationHash = data.paginationHash;
            }
        }
    } catch (err) {
        // Silent fail so UI never flickers or interrupts user; retries on next tick
        console.warn('Monitoring partial refresh gagal:', err);
    } finally {
        isRefreshing = false;
        timerSeconds = refreshInterval;
        if (timerElement) timerElement.textContent = timerSeconds;
        if (spinIcon) spinIcon.classList.remove('spin-refresh');
        if (manualRefreshBtn) manualRefreshBtn.disabled = false;
    }
}

setInterval(function() {
    if (document.hidden || isRefreshing) return;
    if (toggleElement && toggleElement.checked) {
        timerSeconds--;
        if (timerElement) timerElement.textContent = Math.max(0, timerSeconds);
        if (timerSeconds <= 0) {
            refreshMonitoringData(false);
        }
    }
}, 1000);

if (toggleElement) {
    toggleElement.addEventListener('change', function() {
        try {
            localStorage.setItem('cbt_monitoring_auto_refresh', this.checked ? '1' : '0');
        } catch (_) {}
        if (this.checked) {
            timerSeconds = refreshInterval;
            if (timerElement) timerElement.textContent = timerSeconds;
        }
    });
}

document.addEventListener('visibilitychange', function() {
    if (!document.hidden && toggleElement && toggleElement.checked) {
        refreshMonitoringData(false);
    }
});

// Show Violation Log Modal
function showViolationLog(studentName, logs) {
    document.getElementById('violatorName').textContent = studentName;
    const tbody = document.getElementById('violationListBody');
    tbody.innerHTML = '';

    if (!logs || logs.length === 0) {
        tbody.innerHTML = '<tr><td colspan="3" class="text-center text-muted">Tidak ada rincian.</td></tr>';
    } else {
        logs.forEach(function(item, idx) {
            const tr = document.createElement('tr');

            const tdNo = document.createElement('td');
            tdNo.className = 'text-center fw-bold';
            tdNo.textContent = idx + 1;

            let dateStr = '—';
            if (item.at) {
                const d = new Date(item.at);
                dateStr = d.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            }
            const tdTime = document.createElement('td');
            tdTime.className = 'small font-monospace';
            tdTime.textContent = dateStr;

            const tdReason = document.createElement('td');
            tdReason.className = 'small text-danger fw-semibold';
            tdReason.textContent = item.reason || 'Pelanggaran jendela ujian';

            tr.appendChild(tdNo);
            tr.appendChild(tdTime);
            tr.appendChild(tdReason);
            tbody.appendChild(tr);
        });
    }

    const modal = bootstrap.Modal.getOrCreateInstance(document.getElementById('violationModal'));
    modal.show();
}
</script>
@endpush

<style>
.auto-refresh-pill {
    height: 36px;
    padding: 0 14px !important;
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.monitoring-switch-input {
    margin-left: 0 !important;
    float: none !important;
    flex-shrink: 0;
}
.spin-refresh {
    animation: spinRefresh 0.7s linear infinite;
}
@keyframes spinRefresh {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
.live-dot {
    width: 8px;
    height: 8px;
    background-color: #34c759;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 rgba(52, 199, 89, 0.4);
    animation: livePulse 1.8s infinite;
}
.live-dot-sm {
    width: 6px;
    height: 6px;
    background-color: #0071e3;
    animation: livePulseBlue 1.8s infinite;
}
@keyframes livePulse {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(52, 199, 89, 0.7); }
    70% { transform: scale(1.1); box-shadow: 0 0 0 6px rgba(52, 199, 89, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(52, 199, 89, 0); }
}
@keyframes livePulseBlue {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 113, 227, 0.7); }
    70% { transform: scale(1.1); box-shadow: 0 0 0 6px rgba(0, 113, 227, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(0, 113, 227, 0); }
}
</style>

@endsection
