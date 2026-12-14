<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduLearn — Platform Media Belajar Digital &amp; Game Edukasi</title>
    <meta name="description" content="Platform pembelajaran digital, modul terstruktur, dan papan peringkat game edukasi Program Studi S1 Teknologi Informasi, DPTEI FT UNY.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Newsreader:opsz,wght@6..72,500;6..72,600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/css/edulearn.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Lewati ke konten utama</a>

    <header class="site-header">
        <div class="wrap header-row">
            <a href="/" class="brand">
                <span class="brand-mark mono" aria-hidden="true">EL</span>
                <span class="brand-word">EduLearn</span>
            </a>

            <nav class="nav-links" id="mainNav" aria-label="Navigasi utama">
                <a href="#katalog">Katalog Kursus</a>
                <a href="#belajar">Belajar Saya</a>
                <a href="#leaderboard">Papan Peringkat</a>
                <a href="#studio" id="navStudio" class="hidden">Studio Instruktur</a>
            </nav>

            <div class="header-actions">
                <div id="guestActions" style="display:flex;align-items:center;gap:8px;">
                    <button type="button" class="text-link-btn" data-open-auth="login">Masuk</button>
                    <button type="button" class="btn btn-primary btn-sm" data-open-auth="register">Daftar</button>
                </div>

                <div id="userActions" class="hidden" style="display:flex;align-items:center;gap:8px;">
                    <div class="user-chip">
                        <span id="headerUserName">Pengguna</span>
                        <span class="user-role-tag mono" id="headerUserRole">student</span>
                    </div>
                    <button type="button" class="btn btn-sm" id="btnLogout">Keluar</button>
                </div>

                <button type="button" class="menu-toggle" id="menuToggle" aria-expanded="false" aria-controls="mainNav" aria-label="Buka menu navigasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
                        <line x1="4" y1="7" x2="20" y2="7"></line>
                        <line x1="4" y1="12" x2="20" y2="12"></line>
                        <line x1="4" y1="17" x2="20" y2="17"></line>
                    </svg>
                </button>
            </div>
        </div>
    </header>

    <main id="main-content">
        <!-- Hero -->
        <section class="hero" data-enter>
            <div class="wrap hero-grid">
                <div class="hero-copy">
                    <div class="hero-eyebrow mono">DPTEI FT UNY · Media Belajar Digital</div>
                    <h1 class="hero-title serif">Belajar teknologi informasi lewat modul terstruktur dan tantangan game</h1>
                    <p class="hero-lead">
                        Ikuti kelas multimedia interaktif, pengembangan game edukasi, dan rekayasa perangkat lunak. Pantau progres belajarmu dan catat skor terbaik langsung ke papan peringkat kelas.
                    </p>
                    <div class="hero-actions">
                        <a href="#katalog" class="btn btn-primary">Jelajahi Katalog</a>
                        <a href="#leaderboard" class="btn">Lihat Papan Peringkat</a>
                    </div>
                    <div class="hero-metrics" aria-label="Ringkasan platform">
                        <div>
                            <div class="metric-val mono" id="statCourses">—</div>
                            <div class="metric-label">Kursus tersedia</div>
                        </div>
                        <div>
                            <div class="metric-val mono" id="statModules">—</div>
                            <div class="metric-label">Modul terstruktur</div>
                        </div>
                        <div>
                            <div class="metric-val mono" id="statScores">—</div>
                            <div class="metric-label">Peringkat game aktif</div>
                        </div>
                    </div>
                </div>

                <div class="hero-media">
                    <img
                        src="/images/edulearn-hero.jpg"
                        alt="Dua mahasiswa teknologi informasi berkolaborasi merancang antarmuka game edukasi dan sketsa wireframe di ruang studio kampus"
                        width="1200"
                        height="900"
                    >
                </div>
            </div>
        </section>

        <!-- Section 1: Katalog Kursus -->
        <section class="section" id="katalog" aria-labelledby="heading-katalog">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <h2 class="section-title serif" id="heading-katalog">Katalog kursus</h2>
                        <p class="section-sub">Pilih topik sesuai jalur peminatanmu. Semua data dimuat langsung dari REST API dengan pencarian, filter, dan paginasi.</p>
                    </div>
                </div>

                <div class="filter-bar">
                    <div class="filter-controls">
                        <div class="field">
                            <label for="searchInput">Cari kursus</label>
                            <input id="searchInput" class="input" type="search" placeholder="Cari judul atau kode, mis. Game Edukasi atau INF-API01">
                        </div>
                        <div class="field">
                            <label for="levelFilter">Tingkat</label>
                            <select id="levelFilter" class="select">
                                <option value="">Semua tingkat</option>
                                <option value="beginner">Pemula</option>
                                <option value="intermediate">Menengah</option>
                                <option value="advanced">Lanjutan</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="sortFilter">Urutkan</label>
                            <select id="sortFilter" class="select">
                                <option value="newest">Terbaru</option>
                                <option value="title">Judul A–Z</option>
                                <option value="duration">Durasi terlama</option>
                                <option value="oldest">Terlama</option>
                            </select>
                        </div>
                    </div>

                    <div class="pill-row" role="group" aria-label="Filter kategori kursus">
                        <button type="button" class="filter-pill active" data-category="">Semua</button>
                        <button type="button" class="filter-pill" data-category="game_dev">Game Dev</button>
                        <button type="button" class="filter-pill" data-category="multimedia">Multimedia</button>
                        <button type="button" class="filter-pill" data-category="software_engineering">Software Engineering</button>
                        <button type="button" class="filter-pill" data-category="data_science">Data Science</button>
                        <button type="button" class="filter-pill" data-category="network">Jaringan</button>
                    </div>
                </div>

                <div id="courseGrid" class="course-grid" aria-live="polite"></div>

                <div class="pagination-bar">
                    <span class="mono" id="paginationInfo">Memuat katalog…</span>
                    <div style="display:flex;gap:8px;">
                        <button type="button" class="btn btn-sm" id="btnPrevPage" disabled>Sebelumnya</button>
                        <button type="button" class="btn btn-sm" id="btnNextPage" disabled>Berikutnya</button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 2: Ruang Belajar Saya -->
        <section class="section tinted" id="belajar" aria-labelledby="heading-belajar">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <h2 class="section-title serif" id="heading-belajar">Ruang belajar saya</h2>
                        <p class="section-sub">Lanjutkan kursus yang sudah kamu ikuti dan perbarui capaian progres hingga selesai 100%.</p>
                    </div>
                </div>

                <div id="enrollmentContainer" aria-live="polite"></div>
            </div>
        </section>

        <!-- Section 3: Leaderboard & Game Scores -->
        <section class="section" id="leaderboard" aria-labelledby="heading-leaderboard">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <h2 class="section-title serif" id="heading-leaderboard">Papan peringkat game edukasi</h2>
                        <p class="section-sub">Terhubung langsung ke endpoint skor game Unity/Construct. Peringkat publik di-cache dan hanya menampilkan nama serta metrik akurasi.</p>
                    </div>
                </div>

                <div class="split-grid">
                    <div class="panel-box">
                        <div class="field" style="max-width:420px;">
                            <label for="leaderboardCourseSelect">Pilih kursus</label>
                            <select id="leaderboardCourseSelect" class="select"></select>
                        </div>

                        <div id="leaderboardList" class="leader-list" aria-live="polite"></div>
                    </div>

                    <div class="panel-box">
                        <h3 style="margin:0 0 4px;font-size:18px;font-weight:600;">Kirim skor game baru</h3>
                        <p style="margin:0 0 18px;font-size:13px;color:var(--ink-secondary);">Catat hasil tantangan game edukasimu untuk memperbarui papan peringkat secara langsung.</p>

                        <form id="scoreForm" novalidate style="display:flex;flex-direction:column;gap:12px;">
                            <div class="field">
                                <label for="scoreCourseSelect">Kursus tujuan</label>
                                <select id="scoreCourseSelect" name="course_id" class="select" required></select>
                                <span class="field-error" data-error-for="course_id"></span>
                            </div>

                            <div class="field">
                                <label for="scoreGameTitle">Judul game edukasi</label>
                                <input id="scoreGameTitle" name="game_title" class="input" type="text" value="Finding Treasure: Perakitan PC" required>
                                <span class="field-error" data-error-for="game_title"></span>
                            </div>

                            <div class="studio-form-grid">
                                <div class="field">
                                    <label for="scoreValue">Skor diperoleh</label>
                                    <input id="scoreValue" name="score" class="input mono" type="number" min="0" value="950" required>
                                    <span class="field-error" data-error-for="score"></span>
                                </div>
                                <div class="field">
                                    <label for="scoreMax">Skor maksimal</label>
                                    <input id="scoreMax" name="max_score" class="input mono" type="number" min="1" value="1000" required>
                                    <span class="field-error" data-error-for="max_score"></span>
                                </div>
                            </div>

                            <div class="field">
                                <label for="scoreSeconds">Waktu selesai (detik)</label>
                                <input id="scoreSeconds" name="completion_seconds" class="input mono" type="number" min="1" value="140" required>
                                <span class="field-error" data-error-for="completion_seconds"></span>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Skor ke Peringkat</button>
                        </form>

                        <div id="myScoresHistory" class="history-list"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 4: Studio Instruktur & Admin -->
        <section class="section tinted hidden" id="studio" aria-labelledby="heading-studio">
            <div class="wrap">
                <div class="section-head">
                    <div>
                        <h2 class="section-title serif" id="heading-studio">Studio instruktur</h2>
                        <p class="section-sub">Kelola kursus milikmu, publikasikan draft, atau tambahkan modul pembelajaran baru melalui kontrol RBAC.</p>
                    </div>
                </div>

                <div class="split-grid">
                    <div class="panel-box">
                        <h3 style="margin:0 0 16px;font-size:17px;font-weight:600;">Daftar kursus dikelola</h3>
                        <div class="studio-table-wrap">
                            <table class="clean-table">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Kursus</th>
                                        <th>Status</th>
                                        <th>Durasi</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="studioCourseRows"></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="panel-box">
                        <h3 style="margin:0 0 16px;font-size:17px;font-weight:600;">Buat kursus baru</h3>
                        <form id="createCourseForm" novalidate style="display:flex;flex-direction:column;gap:12px;">
                            <div class="studio-form-grid">
                                <div class="field">
                                    <label for="courseCode">Kode kursus</label>
                                    <input id="courseCode" name="code" class="input mono" placeholder="INF-GMD02" required>
                                    <span class="field-error" data-error-for="code"></span>
                                </div>
                                <div class="field">
                                    <label for="courseDuration">Durasi (menit)</label>
                                    <input id="courseDuration" name="duration_minutes" class="input mono" type="number" min="15" value="180" required>
                                    <span class="field-error" data-error-for="duration_minutes"></span>
                                </div>
                            </div>

                            <div class="field">
                                <label for="courseTitle">Judul kursus</label>
                                <input id="courseTitle" name="title" class="input" placeholder="Prototyping Game Edukasi dengan Construct 3" required>
                                <span class="field-error" data-error-for="title"></span>
                            </div>

                            <div class="studio-form-grid">
                                <div class="field">
                                    <label for="courseCategory">Kategori</label>
                                    <select id="courseCategory" name="category" class="select">
                                        <option value="game_dev">Game Dev</option>
                                        <option value="multimedia">Multimedia</option>
                                        <option value="software_engineering">Software Engineering</option>
                                        <option value="data_science">Data Science</option>
                                        <option value="network">Jaringan</option>
                                    </select>
                                    <span class="field-error" data-error-for="category"></span>
                                </div>
                                <div class="field">
                                    <label for="courseLevel">Tingkat</label>
                                    <select id="courseLevel" name="level" class="select">
                                        <option value="beginner">Pemula</option>
                                        <option value="intermediate" selected>Menengah</option>
                                        <option value="advanced">Lanjutan</option>
                                    </select>
                                    <span class="field-error" data-error-for="level"></span>
                                </div>
                            </div>

                            <div class="field">
                                <label for="courseStatus">Status awal</label>
                                <select id="courseStatus" name="status" class="select">
                                    <option value="published">Published (tampil ke mahasiswa)</option>
                                    <option value="draft">Draft (privat)</option>
                                </select>
                                <span class="field-error" data-error-for="status"></span>
                            </div>

                            <div class="field">
                                <label for="courseDescription">Deskripsi singkat</label>
                                <textarea id="courseDescription" name="description" class="textarea" placeholder="Jelaskan capaian pembelajaran dan proyek akhir kursus ini" required></textarea>
                                <span class="field-error" data-error-for="description"></span>
                            </div>

                            <button type="submit" class="btn btn-primary" style="width:100%;">Simpan Kursus</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="wrap footer-row">
            <div>EduLearn · Program Studi S1 Teknologi Informasi, DPTEI Fakultas Teknik UNY</div>
            <div class="footer-links">
                <a href="/api/docs">Swagger UI</a>
                <a href="/api-demo">API Studio Inspector</a>
                <a href="/awal">Halaman Awal</a>
            </div>
        </div>
    </footer>

    <!-- Auth Dialog -->
    <dialog class="modal" id="authModal" aria-labelledby="authModalTitle">
        <div class="modal-header">
            <h2 id="authModalTitle">Akses akun EduLearn</h2>
            <button type="button" class="modal-close" data-close-dialog aria-label="Tutup dialog">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="modal-body">
            <div class="auth-tabs" role="tablist">
                <button type="button" class="auth-tab active" role="tab" aria-selected="true" data-auth-tab="login">Masuk</button>
                <button type="button" class="auth-tab" role="tab" aria-selected="false" data-auth-tab="register">Daftar Akun</button>
            </div>

            <form id="loginForm" novalidate style="display:flex;flex-direction:column;gap:14px;">
                <div class="field">
                    <label for="loginEmailInput">Email</label>
                    <input id="loginEmailInput" name="email" class="input" type="email" autocomplete="username" placeholder="student@edulearn.test" required>
                    <span class="field-error" data-error-for="email"></span>
                </div>

                <div class="field">
                    <label for="loginPassInput">Password</label>
                    <input id="loginPassInput" name="password" class="input" type="password" autocomplete="current-password" placeholder="Masukkan password" required>
                    <span class="field-error" data-error-for="password"></span>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Masuk</button>

                <div style="padding-top:12px;border-top:1px solid var(--border);">
                    <div style="font-size:12px;color:var(--ink-muted);margin-bottom:8px;">Masuk cepat dengan akun demo (password: <span class="mono">Password123!</span>):</div>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                        <button type="button" class="btn btn-sm" data-demo-email="student@edulearn.test">Mahasiswa (Dinta)</button>
                        <button type="button" class="btn btn-sm" data-demo-email="instructor@edulearn.test">Instruktur (Indra)</button>
                        <button type="button" class="btn btn-sm" data-demo-email="admin@edulearn.test">Admin</button>
                    </div>
                </div>
            </form>

            <form id="registerForm" class="hidden" novalidate style="display:flex;flex-direction:column;gap:14px;">
                <div class="field">
                    <label for="regName">Nama lengkap</label>
                    <input id="regName" name="name" class="input" type="text" autocomplete="name" placeholder="Nama lengkapmu" required>
                    <span class="field-error" data-error-for="name"></span>
                </div>

                <div class="field">
                    <label for="regEmail">Email</label>
                    <input id="regEmail" name="email" class="input" type="email" autocomplete="email" placeholder="nama@email.com" required>
                    <span class="field-error" data-error-for="email"></span>
                </div>

                <div class="studio-form-grid">
                    <div class="field">
                        <label for="regPass">Password</label>
                        <input id="regPass" name="password" class="input" type="password" autocomplete="new-password" placeholder="Min. 8 karakter, huruf & angka" required>
                        <span class="field-error" data-error-for="password"></span>
                    </div>
                    <div class="field">
                        <label for="regPassConfirm">Konfirmasi password</label>
                        <input id="regPassConfirm" name="password_confirmation" class="input" type="password" autocomplete="new-password" placeholder="Ulangi password" required>
                        <span class="field-error" data-error-for="password_confirmation"></span>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;">Buat Akun Mahasiswa</button>
            </form>
        </div>
    </dialog>

    <!-- Course Detail & Modules Dialog -->
    <dialog class="modal" id="courseModal" aria-labelledby="courseModalTitle">
        <div class="modal-header">
            <h2 id="courseModalTitle">Detail kursus</h2>
            <button type="button" class="modal-close" data-close-dialog aria-label="Tutup detail kursus">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <line x1="6" y1="6" x2="18" y2="18"></line>
                    <line x1="18" y1="6" x2="6" y2="18"></line>
                </svg>
            </button>
        </div>

        <div class="modal-body">
            <div>
                <div class="mono" id="courseModalMeta" style="font-size:12px;color:var(--accent);margin-bottom:8px;"></div>
                <p id="courseModalDesc" style="margin:0;color:var(--ink-secondary);"></p>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;gap:12px;">
                <h3 style="margin:0;font-size:16px;font-weight:600;">Silabus modul</h3>
                <button type="button" class="btn btn-primary btn-sm" id="btnModalEnroll">Daftar Kursus</button>
            </div>

            <div id="courseModalModules" style="display:flex;flex-direction:column;gap:10px;"></div>

            <div id="addModuleSection" class="hidden" style="padding-top:16px;border-top:1px solid var(--border);">
                <h3 style="margin:0 0 12px;font-size:15px;font-weight:600;">Tambah modul baru</h3>
                <form id="addModuleForm" novalidate style="display:flex;flex-direction:column;gap:12px;">
                    <div class="field">
                        <label for="modTitle">Judul modul</label>
                        <input id="modTitle" name="title" class="input" placeholder="Pengujian Pengguna Game Edukasi" required>
                        <span class="field-error" data-error-for="title"></span>
                    </div>
                    <div class="studio-form-grid">
                        <div class="field">
                            <label for="modType">Jenis konten</label>
                            <select id="modType" name="content_type" class="select">
                                <option value="article">Artikel</option>
                                <option value="video">Video</option>
                                <option value="interactive">Interaktif</option>
                                <option value="quiz">Kuis</option>
                            </select>
                        </div>
                        <div class="field">
                            <label for="modOrder">Urutan</label>
                            <input id="modOrder" name="order_index" class="input mono" type="number" min="1" value="4" required>
                        </div>
                    </div>
                    <div class="studio-form-grid">
                        <div class="field">
                            <label for="modDuration">Durasi (menit)</label>
                            <input id="modDuration" name="duration_minutes" class="input mono" type="number" min="1" value="40" required>
                        </div>
                        <label style="display:flex;align-items:center;gap:8px;align-self:end;min-height:44px;font-size:13px;color:var(--ink-secondary);cursor:pointer;">
                            <input type="checkbox" name="is_preview"> Jadikan pratinjau gratis
                        </label>
                    </div>
                    <div class="field">
                        <label for="modSummary">Ringkasan materi</label>
                        <textarea id="modSummary" name="content_summary" class="textarea" style="min-height:68px;" placeholder="Ringkasan topik yang dibahas pada modul ini" required></textarea>
                        <span class="field-error" data-error-for="content_summary"></span>
                    </div>
                    <button type="submit" class="btn btn-primary btn-sm">Tambahkan Modul</button>
                </form>
            </div>
        </div>
    </dialog>

    <div class="toast-region" id="toastRegion" role="status" aria-live="polite"></div>

    <script src="/js/edulearn.js" defer></script>
</body>
</html>
