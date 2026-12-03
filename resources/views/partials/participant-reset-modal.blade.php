{{-- Modal Reset Password Peserta Ujian (dipakai di halaman & modal peserta ujian) --}}
<div class="modal fade" id="participantResetModal" tabindex="-1" style="z-index: 1065;" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content glass-card p-3 border-0 shadow-lg">
            <div class="modal-header border-0 pb-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="ios-squircle ios-tile-orange" style="width:36px;height:36px;">
                        <x-ios-icon name="key" size="18" />
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Reset Password Peserta</h5>
                        <div class="small text-secondary"><span id="pResetName"></span> (<code id="pResetUsername"></code>)</div>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <form method="POST" id="participantResetForm" action="">
                @csrf
                <div class="modal-body pt-2">
                    <div class="alert alert-danger py-2 px-3 small d-none mb-3" id="pResetError"></div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Metode Reset Password</label>
                        <div class="d-flex flex-column gap-2">
                            <div class="glass-well p-3">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="radio" name="mode" id="pResetModeDefault" value="default" checked onchange="toggleParticipantResetManual()">
                                    <label class="form-check-label fw-semibold ms-1" for="pResetModeDefault" style="cursor:pointer;">
                                        Password Default (<code>Password123!</code>)
                                        <span class="d-block small text-secondary fw-normal">Reset cepat ke sandi bawaan sistem <strong>Password123!</strong>.</span>
                                    </label>
                                </div>
                            </div>
                            <div class="glass-well p-3">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="radio" name="mode" id="pResetModeAuto" value="auto" onchange="toggleParticipantResetManual()">
                                    <label class="form-check-label fw-semibold ms-1" for="pResetModeAuto" style="cursor:pointer;">
                                        Acak Otomatis (8 Karakter)
                                        <span class="d-block small text-secondary fw-normal">Sistem membuat sandi acak yang mudah dibaca.</span>
                                    </label>
                                </div>
                            </div>
                            <div class="glass-well p-3">
                                <div class="form-check m-0">
                                    <input class="form-check-input" type="radio" name="mode" id="pResetModeManual" value="manual" onchange="toggleParticipantResetManual()">
                                    <label class="form-check-label fw-semibold ms-1" for="pResetModeManual" style="cursor:pointer;">
                                        Tentukan Sendiri (Manual)
                                        <span class="d-block small text-secondary fw-normal">Ketik kata sandi baru secara manual (minimal 6 karakter).</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-2 d-none" id="pResetManualWrap">
                        <label class="form-label small fw-semibold" for="pResetNewPassword">Password Baru</label>
                        <input type="text" name="new_password" id="pResetNewPassword" class="form-control" placeholder="Minimal 6 karakter..." minlength="6" autocomplete="off">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-2">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4" id="pResetSubmitBtn">
                        <x-ios-icon name="check" size="16" /> <span>Reset Sekarang</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@once
@push('scripts')
<script>
function openParticipantResetModal(name, username, actionUrl) {
    document.getElementById('pResetName').textContent = name;
    document.getElementById('pResetUsername').textContent = username;
    document.getElementById('participantResetForm').action = actionUrl;
    document.getElementById('pResetModeDefault').checked = true;
    document.getElementById('pResetNewPassword').value = '';
    const errEl = document.getElementById('pResetError');
    if (errEl) { errEl.classList.add('d-none'); errEl.textContent = ''; }
    toggleParticipantResetManual();
    bootstrap.Modal.getOrCreateInstance(document.getElementById('participantResetModal')).show();
}

function toggleParticipantResetManual() {
    const isManual = document.getElementById('pResetModeManual').checked;
    const wrap = document.getElementById('pResetManualWrap');
    const input = document.getElementById('pResetNewPassword');
    wrap.classList.toggle('d-none', !isManual);
    input.required = isManual;
}
</script>
@endpush
@endonce
