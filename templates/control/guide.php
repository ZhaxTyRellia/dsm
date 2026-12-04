<style>
    .guide-shell { display: flex; flex-direction: column; gap: 22px; }
    .guide-hero {
        display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;
        padding: 24px 26px; border-radius: 16px;
        background: linear-gradient(135deg, #062c24 0%, #0d4f40 100%);
        color: #ffffff; border: 1px solid rgba(234, 179, 8, 0.45);
        box-shadow: 0 12px 28px rgba(6, 44, 36, 0.18);
    }
    .guide-hero h1 { margin: 0 0 6px; font-size: 24px; font-weight: 800; color: #fde68a; }
    .guide-hero p { margin: 0; font-size: 14px; color: #e2e8f0; max-width: 680px; line-height: 1.5; }
    .guide-hero-actions { display: flex; flex-wrap: wrap; gap: 10px; }
    .guide-search-bar {
        display: flex; align-items: center; gap: 12px; padding: 14px 18px;
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
    }
    .guide-search-bar input { flex: 1; min-width: 180px; }
    .guide-toc {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 12px;
    }
    .guide-toc-item {
        display: flex; flex-direction: column; gap: 4px; padding: 14px 16px;
        background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
        text-decoration: none; color: inherit; transition: border-color .2s, transform .2s, box-shadow .2s;
    }
    .guide-toc-item:hover {
        border-color: #10b981; transform: translateY(-2px); box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
    }
    .guide-toc-badge { font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: .06em; color: #059669; }
    .guide-toc-title { font-size: 15px; font-weight: 700; color: #0f172a; }
    .guide-toc-sub { font-size: 12.5px; color: #64748b; }
    .guide-figure {
        margin: 14px 0 18px; padding: 12px; border-radius: 14px;
        background: #f8fafc; border: 1px solid #e2e8f0; text-align: center;
    }
    .guide-figure img {
        display: block; width: 100%; max-width: 920px; height: auto; margin: 0 auto;
        border-radius: 10px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.06);
    }
    .guide-figure figcaption {
        margin-top: 8px; font-size: 12.5px; color: #475569; font-weight: 600;
    }
    .guide-menu-grid {
        display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 14px;
    }
    .guide-item-box {
        padding: 16px 18px; border-radius: 12px; background: #f8fafc;
        border: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 8px;
    }
    .guide-item-head {
        display: flex; align-items: center; justify-content: space-between; gap: 8px;
    }
    .guide-item-title { font-size: 15px; font-weight: 800; color: #0f172a; }
    .guide-item-loc {
        font-size: 11px; font-weight: 700; padding: 3px 9px; border-radius: 999px;
        background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; white-space: nowrap;
    }
    .guide-steps { margin: 0; padding-left: 18px; font-size: 13.5px; color: #334155; line-height: 1.6; }
    .guide-steps li + li { margin-top: 4px; }
    .guide-tip {
        padding: 12px 14px; border-radius: 10px; font-size: 13px; line-height: 1.55;
        background: #fefce8; border: 1px solid #fde047; color: #713f12;
    }
    .guide-faq-item { padding: 12px 0; border-bottom: 1px solid #e2e8f0; }
    .guide-faq-item:last-child { border-bottom: none; }
    .guide-faq-q { font-weight: 800; color: #0f172a; font-size: 14px; margin-bottom: 4px; }
    .guide-faq-a { font-size: 13.5px; color: #475569; line-height: 1.55; }
    .guide-chapter.is-hidden { display: none; }
    @media print {
        .sidebar, .topbar, .guide-search-bar, .guide-hero-actions, .guide-toc { display: none !important; }
        .main-shell, .content-area { margin: 0 !important; padding: 0 !important; width: 100% !important; }
        .section-card, .guide-item-box, .guide-figure { break-inside: avoid; box-shadow: none !important; }
    }
</style>

<div class="guide-shell">
    <!-- HERO -->
    <div class="guide-hero">
        <div>
            <h1>Buku Panduan Lengkap — Masjid Display (DSM)</h1>
            <p>Panduan resmi penggunaan seluruh menu panel admin, pengaturan jadwal shalat otomatis, rotasi slide, siaran langsung Makkah, serta pengoperasian layar TV masjid.</p>
        </div>
        <div class="guide-hero-actions">
            <button type="button" class="btn btn-gold" onclick="window.print()">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                <span>Cetak / PDF</span>
            </button>
            <a href="" class="btn btn-outline" style="background:#fff;">Kembali ke Overview</a>
            <a href="display" class="btn btn-primary">Open Live Display</a>
        </div>
    </div>

    <!-- SEARCH -->
    <div class="guide-search-bar">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="guideSearchInput" class="form-control" placeholder="Cari panduan menu atau kata kunci (contoh: kas, banner, shalat, live, khotbah, password)...">
        <span id="guideSearchCount" style="font-size:12.5px; color:#64748b; white-space:nowrap;">6 Bab Panduan</span>
    </div>

    <!-- TABLE OF CONTENTS -->
    <div class="guide-toc">
        <a href="#bab-peta" class="guide-toc-item" data-jump="bab-peta">
            <span class="guide-toc-badge">Ringkasan</span>
            <span class="guide-toc-title">Daftar Semua Menu (17 Menu)</span>
            <span class="guide-toc-sub">Peta lengkap Main Menu, Display Settings &amp; System</span>
        </a>
        <a href="#bab-1" class="guide-toc-item" data-jump="bab-1">
            <span class="guide-toc-badge">Bab 1</span>
            <span class="guide-toc-title">Overview &amp; Layar TV</span>
            <span class="guide-toc-sub">Login, Dashboard, Quick Access &amp; Struktur TV Display</span>
        </a>
        <a href="#bab-2" class="guide-toc-item" data-jump="bab-2">
            <span class="guide-toc-badge">Bab 2</span>
            <span class="guide-toc-title">Main Menu Konten</span>
            <span class="guide-toc-sub">Kas Masjid, Rawatib, Rutinitas, Khotbah, Pengurus, Banner</span>
        </a>
        <a href="#bab-3" class="guide-toc-item" data-jump="bab-3">
            <span class="guide-toc-badge">Bab 3</span>
            <span class="guide-toc-title">Display Settings &amp; Shalat</span>
            <span class="guide-toc-sub">Profil, Tema, Rotasi Slide, Musik, Waktu Shalat, Banner Jum'at</span>
        </a>
        <a href="#bab-4" class="guide-toc-item" data-jump="bab-4">
            <span class="guide-toc-badge">Bab 4</span>
            <span class="guide-toc-title">Live Makkah &amp; System</span>
            <span class="guide-toc-sub">Sync Live Makkah otomatis, Lisensi, Password, Reset, Shutdown</span>
        </a>
        <a href="#bab-5" class="guide-toc-item" data-jump="bab-5">
            <span class="guide-toc-badge">Bab 5</span>
            <span class="guide-toc-title">FAQ &amp; Solusi Cepat</span>
            <span class="guide-toc-sub">Pemecahan kendala suara, banner, shalat &amp; tampilan TV</span>
        </a>
    </div>

    <!-- BAB PETA MENU -->
    <section class="section-card guide-chapter" id="bab-peta">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-badge-icon">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/></svg>
                </div>
                <div>
                    <h2 class="card-title">Daftar Lengkap Menu di Masjid Display</h2>
                    <p class="card-subtitle">Seluruh menu yang tersedia di Sidebar kiri panel admin beserta fungsinya</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kelompok</th>
                            <th>Nama Menu</th>
                            <th>Fungsi Utama</th>
                            <th>Muncul di Layar TV</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Main Menu</td><td><strong>Overview</strong></td><td>Ringkasan statistik kas, imam, banner &amp; Quick Access ke semua bagian.</td><td>—</td></tr>
                        <tr><td>Main Menu</td><td><strong>Laporan Kas Masjid</strong></td><td>Catat saldo awal, pemasukan, pengeluaran &amp; saldo akhir (Umat &amp; Masjid).</td><td>Slide Home (kanan)</td></tr>
                        <tr><td>Main Menu</td><td><strong>Imam Rawatib</strong></td><td>Kelola jadwal imam Subuh–Isya/Badal per hari beserta foto profil.</td><td>Slide Imam Rawatib</td></tr>
                        <tr><td>Main Menu</td><td><strong>Rutinitas Bulanan</strong></td><td>Kelola daftar kajian &amp; kegiatan rutin bulanan (Januari–Desember).</td><td>Slide Rutinitas Bulanan</td></tr>
                        <tr><td>Main Menu</td><td><strong>Daftar Khotbah Jum'at</strong></td><td>Jadwal khotib Jum'at sepanjang tahun (bulan, tanggal, nama khotib).</td><td>Slide Daftar Khotbah</td></tr>
                        <tr><td>Main Menu</td><td><strong>Susunan Pengurus</strong></td><td>Struktur DKM berdasarkan tingkatan (Pembina, Ketua, Pengurus).</td><td>Slide Susunan Pengurus</td></tr>
                        <tr><td>Main Menu</td><td><strong>Image Banner</strong></td><td>Upload 1–9 gambar pengumuman full-screen &amp; atur jumlah slide aktif.</td><td>Slide Banner Pengumuman</td></tr>
                        <tr><td>Display Settings</td><td><strong>Masjid Profile</strong></td><td>Ubah logo masjid, nama, alamat &amp; teks berjalan (marquee) bawah.</td><td>Header &amp; Footer semua layar</td></tr>
                        <tr><td>Display Settings</td><td><strong>Display Theme</strong></td><td>Atur orientasi (Auto/Portrait/Landscape), 6 tema, preview &amp; rotasi slide.</td><td>Seluruh tampilan TV</td></tr>
                        <tr><td>Display Settings</td><td><strong>Background Music</strong></td><td>Aktif/nonaktifkan &amp; upload file audio latar (MP3/WAV/OGG/M4A).</td><td>Audio latar TV Display</td></tr>
                        <tr><td>Display Settings</td><td><strong>Waktu Shalat</strong></td><td>Pilih kota/koordinat (Kemenag RI otomatis), ihtiyat, durasi &amp; tes layar.</td><td>Strip Jadwal &amp; Layar Shalat</td></tr>
                        <tr><td>Display Settings</td><td><strong>Banner Khotbah Jum'at</strong></td><td>Set tanggal Jum'at, nama khotib &amp; foto untuk layar khusus Khotbah Jum'at.</td><td>Layar Full-Screen Jum'at</td></tr>
                        <tr><td>System</td><td><strong>Open Live Display</strong></td><td>Membuka halaman tampilan TV masjid (<code>/display</code>).</td><td>Layar Utama TV</td></tr>
                        <tr><td>System</td><td><strong>Buku Panduan</strong></td><td>Halaman manual book lengkap ini (<code>/guide</code>).</td><td>—</td></tr>
                        <tr><td>System</td><td><strong>Information</strong></td><td>Info aplikasi, Device ID, status aktivasi &amp; lepas kunci lisensi.</td><td>—</td></tr>
                        <tr><td>System</td><td><strong>Change Password</strong></td><td>Ubah kata sandi login admin (minimal 6 karakter).</td><td>—</td></tr>
                        <tr><td>System</td><td><strong>Restore Defaults / Shut Down</strong></td><td>Reset data ke kosong (akun admin tetap ada) atau matikan PC server.</td><td>—</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- BAB 1 -->
    <section class="section-card guide-chapter" id="bab-1">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-badge-icon"><span style="font-weight:800;">1</span></div>
                <div>
                    <h2 class="card-title">Bab 1: Memulai, Overview &amp; Mengenal Layar TV Display</h2>
                    <p class="card-subtitle">Alur kerja antara Panel Admin dan Layar TV Masjid</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <figure class="guide-figure">
                <img src="assets/img/guide/guide-overview-display.svg" alt="Ilustrasi Panel Admin Overview dan Layar Live Display TV Masjid">
                <figcaption>Gambar 1: Hubungan antara Panel Admin (kiri) dengan Layar TV Live Display (kanan).</figcaption>
            </figure>
            <div class="guide-menu-grid">
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">A. Login &amp; Aktivasi Awal</span>
                        <span class="guide-item-loc">Halaman Awal</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Buka panel admin melalui browser (contoh: <code>http://127.0.0.1/dsm/public/</code>).</li>
                        <li>Jika perangkat baru pertama kali dipakai, masukkan <strong>Activation Key</strong> sesuai <strong>Device ID</strong> yang tertera.</li>
                        <li>Masuk menggunakan username default <code>admin</code> dan password default <code>admin123</code> (segera ubah lewat <strong>Change Password</strong>).</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">B. Overview &amp; Quick Access</span>
                        <span class="guide-item-loc">Main Menu → Overview</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Halaman utama menampilkan ringkasan <strong>Saldo Kas Terbaru</strong>, jumlah <strong>Imam Rawatib</strong>, jumlah <strong>Banner Aktif</strong>, dan status <strong>Orientasi Layar</strong>.</li>
                        <li>Gunakan grid <strong>Quick Access</strong> untuk melompat cepat ke menu mana pun tanpa mencari di sidebar.</li>
                        <li>Setiap perubahan yang Anda simpan otomatis terbaca oleh layar TV dalam 3–5 detik tanpa perlu me-refresh TV.</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- BAB 2 -->
    <section class="section-card guide-chapter" id="bab-2">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-badge-icon"><span style="font-weight:800;">2</span></div>
                <div>
                    <h2 class="card-title">Bab 2: Panduan Main Menu (Konten Informasi Masjid)</h2>
                    <p class="card-subtitle">Mengelola laporan keuangan, petugas masjid, agenda kajian, dan banner pengumuman</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <figure class="guide-figure">
                <img src="assets/img/guide/guide-keuangan-banner.svg" alt="Ilustrasi Menu Laporan Kas Masjid dan Image Banner">
                <figcaption>Gambar 2: Alur pengisian Laporan Kas Masjid (kiri) dan pengelolaan Slide Image Banner 1–9 (kanan).</figcaption>
            </figure>

            <div class="guide-menu-grid" style="margin-bottom:18px;">
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">1. Laporan Kas Masjid</span>
                        <span class="guide-item-loc">Main Menu → Laporan Kas</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Isi tanggal &amp; nominal <strong>Saldo Awal</strong> untuk kas <em>Kemaslahatan Umat</em> dan <em>Kemakmuran Masjid</em>.</li>
                        <li>Masukkan tanggal periode &amp; nominal <strong>Pemasukan</strong> serta <strong>Pengeluaran</strong>.</li>
                        <li><strong>Saldo Akhir</strong> dihitung otomatis dan laporan terbaru langsung tampil di sebelah kanan layar utama TV.</li>
                        <li>Riwayat laporan lama muncul di tabel bawah dan dapat dihapus dengan tombol <strong>Delete</strong>.</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">2. Image Banner (1–9 Slide)</span>
                        <span class="guide-item-loc">Main Menu → Image Banner</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Pilih jumlah slide aktif pada dropdown <strong>Active Slides</strong> (<code>1</code> sampai <code>9</code> gambar).</li>
                        <li>Pada masing-masing kartu <strong>Slide 1..9</strong>, klik <strong>Choose File</strong> (format JPG, PNG, GIF, atau WebP) lalu tekan <strong>Upload</strong>.</li>
                        <li>Setiap gambar tampil penuh sesuai durasi per gambar di menu <em>Display Theme → Slide Rotation</em>. Setelah semua gambar selesai berurutan, TV otomatis lanjut ke slide berikutnya.</li>
                    </ol>
                </div>
            </div>

            <figure class="guide-figure">
                <img src="assets/img/guide/guide-jadwal-personil.svg" alt="Ilustrasi Menu Imam Rawatib, Rutinitas Bulanan, Daftar Khotbah, dan Susunan Pengurus">
                <figcaption>Gambar 3: Ringkasan pengisian Imam Rawatib, Rutinitas Bulanan, Daftar Khotbah Jum'at, dan Susunan Pengurus.</figcaption>
            </figure>

            <div class="guide-menu-grid">
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">3. Imam Rawatib</span>
                        <span class="guide-item-loc">Main Menu → Imam Rawatib</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Pilih waktu shalat (<strong>Subuh, Dzuhur, Ashar, Maghrib, Isya, atau Badal</strong>).</li>
                        <li>Pilih hari bertugas (Senin – Ahad), ketik nama imam, unggah foto (opsional), lalu klik <strong>Add</strong>.</li>
                        <li>Klik <strong>Edit</strong> pada baris tabel jika ingin mengganti nama atau foto imam.</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">4. Rutinitas Bulanan</span>
                        <span class="guide-item-loc">Main Menu → Rutinitas Bulanan</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Pilih <strong>Bulan</strong> (Januari – Desember), isi nama kegiatan/kajian, waktu (contoh: <code>Ba'da Maghrib</code>), dan nama pemateri/ustadz.</li>
                        <li>Klik simpan; hanya bulan yang memiliki data yang akan muncul di slide TV.</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">5. Daftar Khotbah Jum'at</span>
                        <span class="guide-item-loc">Main Menu → Daftar Khotbah</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Masukkan bulan, tanggal pelaksanaan Jum'at, dan nama khotib.</li>
                        <li>Daftar nama khotib yang sudah disimpan juga akan muncul sebagai pilihan cepat saat mengatur <strong>Banner Khotbah Jum'at</strong>.</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">6. Susunan Pengurus</span>
                        <span class="guide-item-loc">Main Menu → Susunan Pengurus</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Pilih kategori jabatan (<strong>Pembina, Ketua, atau Pengurus</strong>), isi nomor urut tampil, dan masukkan nama pengurus.</li>
                        <li>Klik <strong>Add</strong> untuk menambahkan ke daftar yang ditampilkan di slide Susunan Pengurus.</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- BAB 3 -->
    <section class="section-card guide-chapter" id="bab-3">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-badge-icon"><span style="font-weight:800;">3</span></div>
                <div>
                    <h2 class="card-title">Bab 3: Display Settings (Tampilan, Tema, Audio &amp; Waktu Shalat)</h2>
                    <p class="card-subtitle">Mengatur identitas visual masjid, tema TV, musik latar, jadwal shalat otomatis, dan khotbah Jum'at</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <figure class="guide-figure">
                <img src="assets/img/guide/guide-display-theme.svg" alt="Ilustrasi Menu Masjid Profile, Background Music, Display Theme, dan Slide Rotation">
                <figcaption>Gambar 4: Pengaturan Profil Masjid, Musik Latar, Tema Layar dengan Live Preview, dan Rotasi Slide.</figcaption>
            </figure>

            <div class="guide-menu-grid" style="margin-bottom:18px;">
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">1. Masjid Profile</span>
                        <span class="guide-item-loc">Display Settings → Profile</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Unggah <strong>Logo Masjid</strong> (PNG/JPG/WebP) dan isi <strong>Nama Masjid</strong> serta <strong>Alamat/Subjudul</strong>.</li>
                        <li>Isi kolom <strong>Marquee Text</strong> untuk pesan berjalan di bagian paling bawah layar TV.</li>
                        <li>Klik <strong>Save Changes</strong> untuk menyimpan.</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">2. Display Theme &amp; Slide Rotation</span>
                        <span class="guide-item-loc">Display Settings → Theme</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Pilih orientasi layar: <strong>Auto</strong> (menyesuaikan TV), <strong>Portrait</strong> (TV berdiri), atau <strong>Landscape</strong> (TV mendatar).</li>
                        <li>Pilih salah satu dari <strong>6 Tema</strong> lalu lihat hasilnya secara langsung di panel <strong>Live Preview</strong> sebelah kanan, lalu klik <strong>Save Display Settings</strong>.</li>
                        <li>Gunakan tombol <strong>Reload Live Display</strong> jika ingin me-refresh TV masjid dari jarak jauh.</li>
                        <li>Di kartu <strong>Slide Rotation &amp; Duration</strong>, atur saklar On/Off dan durasi tampil tiap halaman (khusus <em>Banner Pengumuman</em> menggunakan satuan <strong>detik per gambar</strong>; total waktunya otomatis dikalikan jumlah banner aktif).</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">3. Background Music</span>
                        <span class="guide-item-loc">Display Settings → Music</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Ubah saklar <strong>Playback</strong> untuk menyalakan/mematikan audio latar di display.</li>
                        <li>Unggah berkas audio baru (MP3, WAV, OGG, atau M4A). Audio otomatis berhenti saat layar pengingat shalat atau Khotbah Jum'at muncul.</li>
                    </ol>
                </div>
            </div>

            <figure class="guide-figure">
                <img src="assets/img/guide/guide-shalat-khotbah.svg" alt="Ilustrasi Menu Waktu Shalat Otomatis dan Banner Khotbah Jum'at">
                <figcaption>Gambar 5: Pengaturan Lokasi Waktu Shalat Otomatis (Kemenag RI) dan Layar Khotbah Jum'at.</figcaption>
            </figure>

            <div class="guide-menu-grid">
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">4. Waktu Shalat Otomatis</span>
                        <span class="guide-item-loc">Display Settings → Waktu Shalat</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Pilih <strong>Lokasi Masjid</strong> dari daftar 43 kota di Indonesia (WIB/WITA/WIT), atau pilih <strong>Koordinat Kustom</strong> untuk memasukkan Latitude, Longitude, dan Zona Waktu secara presisi.</li>
                        <li>Atur <strong>Koreksi / Ihtiyat</strong> (default <code>+2</code> menit sesuai Kemenag RI). Jadwal Subuh–Isya akan otomatis maju/mundur setiap hari sepanjang tahun tanpa internet.</li>
                        <li>Atur <strong>Reminder Duration</strong> (1–180 menit) untuk menentukan berapa lama layar pengingat penuh bertahan saat waktu shalat tiba, lalu klik <strong>Save Location &amp; Durations</strong>.</li>
                        <li>Gunakan panel <strong>Test Reminder on Display</strong> di bawahnya untuk menguji layar pengingat shalat atau banner Khotbah Jum'at selama 5–30 detik.</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">5. Banner Khotbah Jum'at</span>
                        <span class="guide-item-loc">Display Settings → Khotbah Jum'at</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Pilih tanggal Jum'at yang akan datang (atau isi manual), pilih/ketik nama khotib, lalu unggah foto khotib.</li>
                        <li>Saat waktu shalat <strong>Jum'at</strong> tiba sesuai jadwal, layar penuh berornamen emas + partikel cahaya surga akan tampil otomatis sesuai durasi Jum'at.</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- BAB 4 -->
    <section class="section-card guide-chapter" id="bab-4">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-badge-icon"><span style="font-weight:800;">4</span></div>
                <div>
                    <h2 class="card-title">Bab 4: Live Makkah Otomatis, Open Live Display &amp; System</h2>
                    <p class="card-subtitle">Menjalankan siaran langsung Masjidil Haram tanpa input link manual dan menu pemeliharaan</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <figure class="guide-figure">
                <img src="assets/img/guide/guide-live-system.svg" alt="Ilustrasi Live Makkah Proxy dan Menu System">
                <figcaption>Gambar 6: Cara menjalankan Live Makkah Otomatis (kiri) dan daftar alat System (kanan).</figcaption>
            </figure>

            <div class="guide-menu-grid">
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">1. Menghidupkan Live Makkah Otomatis</span>
                        <span class="guide-item-loc">Folder tools\sync-makkah.bat</span>
                    </div>
                    <ol class="guide-steps">
                        <li>Tidak perlu install Python manual — <code>tools\python\python.exe</code> (Python portable) dan <code>yt-dlp.exe</code> otomatis disiapkan.</li>
                        <li>Jalankan file <code>tools\sync-makkah.bat</code> (klik dua kali) dan biarkan jendelanya tetap terbuka.</li>
                        <li>Server proxy di port <code>8787</code> otomatis mengambil siaran langsung terbaru dari <code>@SaudiQuranTv/live</code> meski YouTube melakukan re-stream, dengan rasio terkunci <code>16:9</code> dan suara <strong>unmuted paten</strong>.</li>
                        <li>Agar otomatis menyala saat Windows hidup: tekan <code>Win + R</code>, ketik <code>shell:startup</code>, lalu taruh shortcut <code>sync-makkah.bat</code> di folder tersebut.</li>
                    </ol>
                </div>
                <div class="guide-item-box">
                    <div class="guide-item-head">
                        <span class="guide-item-title">2. Membuka Layar TV &amp; Menu System</span>
                        <span class="guide-item-loc">Sidebar → System</span>
                    </div>
                    <ol class="guide-steps">
                        <li><strong>Open Live Display:</strong> Buka layar TV (<code>/display</code>), lalu tekan <code>F11</code> pada keyboard agar tampil layar penuh (Fullscreen).</li>
                        <li><strong>Information:</strong> Lihat Device ID, status lisensi aktif, atau lepas kunci aktivasi (Unbind).</li>
                        <li><strong>Change Password:</strong> Ubah sandi admin secara berkala (minimal 6 karakter).</li>
                        <li><strong>Restore Defaults:</strong> Menghapus seluruh isi tabel dan mengembalikan database ke keadaan kosong (akun login <code>admin</code> tetap dipertahankan).</li>
                        <li><strong>Shut Down Computer:</strong> Mematikan PC display masjid langsung dari panel admin.</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <!-- BAB 5 -->
    <section class="section-card guide-chapter" id="bab-5">
        <div class="card-header">
            <div class="card-header-left">
                <div class="card-badge-icon"><span style="font-weight:800;">5</span></div>
                <div>
                    <h2 class="card-title">Bab 5: Pemecahan Masalah Cepat (FAQ)</h2>
                    <p class="card-subtitle">Solusi singkat jika menemui kendala operasional di lapangan</p>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="guide-faq-item">
                <div class="guide-faq-q">1. Video Live Makkah belum muncul / tampil pesan error koneksi?</div>
                <div class="guide-faq-a">Pastikan <code>tools\sync-makkah.bat</code> sedang berjalan di PC server, port <code>8787</code> tidak diblokir firewall, dan PC server terhubung ke internet.</div>
            </div>
            <div class="guide-faq-item">
                <div class="guide-faq-q">2. Suara video live belum terdengar saat browser baru dibuka?</div>
                <div class="guide-faq-a">Browser modern memblokir suara otomatis sebelum ada interaksi pengguna. Klik sekali di layar display atau tekan tombol <strong>Aktifkan Suara</strong> yang muncul di pojok kanan bawah video (atau jalankan browser mode kiosk dengan flag <code>--autoplay-policy=no-user-gesture-required</code>).</div>
            </div>
            <div class="guide-faq-item">
                <div class="guide-faq-q">3. Waktu shalat selisih 1–2 menit dari jadwal masjid sekitar?</div>
                <div class="guide-faq-a">Buka menu <strong>Waktu Shalat</strong>, sesuaikan kolom <strong>Koreksi / Ihtiyat</strong> (misalnya dari <code>2</code> menjadi <code>3</code> atau <code>1</code>), atau gunakan opsi <strong>Koordinat Kustom</strong> sesuai lokasi persis masjid.</div>
            </div>
            <div class="guide-faq-item">
                <div class="guide-faq-q">4. Banner atau slide tertentu tidak tampil saat TV berputar?</div>
                <div class="guide-faq-a">Pastikan slide tersebut aktif di <strong>Display Theme → Slide Rotation &amp; Duration</strong> dan datanya sudah diisi (slide yang masih kosong otomatis dilewati). Untuk Banner, pastikan <strong>Active Slides</strong> tidak lebih kecil dari jumlah gambar yang ingin ditampilkan.</div>
            </div>
            <div class="guide-tip" style="margin-top:14px;">
                <strong>Tips Harian Operator Masjid:</strong> Setelah mengubah data apa pun, perubahan akan otomatis terbaca di TV dalam beberapa detik. Jika mengubah tema atau kode tampilan, Anda juga bisa menekan tombol <strong>Reload Live Display</strong> di menu <em>Display Theme</em>.
            </div>
        </div>
    </section>
</div>

<script>
    (function () {
        var input = document.getElementById('guideSearchInput');
        var countEl = document.getElementById('guideSearchCount');
        var chapters = Array.prototype.slice.call(document.querySelectorAll('.guide-chapter'));
        if (input && chapters.length) {
            input.addEventListener('input', function () {
                var q = String(input.value || '').trim().toLowerCase();
                var visible = 0;
                chapters.forEach(function (ch) {
                    var match = q === '' || ch.textContent.toLowerCase().indexOf(q) !== -1;
                    ch.classList.toggle('is-hidden', !match);
                    if (match) visible++;
                });
                if (countEl) {
                    countEl.textContent = visible + ' dari ' + chapters.length + ' bagian';
                }
            });
        }

        document.querySelectorAll('.guide-toc-item[data-jump]').forEach(function (link) {
            link.addEventListener('click', function (e) {
                var targetId = link.getAttribute('data-jump');
                var el = targetId ? document.getElementById(targetId) : null;
                if (el) {
                    e.preventDefault();
                    el.classList.remove('is-hidden');
                    el.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    })();
</script>
