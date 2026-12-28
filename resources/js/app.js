document.addEventListener('DOMContentLoaded', () => {
    initMobileMenu();
    initCowCompanion();
    initProjectFilters();
    initProjectCarousel();
    initProjectModal();
    initScrollReveal();
    initInquiryForm();
});

/**
 * Cute floating emoji burst animation on click
 */
function spawnEmojiBurst(x, y, emojis = ['🐮', '✨', '☕', '🐄', '⭐']) {
    const count = 9;
    for (let i = 0; i < count; i++) {
        const span = document.createElement('span');
        span.className = 'emoji-burst-particle';
        span.textContent = emojis[i % emojis.length];
        span.style.left = `${x}px`;
        span.style.top = `${y}px`;

        const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.45;
        const dist = 42 + Math.random() * 58;
        const tx = Math.cos(angle) * dist;
        const ty = Math.sin(angle) * dist - 34;
        const rot = `${Math.round((Math.random() - 0.5) * 55)}deg`;

        span.style.setProperty('--tx', `${tx.toFixed(1)}px`);
        span.style.setProperty('--ty', `${ty.toFixed(1)}px`);
        span.style.setProperty('--rot', rot);

        document.body.appendChild(span);
        setTimeout(() => span.remove(), 980);
    }
}

/**
 * Interactive Cute Cow Mascot Companion & Sticker Reactions
 */
function initCowCompanion() {
    const cowTriggers = document.querySelectorAll('[data-cow-trigger]');
    const cornerBtn = document.getElementById('cow-corner-btn');
    const cornerBubble = document.getElementById('cow-corner-bubble');
    const cornerText = document.getElementById('cow-corner-text');

    const lines = [
        'Moo! Jangan lupa ngopi dulu ☕🐮',
        'Berani main Setan Panjang sendirian? 👻🚂',
        'Laravel 13 + Tailwind v4, sat-set anti lemot! 🚀',
        'Capek ngoding? Santai dulu di Danau Toba 🌊🎡',
        '100% bebas bug... kayaknya sih 🐮✨',
        'Geser kartu karyaku ke samping buat lihat semuanya ya 💻',
        'Mau kolaborasi web atau map Roblox? Gas kirim pesan! 💌',
    ];

    let lineIdx = 0;
    let hideTimer = null;

    const showBubble = (customMsg = null) => {
        if (!cornerBubble || !cornerText) return;
        cornerText.textContent = customMsg || lines[lineIdx % lines.length];
        lineIdx += 1;

        cornerBubble.classList.remove('hidden');
        cornerBubble.classList.remove('animate-bubble-pop');
        void cornerBubble.offsetWidth;
        cornerBubble.classList.add('animate-bubble-pop');

        if (hideTimer) clearTimeout(hideTimer);
        hideTimer = setTimeout(() => {
            cornerBubble.classList.add('hidden');
        }, 4200);
    };

    cowTriggers.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            const rect = btn.getBoundingClientRect();
            const cx = e.clientX || rect.left + rect.width / 2;
            const cy = e.clientY || rect.top + rect.height / 2;
            spawnEmojiBurst(cx, cy);
            showBubble(btn.dataset.cowMessage || null);
        });
    });

    if (cornerBtn) {
        cornerBtn.addEventListener('click', () => {
            const rect = cornerBtn.getBoundingClientRect();
            spawnEmojiBurst(rect.left + rect.width / 2, rect.top);
            showBubble();
        });
    }
}

/**
 * Mobile navigation drawer toggle
 */
