@extends('layouts.app')

@section('title', 'Yoel Siahaan — Web Developer & Roblox Map Creator')

@section('content')
    {{-- 1. WARM PERSONAL HERO --}}
    <x-hero :projects="$projects" />

    {{-- 2. SELECTED WORKS — SINGLE-ROW HORIZONTAL SLIDING SHOWCASE --}}
    <section id="projects" class="mx-auto max-w-6xl scroll-mt-24 px-6 py-16 sm:py-20 lg:px-8">
        <div class="reveal flex flex-col justify-between gap-6 md:flex-row md:items-end">
            <div>
                <h2 class="font-display text-3xl font-extrabold tracking-tight text-[#2D1E17] sm:text-4xl">
                    Karya yang aku buat <span class="font-serif font-normal italic text-[#C46D3B]">sejauh ini</span>
                </h2>
                <p class="mt-2.5 max-w-xl text-sm leading-relaxed text-[#5C4638] sm:text-base">
                    Langsung dari proyek di GitHub
                    <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="font-semibold text-[#C46D3B] underline decoration-[#C46D3B]/40 underline-offset-4 hover:text-[#2D1E17]">@yoelsiahaan551</a>
                    dan dunia Roblox Studio yang kubangun sendiri.
                </p>
            </div>

            {{-- Soft Pill Filters + Horizontal Slide Controls --}}
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="flex items-center gap-1.5 rounded-full bg-[#ECE2D0] p-1">
                    <button
                        type="button"
                        data-project-filter="all"
                        aria-pressed="true"
                        class="cursor-pointer rounded-full bg-[#2D1E17] px-4 py-1.5 text-xs font-semibold text-[#F6F0E4] transition"
                    >
                        Semua ({{ $projects->count() }})
                    </button>
                    <button
                        type="button"
                        data-project-filter="roblox"
                        aria-pressed="false"
                        class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-semibold text-[#5C4638] transition hover:text-[#2D1E17]"
                    >
                        🎮 Roblox ({{ $projects->where('category', 'roblox')->count() }})
                    </button>
                    <button
                        type="button"
                        data-project-filter="web"
                        aria-pressed="false"
                        class="cursor-pointer rounded-full px-3.5 py-1.5 text-xs font-semibold text-[#5C4638] transition hover:text-[#2D1E17]"
                    >
                        💻 Web ({{ $projects->where('category', 'web')->count() }})
                    </button>
                </div>

                <div class="flex items-center gap-1.5">
                    <button
                        id="carousel-prev"
                        type="button"
                        aria-label="Geser proyek ke kiri"
                        class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#FFFDF8] text-sm font-bold text-[#2D1E17] shadow-xs transition hover:-translate-y-0.5 hover:bg-[#2D1E17] hover:text-[#F6F0E4] disabled:cursor-not-allowed disabled:opacity-35"
                    >
                        ←
                    </button>
                    <button
                        id="carousel-next"
                        type="button"
                        aria-label="Geser proyek ke kanan"
                        class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-[#FFFDF8] text-sm font-bold text-[#2D1E17] shadow-xs transition hover:-translate-y-0.5 hover:bg-[#2D1E17] hover:text-[#F6F0E4] disabled:cursor-not-allowed disabled:opacity-35"
                    >
                        →
                    </button>
                </div>
            </div>
        </div>

        <p id="visible-projects-count" class="mt-3 text-xs font-medium text-[#8B7160]">
            {{ $projects->count() }} proyek · geser ke samping untuk lihat semua
        </p>

        {{-- Single-Row Horizontal Sliding Carousel --}}
        <div class="relative mt-6">
            <div
                id="projects-carousel"
                class="no-scrollbar flex snap-x snap-mandatory gap-6 overflow-x-auto scroll-smooth pb-6 pt-2"
            >
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- 3. COZY BENTO STORY — ABOUT & TOOLKIT (NO FAKE PERCENTAGE BARS, NO DIVIDER LINES) --}}
    <section id="tentang" class="mx-auto max-w-6xl scroll-mt-24 px-6 py-12 sm:py-16 lg:px-8">
        <div class="reveal max-w-xl">
            <h2 class="font-display text-3xl font-extrabold tracking-tight text-[#2D1E17] sm:text-4xl">
                Dua dunia yang paling <span class="font-serif font-normal italic text-[#C46D3B]">kusukai</span>
            </h2>
            <p class="mt-2.5 text-sm leading-relaxed text-[#5C4638] sm:text-base">
                Suka bikin aplikasi web yang kencang dan gampang dipakai, tapi juga betah berjam-jam membangun atmosfer map 3D di Roblox Studio.
            </p>
        </div>

        <div class="mt-9 grid gap-6 lg:grid-cols-12">
            {{-- Card 1: Web Engineering (Warm Biscuit Surface) --}}
            <div class="reveal surface-biscuit card-bouncy flex flex-col justify-between rounded-[32px] p-7 sm:p-8 lg:col-span-6">
                <div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#FFFDF8] text-2xl shadow-xs">💻</span>
                    <h3 class="mt-5 font-display text-2xl font-bold text-[#2D1E17]">Ngoding Web Full-Stack</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#5C4638]">
                        Mulai dari landing page, e-commerce, sampai sistem pelaporan masyarakat dengan upload file, autentikasi user, dan database rapi.
                    </p>
                </div>

                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach (['Laravel 13', 'Tailwind CSS v4', 'Next.js 16', 'React 19', 'Express.js', 'MySQL', 'MongoDB', 'Supabase', 'Vercel'] as $tool)
                        <span class="chip-playful cursor-default rounded-full bg-[#FFFDF8] px-3.5 py-1.5 text-xs font-semibold text-[#2D1E17] shadow-xs">
                            {{ $tool }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Card 2: Roblox Studio & Luau (Deep Cocoa Contrast Card) --}}
            <div class="reveal surface-cocoa card-bouncy flex flex-col justify-between rounded-[32px] p-7 sm:p-8 lg:col-span-6">
                <div>
                    <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-[#F6F0E4]/12 text-2xl">🎮</span>
                    <h3 class="mt-5 font-display text-2xl font-bold text-[#FFFDF8]">Membangun Dunia 3D Roblox</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-[#D8C6B4]">
                        Fokus ke map bernuansa lokal Indonesia—dari suasana horor mencekam di <strong class="text-[#FFFDF8]">Setan Panjang: Begu Ganjang</strong> sampai pemandangan luas <strong class="text-[#FFFDF8]">Danau Toba</strong> berskala koordinat asli (10K studs) dengan skrip Luau + Rojo.
                    </p>
                </div>

                <div class="mt-6 flex flex-wrap gap-2">
                    @foreach (['Roblox Studio', 'Luau Scripting', 'Rojo + Git', 'Future Lighting', 'Co-op Horror', 'GIS Map Scale', 'Dynamic Foliage', 'Chill UI'] as $tool)
                        <span class="chip-playful cursor-default rounded-full bg-[#F6F0E4]/12 px-3.5 py-1.5 text-xs font-semibold text-[#F6F0E4]">
                            {{ $tool }}
                        </span>
                    @endforeach
                </div>
            </div>

            {{-- Card 3: Casual Human Collaboration Card (Full-width Warm Ivory) --}}
            <div class="reveal surface-ivory rounded-[32px] p-7 sm:p-9 lg:col-span-12">
                <div class="grid items-center gap-8 lg:grid-cols-12">
                    <div class="lg:col-span-5">
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#F3EBDD] px-3.5 py-1 text-xs font-semibold text-[#C46D3B]">
                            <span>🐄</span>
                            <span>Cara aku kerja</span>
                        </span>
                        <h3 class="mt-3 font-display text-2xl font-bold text-[#2D1E17] sm:text-3xl">
                            Santai diajak diskusi, serius di hasil akhir.
                        </h3>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3 lg:col-span-7">
                        <div class="rounded-2xl bg-[#F6F0E4] p-4">
                            <div class="text-lg">💬</div>
                            <div class="mt-2 font-display text-sm font-bold text-[#2D1E17]">Obrolin idenya</div>
                            <p class="mt-1 text-xs leading-relaxed text-[#5C4638]">Ceritain konsep web atau suasana map Roblox yang kamu bayangkan.</p>
                        </div>
                        <div class="rounded-2xl bg-[#F6F0E4] p-4">
                            <div class="text-lg">🛠️</div>
                            <div class="mt-2 font-display text-sm font-bold text-[#2D1E17]">Bangun &amp; kirim preview</div>
                            <p class="mt-1 text-xs leading-relaxed text-[#5C4638]">Semua rapi di GitHub &amp; Rojo, jadi progresnya gampang kamu pantau.</p>
                        </div>
                        <div class="rounded-2xl bg-[#F6F0E4] p-4">
                            <div class="text-lg">🚀</div>
                            <div class="mt-2 font-display text-sm font-bold text-[#2D1E17]">Beres &amp; siap live</div>
                            <p class="mt-1 text-xs leading-relaxed text-[#5C4638]">Web di-deploy rapi atau map siap dimainkan mulus bareng teman.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 4. WARM COZY CONTACT SECTION (CLEAN ROUNDED CARD, ZERO BORDER LINES) --}}
    <section id="contact" class="mx-auto max-w-6xl scroll-mt-24 px-6 py-16 sm:py-20 lg:px-8">
        <div class="reveal surface-ivory overflow-hidden rounded-[36px] p-6 sm:p-10 lg:p-12">
            <div class="grid gap-10 lg:grid-cols-12">
                {{-- Left Info --}}
                <div class="flex flex-col justify-between lg:col-span-5">
                    <div>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-[#ECE2D0] px-3.5 py-1.5 text-xs font-semibold text-[#4A3529]">
                            <span>☕</span>
                            <span>Kontak &amp; Kolaborasi</span>
                        </span>
                        <h2 class="mt-4 font-display text-3xl font-extrabold leading-tight tracking-tight text-[#2D1E17] sm:text-4xl">
                            Punya ide web atau map Roblox? <span class="font-serif font-normal italic text-[#C46D3B]">Ngobrol yuk!</span>
                        </h2>
                        <p class="mt-4 text-sm leading-relaxed text-[#5C4638] sm:text-base">
                            Kirim aja pesan lewat form di samping atau langsung sapa lewat email &amp; GitHub. Aku biasanya balas dalam 1×24 jam.
                        </p>

                        <div class="mt-7 space-y-2.5">
                            <a href="mailto:yoelsiahaan099@gmail.com" class="flex items-center gap-3.5 rounded-2xl bg-[#F6F0E4] p-3.5 transition hover:-translate-y-0.5 hover:bg-[#ECE2D0]">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#2D1E17] text-sm font-bold text-[#F6F0E4]">@</span>
                                <div>
                                    <div class="text-[11px] font-medium text-[#8B7160]">Email</div>
                                    <div class="text-sm font-semibold text-[#2D1E17]">yoelsiahaan099@gmail.com</div>
                                </div>
                            </a>

                            <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 rounded-2xl bg-[#F6F0E4] p-3.5 transition hover:-translate-y-0.5 hover:bg-[#ECE2D0]">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#ECE2D0] font-mono text-xs font-bold text-[#2D1E17]">GH</span>
                                <div>
                                    <div class="text-[11px] font-medium text-[#8B7160]">GitHub</div>
                                    <div class="text-sm font-semibold text-[#2D1E17]">github.com/yoelsiahaan551 ↗</div>
                                </div>
                            </a>

                            <a href="https://www.roblox.com/users/4757974363/profile" target="_blank" rel="noopener noreferrer" class="flex items-center gap-3.5 rounded-2xl bg-[#F6F0E4] p-3.5 transition hover:-translate-y-0.5 hover:bg-[#ECE2D0]">
                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-[#C46D3B] font-mono text-xs font-bold text-[#FFFDF8]">RBX</span>
                                <div>
                                    <div class="text-[11px] font-medium text-[#8B7160]">Roblox</div>
                                    <div class="text-sm font-semibold text-[#2D1E17]">@yoelaseli ↗</div>
                                </div>
                            </a>
                        </div>
                    </div>

                    <p id="inquiry-count-badge" class="mt-6 text-xs font-medium text-[#8B7160]">
                        {{ $recentInquiriesCount }} Brief Tersimpan
                    </p>
                </div>

                {{-- Right Interactive Laravel Form --}}
                <div class="lg:col-span-7">
                    <form
                        id="inquiry-form"
                        action="{{ route('inquiries.store') }}"
                        method="POST"
                        class="space-y-5 rounded-[28px] bg-[#F6F0E4] p-5 sm:p-7"
                    >
                        @csrf

                        @if (session('inquiry_success'))
                            <div class="rounded-2xl bg-[#5C735B]/15 px-4 py-3 text-sm font-medium text-[#374B36]">
                                {{ session('inquiry_success') }}
                            </div>
                        @endif

                        <div id="inquiry-feedback" class="hidden"></div>

                        {{-- Service Selector --}}
                        <div>
                            <label class="block text-xs font-bold text-[#4A3529]">Mau bikin apa nih?</label>
                            <div class="mt-2.5 grid gap-2.5 sm:grid-cols-3">
                                <label class="cursor-pointer rounded-2xl bg-[#FFFDF8] p-3.5 transition">
                                    <input type="radio" name="service_type" value="web_app" class="sr-only" checked>
                                    <div class="text-sm font-bold text-[#2D1E17]">💻 Website</div>
                                    <div class="mt-0.5 text-[11px] text-[#7A6151]">Laravel, Next.js, API</div>
                                </label>

                                <label class="cursor-pointer rounded-2xl bg-[#FFFDF8] p-3.5 transition">
                                    <input type="radio" name="service_type" value="roblox_map" class="sr-only">
                                    <div class="text-sm font-bold text-[#2D1E17]">🎮 Map Roblox</div>
                                    <div class="mt-0.5 text-[11px] text-[#7A6151]">Horror, Chill, Luau</div>
                                </label>

                                <label class="cursor-pointer rounded-2xl bg-[#FFFDF8] p-3.5 transition">
                                    <input type="radio" name="service_type" value="hybrid_ecosystem" class="sr-only">
                                    <div class="text-sm font-bold text-[#2D1E17]">✨ Keduanya</div>
                                    <div class="mt-0.5 text-[11px] text-[#7A6151]">Web + Map Roblox</div>
                                </label>
                            </div>
                            <p data-error-for="service_type" class="mt-1.5 hidden text-xs text-[#B84A39]"></p>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="inquiry-name" class="block text-xs font-bold text-[#4A3529]">Nama kamu</label>
                                <input
                                    id="inquiry-name"
                                    name="name"
                                    type="text"
                                    required
                                    placeholder="Contoh: Dimas"
                                    class="mt-1.5 w-full rounded-2xl bg-[#FFFDF8] px-4 py-3 text-sm text-[#2D1E17] placeholder-[#A48F7E] outline-none ring-2 ring-transparent transition focus:ring-[#C46D3B]/40"
                                >
                                <p data-error-for="name" class="mt-1 hidden text-xs text-[#B84A39]"></p>
                            </div>

                            <div>
                                <label for="inquiry-email" class="block text-xs font-bold text-[#4A3529]">Email</label>
                                <input
                                    id="inquiry-email"
                                    name="email"
                                    type="email"
                                    required
                                    placeholder="nama@email.com"
                                    class="mt-1.5 w-full rounded-2xl bg-[#FFFDF8] px-4 py-3 text-sm text-[#2D1E17] placeholder-[#A48F7E] outline-none ring-2 ring-transparent transition focus:ring-[#C46D3B]/40"
                                >
                                <p data-error-for="email" class="mt-1 hidden text-xs text-[#B84A39]"></p>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div>
                                <label for="inquiry-discord" class="block text-xs font-bold text-[#4A3529]">Discord / WA</label>
                                <input
                                    id="inquiry-discord"
                                    name="discord_handle"
                                    type="text"
                                    placeholder="Opsional"
                                    class="mt-1.5 w-full rounded-2xl bg-[#FFFDF8] px-4 py-3 text-sm text-[#2D1E17] placeholder-[#A48F7E] outline-none ring-2 ring-transparent transition focus:ring-[#C46D3B]/40"
                                >
                            </div>

                            <div>
                                <label for="inquiry-budget" class="block text-xs font-bold text-[#4A3529]">Estimasi Budget</label>
                                <select
                                    id="inquiry-budget"
                                    name="budget_range"
                                    class="mt-1.5 w-full rounded-2xl bg-[#FFFDF8] px-3.5 py-3 text-sm text-[#2D1E17] outline-none ring-2 ring-transparent transition focus:ring-[#C46D3B]/40"
                                >
                                    <option value="Rp 1.5jt – 3jt">Rp 1.5jt – 3jt</option>
                                    <option value="Rp 3jt – 8jt" selected>Rp 3jt – 8jt</option>
                                    <option value="Rp 8jt – 20jt">Rp 8jt – 20jt</option>
                                    <option value="Rp 20jt+ / Custom Robux">Rp 20jt+ / Robux</option>
                                </select>
                                <p data-error-for="budget_range" class="mt-1 hidden text-xs text-[#B84A39]"></p>
                            </div>

                            <div>
                                <label for="inquiry-timeline" class="block text-xs font-bold text-[#4A3529]">Target Waktu</label>
                                <select
                                    id="inquiry-timeline"
                                    name="timeline"
                                    class="mt-1.5 w-full rounded-2xl bg-[#FFFDF8] px-3.5 py-3 text-sm text-[#2D1E17] outline-none ring-2 ring-transparent transition focus:ring-[#C46D3B]/40"
                                >
                                    <option value="1 – 2 Minggu">1 – 2 Minggu</option>
                                    <option value="2 – 4 Minggu" selected>2 – 4 Minggu</option>
                                    <option value="1 – 2 Bulan">1 – 2 Bulan</option>
                                    <option value="Fleksibel">Fleksibel</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="inquiry-message" class="block text-xs font-bold text-[#4A3529]">Ceritakan idemu</label>
                            <textarea
                                id="inquiry-message"
                                name="message"
                                rows="4"
                                required
                                placeholder="Contoh: Halo Yoel, aku pengen bikin website portofolio atau map Roblox bertema petualangan..."
                                class="mt-1.5 w-full rounded-2xl bg-[#FFFDF8] px-4 py-3 text-sm text-[#2D1E17] placeholder-[#A48F7E] outline-none ring-2 ring-transparent transition focus:ring-[#C46D3B]/40"
                            ></textarea>
                            <p data-error-for="message" class="mt-1 hidden text-xs text-[#B84A39]"></p>
                        </div>

                        <button
                            id="inquiry-submit-btn"
                            type="submit"
                            class="flex w-full cursor-pointer items-center justify-center gap-2 rounded-full bg-[#2D1E17] px-6 py-3.5 text-sm font-semibold text-[#F6F0E4] shadow-md shadow-[#2D1E17]/15 transition hover:-translate-y-0.5 hover:bg-[#C46D3B] disabled:cursor-not-allowed disabled:opacity-60"
                        >
                            <span>Kirim pesan ke Yoel</span>
                            <span>→</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    {{-- Case Study Inspection Modal --}}
    <x-project-modal />
@endsection

@push('scripts')
    <script>
        window.__PORTFOLIO_PROJECTS__ = @json($projects->keyBy('slug'));
    </script>
@endpush
