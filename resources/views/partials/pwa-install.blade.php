{{-- CBT ExamBro PWA Install Component (Android & iOS Support) --}}

{{-- Floating Install Banner on Mobile (Discreet, Apple Glass Styled) --}}
<div id="pwaInstallBanner" class="pwa-install-banner d-none" aria-hidden="true">
    <div class="d-flex align-items-center gap-2 gap-sm-3 w-100 min-w-0">
        <div class="pwa-app-icon">
            @if($school->logo_url)
                <img src="{{ $school->logo_url }}" alt="App Icon" style="width: 100%; height: 100%; object-fit: contain; border-radius: 10px;">
            @else
                <x-ios-icon name="graduationcap" size="22" />
            @endif
        </div>
        <div class="flex-grow-1 min-w-0" style="min-width: 0; overflow: hidden;">
            <div class="fw-bold text-dark text-truncate" style="font-size: 0.88rem; line-height: 1.25;">
                {{ $school->school_name ?: 'CBT ExamBro' }}
            </div>
            <div class="text-secondary small text-truncate" style="font-size: 0.75rem; line-height: 1.2;">
                Aplikasi Layar Utama (Android &amp; iOS)
            </div>
        </div>
        <div class="d-flex align-items-center gap-2 flex-shrink-0 ms-auto">
            <button type="button" id="btnPwaInstallAction" class="btn-pwa-install-pill" title="Pasang aplikasi sekarang">
                <x-ios-icon name="app-install" size="15" /> <span>Pasang</span>
            </button>
            <button type="button" id="btnPwaDismiss" class="btn-pwa-close-circle" aria-label="Tutup" title="Tutup">
                <x-ios-icon name="xmark" size="13" stroke="2.5" />
            </button>
        </div>
    </div>
</div>