function initMobileMenu() {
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

/**
 * Interactive project filter pills (All / Roblox / Web)
 */
function initProjectFilters() {
    const filterButtons = document.querySelectorAll('[data-project-filter]');
    const projectCards = document.querySelectorAll('[data-project-card]');
    const counterEl = document.getElementById('visible-projects-count');

    if (!filterButtons.length || !projectCards.length) return;

    filterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const category = btn.dataset.projectFilter;

            filterButtons.forEach((item) => {
                const isActive = item === btn;
                item.setAttribute('aria-pressed', String(isActive));
                item.classList.toggle('bg-[#2D1E17]', isActive);
                item.classList.toggle('text-[#F6F0E4]', isActive);
                item.classList.toggle('text-[#5C4638]', !isActive);
            });

            let visible = 0;
            projectCards.forEach((card) => {
                const match = category === 'all' || card.dataset.category === category;
                card.classList.toggle('hidden', !match);
                if (match) {
                    visible += 1;
                    card.classList.remove('is-visible');
                    requestAnimationFrame(() => card.classList.add('is-visible'));
                }
            });

            if (counterEl) {
                counterEl.textContent = `${visible} proyek · geser ke samping untuk lihat semua`;
            }

            const track = document.getElementById('projects-carousel');
            if (track) {
                track.scrollTo({ left: 0, behavior: 'smooth' });
                setTimeout(() => track.dispatchEvent(new Event('scroll')), 260);
            }
        });
    });
}

/**
 * Horizontal Carousel Previous / Next buttons for Projects
 */
function initProjectCarousel() {
    const track = document.getElementById('projects-carousel');
    const prevBtn = document.getElementById('carousel-prev');
    const nextBtn = document.getElementById('carousel-next');
    if (!track || !prevBtn || !nextBtn) return;

    const getStep = () => {
        const firstVisible = track.querySelector('[data-project-card]:not(.hidden)');
        return firstVisible ? firstVisible.getBoundingClientRect().width + 24 : 380;
    };

    const updateButtons = () => {
        const maxScroll = Math.max(0, track.scrollWidth - track.clientWidth);
        prevBtn.disabled = track.scrollLeft <= 4;
        nextBtn.disabled = track.scrollLeft >= maxScroll - 4 || maxScroll <= 4;
    };

    prevBtn.addEventListener('click', () => {
        track.scrollBy({ left: -getStep(), behavior: 'smooth' });
    });

    nextBtn.addEventListener('click', () => {
        track.scrollBy({ left: getStep(), behavior: 'smooth' });
    });

    track.addEventListener('scroll', updateButtons, { passive: true });
    window.addEventListener('resize', updateButtons);
    updateButtons();
}

/**
 * Case study modal for inspecting project details
 */
