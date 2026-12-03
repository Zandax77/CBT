@extends('layouts.app')
@section('title', 'Petunjuk Penggunaan Guru — ' . ($school->school_name ?: 'CBT Sekolah'))

@section('content')
<style>
.guide-toc-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 10px;
    color: var(--apple-text, #1d1d1f);
    text-decoration: none;
    font-size: 0.88rem;
    font-weight: 500;
    transition: background 0.15s ease, transform 0.1s ease;
}
.guide-toc-link:hover {
    background: rgba(0, 113, 227, 0.08);
    color: #0071e3;
}
.guide-step-num {
    width: 28px;
    height: 28px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0a84ff, #0071e3);
    color: #fff;
    font-weight: 700;
    font-size: 0.85rem;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}
.guide-section {
    scroll-margin-top: 90px;
}
@media print {
    .apple-glass-nav, .no-print { display: none !important; }
    .card, .glass-well { box-shadow: none !important; border: 1px solid #d1d5db !important; break-inside: avoid; }
}
</style>

{{-- ── Header ── --}}
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="ios-squircle ios-tile-indigo" style="width: 48px; height: 48px;">
            <x-ios-icon name="info" size="26" />
        </div>
        <div>
            <h2 class="mb-0 fw-bold">Petunjuk Penggunaan Aplikasi (Akun Guru)</h2>
            <p class="text-secondary small mb-0">
                Panduan lengkap alur kerja guru di <strong>{{ $school->school_name ?: 'CBT Sekolah' }}</strong> — dari membuat ujian hingga ekspor nilai
            </p>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2 no-print">
        <a href="{{ route('exams.create') }}" class="btn btn-sm btn-primary">
            <x-ios-icon name="plus" size="16" /> <span>Buat Ujian</span>
        </a>
        <a href="{{ route('questions.template') }}" class="btn btn-sm btn-outline-success">
            <x-ios-icon name="download" size="16" /> <span>Template Soal (.xlsx)</span>
        </a>
        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="window.print()">
            🖨️ Cetak / PDF
        </button>
    </div>
</div>

{{-- ── Alur Kerja Ringkas 5 Langkah ── --}}
<div class="card p-4 mb-4">
    <h5 class="fw-bold mb-3">Ringkasan Alur Kerja Guru</h5>
    <div class="row g-3">
        <div class="col-md-6 col-xl">
            <div class="glass-well p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="guide-step-num">1</span>
                    <strong class="small">Buat Ujian</strong>
                </div>
                <p class="text-secondary small mb-0">Tentukan mapel, target peserta, jadwal, durasi, dan token ujian.</p>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="glass-well p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="guide-step-num">2</span>
                    <strong class="small">Isi Bank Soal</strong>
                </div>
                <p class="text-secondary small mb-0">Tambah soal manual (dengan gambar) atau impor massal lewat Excel.</p>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="glass-well p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="guide-step-num">3</span>
                    <strong class="small">Terbitkan Ujian</strong>
                </div>
                <p class="text-secondary small mb-0">Centang <em>Terbitkan Ujian</em> agar muncul di akun siswa sesuai target.</p>
            </div>
        </div>
        <div class="col-md-6 col-xl">
            <div class="glass-well p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="guide-step-num">4</span>
                    <strong class="small">Pantau &amp; Bantu</strong>
                </div>
                <p class="text-secondary small mb-0">Bagikan token, cek progres, cetak kartu, atau reset sandi siswa lupa.</p>
            </div>
        </div>
        <div class="col-md-12 col-xl">
            <div class="glass-well p-3 h-100">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="guide-step-num">5</span>
                    <strong class="small">Rilis &amp; Ekspor</strong>
                </div>
                <p class="text-secondary small mb-0">Rilis nilai ke siswa di menu <em>Hasil Ujian</em> dan unduh Excel di <em>Rekap Nilai</em>.</p>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    {{-- ── Sidebar Daftar Isi ── --}}
    <div class="col-lg-3 no-print">
        <div class="card p-3 position-sticky" style="top: 86px;">
            <div class="small fw-bold text-uppercase text-secondary px-2 mb-2" style="letter-spacing: 0.04em;">
                Daftar Materi Panduan
            </div>
            <nav class="d-flex flex-column gap-1">
                <a class="guide-toc-link" href="#bagian-akun">1. Akun Guru &amp; Keamanan</a>
                <a class="guide-toc-link" href="#bagian-ujian">2. Membuat &amp; Mengatur Ujian</a>
                <a class="guide-toc-link" href="#bagian-soal">3. Kelola &amp; Impor Soal Excel</a>
                <a class="guide-toc-link" href="#bagian-peserta">4. Peserta, Kartu &amp; Reset Sandi</a>
                <a class="guide-toc-link" href="#bagian-nilai">5. Rilis Nilai &amp; Rekap Excel</a>
                <a class="guide-toc-link" href="#bagian-faq">6. Solusi Kendala di Kelas</a>
            </nav>
            <hr class="my-3 opacity-10">
            <div class="d-grid gap-2 px-1">
                <a href="{{ route('exams.index') }}" class="btn btn-sm btn-outline-primary">Buka Kelola Ujian</a>
                <a href="{{ route('results.admin') }}" class="btn btn-sm btn-outline-success">Buka Hasil Ujian</a>
                <a href="{{ route('admin.grades.index') }}" class="btn btn-sm btn-outline-secondary">Buka Rekap Nilai</a>
            </div>
        </div>
    </div>

    {{-- ── Konten Detail Panduan ── --}}
    <div class="col-lg-9 d-flex flex-column gap-4">

        {{-- Bagian 1: Akun Guru & Keamanan --}}
        <section id="bagian-akun" class="card p-4 guide-section">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ios-squircle ios-tile-purple" style="width:38px;height:38px;">
                    <x-ios-icon name="graduationcap" size="20" />
                </span>
                <div>
                    <h5 class="fw-bold mb-0">1. Akun Guru, Aktivasi &amp; Keamanan Sandi</h5>
                    <small class="text-secondary">Hak akses guru dan pengelolaan kata sandi pribadi</small>
                </div>
            </div>
            <ul class="mb-0 ps-3 d-flex flex-column gap-2 small text-dark">
                <li><strong>Pendaftaran &amp; Aktivasi:</strong> Guru yang mendaftar mandiri melalui halaman <em>Daftar Akun Guru</em> berstatus menunggu persetujuan dan baru dapat login setelah diaktifkan oleh Admin.</li>
                <li><strong>Ruang Lingkup Akses Guru:</strong> Anda hanya melihat dan mengelola <strong>ujian yang Anda buat sendiri</strong> beserta soal, daftar peserta, hasil, dan rekap nilainya.</li>
                <li><strong>Mengganti Kata Sandi Sendiri:</strong> Klik pil nama Anda di pojok kanan atas bilah navigasi (atau menu <strong>Ubah Sandi</strong> di Dashboard) untuk mengganti password demi keamanan akun.</li>
            </ul>
        </section>

        {{-- Bagian 2: Membuat & Mengatur Ujian --}}
        <section id="bagian-ujian" class="card p-4 guide-section">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ios-squircle ios-tile-blue" style="width:38px;height:38px;">
                    <x-ios-icon name="doc-text" size="20" />
                </span>
                <div>
                    <h5 class="fw-bold mb-0">2. Membuat &amp; Mengatur Ujian</h5>
                    <small class="text-secondary">Menu <strong>Ujian</strong> → tombol <strong>Buat Ujian</strong></small>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="glass-well p-3 h-100">
                        <h6 class="fw-bold mb-2">🎯 Target Kelompok Peserta</h6>
                        <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                            <li><strong>Umum:</strong> Terbuka untuk seluruh siswa terdaftar.</li>
                            <li><strong>Kelompok Tingkat:</strong> Misal <code>X</code>, <code>XI</code>, <code>XII</code> atau <code>10, 11</code> (bisa lebih dari satu dipisah koma).</li>
                            <li><strong>Jurusan:</strong> Misal <code>RPL</code>, <code>TKJ</code>, <code>IPA</code>; dapat digabung dengan tingkat tertentu.</li>
                            <li><strong>Kelas Tertentu:</strong> Spesifik per kelas, misal <code>XI RPL 1</code> atau <code>XI RPL 1, XI RPL 2</code>.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="glass-well p-3 h-100">
                        <h6 class="fw-bold mb-2">🔑 Token &amp; Rotasi Otomatis</h6>
                        <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                            <li><strong>Kode Token:</strong> Isi manual atau kosongkan untuk token acak 6 karakter otomatis.</li>
                            <li><strong>Masa Aktif Token (menit):</strong> Token otomatis kedaluwarsa setelah N menit (kosongkan jika tanpa batas).</li>
                            <li><strong>Rotasi Otomatis (menit):</strong> Sistem mengganti token baru secara berkala saat ujian berjalan.</li>
                            <li><strong>Putar Token Manual:</strong> Di daftar ujian, Anda juga bisa mengganti token kapan saja sebelum/saat ujian.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="glass-well p-3 small">
                <div class="fw-bold mb-1">⚙️ Opsi Penting Lainnya saat Membuat/Mengedit Ujian:</div>
                <ul class="mb-0 ps-3 d-flex flex-column gap-1">
                    <li><strong>Waktu Mulai &amp; Waktu Selesai:</strong> Rentang jendela waktu siswa boleh masuk mengerjakan. <strong>Durasi Pengerjaan (menit)</strong> membatasi lama waktu tiap siswa sejak klik Mulai (maksimal sampai Waktu Selesai).</li>
                    <li><strong>Acak Urutan Soal Menurut Jenis:</strong> Setiap siswa mendapat urutan soal teracak berbeda, namun tetap rapi berurutan per kelompok jenis (Pilihan Ganda → PG Kompleks → Benar/Salah → Menjodohkan).</li>
                    <li><strong>Terbitkan Ujian Sekarang:</strong> Pastikan kotak ini <strong>dicentang</strong> setelah soal siap. Jika tidak dicentang, ujian berstatus <em>Draft</em> dan belum terlihat di akun siswa.</li>
                </ul>
            </div>
        </section>

        {{-- Bagian 3: Kelola & Impor Soal --}}
        <section id="bagian-soal" class="card p-4 guide-section">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ios-squircle ios-tile-green" style="width:38px;height:38px;">
                    <x-ios-icon name="upload" size="20" />
                </span>
                <div>
                    <h5 class="fw-bold mb-0">3. Mengelola &amp; Mengimpor Soal</h5>
                    <small class="text-secondary">Dari menu <strong>Ujian</strong> → klik <strong>Soal</strong> pada ujian terkait</small>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <div class="glass-well p-3 h-100">
                        <h6 class="fw-bold mb-1">✏️ Cara 1: Tambah Soal Manual</h6>
                        <p class="small text-secondary mb-2">Cocok untuk soal dengan gambar, diagram, atau rumus.</p>
                        <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                            <li>Mendukung upload gambar pertanyaan (<code>jpg, jpeg, png, gif, webp</code>, maks. 3 MB).</li>
                            <li>Khusus tipe <strong>PG</strong> &amp; <strong>PG Kompleks</strong>, setiap opsi (A–E) juga mendukung upload gambar (maks. 2 MB).</li>
                            <li>Atur bobot nilai (<code>weight</code>) masing-masing butir soal sesuai tingkat kesulitan.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="glass-well p-3 h-100">
                        <h6 class="fw-bold mb-1">📊 Cara 2: Impor Massal Excel (.xlsx)</h6>
                        <p class="small text-secondary mb-2">Cocok untuk memasukkan puluhan soal sekaligus (maks. 5 MB).</p>
                        <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                            <li>Unduh <strong>Template Soal (.xlsx)</strong> agar nama header kolom sesuai sistem.</li>
                            <li><strong>Mode Tambahkan (Append):</strong> Menambah soal dari Excel setelah soal yang sudah ada.</li>
                            <li><strong>Mode Ganti Semua (Replace):</strong> <span class="text-danger fw-semibold">Menghapus seluruh soal lama beserta gambarnya</span> dan mengganti dengan isi file Excel.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-2">Format 4 Tipe Soal pada Template Excel</h6>
            <div class="table-responsive mb-3">
                <table class="table table-sm table-bordered align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th><code>tipe_soal</code></th>
                            <th>Pengisian Opsi</th>
                            <th>Format <code>kunci_jawaban</code></th>
                            <th>Contoh</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>PG</code></td>
                            <td>Isi <code>opsi_a</code> s.d. <code>opsi_e</code> (minimal 2 opsi)</td>
                            <td>Satu huruf: <code>A</code> / <code>B</code> / <code>C</code> / <code>D</code> / <code>E</code></td>
                            <td><code>B</code></td>
                        </tr>
                        <tr>
                            <td><code>PG_MULTI</code> <span class="text-secondary">(atau <code>PG_KOMPLEKS</code>)</span></td>
                            <td>Isi <code>opsi_a</code> s.d. <code>opsi_e</code> (jawaban benar &gt; 1)</td>
                            <td>Huruf dipisah koma tanpa spasi</td>
                            <td><code>A,C,E</code></td>
                        </tr>
                        <tr>
                            <td><code>BENAR_SALAH</code></td>
                            <td><code>opsi_a</code> = Benar, <code>opsi_b</code> = Salah</td>
                            <td><code>A</code> (Benar) atau <code>B</code> (Salah)</td>
                            <td><code>A</code></td>
                        </tr>
                        <tr>
                            <td><code>MENJODOHKAN</code></td>
                            <td><code>opsi_a</code>–<code>opsi_e</code> (sisi kiri), <code>pasangan_1</code>–<code>pasangan_8</code> (sisi kanan)</td>
                            <td>Pasangan <code>premise:no_pasangan</code> dipisah koma</td>
                            <td><code>A:2,B:3,C:1</code></td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="alert alert-info py-2 px-3 small mb-0">
                <span class="ios-squircle ios-tile-blue" style="width:26px;height:26px;border-radius:8px;">
                    <x-ios-icon name="info" size="14" />
                </span>
                <div>
                    Di halaman <strong>Daftar Soal</strong>, Anda dapat memfilter soal per jenis, mengatur tampilan <code>20 / 50 / Semua</code> per halaman, serta menekan <strong>🔀 Acak Urutan Soal per Jenis</strong> untuk mengacak nomor urut di bank soal.
                </div>
            </div>
        </section>

        {{-- Bagian 4: Peserta, Kartu & Reset Password --}}
        <section id="bagian-peserta" class="card p-4 guide-section">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ios-squircle ios-tile-orange" style="width:38px;height:38px;">
                    <x-ios-icon name="users" size="20" />
                </span>
                <div>
                    <h5 class="fw-bold mb-0">4. Pemantauan Peserta, Cetak Kartu &amp; Reset Password</h5>
                    <small class="text-secondary">Menu <strong>Ujian</strong> → klik tombol <strong>Peserta</strong> (modal cepat atau <em>Halaman Penuh</em>)</small>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="glass-well p-3 h-100">
                        <h6 class="fw-bold mb-2">👀 Memantau Status &amp; Integritas</h6>
                        <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                            <li>Lihat statistik langsung: <strong>Total Siswa</strong>, <strong>Sedang Mengerjakan</strong>, <strong>Selesai</strong>, <strong>Belum Mulai</strong>, dan <strong>Pelanggaran</strong>.</li>
                            <li>Filter peserta berdasarkan status pengerjaan, kelas, nama, NIS, atau <code>username</code>.</li>
                            <li>Klik tombol pelanggaran pada kolom <strong>Integritas</strong> untuk melihat rincian waktu dan alasan pelanggaran (misal pindah tab).</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="glass-well p-3 h-100">
                        <h6 class="fw-bold mb-2">🪪 Solusi Kartu Hilang / Siswa Lupa Sandi</h6>
                        <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                            <li><strong>Lupa Username:</strong> Username siswa langsung terlihat di bawah nama peserta pada tabel peserta ujian.</li>
                            <li><strong>Lupa Password:</strong> Klik <strong>🔑 Reset</strong> di baris siswa (khusus peserta ujian Anda), pilih sandi default (<code>Password123!</code>), acak 8 karakter, atau sandi manual.</li>
                            <li><strong>Cetak Kartu:</strong> Klik <strong>🪪 Kartu</strong> untuk cetak satuan atau <strong>🪪 Cetak Kartu</strong> di bagian atas untuk mencetak semua peserta ujian tersebut.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </section>

        {{-- Bagian 5: Rilis Nilai & Rekap Excel --}}
        <section id="bagian-nilai" class="card p-4 guide-section">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ios-squircle ios-tile-teal" style="width:38px;height:38px;">
                    <x-ios-icon name="chart-bar" size="20" />
                </span>
                <div>
                    <h5 class="fw-bold mb-0">5. Penilaian Otomatis, Rilis Nilai &amp; Rekap Excel</h5>
                    <small class="text-secondary">Menu <strong>Nilai</strong> → <strong>Hasil Ujian</strong> &amp; <strong>Rekap Nilai</strong></small>
                </div>
            </div>

            <ul class="small mb-3 ps-3 d-flex flex-column gap-2">
                <li><strong>Aturan Penilaian Otomatis:</strong>
                    <ul class="mt-1 ps-3">
                        <li><code>PG</code> &amp; <code>BENAR_SALAH</code>: Benar mendapat bobot penuh, salah bernilai <code>0</code>.</li>
                        <li><code>PG_MULTI</code>: Benar apabila seluruh pilihan jawaban siswa sama persis dengan kunci jawaban.</li>
                        <li><code>MENJODOHKAN</code>: Penilaian parsial proporsional — setiap pasangan yang benar menyumbang nilai sesuai <code>(jumlah benar / total pasangan) × bobot soal</code>.</li>
                        <li>Nilai akhir otomatis diskalakan ke rentang <code>0 – 100</code>.</li>
                    </ul>
                </li>
                <li><strong>Rilis Nilai ke Siswa (<a href="{{ route('results.admin') }}">Hasil Ujian</a>):</strong> Secara default nilai tersimpan namun tersembunyi dari siswa sampai Anda menekan <strong>Rilis</strong> (per siswa, rilis terpilih, atau rilis massal satu ujian).</li>
                <li><strong>Ekspor Excel (<a href="{{ route('admin.grades.index') }}">Rekap Nilai</a>):</strong> Filter berdasarkan ujian dan kelas (mencakup semua yang sudah mengumpulkan, baik sudah maupun belum dirilis), lalu klik <strong>Unduh Rekap Excel (.xlsx)</strong>.</li>
            </ul>
        </section>

        {{-- Bagian 6: FAQ / Kendala Umum --}}
        <section id="bagian-faq" class="card p-4 guide-section">
            <div class="d-flex align-items-center gap-2 mb-3">
                <span class="ios-squircle ios-tile-red" style="width:38px;height:38px;">
                    <x-ios-icon name="warning" size="20" />
                </span>
                <div>
                    <h5 class="fw-bold mb-0">6. Penanganan Kendala yang Sering Terjadi</h5>
                    <small class="text-secondary">Checklist cepat saat ujian berlangsung di kelas</small>
                </div>
            </div>

            <div class="d-flex flex-column gap-3 small">
                <div class="glass-well p-3">
                    <div class="fw-bold text-dark mb-1">❓ Ujian tidak muncul di Dashboard atau Daftar Ujian siswa</div>
                    <div class="text-secondary">
                        Pastikan 3 hal terpenuhi: (1) Kotak <strong>Terbitkan Ujian</strong> sudah dicentang, (2) Jam sekarang berada di antara <strong>Waktu Mulai</strong> dan <strong>Waktu Selesai</strong>, serta (3) <strong>Target Peserta</strong> cocok dengan kelas/tingkat/jurusan siswa tersebut.
                    </div>
                </div>
                <div class="glass-well p-3">
                    <div class="fw-bold text-dark mb-1">❓ Siswa gagal mulai karena pesan token salah atau kedaluwarsa</div>
                    <div class="text-secondary">
                        Jika fitur <em>Masa Aktif Token</em> atau <em>Rotasi Otomatis</em> diaktifkan, berikan token terbaru yang tampil di halaman <strong>Ujian</strong> (atau tekan <strong>Putar Token</strong> jika perlu token baru).
                    </div>
                </div>
                <div class="glass-well p-3">
                    <div class="fw-bold text-dark mb-1">❓ Siswa sudah ganti password lalu lupa dan di kartu cetak muncul <code>••••••••</code></div>
                    <div class="text-secondary">
                        Buka menu <strong>Ujian → Peserta</strong>, klik <strong>🔑 Reset</strong> pada nama siswa tersebut. Setelah sandi direset, siswa langsung bisa login dan kartu cetak akan kembali menampilkan sandi baru tersebut.
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
