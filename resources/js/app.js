document.addEventListener('DOMContentLoaded', () => {
    initMobileNav();
    initHeroSlideshow();
    initServiceSearchAndFilter();
    initServiceModal();
    initArticleModal();
    initReportSubmission();
    initTicketTracker();
});

function initMobileNav() {
    const btn = document.getElementById('mobile-menu-btn');
    const drawer = document.getElementById('mobile-menu-drawer');
    if (!btn || !drawer) return;

    btn.addEventListener('click', () => {
        const isOpen = !drawer.classList.contains('hidden');
        drawer.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', String(!isOpen));
    });

    drawer.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            drawer.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        });
    });
}

function initHeroSlideshow() {
    const slides = Array.from(document.querySelectorAll('[data-hero-slide]'));
    const indicators = Array.from(document.querySelectorAll('[data-hero-dot]'));
    const captionEl = document.getElementById('hero-slide-caption');
    const prevBtn = document.getElementById('hero-slide-prev');
    const nextBtn = document.getElementById('hero-slide-next');
    const heroSection = document.getElementById('beranda');

    if (slides.length < 2) return;

    let current = 0;
    let timer = null;
    const INTERVAL_MS = 6000;

    const goTo = (index) => {
        current = (index + slides.length) % slides.length;

        slides.forEach((slide, i) => {
            const active = i === current;
            slide.classList.toggle('is-active', active);
            slide.setAttribute('aria-hidden', String(!active));
        });

        indicators.forEach((dot, i) => {
            const active = i === current;
            dot.classList.remove('is-active');
            dot.setAttribute('aria-current', active ? 'true' : 'false');
            if (active) {
                void dot.offsetWidth;
                dot.classList.add('is-active');
            }
        });

        if (captionEl) {
            captionEl.textContent = slides[current].dataset.slideCaption || '';
        }
    };

    const startAuto = () => {
        stopAuto();
        timer = setInterval(() => goTo(current + 1), INTERVAL_MS);
    };

    const stopAuto = () => {
        if (timer) {
            clearInterval(timer);
            timer = null;
        }
    };

    indicators.forEach((dot, i) => {
        dot.addEventListener('click', () => {
            goTo(i);
            startAuto();
        });
    });

    prevBtn?.addEventListener('click', () => {
        goTo(current - 1);
        startAuto();
    });

    nextBtn?.addEventListener('click', () => {
        goTo(current + 1);
        startAuto();
    });

    // Pause auto-advance when user interacts with hero form inputs
    heroSection?.querySelectorAll('input').forEach((inp) => {
        inp.addEventListener('focus', stopAuto);
        inp.addEventListener('blur', startAuto);
    });

    goTo(0);
    startAuto();
}

function initServiceSearchAndFilter() {
    const searchInput = document.getElementById('service-search-input');
    const cards = document.querySelectorAll('[data-service-card]');
    const emptyState = document.getElementById('service-empty-state');
    const countLabel = document.getElementById('service-count-label');

    if (!cards.length) return;

    const applyFilter = () => {
        const q = (searchInput?.value || '').trim().toLowerCase();
        let visible = 0;

        cards.forEach((card) => {
            const haystack = (card.dataset.searchText || '').toLowerCase();
            const match = q === '' || haystack.includes(q);
            card.classList.toggle('hidden', !match);
            if (match) visible += 1;
        });

        if (emptyState) emptyState.classList.toggle('hidden', visible > 0);
        if (countLabel) countLabel.textContent = `Menampilkan ${visible} dari ${cards.length} layanan resmi`;
    };

    searchInput?.addEventListener('input', applyFilter);

    // Quick hero search jumps directly to layanan section and filters
    const heroSearchForm = document.getElementById('hero-search-form');
    const heroSearchInput = document.getElementById('hero-search-input');
    heroSearchForm?.addEventListener('submit', (e) => {
        e.preventDefault();
        if (searchInput && heroSearchInput) {
            searchInput.value = heroSearchInput.value;
            applyFilter();
        }
        document.getElementById('layanan')?.scrollIntoView({ behavior: 'smooth' });
    });
}