function initProjectModal() {
    const modal = document.getElementById('project-modal');
    const backdrop = document.getElementById('project-modal-backdrop');
    const closeBtn = document.getElementById('project-modal-close');
    const orderBtn = document.getElementById('modal-order-similar');

    if (!modal) return;

    const projectsMap = window.__PORTFOLIO_PROJECTS__ || {};

    const openModal = (slug) => {
        const project = projectsMap[slug];
        if (!project) return;

        const isRoblox = project.category === 'roblox';

        const badgeEl = document.getElementById('modal-badge');
        badgeEl.textContent = project.badge;
        badgeEl.className = isRoblox
            ? 'inline-flex items-center gap-1.5 rounded-full bg-[#C46D3B]/15 px-3.5 py-1 text-xs font-semibold text-[#A35428]'
            : 'inline-flex items-center gap-1.5 rounded-full bg-[#5C735B]/15 px-3.5 py-1 text-xs font-semibold text-[#425741]';

        document.getElementById('modal-title').textContent = project.title;
        document.getElementById('modal-subtitle').textContent = project.subtitle;
        document.getElementById('modal-description').textContent = project.description;
        document.getElementById('modal-challenge').textContent = project.challenge;
        document.getElementById('modal-solution').textContent = project.solution;

        const mediaBox = document.getElementById('modal-media');
        if (project.image) {
            mediaBox.innerHTML = `
                <img src="${project.image}" alt="${project.title}" class="h-64 w-full object-cover sm:h-80" />
                <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#2D1E17]/75 via-transparent to-transparent"></div>
            `;
        } else if (project.preview_type === 'toba') {
            mediaBox.innerHTML = `
                <div class="relative flex h-56 w-full flex-col justify-between overflow-hidden bg-gradient-to-b from-[#4B3427] via-[#935D3E] to-[#2C201A] p-6 sm:h-60">
                    <div class="flex flex-wrap items-center justify-between gap-2 pr-12">
                        <span class="rounded-full bg-[#2D1E17]/65 px-3 py-1 text-xs font-semibold text-[#F5D8BA]">
                            Danau Toba &amp; Samosir · 10.2K Studs
                        </span>
                    </div>
                    <div class="space-y-1 text-sm text-[#FFFDF8]">
                        <div class="font-display text-lg font-bold">Bersantai Sejenak · Lake Toba</div>
                        <div class="text-xs text-[#E8D5C2]">Koordinat asli UTM 47N · Bianglala, Mancing, Layang-layang &amp; 20 Lagu Santai</div>
                    </div>
                </div>
            `;
        } else {
            mediaBox.innerHTML = `
                <div class="flex h-48 w-full flex-col justify-between bg-[#2D1E17] p-6 sm:h-52">
                    <div class="pr-12">
                        <span class="rounded-full bg-[#F6F0E4]/15 px-3 py-1 text-xs font-semibold text-[#F5D8BA]">
                            GitHub · @yoelsiahaan551
                        </span>
                    </div>
                    <div class="space-y-1 text-sm text-[#F6F0E4]">
                        <div class="font-display text-lg font-bold">${project.title}</div>
                        <div class="text-xs text-[#D4C3B0]">${(project.tech_stack || []).join(' · ')}</div>
                    </div>
                </div>
            `;
        }

        const metricsBox = document.getElementById('modal-metrics');
        metricsBox.innerHTML = (project.metrics || [])
            .map(
                (m) => `
                <div class="rounded-2xl bg-[#F6F0E4] p-3.5">
                    <div class="font-display text-lg font-bold leading-tight ${isRoblox ? 'text-[#C46D3B]' : 'text-[#2D1E17]'}">${m.value}</div>
                    <div class="mt-0.5 text-[11px] font-medium text-[#8B7160]">${m.label}</div>
                </div>
            `
            )
            .join('');

        const stackBox = document.getElementById('modal-tech-stack');
        stackBox.innerHTML = (project.tech_stack || [])
            .map(
                (tag) =>
                    `<span class="rounded-full bg-[#F3EBDD] px-3 py-1 text-xs font-medium text-[#5C4638]">${tag}</span>`
            )
            .join('');

        const linksBox = document.getElementById('modal-links');
        if (linksBox) {
            const links = [];
            if (project.live_url && project.live_url.startsWith('http')) {
                const label = project.live_url.includes('roblox.com')
                    ? 'Main di Roblox ↗'
                    : project.live_url.includes('vercel.app')
                      ? 'Buka Live Website ↗'
                      : 'Lihat Repository GitHub ↗';
                links.push(
                    `<a href="${project.live_url}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full ${isRoblox ? 'bg-[#C46D3B] hover:bg-[#A35428]' : 'bg-[#5C735B] hover:bg-[#425741]'} px-4 py-2.5 text-xs font-semibold text-[#FFFDF8] transition">${label}</a>`
                );
            }
            if (project.secondary_url && project.secondary_url.startsWith('http')) {
                const secLabel = project.secondary_url.includes('github.com')
                    ? 'Source Code GitHub ↗'
                    : 'Profil Roblox ↗';
                links.push(
                    `<a href="${project.secondary_url}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 rounded-full bg-[#ECE2D0] px-4 py-2.5 text-xs font-semibold text-[#2D1E17] transition hover:bg-[#DFD0B8]">${secLabel}</a>`
                );
            }
            linksBox.innerHTML = links.join('');
        }

        if (orderBtn) {
            orderBtn.dataset.targetService = isRoblox ? 'roblox_map' : 'web_app';
            orderBtn.dataset.targetTitle = project.title;
        }

        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    const closeModal = () => {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    };

    document.querySelectorAll('[data-open-project]').forEach((trigger) => {
        trigger.addEventListener('click', () => openModal(trigger.dataset.openProject));
    });

    closeBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);
    window.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal();
        }
    });

    orderBtn?.addEventListener('click', () => {
        const service = orderBtn.dataset.targetService;
        const title = orderBtn.dataset.targetTitle;
        closeModal();

        const radio = document.querySelector(`input[name="service_type"][value="${service}"]`);
        if (radio) {
            radio.checked = true;
            radio.dispatchEvent(new Event('change', { bubbles: true }));
        }

        const msgField = document.getElementById('inquiry-message');
        if (msgField && !msgField.value.trim()) {
            msgField.value = `Halo Yoel! Aku tertarik bikin proyek kayak "${title}". Konsepnya kurang lebih begini: `;
        }

        document.getElementById('contact')?.scrollIntoView({ behavior: 'smooth' });
        setTimeout(() => msgField?.focus(), 600);
    });
}