{{-- iOS Safari Step-by-Step Installation Modal Sheet --}}
<div class="modal fade" id="iosPwaModal" tabindex="-1" aria-labelledby="iosPwaModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content glass-card border-0 p-4 shadow-lg text-center" style="border-radius: 28px !important; background: rgba(255, 255, 255, 0.96); backdrop-filter: blur(28px);">
            <div class="modal-header border-0 p-0 justify-content-end">
                <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body p-0 pt-1">
                <div class="d-inline-flex align-items-center justify-content-center mb-3 rounded-4" 
                     style="width: 64px; height: 64px; background: rgba(0, 113, 227, 0.1); color: var(--apple-blue); font-size: 2rem;">
                    📲
                </div>
                <h5 class="fw-bold mb-1" id="iosPwaModalLabel">Pasang di iPhone / iPad</h5>
                <p class="text-secondary small mb-4">
                    Ikuti 3 langkah mudah berikut untuk menginstal aplikasi CBT di perangkat iOS Anda:
                </p>

                <div class="text-start d-flex flex-column gap-3 mb-4">
                    <div class="d-flex align-items-start gap-3 p-2 rounded-3 bg-light bg-opacity-75 border">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 26px; height: 26px; font-size: 0.8rem;">
                            1
                        </div>
                        <div class="small">
                            Ketuk tombol <strong>Bagikan (Share)</strong> 
                            <span class="d-inline-block px-1 bg-white rounded border fw-bold text-primary">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="vertical-align:-2px"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16 6 12 2 8 6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                            </span> 
                            di bilah bawah Safari.
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 p-2 rounded-3 bg-light bg-opacity-75 border">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 26px; height: 26px; font-size: 0.8rem;">
                            2
                        </div>
                        <div class="small">
                            Gulir ke bawah dan pilih <strong>"Tambah ke Layar Utama"</strong> (Add to Home Screen <span class="fw-bold text-dark">⊞</span>).
                        </div>
                    </div>

                    <div class="d-flex align-items-start gap-3 p-2 rounded-3 bg-light bg-opacity-75 border">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 26px; height: 26px; font-size: 0.8rem;">
                            3
                        </div>
                        <div class="small">
                            Ketuk <strong>"Tambah" (Add)</strong> di sudut kanan atas layar. Selesai! Aplikasi CBT siap dibuka dari layar utama tanpa browser bar.
                        </div>
                    </div>
                </div>

                <button type="button" class="btn btn-primary w-100 py-2 fw-semibold" data-bs-dismiss="modal">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.pwa-install-banner {
    position: fixed;
    bottom: calc(16px + env(safe-area-inset-bottom, 0px));
    left: 14px;
    right: 14px;
    max-width: 420px;
    margin: 0 auto;
    z-index: 1040;
    background: rgba(255, 255, 255, 0.94);
    backdrop-filter: blur(28px) saturate(200%);
    -webkit-backdrop-filter: blur(28px) saturate(200%);
    border: 1px solid rgba(255, 255, 255, 0.95);
    border-radius: 20px;
    box-shadow: 0 16px 40px rgba(0, 0, 0, 0.14), inset 0 1px 1px rgba(255, 255, 255, 0.95);
    padding: 10px 14px;
    box-sizing: border-box;
    overflow: hidden;
    animation: slideUpPwa 0.35s cubic-bezier(0.16, 1, 0.3, 1);
}
@keyframes slideUpPwa {
    from { transform: translateY(40px); opacity: 0; }
    to { transform: translateY(0); opacity: 1; }
}
.pwa-app-icon {
    width: 40px;
    height: 40px;
    border-radius: 12px;
    background: linear-gradient(135deg, #0a84ff, #0071e3);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.30rem;
    box-shadow: 0 4px 12px rgba(0, 113, 227, 0.25);
    flex-shrink: 0;
    overflow: hidden;
}
.btn-pwa-install-pill {
    height: 32px;
    padding: 0 13px;
    font-size: 0.80rem;
    font-weight: 700;
    border-radius: 9999px;
    background: linear-gradient(180deg, #0a84ff 0%, #0071e3 100%);
    color: #ffffff;
    border: 1px solid rgba(255, 255, 255, 0.45);
    box-shadow: 0 3px 10px rgba(0, 113, 227, 0.35);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 4px;
    white-space: nowrap;
    cursor: pointer;
    line-height: 1;
    transition: all 0.2s ease;
    flex-shrink: 0;
}
.btn-pwa-install-pill:hover {
    transform: translateY(-1px);
    box-shadow: 0 5px 14px rgba(0, 113, 227, 0.45);
}
.btn-pwa-install-pill:active {
    transform: scale(0.96);
}
.btn-pwa-close-circle {
    width: 26px;
    height: 26px;
    min-width: 26px;
    border-radius: 50%;
    background: rgba(0, 0, 0, 0.06);
    border: 1px solid rgba(0, 0, 0, 0.06);
    color: #6e6e73;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    padding: 0;
    line-height: 1;
    font-size: 0.85rem;
    font-weight: 700;
    transition: all 0.15s ease;
    flex-shrink: 0;
}
.btn-pwa-close-circle:hover {
    background: rgba(0, 0, 0, 0.14);
    color: #1d1d1f;
}

@media (max-width: 380px) {
    .pwa-install-banner {
        left: 8px;
        right: 8px;
        padding: 8px 10px;
        border-radius: 16px;
    }
    .pwa-app-icon {
        width: 34px;
        height: 34px;
        font-size: 1.10rem;
        border-radius: 9px;
    }
    .btn-pwa-install-pill {
        height: 28px;
        padding: 0 10px;
        font-size: 0.74rem;
    }
    .btn-pwa-close-circle {
        width: 24px;
        height: 24px;
        min-width: 24px;
        font-size: 0.75rem;
    }
}

@media (display-mode: standalone) {
    .pwa-install-banner, .btn-pwa-install-nav {
        display: none !important;
    }
}
</style>

<script>
(function() {
    // Check if already in standalone mode
    const isStandalone = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone === true;
    if (isStandalone) {
        return; // Already installed as PWA!
    }

    // Detect platform
    const isIos = /iphone|ipad|ipod/i.test(window.navigator.userAgent);
    let deferredPrompt = null;
    const banner = document.getElementById('pwaInstallBanner');
    const btnAction = document.getElementById('btnPwaInstallAction');
    const btnDismiss = document.getElementById('btnPwaDismiss');
    const navInstallBtn = document.querySelectorAll('.btn-pwa-install-nav');

    // Dismissal state
    const isDismissed = sessionStorage.getItem('pwa_prompt_dismissed') === 'true';

    // Show banner after brief delay if not dismissed
    function showBanner() {
        if (banner && !isDismissed) {
            banner.classList.remove('d-none');
            banner.setAttribute('aria-hidden', 'false');
        }
        navInstallBtn.forEach(el => el.classList.remove('d-none'));
    }

    // Capture Android/Chrome install event
    window.addEventListener('beforeinstallprompt', (e) => {
        e.preventDefault();
        deferredPrompt = e;
        showBanner();
    });

    // If iOS Safari, we can prompt after user interaction or if not dismissed
    if (isIos && !isDismissed) {
        setTimeout(showBanner, 2000);
    } else {
        // Also show for desktop/mobile browsers after short delay if prompt caught
        setTimeout(() => {
            if (deferredPrompt) showBanner();
        }, 1500);
    }

    // Trigger installation
    function triggerInstall() {
        if (isIos) {
            // Show iOS modal guide
            const modalEl = document.getElementById('iosPwaModal');
            if (modalEl && window.bootstrap) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        } else if (deferredPrompt) {
            // Trigger native Android / Chrome prompt
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then((choiceResult) => {
                if (choiceResult.outcome === 'accepted') {
                    if (banner) banner.classList.add('d-none');
                    navInstallBtn.forEach(el => el.classList.add('d-none'));
                }
                deferredPrompt = null;
            });
        } else {
            // Fallback: alert instructions
            alert('Untuk menginstal aplikasi ini, buka menu browser Anda (titik tiga) lalu pilih "Instal Aplikasi" atau "Tambahkan ke Layar Utama".');
        }
    }

    if (btnAction) {
        btnAction.addEventListener('click', triggerInstall);
    }
    navInstallBtn.forEach(btn => {
        btn.addEventListener('click', triggerInstall);
    });

    if (btnDismiss) {
        btnDismiss.addEventListener('click', () => {
            if (banner) banner.classList.add('d-none');
            sessionStorage.setItem('pwa_prompt_dismissed', 'true');
        });
    }
})();
</script>
