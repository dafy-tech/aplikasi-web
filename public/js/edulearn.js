(() => {
    const API_BASE = '/api/v1';

    const state = {
        token: localStorage.getItem('edulearn_jwt') || '',
        user: JSON.parse(localStorage.getItem('edulearn_user') || 'null'),
        courses: [],
        coursePage: 1,
        courseLastPage: 1,
        courseTotal: 0,
        filters: { search: '', category: '', level: '', sort: 'newest' },
        enrollments: [],
        activeCourse: null,
        editingCourseId: null,
    };

    const CATEGORY_LABELS = {
        game_dev: 'Game Dev',
        multimedia: 'Multimedia',
        software_engineering: 'Software Engineering',
        data_science: 'Data Science',
        network: 'Jaringan',
    };

    const LEVEL_LABELS = {
        beginner: 'Pemula',
        intermediate: 'Menengah',
        advanced: 'Lanjutan',
    };

    const TYPE_LABELS = {
        article: 'Artikel',
        video: 'Video',
        interactive: 'Interaktif',
        quiz: 'Kuis',
    };

    const esc = (value) => String(value ?? '')
        .replaceAll('&', '&amp;')
        .replaceAll('<', '&lt;')
        .replaceAll('>', '&gt;')
        .replaceAll('"', '&quot;')
        .replaceAll("'", '&#39;');

    function showToast(message, isError = false) {
        const region = document.getElementById('toastRegion');
        const el = document.createElement('div');
        el.className = isError ? 'toast error' : 'toast';
        el.textContent = message;
        region.appendChild(el);
        setTimeout(() => el.remove(), 4200);
    }

    function setSession(token, user) {
        state.token = token || '';
        state.user = user || null;
        if (state.token && state.user) {
            localStorage.setItem('edulearn_jwt', state.token);
            localStorage.setItem('edulearn_user', JSON.stringify(state.user));
        } else {
            localStorage.removeItem('edulearn_jwt');
            localStorage.removeItem('edulearn_user');
        }
        renderAuthChrome();
    }

    async function api(method, path, body = null) {
        const headers = { Accept: 'application/json' };
        if (body !== null) headers['Content-Type'] = 'application/json';
        if (state.token) headers.Authorization = `Bearer ${state.token}`;

        const res = await fetch(`${API_BASE}${path}`, {
            method,
            headers,
            body: body !== null ? JSON.stringify(body) : undefined,
        });

        let payload = null;
        const raw = await res.text();
        try {
            payload = raw ? JSON.parse(raw) : null;
        } catch {
            payload = null;
        }

        if (res.status === 401 && state.token && !path.startsWith('/auth/login')) {
            setSession('', null);
        }

        return { ok: res.ok, status: res.status, payload };
    }

    function clearFormErrors(form) {
        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
        });
        form.querySelectorAll('[aria-invalid]').forEach((el) => {
            el.removeAttribute('aria-invalid');
        });
    }

    function applyFormErrors(form, details) {
        if (!details || typeof details !== 'object') return;
        let focused = false;
        Object.entries(details).forEach(([field, messages]) => {
            const input = form.querySelector(`[name="${field}"]`);
            const errEl = form.querySelector(`[data-error-for="${field}"]`);
            const text = Array.isArray(messages) ? messages[0] : String(messages);
            if (errEl) errEl.textContent = text;
            if (input) {
                input.setAttribute('aria-invalid', 'true');
                if (!focused) {
                    input.focus();
                    focused = true;
                }
            }
        });
    }

    function renderAuthChrome() {
        const guestActions = document.getElementById('guestActions');
        const userActions = document.getElementById('userActions');
        const navStudio = document.getElementById('navStudio');
        const studioSection = document.getElementById('studio');

        if (state.user) {
            guestActions.classList.add('hidden');
            userActions.classList.remove('hidden');
            document.getElementById('headerUserName').textContent = state.user.name;
            document.getElementById('headerUserRole').textContent = state.user.role;

            const isStaff = state.user.role === 'instructor' || state.user.role === 'admin';
            navStudio.classList.toggle('hidden', !isStaff);
            studioSection.classList.toggle('hidden', !isStaff);
        } else {
            guestActions.classList.remove('hidden');
            userActions.classList.add('hidden');
            navStudio.classList.add('hidden');
            studioSection.classList.add('hidden');
        }
    }

    async function verifySessionOnLoad() {
        if (!state.token) {
            renderAuthChrome();
            return;
        }
        const { ok, payload } = await api('GET', '/auth/me');
        if (ok && payload?.data) {
            setSession(state.token, payload.data);
        } else {
            setSession('', null);
        }
    }

    // --- Courses Catalog ---
    async function loadCourses(page = 1) {
        state.coursePage = page;
        const params = new URLSearchParams({
            page: String(page),
            per_page: '6',
            sort: state.filters.sort,
        });
        if (state.filters.search) params.set('search', state.filters.search);
        if (state.filters.category) params.set('category', state.filters.category);
        if (state.filters.level) params.set('level', state.filters.level);

        const { ok, payload } = await api('GET', `/courses?${params.toString()}`);
        const grid = document.getElementById('courseGrid');

        if (!ok || !Array.isArray(payload?.data)) {
            grid.innerHTML = '<div class="empty-box" style="grid-column:1/-1;"><h3>Gagal memuat katalog</h3><p>Pastikan server Laravel aktif lalu muat ulang halaman.</p></div>';
            return;
        }

        state.courses = payload.data;
        const pg = payload.meta?.pagination || { current_page: 1, last_page: 1, total: state.courses.length };
        state.coursePage = pg.current_page;
        state.courseLastPage = pg.last_page;
        state.courseTotal = pg.total;

        // Hero stats from real data on unfiltered initial load
        if (!state.filters.search && !state.filters.category && !state.filters.level) {
            document.getElementById('statCourses').textContent = String(pg.total);
            const totalModules = state.courses.reduce((acc, c) => acc + (c.modules_count || 0), 0);
            document.getElementById('statModules').textContent = String(totalModules);
        }

        populateLeaderboardCourseSelect(state.courses);
        renderCoursesGrid();
        renderPagination();

        if (state.user && (state.user.role === 'instructor' || state.user.role === 'admin')) {
            renderStudioTable();
        }
    }

    function renderCoursesGrid() {
        const grid = document.getElementById('courseGrid');
        if (state.courses.length === 0) {
            grid.innerHTML = '<div class="empty-box" style="grid-column:1/-1;"><h3>Belum ada kursus yang cocok</h3><p>Coba ubah kata kunci pencarian atau pilih kategori lain.</p></div>';
            return;
        }

        const enrolledIds = new Set(state.enrollments.map((e) => e.course_id));

        grid.innerHTML = state.courses.map((course) => {
            const isEnrolled = enrolledIds.has(course.id);
            const isDraft = course.status !== 'published';
            return `
                <article class="course-card">
                    <div class="card-meta-top">
                        <span class="code-label mono">${esc(course.code)}</span>
                        <span class="badge ${isDraft ? 'warn' : 'accent'}">${esc(CATEGORY_LABELS[course.category] || course.category)}</span>
                    </div>
                    <h3 class="course-title">${esc(course.title)}</h3>
                    <p class="course-desc">${esc(course.description)}</p>
                    <div class="course-stats">
                        <span>${esc(course.instructor?.name || 'Tim Pengajar')}</span>
                        <span class="mono">${course.modules_count ?? 0} modul</span>
                        <span class="mono">${course.duration_minutes} menit</span>
                        <span>${esc(LEVEL_LABELS[course.level] || course.level)}</span>
                    </div>
                    <div class="card-actions">
                        <button type="button" class="btn btn-sm" data-open-course="${course.id}">Lihat Modul</button>
                        ${isDraft
                            ? '<span class="badge warn" style="justify-content:center;flex:1;min-height:36px;">Draft</span>'
                            : isEnrolled
                                ? '<a href="#belajar" class="btn btn-sm" style="border-color:var(--accent);color:var(--accent);">Sudah Terdaftar</a>'
                                : `<button type="button" class="btn btn-primary btn-sm" data-enroll-course="${course.id}">Daftar Kursus</button>`}
                    </div>
                </article>
            `;
        }).join('');
    }

    function renderPagination() {
        const info = document.getElementById('paginationInfo');
        const prevBtn = document.getElementById('btnPrevPage');
        const nextBtn = document.getElementById('btnNextPage');
        info.textContent = `Halaman ${state.coursePage} dari ${state.courseLastPage} · ${state.courseTotal} kursus`;
        prevBtn.disabled = state.coursePage <= 1;
        nextBtn.disabled = state.coursePage >= state.courseLastPage;
    }

    // --- Course Detail & Module Reader Modal ---
    async function openCourseModal(courseId) {
        const { ok, payload } = await api('GET', `/courses/${courseId}`);
        if (!ok || !payload?.data) {
            showToast(payload?.error?.message || 'Gagal membuka detail kursus.', true);
            return;
        }
        const course = payload.data;
        state.activeCourse = course;

        document.getElementById('courseModalTitle').textContent = course.title;
        document.getElementById('courseModalMeta').textContent =
            `${course.code} · ${CATEGORY_LABELS[course.category] || course.category} · ${LEVEL_LABELS[course.level] || course.level} · Instruktur: ${course.instructor?.name || '-'}`;
        document.getElementById('courseModalDesc').textContent = course.description;

        const canManage = Boolean(
            state.user && (state.user.role === 'admin' || (state.user.role === 'instructor' && course.instructor?.id === state.user.id))
        );

        const modWrap = document.getElementById('courseModalModules');
        const modules = Array.isArray(course.modules) ? course.modules : [];
        if (modules.length === 0) {
            modWrap.innerHTML = '<div class="empty-box"><p style="margin:0;">Belum ada modul di kursus ini.</p></div>';
        } else {
            modWrap.innerHTML = modules.map((m) => `
                <div class="module-item">
                    <div style="display:flex;gap:12px;align-items:flex-start;">
                        <span class="module-index mono">${m.order_index}</span>
                        <div>
                            <div style="font-weight:600;font-size:14px;">${esc(m.title)}</div>
                            <p style="margin:4px 0 6px;font-size:13px;color:var(--ink-secondary);">${esc(m.content_summary)}</p>
                            <div style="display:flex;gap:8px;flex-wrap:wrap;font-size:12px;color:var(--ink-muted);">
                                <span class="badge">${esc(TYPE_LABELS[m.content_type] || m.content_type)}</span>
                                <span class="mono">${m.duration_minutes} menit</span>
                                ${m.is_preview ? '<span class="badge ok">Pratinjau Gratis</span>' : ''}
                            </div>
                        </div>
                    </div>
                    ${canManage ? `<button type="button" class="btn btn-danger btn-sm" data-delete-module="${m.id}">Hapus</button>` : ''}
                </div>
            `).join('');
        }

        const addModuleWrap = document.getElementById('addModuleSection');
        addModuleWrap.classList.toggle('hidden', !canManage);
        const modalEnrollBtn = document.getElementById('btnModalEnroll');
        const isEnrolled = state.enrollments.some((e) => e.course_id === course.id);
        modalEnrollBtn.classList.toggle('hidden', course.status !== 'published' || isEnrolled);
        modalEnrollBtn.dataset.courseId = String(course.id);

        document.getElementById('courseModal').showModal();
    }

    // --- Enrollments (Belajar Saya) ---
    async function loadEnrollments() {
        const container = document.getElementById('enrollmentContainer');
        if (!state.token || !state.user) {
            state.enrollments = [];
            container.innerHTML = `
                <div class="empty-box">
                    <h3>Masuk untuk memantau progres belajar</h3>
                    <p>Progres kursus tersimpan privat per akun dan dilindungi otorisasi anti-BOLA.</p>
                    <button type="button" class="btn btn-primary" data-open-auth="login">Masuk ke Akun</button>
                </div>
            `;
            return;
        }

        const { ok, payload } = await api('GET', '/enrollments?per_page=20');
        if (!ok || !Array.isArray(payload?.data)) {
            container.innerHTML = '<div class="empty-box"><p>Tidak dapat memuat data pendaftaran.</p></div>';
            return;
        }

        state.enrollments = payload.data;
        renderCoursesGrid();

        if (state.enrollments.length === 0) {
            container.innerHTML = `
                <div class="empty-box">
                    <h3>Belum ada kursus yang diikuti</h3>
                    <p>Pilih salah satu kursus di katalog untuk mulai belajar dan mencatat progres.</p>
                    <a href="#katalog" class="btn btn-primary">Jelajahi Katalog</a>
                </div>
            `;
            return;
        }

        container.innerHTML = `<div class="enrollment-grid">${state.enrollments.map((item) => {
            const isDone = item.status === 'completed';
            const nextStep = Math.min(100, item.progress_percent + 20);
            return `
                <article class="enrollment-card">
                    <div class="card-meta-top">
                        <span class="code-label mono">${esc(item.course?.code || `CRS-${item.course_id}`)}</span>
                        <span class="badge ${isDone ? 'ok' : 'accent'}">${isDone ? 'Selesai' : 'Aktif'}</span>
                    </div>
                    <h3 class="course-title">${esc(item.course?.title || `Kursus #${item.course_id}`)}</h3>
                    <div class="progress-row">
                        <span>Progres belajar${state.user.role === 'admin' && item.student ? ` · ${esc(item.student.name)}` : ''}</span>
                        <strong class="mono">${item.progress_percent}%</strong>
                    </div>
                    <div class="progress-track" role="progressbar" aria-valuenow="${item.progress_percent}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-fill" style="width:${item.progress_percent}%"></div>
                    </div>
                    <div class="card-actions" style="flex-wrap:wrap;">
                        <button type="button" class="btn btn-sm" data-open-course="${item.course_id}">Buka Modul</button>
                        ${isDone ? '' : `<button type="button" class="btn btn-primary btn-sm" data-progress-id="${item.id}" data-progress-val="${nextStep}">+${nextStep - item.progress_percent}% Progres</button>`}
                        ${isDone ? '' : `<button type="button" class="btn btn-sm" data-progress-id="${item.id}" data-progress-val="100">Selesaikan</button>`}
                        <button type="button" class="btn btn-danger btn-sm" data-drop-enrollment="${item.id}">Batalkan</button>
                    </div>
                </article>
            `;
        }).join('')}</div>`;
    }

    async function enrollInCourse(courseId) {
        if (!state.token) {
            showToast('Silakan masuk terlebih dahulu untuk mendaftar kursus.', true);
            openAuthModal('login');
            return;
        }
        const { ok, payload } = await api('POST', '/enrollments', { course_id: Number(courseId) });
        if (!ok) {
            showToast(payload?.error?.message || 'Gagal mendaftar kursus.', true);
            return;
        }
        showToast('Berhasil terdaftar di kursus.');
        await loadEnrollments();
    }

    // --- Leaderboard & Game Scores ---
    function populateLeaderboardCourseSelect(courses) {
        const select = document.getElementById('leaderboardCourseSelect');
        const scoreSelect = document.getElementById('scoreCourseSelect');
        const published = courses.filter((c) => c.status === 'published');
        if (published.length === 0) return;

        const currentVal = select.value;
        const optionsHtml = published.map((c) =>
            `<option value="${c.id}">${esc(c.code)} — ${esc(c.title)}</option>`
        ).join('');

        select.innerHTML = optionsHtml;
        scoreSelect.innerHTML = optionsHtml;

        if (currentVal && published.some((c) => String(c.id) === currentVal)) {
            select.value = currentVal;
            scoreSelect.value = currentVal;
        }
    }

    async function loadLeaderboard() {
        const courseId = Number(document.getElementById('leaderboardCourseSelect').value || 1);
        const listEl = document.getElementById('leaderboardList');
        const { ok, payload } = await api('GET', `/courses/${courseId}/leaderboard?limit=10`);

        if (!ok || !Array.isArray(payload?.data)) {
            listEl.innerHTML = '<div class="empty-box"><p style="margin:0;">Leaderboard tidak tersedia untuk kursus ini.</p></div>';
            return;
        }

        const rows = payload.data;
        document.getElementById('statScores').textContent = String(rows.length);

        if (rows.length === 0) {
            listEl.innerHTML = '<div class="empty-box"><p style="margin:0;">Belum ada skor tercatat untuk kursus ini. Kirim skor pertama lewat formulir di samping.</p></div>';
            return;
        }

        listEl.innerHTML = rows.map((row) => `
            <div class="leader-item ${row.rank === 1 ? 'top-rank' : ''}">
                <div class="rank-cell mono">#${row.rank}</div>
                <div>
                    <div class="leader-name">${esc(row.player_name)}</div>
                    <div class="leader-meta">${esc(row.game_title)} · <span class="mono">${row.completion_seconds} dtk</span></div>
                    <div class="progress-track" style="height:6px;margin-top:8px;">
                        <div class="progress-fill" style="width:${Math.min(100, row.accuracy_percent)}%"></div>
                    </div>
                </div>
                <div class="score-cell mono">
                    <div class="score-big">${row.best_score}</div>
                    <div class="score-acc">${row.accuracy_percent}%</div>
                </div>
            </div>
        `).join('');
    }

    async function loadMyScores() {
        const historyEl = document.getElementById('myScoresHistory');
        if (!state.token) {
            historyEl.innerHTML = '<p style="margin:0;font-size:13px;color:var(--ink-muted);">Masuk untuk menyimpan dan melihat riwayat skor game pribadimu.</p>';
            return;
        }
        const { ok, payload } = await api('GET', '/scores?per_page=5');
        if (!ok || !Array.isArray(payload?.data) || payload.data.length === 0) {
            historyEl.innerHTML = '<p style="margin:0;font-size:13px;color:var(--ink-muted);">Belum ada riwayat skor yang dikirim.</p>';
            return;
        }

        historyEl.innerHTML = `
            <div style="font-size:13px;font-weight:600;margin-bottom:4px;">Riwayat skor terbaru</div>
            ${payload.data.map((s) => `
                <div class="history-row">
                    <div>
                        <div style="font-weight:500;">${esc(s.game_title)}</div>
                        <div style="font-size:12px;color:var(--ink-muted);" class="mono">${s.score}/${s.max_score} (${s.accuracy_percent}%) · ${s.completion_seconds} dtk</div>
                    </div>
                    <button type="button" class="btn btn-danger btn-sm" data-delete-score="${s.id}">Hapus</button>
                </div>
            `).join('')}
        `;
    }

    // --- Studio Instruktur / Admin ---
    function renderStudioTable() {
        const tbody = document.getElementById('studioCourseRows');
        const managed = state.user?.role === 'admin'
            ? state.courses
            : state.courses.filter((c) => c.instructor?.id === state.user?.id);

        if (managed.length === 0) {
            tbody.innerHTML = '<tr><td colspan="5" style="color:var(--ink-muted);text-align:center;">Belum ada kursus yang kamu kelola pada halaman ini.</td></tr>';
            return;
        }

        tbody.innerHTML = managed.map((c) => `
            <tr>
                <td class="mono" style="font-size:12px;">${esc(c.code)}</td>
                <td>
                    <div style="font-weight:600;">${esc(c.title)}</div>
                    <div style="font-size:12px;color:var(--ink-muted);">${esc(CATEGORY_LABELS[c.category] || c.category)} · ${c.modules_count ?? 0} modul</div>
                </td>
                <td><span class="badge ${c.status === 'published' ? 'ok' : 'warn'}">${esc(c.status)}</span></td>
                <td class="mono">${c.duration_minutes} mnt</td>
                <td>
                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                        <button type="button" class="btn btn-sm" data-open-course="${c.id}">Modul</button>
                        <button type="button" class="btn btn-sm" data-toggle-status="${c.id}" data-next-status="${c.status === 'published' ? 'draft' : 'published'}">
                            ${c.status === 'published' ? 'Jadikan Draft' : 'Publikasikan'}
                        </button>
                        <button type="button" class="btn btn-danger btn-sm" data-delete-course="${c.id}">Hapus</button>
                    </div>
                </td>
            </tr>
        `).join('');
    }

    // --- Auth Modal ---
    function openAuthModal(tab = 'login') {
        const modal = document.getElementById('authModal');
        switchAuthTab(tab);
        modal.showModal();
    }

    function switchAuthTab(tab) {
        document.querySelectorAll('.auth-tab').forEach((btn) => {
            const active = btn.dataset.authTab === tab;
            btn.classList.toggle('active', active);
            btn.setAttribute('aria-selected', String(active));
        });
        document.getElementById('loginForm').classList.toggle('hidden', tab !== 'login');
        document.getElementById('registerForm').classList.toggle('hidden', tab !== 'register');
    }

    async function refreshAllAfterAuth() {
        await Promise.all([loadEnrollments(), loadCourses(1), loadMyScores()]);
        await loadLeaderboard();
    }

    // --- Event Wiring ---
    document.addEventListener('click', async (event) => {
        const target = event.target.closest('button, a');
        if (!target) return;

        if (target.dataset.openAuth) {
            openAuthModal(target.dataset.openAuth);
            return;
        }

        if (target.dataset.authTab) {
            switchAuthTab(target.dataset.authTab);
            return;
        }

        if (target.dataset.demoEmail) {
            const form = document.getElementById('loginForm');
            form.querySelector('[name="email"]').value = target.dataset.demoEmail;
            form.querySelector('[name="password"]').value = 'Password123!';
            form.requestSubmit();
            return;
        }

        if (target.dataset.openCourse) {
            openCourseModal(Number(target.dataset.openCourse));
            return;
        }

        if (target.dataset.enrollCourse) {
            enrollInCourse(Number(target.dataset.enrollCourse));
            return;
        }

        if (target.dataset.progressId) {
            const id = Number(target.dataset.progressId);
            const val = Number(target.dataset.progressVal);
            const { ok, payload } = await api('PATCH', `/enrollments/${id}`, { progress_percent: val });
            if (ok) {
                showToast(val === 100 ? 'Kursus ditandai selesai 100%.' : `Progres diperbarui ke ${val}%.`);
                await loadEnrollments();
            } else {
                showToast(payload?.error?.message || 'Gagal memperbarui progres.', true);
            }
            return;
        }

        if (target.dataset.dropEnrollment) {
            const id = Number(target.dataset.dropEnrollment);
            const { ok, payload } = await api('DELETE', `/enrollments/${id}`);
            if (ok) {
                showToast('Pendaftaran kursus dibatalkan.');
                await loadEnrollments();
            } else {
                showToast(payload?.error?.message || 'Gagal membatalkan pendaftaran.', true);
            }
            return;
        }

        if (target.dataset.deleteScore) {
            const id = Number(target.dataset.deleteScore);
            const { ok, payload } = await api('DELETE', `/scores/${id}`);
            if (ok) {
                showToast('Entri skor dihapus.');
                await Promise.all([loadMyScores(), loadLeaderboard()]);
            } else {
                showToast(payload?.error?.message || 'Gagal menghapus skor.', true);
            }
            return;
        }

        if (target.dataset.toggleStatus) {
            const id = Number(target.dataset.toggleStatus);
            const nextStatus = target.dataset.nextStatus;
            const { ok, payload } = await api('PATCH', `/courses/${id}`, { status: nextStatus });
            if (ok) {
                showToast(`Status kursus diubah menjadi ${nextStatus}.`);
                await loadCourses(state.coursePage);
            } else {
                showToast(payload?.error?.message || 'Gagal mengubah status kursus.', true);
            }
            return;
        }

        if (target.dataset.deleteCourse) {
            const id = Number(target.dataset.deleteCourse);
            const { ok, payload } = await api('DELETE', `/courses/${id}`);
            if (ok) {
                showToast('Kursus berhasil dihapus.');
                await loadCourses(1);
            } else {
                showToast(payload?.error?.message || 'Gagal menghapus kursus.', true);
            }
            return;
        }

        if (target.dataset.deleteModule && state.activeCourse) {
            const modId = Number(target.dataset.deleteModule);
            const { ok, payload } = await api('DELETE', `/courses/${state.activeCourse.id}/modules/${modId}`);
            if (ok) {
                showToast('Modul dihapus.');
                await openCourseModal(state.activeCourse.id);
                await loadCourses(state.coursePage);
            } else {
                showToast(payload?.error?.message || 'Gagal menghapus modul.', true);
            }
        }
    });

    // Mobile menu toggle
    const menuToggle = document.getElementById('menuToggle');
    const mainNav = document.getElementById('mainNav');
    menuToggle.addEventListener('click', () => {
        const expanded = mainNav.classList.toggle('open');
        menuToggle.setAttribute('aria-expanded', String(expanded));
    });
    mainNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            mainNav.classList.remove('open');
            menuToggle.setAttribute('aria-expanded', 'false');
        });
    });

    // Modal close buttons
    document.querySelectorAll('[data-close-dialog]').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('dialog')?.close();
        });
    });

    // Login form
    document.getElementById('loginForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        clearFormErrors(form);
        const body = Object.fromEntries(new FormData(form).entries());
        const { ok, payload } = await api('POST', '/auth/login', body);
        if (!ok) {
            applyFormErrors(form, payload?.error?.details);
            showToast(payload?.error?.message || 'Email atau password salah.', true);
            return;
        }
        setSession(payload.data.access_token, payload.data.user);
        document.getElementById('authModal').close();
        showToast(`Masuk sebagai ${payload.data.user.name}.`);
        await refreshAllAfterAuth();
    });

    // Register form
    document.getElementById('registerForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        clearFormErrors(form);
        const body = Object.fromEntries(new FormData(form).entries());
        const { ok, payload } = await api('POST', '/auth/register', body);
        if (!ok) {
            applyFormErrors(form, payload?.error?.details);
            showToast(payload?.error?.message || 'Registrasi gagal. Periksa data isian.', true);
            return;
        }
        setSession(payload.data.access_token, payload.data.user);
        document.getElementById('authModal').close();
        form.reset();
        showToast('Akun mahasiswa berhasil dibuat.');
        await refreshAllAfterAuth();
    });

    // Logout
    document.getElementById('btnLogout').addEventListener('click', async () => {
        await api('POST', '/auth/logout');
        setSession('', null);
        showToast('Kamu telah keluar. Token JWT sudah dinonaktifkan.');
        await refreshAllAfterAuth();
    });

    // Modal enroll button
    document.getElementById('btnModalEnroll').addEventListener('click', async (event) => {
        const courseId = Number(event.currentTarget.dataset.courseId);
        await enrollInCourse(courseId);
        document.getElementById('courseModal').close();
    });

    // Add module form
    document.getElementById('addModuleForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!state.activeCourse) return;
        const form = event.currentTarget;
        clearFormErrors(form);
        const fd = new FormData(form);
        const body = {
            title: String(fd.get('title') || '').trim(),
            content_type: String(fd.get('content_type') || 'article'),
            content_summary: String(fd.get('content_summary') || '').trim(),
            order_index: Number(fd.get('order_index') || 1),
            duration_minutes: Number(fd.get('duration_minutes') || 30),
            is_preview: fd.get('is_preview') === 'on',
        };
        const { ok, payload } = await api('POST', `/courses/${state.activeCourse.id}/modules`, body);
        if (!ok) {
            applyFormErrors(form, payload?.error?.details);
            showToast(payload?.error?.message || 'Gagal menambah modul.', true);
            return;
        }
        form.reset();
        showToast('Modul baru berhasil ditambahkan.');
        await openCourseModal(state.activeCourse.id);
        await loadCourses(state.coursePage);
    });

    // Filters
    let searchTimer = null;
    document.getElementById('searchInput').addEventListener('input', (event) => {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(() => {
            state.filters.search = event.target.value.trim();
            loadCourses(1);
        }, 250);
    });

    document.getElementById('levelFilter').addEventListener('change', (event) => {
        state.filters.level = event.target.value;
        loadCourses(1);
    });

    document.getElementById('sortFilter').addEventListener('change', (event) => {
        state.filters.sort = event.target.value;
        loadCourses(1);
    });

    document.querySelectorAll('.filter-pill').forEach((pill) => {
        pill.addEventListener('click', () => {
            document.querySelectorAll('.filter-pill').forEach((p) => p.classList.remove('active'));
            pill.classList.add('active');
            state.filters.category = pill.dataset.category || '';
            loadCourses(1);
        });
    });

    document.getElementById('btnPrevPage').addEventListener('click', () => {
        if (state.coursePage > 1) loadCourses(state.coursePage - 1);
    });

    document.getElementById('btnNextPage').addEventListener('click', () => {
        if (state.coursePage < state.courseLastPage) loadCourses(state.coursePage + 1);
    });

    // Leaderboard select & Score form
    document.getElementById('leaderboardCourseSelect').addEventListener('change', (event) => {
        document.getElementById('scoreCourseSelect').value = event.target.value;
        loadLeaderboard();
    });

    document.getElementById('scoreForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!state.token) {
            showToast('Silakan masuk terlebih dahulu untuk mengirim skor game.', true);
            openAuthModal('login');
            return;
        }
        const form = event.currentTarget;
        clearFormErrors(form);
        const fd = new FormData(form);
        const body = {
            course_id: Number(fd.get('course_id')),
            game_title: String(fd.get('game_title') || '').trim(),
            score: Number(fd.get('score')),
            max_score: Number(fd.get('max_score')),
            completion_seconds: Number(fd.get('completion_seconds')),
        };
        const { ok, payload } = await api('POST', '/scores', body);
        if (!ok) {
            applyFormErrors(form, payload?.error?.details);
            showToast(payload?.error?.message || 'Gagal menyimpan skor.', true);
            return;
        }
        document.getElementById('leaderboardCourseSelect').value = String(body.course_id);
        showToast('Skor tersimpan dan papan peringkat diperbarui.');
        await Promise.all([loadLeaderboard(), loadMyScores()]);
    });

    // Create Course Form (Studio Instruktur)
    document.getElementById('createCourseForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        clearFormErrors(form);
        const fd = new FormData(form);
        const body = {
            code: String(fd.get('code') || '').trim(),
            title: String(fd.get('title') || '').trim(),
            category: String(fd.get('category') || 'game_dev'),
            level: String(fd.get('level') || 'intermediate'),
            status: String(fd.get('status') || 'published'),
            duration_minutes: Number(fd.get('duration_minutes') || 180),
            description: String(fd.get('description') || '').trim(),
        };
        const { ok, payload } = await api('POST', '/courses', body);
        if (!ok) {
            applyFormErrors(form, payload?.error?.details);
            showToast(payload?.error?.message || 'Gagal membuat kursus baru.', true);
            return;
        }
        form.reset();
        showToast('Kursus baru berhasil dibuat.');
        await loadCourses(1);
    });

    // Boot
    (async () => {
        await verifySessionOnLoad();
        await Promise.all([loadEnrollments(), loadCourses(1), loadMyScores()]);
        await loadLeaderboard();
    })();
})();