function initServiceModal() {
    const modal = document.getElementById('service-modal');
    const backdrop = document.getElementById('service-modal-backdrop');
    const closeBtn = document.getElementById('service-modal-close');
    const servicesMap = window.__PORTAL_SERVICES__ || {};

    if (!modal) return;

    const openModal = (slug) => {
        const svc = servicesMap[slug];
        if (!svc) return;

        document.getElementById('svc-modal-code').textContent = `${svc.code} · ${svc.department}`;
        document.getElementById('svc-modal-name').textContent = svc.name;
        document.getElementById('svc-modal-desc').textContent = svc.description;
        document.getElementById('svc-modal-time').textContent = svc.processing_time;
        document.getElementById('svc-modal-fee').textContent = svc.fee_info;
        document.getElementById('svc-modal-channel').textContent = svc.channel;

        document.getElementById('svc-modal-req').innerHTML = (svc.requirements || [])
            .map(
                (req) => `
                <li class="flex items-start gap-2.5 text-sm text-slate-700">
                    <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-[#B8862D]"></span>
                    <span>${req}</span>
                </li>
            `
            )
            .join('');

        document.getElementById('svc-modal-steps').innerHTML = (svc.steps || [])
            .map(
                (step, idx) => `
                <li class="flex items-start gap-3 text-sm text-slate-700">
                    <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-[#0F2744] font-mono text-xs font-semibold text-white">${idx + 1}</span>
                    <span class="pt-0.5">${step}</span>
                </li>
            `
            )
            .join('');

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-open-service]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn.dataset.openService));
    });

    closeBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
}

function initArticleModal() {
    const modal = document.getElementById('article-modal');
    const backdrop = document.getElementById('article-modal-backdrop');
    const closeBtn = document.getElementById('article-modal-close');
    const articlesMap = window.__PORTAL_ARTICLES__ || {};

    if (!modal) return;

    const openModal = (slug) => {
        const art = articlesMap[slug];
        if (!art) return;

        document.getElementById('art-modal-meta').textContent = `${art.release_number} · ${art.category}`;
        document.getElementById('art-modal-title').textContent = art.title;
        document.getElementById('art-modal-unit').textContent = `${art.author_unit} · Dipublikasikan ${art.published_label}`;

        const paragraphs = String(art.body || '')
            .split(/\n\s*\n/)
            .filter(Boolean)
            .map((p) => `<p class="text-sm leading-relaxed text-slate-700 sm:text-base">${p}</p>`)
            .join('');
        document.getElementById('art-modal-body').innerHTML = paragraphs;

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-open-article]').forEach((btn) => {
        btn.addEventListener('click', () => openModal(btn.dataset.openArticle));
    });

    closeBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
    });
}

function initReportSubmission() {
    const form = document.getElementById('citizen-report-form');
    if (!form) return;

    const submitBtn = document.getElementById('report-submit-btn');
    const feedback = document.getElementById('report-feedback');
    const totalBadge = document.getElementById('total-reports-count');
    const trackInput = document.getElementById('track-ticket-input');

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        feedback.classList.add('hidden');

        const originalText = submitBtn.textContent;
        submitBtn.disabled = true;
        submitBtn.textContent = 'Mencatat Laporan...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                },
                body: new FormData(form),
            });

            const data = await response.json();

            if (response.status === 422 && data.errors) {
                Object.entries(data.errors).forEach(([field, messages]) => {
                    const errEl = form.querySelector(`[data-error-for="${field}"]`);
                    if (errEl) {
                        errEl.textContent = messages[0];
                        errEl.classList.remove('hidden');
                    }
                });
                feedback.className = 'rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800';
                feedback.textContent = 'Mohon periksa kembali kolom formulir yang masih perlu dilengkapi.';
                feedback.classList.remove('hidden');
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || 'Gagal mencatat laporan.');
            }

            feedback.className = 'rounded-lg border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900';
            feedback.innerHTML = `
                <div class="font-semibold text-emerald-950">Laporan Resmi Terdaftar — Nomor Tiket: <span class="font-mono underline">${data.ticket_code}</span></div>
                <p class="mt-1 text-xs text-emerald-800">${data.message}</p>
                <p class="mt-1 text-xs text-emerald-900">Unit Penanggung Jawab: <strong>${data.assigned_unit}</strong></p>
            `;
            feedback.classList.remove('hidden');

            if (totalBadge && typeof data.total_reports !== 'undefined') {
                totalBadge.textContent = `${data.total_reports} Laporan Tercatat`;
            }

            if (trackInput && data.ticket_code) {
                trackInput.value = data.ticket_code;
            }

            form.reset();
        } catch (err) {
            feedback.className = 'rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800';
            feedback.textContent = err.message || 'Terjadi gangguan jaringan. Silakan coba kembali.';
            feedback.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = originalText;
        }
    });
}

