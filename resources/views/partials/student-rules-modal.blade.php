@if(auth()->check() && auth()->user()->isSiswa())
@php
    $maxViolations = (int) config('exambro.max_violations', 3);
@endphp
<div class="modal fade" id="studentRulesModal" tabindex="-1" aria-labelledby="studentRulesModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content glass-card p-3 p-md-4 border-0 shadow-lg">
            <div class="modal-header border-0 pb-2">
                <div class="d-flex align-items-center gap-3">
                    <span class="ios-squircle ios-tile-blue" style="width:46px;height:46px;">
                        <x-ios-icon name="shield" size="24" />
                    </span>
                    <div>
                        <h5 class="modal-title fw-bold mb-0" id="studentRulesModalLabel">Peraturan Penggunaan Aplikasi CBT</h5>
                        <div class="small text-secondary">
                            Selamat datang, <strong class="text-dark">{{ auth()->user()->name }}</strong>
                            @if(auth()->user()->class_name)
                                · <span class="badge bg-primary">{{ auth()->user()->class_name }}</span>
                            @endif
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <div class="modal-body pt-2">
                <div class="alert alert-info py-2 px-3 mb-3 small">
                    <x-ios-icon name="info" size="18" class="flex-shrink-0" />
                    <div>Harap baca dan patuhi seluruh ketentuan berikut sebelum memulai ujian berbasis komputer (CBT).</div>
                </div>

                <div class="d-flex flex-column gap-2">
                    <div class="glass-well p-3 d-flex align-items-start gap-3">
                        <span class="ios-squircle ios-tile-blue flex-shrink-0" style="width:34px;height:34px;border-radius:10px;">
                            <x-ios-icon name="fullscreen" size="18" />
                        </span>
                        <div class="small">
                            <div class="fw-bold text-dark">1. Wajib Mode Layar Penuh (ExamBro)</div>
                            <div class="text-secondary">Selama pengerjaan ujian, browser terkunci dalam mode layar penuh. Jangan menekan tombol <code>Esc</code> atau keluar dari tampilan layar penuh sebelum menekan tombol selesai.</div>
                        </div>
                    </div>

                    <div class="glass-well p-3 d-flex align-items-start gap-3">
                        <span class="ios-squircle ios-tile-red flex-shrink-0" style="width:34px;height:34px;border-radius:10px;">
                            <x-ios-icon name="warning" size="18" />
                        </span>
                        <div class="small">
                            <div class="fw-bold text-dark">2. Dilarang Pindah Tab, Split-Screen, atau Buka Aplikasi Lain</div>
                            <div class="text-secondary">Sistem secara otomatis mendeteksi dan mencatat jika Anda berpindah tab, meminimalkan browser, atau membuka aplikasi lain (termasuk notifikasi/jendela mengambang).</div>
                        </div>
                    </div>

                    <div class="glass-well p-3 d-flex align-items-start gap-3" style="border-color: rgba(255, 59, 48, 0.25) !important; background: rgba(255, 59, 48, 0.04);">
                        <span class="ios-squircle ios-tile-orange flex-shrink-0" style="width:34px;height:34px;border-radius:10px;">
                            <x-ios-icon name="live" size="18" />
                        </span>
                        <div class="small">
                            <div class="fw-bold text-danger">3. Batas Maksimal {{ $maxViolations }}x Pelanggaran = Submit Paksa</div>
                            <div class="text-secondary">Setiap pelanggaran terekam langsung di monitor pengawas/admin. Apabila mencapai <strong>{{ $maxViolations }} kali pelanggaran</strong>, ujian Anda akan <strong>otomatis dihentikan dan dikumpulkan paksa</strong>.</div>
                        </div>
                    </div>

                    <div class="glass-well p-3 d-flex align-items-start gap-3">
                        <span class="ios-squircle ios-tile-purple flex-shrink-0" style="width:34px;height:34px;border-radius:10px;">
                            <x-ios-icon name="eye-off" size="18" />
                        </span>
                        <div class="small">
                            <div class="fw-bold text-dark">4. Dilarang Screenshot, Copy-Paste, atau Merekam Soal</div>
                            <div class="text-secondary">Klik kanan, salin teks soal, serta pintasan tangkapan layar dinonaktifkan. Seluruh halaman soal menampilkan watermark nama dan username Anda.</div>
                        </div>
                    </div>

                    <div class="glass-well p-3 d-flex align-items-start gap-3">
                        <span class="ios-squircle ios-tile-green flex-shrink-0" style="width:34px;height:34px;border-radius:10px;">
                            <x-ios-icon name="clock" size="18" />
                        </span>
                        <div class="small">
                            <div class="fw-bold text-dark">5. Autosave Aktif &amp; Batas Waktu Ujian</div>
                            <div class="text-secondary">Setiap pilihan jawaban tersimpan otomatis. Periksa kembali jawaban melalui menu <strong>Nomor Soal</strong> sebelum waktu habis, karena sistem akan mengumpulkan otomatis saat waktu berakhir.</div>
                        </div>
                    </div>

                    <div class="glass-well p-3 d-flex align-items-start gap-3">
                        <span class="ios-squircle ios-tile-teal flex-shrink-0" style="width:34px;height:34px;border-radius:10px;">
                            <x-ios-icon name="lock" size="18" />
                        </span>
                        <div class="small">
                            <div class="fw-bold text-dark">6. Kejujuran &amp; Keamanan Akun</div>
                            <div class="text-secondary">Kerjakan ujian secara mandiri menggunakan akun dan token masing-masing. Anda dapat memperbarui kata sandi pribadi kapan saja melalui menu <strong>Ubah Sandi</strong>.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer border-0 pt-2">
                <button type="button" class="btn btn-primary w-100 py-2 fw-bold" data-bs-dismiss="modal">
                    <x-ios-icon name="check-circle" size="18" />
                    <span>Saya Mengerti &amp; Mematuhi Peraturan</span>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
window.openStudentRulesModal = function () {
    const el = document.getElementById('studentRulesModal');
    if (el && window.bootstrap) {
        bootstrap.Modal.getOrCreateInstance(el).show();
    }
};

@if(session('show_student_rules'))
document.addEventListener('DOMContentLoaded', function () {
    window.openStudentRulesModal();
});
@endif
</script>
@endpush
@endif
