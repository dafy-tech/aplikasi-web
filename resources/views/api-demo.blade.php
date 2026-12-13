<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduLearn API Studio — Service API Web Client</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #faf9f6;
            --surface: #ffffff;
            --surface-muted: #f3f1ec;
            --border: rgba(24, 24, 27, 0.10);
            --border-strong: rgba(24, 24, 27, 0.18);
            --text-primary: #18181b;
            --text-secondary: #52525b;
            --text-muted: #71717a;
            --accent: #0f766e;
            --accent-hover: #115e59;
            --accent-soft: #eef7f6;
            --ok: #15803d;
            --ok-soft: #edf7f0;
            --warn: #b45309;
            --warn-soft: #fef5e7;
            --err: #b91c1c;
            --err-soft: #fdf0f0;
            --radius-panel: 14px;
            --radius-card: 12px;
            --radius-ctrl: 8px;
            --ease: cubic-bezier(0.2, 0, 0, 1);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: var(--bg);
            color: var(--text-primary);
            font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            font-size: 14px;
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        .mono {
            font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
            font-variant-numeric: tabular-nums;
        }

        /* Header */
        .app-header {
            position: sticky;
            top: 0;
            z-index: 20;
            background: rgba(250, 249, 246, 0.94);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
        }

        .header-inner {
            max-width: 1440px;
            margin: 0 auto;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--text-primary);
        }

        .brand-mark {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: var(--accent);
            color: #ffffff;
            display: grid;
            place-items: center;
            font-weight: 600;
            font-size: 13px;
        }

        .brand-name {
            font-size: 15px;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        .brand-meta {
            color: var(--text-muted);
            font-size: 12px;
        }

        .header-nav {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .header-nav a {
            color: var(--text-secondary);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: color 140ms var(--ease);
        }

        .header-nav a:hover {
            color: var(--accent);
        }

        .session-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 12px;
            border-radius: var(--radius-ctrl);
            background: var(--surface);
            border: 1px solid var(--border);
            font-size: 12px;
            color: var(--text-secondary);
        }

        .dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: var(--text-muted);
        }

        .dot.live { background: var(--ok); }

        /* Shell Layout */
        .shell {
            max-width: 1440px;
            margin: 0 auto;
            padding: 24px;
            display: grid;
            grid-template-columns: minmax(0, 1.35fr) minmax(340px, 0.85fr);
            gap: 24px;
            align-items: start;
        }

        @media (max-width: 1080px) {
            .shell { grid-template-columns: 1fr; padding: 16px; }
        }

        .stack-lg { display: flex; flex-direction: column; gap: 20px; }
        .stack-md { display: flex; flex-direction: column; gap: 12px; }
        .stack-sm { display: flex; flex-direction: column; gap: 8px; }

        .panel {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius-panel);
            padding: 20px;
            box-shadow: 0 1px 2px rgba(24, 24, 27, 0.03);
        }

        .panel-header {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 16px;
        }

        h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            letter-spacing: -0.02em;
        }

        h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            letter-spacing: -0.01em;
        }

        .subtitle {
            margin: 4px 0 0;
            color: var(--text-secondary);
            font-size: 13px;
        }

        /* Controls */
        .row {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 12px;
        }

        @media (max-width: 640px) {
            .grid-2, .grid-3 { grid-template-columns: 1fr; }
        }

        label {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 12px;
            font-weight: 500;
            color: var(--text-secondary);
        }

        input, select, textarea {
            width: 100%;
            font-family: inherit;
            font-size: 13px;
            color: var(--text-primary);
            background: var(--surface);
            border: 1px solid var(--border-strong);
            border-radius: var(--radius-ctrl);
            padding: 8px 10px;
            outline: none;
            transition: border-color 140ms var(--ease), box-shadow 140ms var(--ease);
        }

        input:focus, select:focus, textarea:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.14);
        }

        button {
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            border-radius: var(--radius-ctrl);
            padding: 8px 12px;
            border: 1px solid var(--border-strong);
            background: var(--surface);
            color: var(--text-primary);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: background-color 140ms var(--ease), border-color 140ms var(--ease), transform 80ms var(--ease);
        }

        button:hover { background: var(--surface-muted); }
        button:active { transform: scale(0.985); }
        button:focus-visible {
            outline: 2px solid var(--accent);
            outline-offset: 2px;
        }

        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
            border-color: var(--accent-hover);
        }

        .btn-danger {
            color: var(--err);
            border-color: rgba(185, 28, 28, 0.25);
        }

        .btn-danger:hover { background: var(--err-soft); }

        .btn-sm { padding: 6px 10px; font-size: 12px; }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 4px;
            padding: 4px;
            background: var(--surface-muted);
            border-radius: 10px;
            border: 1px solid var(--border);
        }

        .tab-btn {
            flex: 1;
            justify-content: center;
            border: none;
            background: transparent;
            color: var(--text-secondary);
            padding: 8px 12px;
            border-radius: 7px;
        }

        .tab-btn.active {
            background: var(--surface);
            color: var(--text-primary);
            box-shadow: 0 1px 2px rgba(24, 24, 27, 0.06);
        }

        .tab-panel { display: none; }
        .tab-panel.active { display: flex; flex-direction: column; gap: 16px; }

        /* Cards & Lists */
        .item-card {
            border: 1px solid var(--border);
            border-radius: var(--radius-card);
            padding: 16px;
            background: var(--surface);
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .item-top {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }

        .item-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }

        .item-desc {
            margin: 0;
            color: var(--text-secondary);
            font-size: 13px;
        }

        .meta-line {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .tag {
            display: inline-flex;
            align-items: center;
            padding: 2px 8px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            background: var(--surface-muted);
            color: var(--text-secondary);
            border: 1px solid var(--border);
        }

        .tag.ok { background: var(--ok-soft); color: var(--ok); border-color: rgba(21, 128, 61, 0.2); }
        .tag.warn { background: var(--warn-soft); color: var(--warn); border-color: rgba(180, 83, 9, 0.2); }
        .tag.err { background: var(--err-soft); color: var(--err); border-color: rgba(185, 28, 28, 0.2); }

        /* Leaderboard Bar */
        .leader-row {
            display: grid;
            grid-template-columns: 36px minmax(0, 1fr) 92px;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: var(--surface);
        }

        .rank-num {
            font-size: 13px;
            font-weight: 600;
            color: var(--accent);
            text-align: center;
        }

        .bar-track {
            height: 6px;
            background: var(--surface-muted);
            border-radius: 999px;
            overflow: hidden;
            margin-top: 6px;
        }

        .bar-fill {
            height: 100%;
            background: var(--accent);
            border-radius: 999px;
            transition: width 240ms var(--ease);
        }

        /* Live HTTP Inspector (Sticky Right Column) */
        .inspector {
            position: sticky;
            top: 72px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .verb-badge {
            padding: 2px 7px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: 500;
            background: var(--accent-soft);
            color: var(--accent);
        }

        .status-line {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 10px 12px;
            border-radius: var(--radius-ctrl);
            background: var(--surface-muted);
            border: 1px solid var(--border);
            font-size: 12px;
        }

        pre.json-box {
            margin: 0;
            padding: 14px;
            border-radius: 10px;
            background: #18181b;
            color: #f4f4f5;
            font-size: 12px;
            line-height: 1.55;
            overflow: auto;
            max-height: 460px;
            white-space: pre-wrap;
            word-break: break-word;
        }

        .token-preview {
            font-size: 11px;
            color: var(--text-muted);
            background: var(--surface-muted);
            padding: 8px 10px;
            border-radius: var(--radius-ctrl);
            border: 1px solid var(--border);
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .empty-state {
            padding: 20px;
            border: 1px dashed var(--border-strong);
            border-radius: var(--radius-card);
            color: var(--text-muted);
            text-align: center;
            font-size: 13px;
        }
    </style>
</head>
<body>
    <header class="app-header">
        <div class="header-inner">
            <a href="/api-demo" class="brand">
                <span class="brand-mark mono">EL</span>
                <span>
                    <span class="brand-name">EduLearn API Studio</span>
                    <span class="brand-meta"> · INF60256 / INF60156 Service API Client</span>
                </span>
            </a>

            <nav class="header-nav" aria-label="Primary links">
                <a href="/api/docs">Swagger UI</a>
                <a href="/api/openapi.yaml" target="_blank" rel="noopener">OpenAPI YAML</a>
                <a href="/awal">Halaman Awal</a>
                <span class="session-pill" id="sessionPill">
                    <span class="dot" id="sessionDot"></span>
                    <span id="sessionLabel">Guest (no JWT)</span>
                </span>
            </nav>
        </div>
    </header>

    <main class="shell">
        <section class="stack-lg">
            <!-- JWT Auth Panel -->
            <div class="panel stack-md">
                <div class="panel-header" style="margin-bottom:0;">
                    <div>
                        <h1>Stateless JWT Session</h1>
                        <p class="subtitle">Masuk dengan akun demo ter-seed untuk menguji RBAC (student, instructor, admin) dan anti-BOLA secara langsung</p>
                    </div>
                    <button type="button" class="btn-sm" id="btnHealth">
                        <span class="mono">GET</span> /health
                    </button>
                </div>

                <div class="row">
                    <button type="button" class="btn-primary btn-sm" data-demo-email="student@edulearn.test">Login Student (Dinta)</button>
                    <button type="button" class="btn-sm" data-demo-email="student2@edulearn.test">Login Student 2 (Raka)</button>
                    <button type="button" class="btn-sm" data-demo-email="instructor@edulearn.test">Login Instructor (Indra)</button>
                    <button type="button" class="btn-sm" data-demo-email="admin@edulearn.test">Login Admin</button>
                </div>

                <div class="grid-3">
                    <label>
                        Email
                        <input id="loginEmail" type="email" value="student@edulearn.test" autocomplete="username">
                    </label>
                    <label>
                        Password
                        <input id="loginPassword" type="password" value="Password123!" autocomplete="current-password">
                    </label>
                    <div class="row" style="align-self:end;">
                        <button type="button" class="btn-primary" id="btnLogin">Sign in</button>
                        <button type="button" id="btnRefresh">Refresh</button>
                        <button type="button" class="btn-danger" id="btnLogout">Logout</button>
                    </div>
                </div>

                <div class="token-preview mono" id="tokenPreview">Bearer token: belum login</div>
            </div>

            <!-- Main Feature Tabs -->
            <div class="panel stack-md">
                <div class="tabs" role="tablist">
                    <button type="button" class="tab-btn active" role="tab" data-tab="courses">Courses &amp; Modules</button>
                    <button type="button" class="tab-btn" role="tab" data-tab="enrollments">Enrollments &amp; Anti-BOLA</button>
                    <button type="button" class="tab-btn" role="tab" data-tab="scores">Game Scores &amp; Leaderboard</button>
                </div>

                <!-- Tab 1: Courses -->
                <div class="tab-panel active" id="tab-courses">
                    <div class="grid-3">
                        <label>
                            Search
                            <input id="filterSearch" type="text" placeholder="Cari judul atau kode">
                        </label>
                        <label>
                            Category
                            <select id="filterCategory">
                                <option value="">Semua kategori</option>
                                <option value="game_dev">Game Dev</option>
                                <option value="multimedia">Multimedia</option>
                                <option value="software_engineering">Software Engineering</option>
                                <option value="data_science">Data Science</option>
                                <option value="network">Network</option>
                            </select>
                        </label>
                        <div class="row" style="align-self:end;">
                            <button type="button" class="btn-primary" id="btnLoadCourses">Muat Courses</button>
                        </div>
                    </div>

                    <div id="courseList" class="stack-sm"></div>

                    <hr style="border:none;border-top:1px solid var(--border);width:100%;margin:4px 0;">

                    <div class="stack-sm">
                        <h2>Buat Course Baru <span class="mono" style="font-size:12px;color:var(--text-muted);font-weight:400;">POST /api/v1/courses (RBAC: instructor / admin)</span></h2>
                        <div class="grid-3">
                            <label>Kode Course <input id="newCourseCode" placeholder="INF-GMD09"></label>
                            <label>Judul Course <input id="newCourseTitle" placeholder="Game Edukasi Berbasis Web"></label>
                            <label>Kategori
                                <select id="newCourseCategory">
                                    <option value="game_dev">game_dev</option>
                                    <option value="multimedia">multimedia</option>
                                    <option value="software_engineering">software_engineering</option>
                                    <option value="data_science">data_science</option>
                                    <option value="network">network</option>
                                </select>
                            </label>
                        </div>
                        <div class="grid-3">
                            <label>Level
                                <select id="newCourseLevel">
                                    <option value="beginner">beginner</option>
                                    <option value="intermediate" selected>intermediate</option>
                                    <option value="advanced">advanced</option>
                                </select>
                            </label>
                            <label>Status
                                <select id="newCourseStatus">
                                    <option value="published">published</option>
                                    <option value="draft">draft</option>
                                </select>
                            </label>
                            <label>Durasi (menit) <input id="newCourseDuration" type="number" value="180"></label>
                        </div>
                        <label>Deskripsi <textarea id="newCourseDesc" rows="2" placeholder="Deskripsi ringkas mata ajar dan tujuan pembelajaran"></textarea></label>
                        <div class="row">
                            <button type="button" class="btn-primary" id="btnCreateCourse">Kirim POST /courses</button>
                            <span style="font-size:12px;color:var(--text-muted);">Coba kirim saat login sebagai Student untuk melihat respon 403 RBAC</span>
                        </div>
                    </div>
                </div>

                <!-- Tab 2: Enrollments -->
                <div class="tab-panel" id="tab-enrollments">
                    <div class="row" style="justify-content:space-between;">
                        <h2>Daftar Enrollment Aktif</h2>
                        <button type="button" class="btn-primary btn-sm" id="btnLoadEnrollments">Muat Enrollments</button>
                    </div>

                    <div id="enrollmentList" class="stack-sm"></div>

                    <hr style="border:none;border-top:1px solid var(--border);width:100%;margin:4px 0;">

                    <div class="stack-sm">
                        <h2>Uji Proteksi Anti-BOLA <span class="mono" style="font-size:12px;color:var(--text-muted);font-weight:400;">GET /api/v1/enrollments/{id}</span></h2>
                        <p class="subtitle" style="margin:0;">Login sebagai Student 1 (Dinta) lalu coba akses Enrollment ID milik Student 2 (misalnya ID 3) untuk membuktikan blokir 403 Forbidden.</p>
                        <div class="row">
                            <input id="bolaEnrollmentId" type="number" value="3" style="max-width:140px;">
                            <button type="button" class="btn-danger" id="btnTestBola">Uji Akses ID Enrollment</button>
                        </div>
                    </div>
                </div>

                <!-- Tab 3: Game Scores & Leaderboard -->
                <div class="tab-panel" id="tab-scores">
                    <div class="grid-2">
                        <label>
                            Pilih Course ID untuk Leaderboard
                            <input id="scoreCourseId" type="number" value="1">
                        </label>
                        <div class="row" style="align-self:end;">
                            <button type="button" class="btn-primary" id="btnLoadLeaderboard">Muat Leaderboard</button>
                            <button type="button" id="btnLoadMyScores">Riwayat Skor Saya</button>
                        </div>
                    </div>

                    <div id="leaderboardList" class="stack-sm"></div>

                    <hr style="border:none;border-top:1px solid var(--border);width:100%;margin:4px 0;">

                    <div class="stack-sm">
                        <h2>Kirim Skor Game Edukasi <span class="mono" style="font-size:12px;color:var(--text-muted);font-weight:400;">POST /api/v1/scores</span></h2>
                        <div class="grid-2">
                            <label>Nama Game <input id="gameTitleInput" value="Finding Treasure: Perakitan PC"></label>
                            <label>Durasi (detik) <input id="gameSecondsInput" type="number" value="135"></label>
                        </div>
                        <div class="grid-2">
                            <label>Skor Diperoleh <input id="gameScoreInput" type="number" value="960"></label>
                            <label>Skor Maksimal <input id="gameMaxScoreInput" type="number" value="1000"></label>
                        </div>
                        <div class="row">
                            <button type="button" class="btn-primary" id="btnSubmitScore">Simpan Skor &amp; Perbarui Leaderboard</button>
                            <span style="font-size:12px;color:var(--text-muted);">Coba isi skor &gt; max_score untuk menguji validasi 422</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Sticky Right Column: Live HTTP Inspector -->
        <aside class="panel inspector" aria-label="Live HTTP Inspector">
            <div class="panel-header" style="margin-bottom:0;">
                <div>
                    <h2>Live HTTP Inspector</h2>
                    <p class="subtitle">Menampilkan permintaan nyata ke REST API beserta status dan payload JSON</p>
                </div>
            </div>

            <div class="status-line mono">
                <span>
                    <span class="verb-badge" id="inspMethod">READY</span>
                    <span id="inspUrl">/api/v1/courses</span>
                </span>
                <span id="inspStatus" class="tag">—</span>
            </div>

            <div class="meta-line mono">
                <span id="inspTime">Latency: —</span>
                <span id="inspRate">RateLimit-Remaining: —</span>
            </div>

            <pre class="json-box mono" id="inspBody">{
  "hint": "Klik salah satu tombol di sebelah kiri untuk memanggil REST API secara langsung."
}</pre>
        </aside>
    </main>

    <script>
        const state = {
            token: localStorage.getItem('edulearn_jwt') || '',
            user: JSON.parse(localStorage.getItem('edulearn_user') || 'null'),
        };

        const els = {
            sessionDot: document.getElementById('sessionDot'),
            sessionLabel: document.getElementById('sessionLabel'),
            tokenPreview: document.getElementById('tokenPreview'),
            inspMethod: document.getElementById('inspMethod'),
            inspUrl: document.getElementById('inspUrl'),
            inspStatus: document.getElementById('inspStatus'),
            inspTime: document.getElementById('inspTime'),
            inspRate: document.getElementById('inspRate'),
            inspBody: document.getElementById('inspBody'),
            courseList: document.getElementById('courseList'),
            enrollmentList: document.getElementById('enrollmentList'),
            leaderboardList: document.getElementById('leaderboardList'),
        };

        function updateSessionUI() {
            if (state.token && state.user) {
                els.sessionDot.classList.add('live');
                els.sessionLabel.textContent = `${state.user.name} (${state.user.role})`;
                els.tokenPreview.textContent = `Bearer ${state.token.slice(0, 56)}…`;
            } else {
                els.sessionDot.classList.remove('live');
                els.sessionLabel.textContent = 'Guest (no JWT)';
                els.tokenPreview.textContent = 'Bearer token: belum login';
            }
        }

        function saveSession(token, user) {
            state.token = token || '';
            state.user = user || null;
            if (state.token) {
                localStorage.setItem('edulearn_jwt', state.token);
                localStorage.setItem('edulearn_user', JSON.stringify(state.user));
            } else {
                localStorage.removeItem('edulearn_jwt');
                localStorage.removeItem('edulearn_user');
            }
            updateSessionUI();
        }

        async function apiCall(method, path, body = null) {
            const url = path.startsWith('/api') ? path : `/api/v1${path}`;
            const headers = { 'Accept': 'application/json' };
            if (body !== null) headers['Content-Type'] = 'application/json';
            if (state.token) headers['Authorization'] = `Bearer ${state.token}`;

            const started = performance.now();
            const res = await fetch(url, {
                method,
                headers,
                body: body !== null ? JSON.stringify(body) : undefined,
            });
            const elapsed = Math.round(performance.now() - started);

            let parsed = null;
            const text = await res.text();
            try {
                parsed = text ? JSON.parse(text) : { status: '204 No Content' };
            } catch {
                parsed = { raw: text };
            }

            els.inspMethod.textContent = method;
            els.inspUrl.textContent = url;
            els.inspStatus.textContent = `${res.status} ${res.statusText}`;
            els.inspStatus.className = 'tag ' + (res.ok ? 'ok' : (res.status >= 500 ? 'err' : 'warn'));
            els.inspTime.textContent = `Latency: ${elapsed} ms`;
            els.inspRate.textContent = `RateLimit-Remaining: ${res.headers.get('X-RateLimit-Remaining') ?? '—'}`;
            els.inspBody.textContent = JSON.stringify(parsed, null, 2);

            return { res, data: parsed };
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;');
        }

        async function doLogin(email, password) {
            const { res, data } = await apiCall('POST', '/auth/login', { email, password });
            if (res.ok && data?.data?.access_token) {
                saveSession(data.data.access_token, data.data.user);
                loadCourses();
                loadEnrollments();
            }
        }

        async function loadCourses() {
            const params = new URLSearchParams();
            const search = document.getElementById('filterSearch').value.trim();
            const category = document.getElementById('filterCategory').value;
            if (search) params.set('search', search);
            if (category) params.set('category', category);
            const qs = params.toString() ? `?${params}` : '';

            const { res, data } = await apiCall('GET', `/courses${qs}`);
            if (!res.ok || !Array.isArray(data?.data)) {
                els.courseList.innerHTML = '<div class="empty-state">Gagal memuat courses</div>';
                return;
            }
            if (data.data.length === 0) {
                els.courseList.innerHTML = '<div class="empty-state">Tidak ada course yang cocok dengan filter</div>';
                return;
            }

            els.courseList.innerHTML = data.data.map(c => `
                <article class="item-card">
                    <div class="item-top">
                        <div>
                            <div class="meta-line mono" style="margin-bottom:4px;">
                                <span>${escapeHtml(c.code)}</span>
                                <span>#${c.id}</span>
                                <span>${escapeHtml(c.category)}</span>
                                <span>${escapeHtml(c.level)}</span>
                            </div>
                            <h3 class="item-title">${escapeHtml(c.title)}</h3>
                        </div>
                        <span class="tag ${c.status === 'published' ? 'ok' : 'warn'}">${escapeHtml(c.status)}</span>
                    </div>
                    <p class="item-desc">${escapeHtml(c.description)}</p>
                    <div class="row" style="justify-content:space-between;">
                        <span class="meta-line">
                            <span>Instruktur: ${escapeHtml(c.instructor?.name || '-')}</span>
                            <span class="mono">${c.modules_count ?? 0} modul · ${c.duration_minutes} mnt</span>
                        </span>
                        <div class="row">
                            <button type="button" class="btn-sm" onclick="viewCourse(${c.id})">Detail</button>
                            <button type="button" class="btn-primary btn-sm" onclick="enrollCourse(${c.id})">Enroll</button>
                        </div>
                    </div>
                </article>
            `).join('');
        }

        window.viewCourse = async (id) => {
            await apiCall('GET', `/courses/${id}`);
        };

        window.enrollCourse = async (courseId) => {
            const { res } = await apiCall('POST', '/enrollments', { course_id: courseId });
            if (res.ok) loadEnrollments();
        };

        async function loadEnrollments() {
            if (!state.token) {
                els.enrollmentList.innerHTML = '<div class="empty-state">Login terlebih dahulu untuk melihat enrollments</div>';
                return;
            }
            const { res, data } = await apiCall('GET', '/enrollments');
            if (!res.ok || !Array.isArray(data?.data)) return;
            if (data.data.length === 0) {
                els.enrollmentList.innerHTML = '<div class="empty-state">Belum ada enrollment terdaftar</div>';
                return;
            }

            els.enrollmentList.innerHTML = data.data.map(e => `
                <article class="item-card">
                    <div class="item-top">
                        <div>
                            <div class="meta-line mono">
                                <span>Enrollment #${e.id}</span>
                                <span>Owner: ${escapeHtml(e.student?.name || '-')}</span>
                            </div>
                            <h3 class="item-title">${escapeHtml(e.course?.title || 'Course #' + e.course_id)}</h3>
                        </div>
                        <span class="tag ${e.status === 'completed' ? 'ok' : ''}">${escapeHtml(e.status)} · ${e.progress_percent}%</span>
                    </div>
                    <div class="bar-track"><div class="bar-fill" style="width:${e.progress_percent}%"></div></div>
                    <div class="row">
                        <button type="button" class="btn-sm" onclick="updateProgress(${e.id}, ${Math.min(100, e.progress_percent + 20)})">+20% Progress</button>
                        <button type="button" class="btn-sm" onclick="updateProgress(${e.id}, 100)">Tandai 100% Selesai</button>
                        <button type="button" class="btn-danger btn-sm" onclick="deleteEnrollment(${e.id})">Hapus</button>
                    </div>
                </article>
            `).join('');
        }

        window.updateProgress = async (id, percent) => {
            const { res } = await apiCall('PATCH', `/enrollments/${id}`, { progress_percent: percent });
            if (res.ok) loadEnrollments();
        };

        window.deleteEnrollment = async (id) => {
            const { res } = await apiCall('DELETE', `/enrollments/${id}`);
            if (res.ok) loadEnrollments();
        };

        async function loadLeaderboard() {
            const courseId = Number(document.getElementById('scoreCourseId').value || 1);
            const { res, data } = await apiCall('GET', `/courses/${courseId}/leaderboard?limit=10`);
            if (!res.ok || !Array.isArray(data?.data)) {
                els.leaderboardList.innerHTML = '<div class="empty-state">Leaderboard tidak tersedia untuk course ID tersebut</div>';
                return;
            }
            if (data.data.length === 0) {
                els.leaderboardList.innerHTML = '<div class="empty-state">Belum ada skor tercatat pada course ini</div>';
                return;
            }

            els.leaderboardList.innerHTML = data.data.map(row => `
                <div class="leader-row">
                    <div class="rank-num mono">#${row.rank}</div>
                    <div>
                        <div style="font-weight:600;font-size:13px;">${escapeHtml(row.player_name)}</div>
                        <div style="font-size:12px;color:var(--text-muted);">${escapeHtml(row.game_title)} · ${row.completion_seconds}s</div>
                        <div class="bar-track"><div class="bar-fill" style="width:${Math.min(100, row.accuracy_percent)}%"></div></div>
                    </div>
                    <div class="mono" style="text-align:right;">
                        <div style="font-weight:600;font-size:14px;">${row.best_score}</div>
                        <div style="font-size:11px;color:var(--text-muted);">${row.accuracy_percent}%</div>
                    </div>
                </div>
            `).join('');
        }

        // Wire tabs
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
                document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
                btn.classList.add('active');
                document.getElementById(`tab-${btn.dataset.tab}`).classList.add('active');
                if (btn.dataset.tab === 'enrollments') loadEnrollments();
                if (btn.dataset.tab === 'scores') loadLeaderboard();
            });
        });

        // Wire auth buttons
        document.querySelectorAll('[data-demo-email]').forEach(btn => {
            btn.addEventListener('click', () => {
                const email = btn.dataset.demoEmail;
                document.getElementById('loginEmail').value = email;
                document.getElementById('loginPassword').value = 'Password123!';
                doLogin(email, 'Password123!');
            });
        });

        document.getElementById('btnLogin').addEventListener('click', () => {
            doLogin(
                document.getElementById('loginEmail').value.trim(),
                document.getElementById('loginPassword').value,
            );
        });

        document.getElementById('btnRefresh').addEventListener('click', async () => {
            const { res, data } = await apiCall('POST', '/auth/refresh');
            if (res.ok && data?.data?.access_token) {
                saveSession(data.data.access_token, data.data.user);
            }
        });

        document.getElementById('btnLogout').addEventListener('click', async () => {
            await apiCall('POST', '/auth/logout');
            saveSession('', null);
            loadEnrollments();
        });

        document.getElementById('btnHealth').addEventListener('click', () => apiCall('GET', '/health'));
        document.getElementById('btnLoadCourses').addEventListener('click', loadCourses);
        document.getElementById('btnLoadEnrollments').addEventListener('click', loadEnrollments);
        document.getElementById('btnLoadLeaderboard').addEventListener('click', loadLeaderboard);
        document.getElementById('btnLoadMyScores').addEventListener('click', () => apiCall('GET', '/scores'));

        document.getElementById('btnCreateCourse').addEventListener('click', async () => {
            const payload = {
                code: document.getElementById('newCourseCode').value.trim(),
                title: document.getElementById('newCourseTitle').value.trim(),
                category: document.getElementById('newCourseCategory').value,
                level: document.getElementById('newCourseLevel').value,
                status: document.getElementById('newCourseStatus').value,
                duration_minutes: Number(document.getElementById('newCourseDuration').value || 120),
                description: document.getElementById('newCourseDesc').value.trim(),
            };
            const { res } = await apiCall('POST', '/courses', payload);
            if (res.ok) loadCourses();
        });

        document.getElementById('btnTestBola').addEventListener('click', () => {
            const id = Number(document.getElementById('bolaEnrollmentId').value || 1);
            apiCall('GET', `/enrollments/${id}`);
        });

        document.getElementById('btnSubmitScore').addEventListener('click', async () => {
            const payload = {
                course_id: Number(document.getElementById('scoreCourseId').value || 1),
                game_title: document.getElementById('gameTitleInput').value.trim(),
                score: Number(document.getElementById('gameScoreInput').value),
                max_score: Number(document.getElementById('gameMaxScoreInput').value),
                completion_seconds: Number(document.getElementById('gameSecondsInput').value),
            };
            const { res } = await apiCall('POST', '/scores', payload);
            if (res.ok) loadLeaderboard();
        });

        updateSessionUI();
        loadCourses();
    </script>
</body>
</html>