function initTicketTracker() {
    const form = document.getElementById('ticket-tracker-form');
    const input = document.getElementById('track-ticket-input');
    const resultBox = document.getElementById('ticket-tracker-result');

    if (!form || !input || !resultBox) return;

    const statusBadgeClass = (status) => {
        if (status === 'selesai') return 'bg-emerald-50 text-emerald-800 border-emerald-200';
        if (status === 'dalam_penanganan') return 'bg-amber-50 text-amber-800 border-amber-200';
        return 'bg-slate-100 text-slate-800 border-slate-200';
    };

    const runLookup = async (code) => {
        const cleanCode = code.trim().toUpperCase();
        if (!cleanCode) return;

        resultBox.className = 'mt-4 rounded-lg border border-slate-200 bg-slate-50 p-4 text-xs text-slate-600';
        resultBox.textContent = `Memeriksa nomor tiket ${cleanCode}...`;
        resultBox.classList.remove('hidden');

        try {
            const res = await fetch(`${form.action}?kode=${encodeURIComponent(cleanCode)}`, {
                headers: { Accept: 'application/json' },
            });
            const data = await res.json();

            if (!res.ok || !data.found) {
                resultBox.className = 'mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-xs text-red-800';
                resultBox.textContent = data.message || 'Nomor tiket tidak ditemukan.';
                return;
            }

            const r = data.report;
            resultBox.className = 'mt-4 rounded-lg border border-slate-200 bg-white p-4 text-left shadow-xs';
            resultBox.innerHTML = `
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <span class="font-mono text-xs font-semibold text-[#0F2744]">${r.ticket_code}</span>
                    <span class="rounded-md border px-2.5 py-0.5 text-[11px] font-semibold ${statusBadgeClass(r.status)}">${r.status_label}</span>
                </div>
                <h4 class="mt-3 text-sm font-bold text-slate-900">${r.subject}</h4>
                <p class="mt-1 text-xs text-slate-600">${r.district} · ${r.assigned_unit}</p>
                <div class="mt-3 rounded-md bg-slate-50 p-3 text-xs leading-relaxed text-slate-700">
                    <span class="font-semibold text-slate-900">Catatan Resmi Petugas:</span> ${r.official_note || 'Sedang ditinjau.'}
                </div>
                <p class="mt-2 font-mono text-[11px] text-slate-500">Tercatat: ${r.created_at}</p>
            `;
        } catch {
            resultBox.className = 'mt-4 rounded-lg border border-red-200 bg-red-50 p-4 text-xs text-red-800';
            resultBox.textContent = 'Gagal memeriksa status tiket. Silakan coba sesaat lagi.';
        }
    };

    form.addEventListener('submit', (e) => {
        e.preventDefault();
        runLookup(input.value);
    });

    document.querySelectorAll('[data-sample-ticket]').forEach((btn) => {
        btn.addEventListener('click', () => {
            input.value = btn.dataset.sampleTicket;
            runLookup(btn.dataset.sampleTicket);
        });
    });
}
