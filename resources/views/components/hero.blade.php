@props(['projects'])

<section id="top" class="relative scroll-mt-28 overflow-hidden pb-16 pt-12 sm:pt-16 lg:pb-24 lg:pt-20">
    {{-- Soft warm sunlight glow (no grid lines, no harsh dividers) --}}
    <div class="pointer-events-none absolute -left-24 top-0 h-[380px] w-[380px] rounded-full bg-[#E5C6A3]/35 blur-[110px]"></div>
    <div class="pointer-events-none absolute -right-24 bottom-0 h-[380px] w-[380px] rounded-full bg-[#D99B72]/22 blur-[120px]"></div>

    <div class="mx-auto grid max-w-6xl items-center gap-12 px-6 lg:grid-cols-12 lg:gap-12 lg:px-8">
        {{-- Left Column: Warm Human Introduction --}}
        <div class="lg:col-span-7">
            <div class="hero-enter-1 inline-flex items-center gap-2 rounded-full bg-[#ECE2D0] px-4 py-2 text-sm font-semibold text-[#4A3529]">
                <span class="animate-cow-wiggle text-base">🐮</span>
                <span>Halo! Aku Yoel Siahaan</span>
            </div>

            <h1 class="hero-enter-2 mt-6 font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-[#2D1E17] sm:text-5xl lg:text-[3.75rem]">
                Bikin
                <span class="relative inline-block text-[#C46D3B]">
                    website rapi
                    <svg class="pointer-events-none absolute -bottom-1.5 left-0 w-full" viewBox="0 0 220 14" fill="none" preserveAspectRatio="none">
                        <path class="squiggle-path" d="M3 10C48 3 118 2 217 9" stroke="#C46D3B" stroke-width="4" stroke-linecap="round" opacity="0.55" />
                    </svg>
                </span>
                &amp;
                <span class="font-serif font-normal italic text-[#5C4638]">map game Roblox</span>
                yang seru.
            </h1>

            <p class="hero-enter-3 mt-6 max-w-xl text-base leading-relaxed text-[#5C4638] sm:text-lg">
                Sehari-hari ngoding web full-stack pakai <strong class="font-semibold text-[#2D1E17]">Laravel, Next.js, dan Express</strong>—dan kalau lagi bikin game, aku merakit dunia 3D di Roblox Studio seperti horor co-op <strong class="font-semibold text-[#2D1E17]">Setan Panjang: Begu Ganjang</strong> dan map santai <strong class="font-semibold text-[#2D1E17]">Bersantai Sejenak</strong> di Danau Toba.
            </p>

            {{-- Clean Human Action Buttons --}}
            <div class="hero-enter-3 mt-8 flex flex-wrap items-center gap-3.5">
                <a href="#projects" class="group inline-flex items-center gap-2.5 rounded-full bg-[#2D1E17] px-7 py-3.5 text-sm font-semibold text-[#F6F0E4] shadow-lg shadow-[#2D1E17]/15 transition hover:-translate-y-0.5 hover:bg-[#C46D3B]">
                    <span>Lihat karyaku</span>
                    <span class="transition-transform group-hover:translate-x-1">→</span>
                </a>
                <a href="https://www.roblox.com/games/97549284627010/Setan-Panjang-Begu-Ganjang" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-[#ECE2D0] px-6 py-3.5 text-sm font-semibold text-[#2D1E17] transition hover:-translate-y-0.5 hover:bg-[#DFD0B8]">
                    <span>🚂</span>
                    <span>Main Setan Panjang ↗</span>
                </a>
            </div>

            {{-- Subtle Casual Social Text Links (No Borders, No Pill Walls) --}}
            <div class="hero-enter-4 mt-8 flex flex-wrap items-center gap-x-6 gap-y-2 text-sm text-[#7A6151]">
                <a href="https://github.com/yoelsiahaan551" target="_blank" rel="noopener noreferrer" class="font-medium transition hover:text-[#2D1E17]">
                    github.com/yoelsiahaan551 ↗
                </a>
                <a href="https://www.roblox.com/users/4757974363/profile" target="_blank" rel="noopener noreferrer" class="font-medium transition hover:text-[#C46D3B]">
                    Roblox @yoelaseli ↗
                </a>
            </div>
        </div>

        {{-- Right Column: Handcrafted Printed Polaroid Photo Frame (No Extra Bars/Buttons Inside!) --}}
        <div class="hero-enter-4 relative mx-auto w-full max-w-[340px] lg:col-span-5 lg:max-w-[360px]">
            {{-- Cute Floating Cow Sticker (Top Right, Clickable Confetti Burst) --}}
            <button
                type="button"
                data-cow-trigger
                data-cow-message="Moo!! Halo, kenalan yuk sama Yoel 🐮✨"
                title="Klik aku buat kejutan lucu!"
                class="animate-float-cozy absolute -right-4 -top-4 z-30 flex cursor-pointer items-center gap-1.5 rounded-full bg-[#FFFDF8] px-4 py-2 text-xs font-bold text-[#2D1E17] shadow-lg shadow-[#2D1E17]/15 transition hover:scale-110"
            >
                <span class="text-base">🐮</span>
                <span>Moo!</span>
            </button>

            {{-- Soft Warm Backing Card for Subtle Scrapbook Depth --}}
            <div class="pointer-events-none absolute inset-0 translate-x-2.5 translate-y-2.5 rotate-[2.5deg] rounded-[30px] bg-[#E5D7C1]"></div>

            {{-- Real Uncropped Printed Photo Polaroid --}}
            <div class="polaroid-card relative rounded-[28px] p-3.5 pb-5">
                <div class="overflow-hidden rounded-[20px] bg-[#ECE2D0]">
                    <img
                        src="/images/yoel-profile-studio.jpg"
                        alt="Yoel Siahaan — Web Developer & Roblox Map Creator"
                        class="block h-auto w-full"
                    >
                </div>

                <div class="mt-4 flex items-center justify-between px-1.5">
                    <div>
                        <p class="font-serif text-xl font-semibold leading-tight text-[#2D1E17]">Yoel Siahaan 🐄</p>
                        <p class="mt-0.5 text-xs text-[#7A6151]">Web Dev · Roblox Studio</p>
                    </div>
                    <button
                        type="button"
                        data-cow-trigger
                        data-cow-message="Hai juga! Makasih udah mampir ke portoku ☕🐮"
                        class="cursor-pointer rounded-full bg-[#F3EBDD] px-3.5 py-1.5 text-xs font-semibold text-[#4A3529] transition hover:scale-105 hover:bg-[#2D1E17] hover:text-[#F6F0E4]"
                    >
                        Say hi 👋
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