/**
 * Smooth organic scroll reveal
 */
function initScrollReveal() {
    const revealElement = (el) => {
        el.classList.add('is-visible');
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting || entry.boundingClientRect.top < window.innerHeight) {
                    revealElement(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.01, rootMargin: '120px 0px 120px 0px' }
    );

    document.querySelectorAll('.reveal').forEach((el) => {
        const rect = el.getBoundingClientRect();
        if (rect.top < window.innerHeight + 120) {
            revealElement(el);
        } else {
            observer.observe(el);
        }
    });
}

/**
 * AJAX Laravel Inquiry Form with warm ring selection & celebratory confetti
 */
function initInquiryForm() {
    const form = document.getElementById('inquiry-form');
    if (!form) return;

    const submitBtn = document.getElementById('inquiry-submit-btn');
    const feedbackBox = document.getElementById('inquiry-feedback');
    const countBadge = document.getElementById('inquiry-count-badge');

    const serviceRadios = form.querySelectorAll('input[name="service_type"]');
    const syncServiceCards = () => {
        serviceRadios.forEach((radio) => {
            const label = radio.closest('label');
            if (!label) return;
            const active = radio.checked;
            label.classList.toggle('bg-[#2D1E17]', active);
            label.classList.toggle('bg-[#FFFDF8]', !active);
            label.classList.toggle('shadow-md', active);
            label.querySelectorAll('div').forEach((d, idx) => {
                if (idx === 0) {
                    d.classList.toggle('text-[#F6F0E4]', active);
                    d.classList.toggle('text-[#2D1E17]', !active);
                } else {
                    d.classList.toggle('text-[#D4C3B0]', active);
                    d.classList.toggle('text-[#7A6151]', !active);
                }
            });
        });
    };

    serviceRadios.forEach((r) => r.addEventListener('change', syncServiceCards));
    syncServiceCards();

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.classList.add('hidden');
        });
        feedbackBox.classList.add('hidden');

        const originalBtnHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <span>Mengirim pesan...</span>
        `;

        try {
            const formData = new FormData(form);
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                },
                body: formData,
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
                feedbackBox.className = 'rounded-2xl bg-[#B84A39]/15 px-4 py-3 text-sm font-medium text-[#8F3223]';
                feedbackBox.textContent = 'Mohon lengkapi kolom yang masih ditandai merah ya.';
                feedbackBox.classList.remove('hidden');
                return;
            }

            if (!response.ok) {
                throw new Error(data.message || 'Terjadi kendala saat menyimpan pesan.');
            }

            feedbackBox.className = 'rounded-2xl bg-[#5C735B]/15 px-4 py-3.5 text-sm text-[#2F4234]';
            feedbackBox.innerHTML = `
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-[#5C735B] text-xs text-[#FFFDF8]">✓</span>
                    <div>
                        <p class="font-bold text-[#2D1E17]">Pesan #${data.inquiry_id} masuk! Makasih banyak 🐮🎉</p>
                        <p class="mt-0.5 text-xs text-[#425741]">${data.message}</p>
                    </div>
                </div>
            `;
            feedbackBox.classList.remove('hidden');

            const btnRect = submitBtn.getBoundingClientRect();
            spawnEmojiBurst(btnRect.left + btnRect.width / 2, btnRect.top, ['🎉', '🐮', '✨', '🚀', '☕']);

            if (countBadge && typeof data.total_inquiries !== 'undefined') {
                countBadge.textContent = `${data.total_inquiries} Brief Tersimpan`;
            }

            form.reset();
            syncServiceCards();
        } catch (err) {
            feedbackBox.className = 'rounded-2xl bg-[#B84A39]/15 px-4 py-3 text-sm font-medium text-[#8F3223]';
            feedbackBox.textContent = err.message || 'Gagal menghubungi server. Coba lagi sesaat lagi.';
            feedbackBox.classList.remove('hidden');
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        }
    });
}
