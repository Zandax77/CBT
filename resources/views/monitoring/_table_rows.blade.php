@forelse($attempts as $a)
<tr>
    <td class="text-center text-secondary small fw-bold">{{ $attempts->firstItem() + $loop->index }}</td>
    <td>
        <div class="fw-bold text-dark">{{ $a->user->name }}</div>
        <div class="text-secondary small">NIS: {{ $a->user->student_number ?? '—' }}</div>
    </td>
    <td>
        <span class="badge bg-secondary">{{ $a->user->class_name ?? '—' }}</span>
    </td>
    <td>
        <div class="small fw-semibold">{{ $a->started_at ? $a->started_at->format('H:i:s') : '—' }}</div>
        <small class="text-secondary">{{ $a->started_at ? $a->started_at->format('d/m/Y') : '' }}</small>
    </td>
    <td>
        @if($a->submitted_at)
            @if($a->force_submitted)
                <span class="badge bg-danger d-inline-flex align-items-center gap-1">
                    <x-ios-icon name="warning" size="12" /> Dikumpulkan Paksa
                </span>
            @else
                <span class="badge bg-success d-inline-flex align-items-center gap-1">
                    <x-ios-icon name="check" size="12" /> Selesai ({{ $a->submitted_at->format('H:i') }})
                </span>
            @endif
        @else
            <span class="badge bg-primary d-inline-flex align-items-center gap-1">
                <span class="live-dot live-dot-sm"></span> Mengerjakan
            </span>
        @endif
    </td>
    <td>
        @if($a->violations > 0)
            <div class="d-flex align-items-center gap-1">
                <span class="badge bg-danger d-inline-flex align-items-center gap-1">
                    <x-ios-icon name="warning" size="12" /> {{ $a->violations }}x
                </span>
                @if(!empty($a->violation_log))
                    <button type="button" class="btn-action btn-action-danger"
                            onclick='showViolationLog(@json($a->user->name), @json($a->violation_log))'
                            title="Lihat Rincian Pelanggaran">
                        <x-ios-icon name="eye" size="14" /> Log
                    </button>
                @endif
            </div>
        @else
            <span class="badge bg-success d-inline-flex align-items-center gap-1">
                <x-ios-icon name="check-circle" size="12" /> Tertib
            </span>
        @endif
    </td>
    <td class="text-center">
        @if($a->submitted_at)
            <span class="badge fs-6 px-3 py-1 bg-primary font-monospace fw-bold">
                {{ number_format($a->score, 2) }}
            </span>
        @else
            <span class="text-muted small">—</span>
        @endif
    </td>
</tr>
@empty
<tr>
    <td colspan="7" class="text-center text-muted py-5">
        <div class="ios-squircle ios-tile-slate mx-auto mb-2" style="width:48px;height:48px;">
            <x-ios-icon name="live" size="24" />
        </div>
        <div class="mt-2 small">Belum ada aktivitas peserta untuk kriteria ini.</div>
    </td>
</tr>
@endforelse
