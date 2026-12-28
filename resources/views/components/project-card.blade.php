@props(['project'])

@php
    $isRoblox = $project->category === 'roblox';
    $isExternalLive = $project->live_url && str_starts_with($project->live_url, 'http');
    $liveLabel = $isRoblox
        ? (str_contains((string) $project->live_url, 'roblox.com') ? 'Main di Roblox ↗' : 'Repo Luau ↗')
        : (str_contains((string) $project->live_url, 'vercel.app') ? 'Buka Web ↗' : 'GitHub ↗');
@endphp

<article
    data-project-card
    data-category="{{ $project->category }}"
    class="reveal surface-ivory card-bouncy group flex w-[84vw] shrink-0 snap-start flex-col overflow-hidden rounded-[28px] p-3 sm:w-[356px] lg:w-[366px]"
>
    {{-- Visual Preview Container (Rounded Inset — Zero Hard Borders) --}}
    <div class="relative aspect-[16/10] w-full overflow-hidden rounded-[20px] bg-[#ECE2D0]">
        @if ($project->image)
            <img
                src="{{ $project->image }}"
                alt="{{ $project->title }}"
                loading="lazy"
                class="h-full w-full object-cover transition duration-700 group-hover:scale-105"
            >
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-[#2D1E17]/60 via-transparent to-transparent"></div>
        @elseif ($project->preview_type === 'toba')
            {{-- Animated Golden-Hour Danau Toba & Bianglala Scene --}}
            <div class="relative flex h-full flex-col justify-between overflow-hidden bg-gradient-to-b from-[#4B3427] via-[#935D3E] to-[#2C201A] px-4 pb-3.5 pt-12">
                <div class="pointer-events-none absolute right-10 top-5 h-24 w-24 rounded-full bg-[#F5C58B]/40 blur-2xl"></div>
                <svg class="pointer-events-none absolute inset-0 h-full w-full" viewBox="0 0 400 250" preserveAspectRatio="none" fill="none">
                    <circle class="animate-sun-glow" cx="305" cy="94" r="24" fill="#F7D3A2" fill-opacity="0.9" />
                    <path d="M0 155 Q70 105 145 138 T290 120 T400 148 L400 250 L0 250 Z" fill="#546B57" fill-opacity="0.75" />
                    <path d="M0 175 Q95 132 195 164 T400 155 L400 250 L0 250 Z" fill="#324136" />
                    <rect x="0" y="176" width="400" height="74" fill="#231E1B" fill-opacity="0.9" />
                    <line x1="255" y1="190" x2="355" y2="190" stroke="#F5C58B" stroke-opacity="0.55" stroke-width="2" stroke-linecap="round" />
                    <line x1="275" y1="202" x2="335" y2="202" stroke="#E09B6B" stroke-opacity="0.38" stroke-width="1.5" stroke-linecap="round" />
                    <g transform="translate(88, 128)">
                        <line x1="0" y1="0" x2="-12" y2="34" stroke="#F7F3EC" stroke-opacity="0.65" stroke-width="1.5" />
                        <line x1="0" y1="0" x2="12" y2="34" stroke="#F7F3EC" stroke-opacity="0.65" stroke-width="1.5" />
                        <g class="animate-ferris-spin">
                            <circle cx="0" cy="0" r="24" stroke="#F7D3A2" stroke-width="1.5" stroke-dasharray="4 3" />
                            <circle cx="0" cy="0" r="14" stroke="#E6DDD0" stroke-opacity="0.55" stroke-width="1" />
                            <line x1="-24" y1="0" x2="24" y2="0" stroke="#F7D3A2" stroke-opacity="0.35" stroke-width="0.9" />
                            <line x1="0" y1="-24" x2="0" y2="24" stroke="#F7D3A2" stroke-opacity="0.35" stroke-width="0.9" />
                            <circle cx="0" cy="-24" r="2.5" fill="#F5C58B" />
                            <circle cx="0" cy="24" r="2.5" fill="#F5C58B" />
                            <circle cx="24" cy="0" r="2.5" fill="#F7F3EC" />
                            <circle cx="-24" cy="0" r="2.5" fill="#F7F3EC" />
                            <circle cx="17" cy="-17" r="2.3" fill="#E09B6B" />
                            <circle cx="-17" cy="-17" r="2.3" fill="#E09B6B" />
                            <circle cx="17" cy="17" r="2.3" fill="#E09B6B" />
                            <circle cx="-17" cy="17" r="2.3" fill="#E09B6B" />
                        </g>
                    </g>
                    <g class="animate-kite-sway">
                        <polygon points="215,62 222,70 215,78 208,70" fill="#F7D3A2" fill-opacity="0.95" />
                        <path d="M215 78 Q210 92 220 102" stroke="#F7F3EC" stroke-opacity="0.55" stroke-width="1" />
                    </g>
                    <g class="animate-kite-sway" style="animation-delay: -1.4s;">
                        <polygon points="248,48 253,54 248,60 243,54" fill="#E09B6B" fill-opacity="0.9" />
                    </g>
                </svg>

                <div class="relative z-10 flex justify-end">
                    <span class="rounded-full bg-[#2D1E17]/75 px-2.5 py-1 font-mono text-[10px] text-[#F5D8BA] backdrop-blur-sm">
                        Danau Toba · 10.2K Studs
                    </span>
                </div>

                <div class="relative z-10 flex items-center justify-between rounded-2xl bg-[#2D1E17]/82 px-3 py-2 backdrop-blur-sm">
                    <div class="flex items-center gap-2">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-[#C46D3B]/45 text-xs text-[#F7D3A2]">♫</span>
                        <div class="text-[10px] leading-tight">
                            <div class="font-semibold text-[#FFFDF8]">Chill Music Player</div>
                            <div class="text-[#D9C7B5]">20 Lagu Santai · Mancing &amp; Layangan</div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif ($project->preview_type === 'commerce')
            {{-- Warm Cozy Bakery Preview for BradkeryWeb --}}
            <div class="flex h-full flex-col justify-between bg-[#EFE5D5] px-4 pb-4 pt-12">
                <div class="flex items-center justify-between">
                    <span class="font-serif text-lg font-semibold text-[#2D1E17]">Bradkery<span class="italic text-[#C46D3B]">Web</span></span>
                    <span class="rounded-full bg-[#5C735B]/15 px-2.5 py-0.5 text-[10px] font-semibold text-[#425741]">Live di Vercel</span>
                </div>

                <div class="grid grid-cols-2 gap-2.5">
                    <div class="rounded-2xl bg-[#FFFDF8] p-3 shadow-xs">
                        <div class="flex h-11 items-center justify-center rounded-xl bg-[#F4E6D3] text-lg">🥐</div>
                        <div class="mt-2 text-xs font-bold text-[#2D1E17]">Artisan Bakery</div>
                        <div class="text-[10px] text-[#7A6151]">Next.js 16 + Motion</div>
                    </div>
                    <div class="flex flex-col justify-between rounded-2xl bg-[#2D1E17] p-3 text-[#F6F0E4]">
                        <div>
                            <div class="text-[10px] text-[#D4C3B0]">Express + Mongo</div>
                            <div class="mt-0.5 text-xs font-semibold text-[#F5D8BA]">JWT Auth Ready</div>
                        </div>
                        <div class="rounded-full bg-[#C46D3B] py-1 text-center text-[10px] font-semibold text-[#FFFDF8]">
                            bradkery-web ↗
                        </div>
                    </div>
                </div>
            </div>
        @else
            {{-- Warm Cozy Civic Portal Preview for Pengaduan Masyarakat --}}
            <div class="flex h-full flex-col justify-between bg-[#ECE1CF] px-4 pb-4 pt-12">
                <div class="flex items-center justify-between">
                    <span class="font-display text-xs font-bold text-[#2D1E17]">Pengaduan Masyarakat</span>
                    <span class="rounded-full bg-[#5C735B]/15 px-2.5 py-0.5 text-[10px] font-semibold text-[#425741]">Online</span>
                </div>

                <div class="space-y-2 rounded-2xl bg-[#FFFDF8] p-3 shadow-xs">
                    <div class="flex items-center justify-between gap-2 text-[11px]">
                        <span class="truncate font-medium text-[#2D1E17]">#204 · Perbaikan Jalan</span>
                        <span class="shrink-0 rounded-full bg-[#5C735B]/15 px-2 py-0.5 text-[10px] font-semibold text-[#425741]">Selesai</span>
                    </div>
                    <div class="flex items-center justify-between gap-2 text-[11px]">
                        <span class="truncate font-medium text-[#5C4638]">#205 · Lampu Jalan</span>
                        <span class="shrink-0 rounded-full bg-[#C46D3B]/15 px-2 py-0.5 text-[10px] font-semibold text-[#A35428]">Proses</span>
                    </div>
                    <div class="pt-0.5 text-[10px] text-[#8B7160]">Express API · Supabase · MySQL</div>
                </div>
            </div>
        @endif

        {{-- Soft Floating Category Pill --}}
        <div class="absolute left-3 top-3 z-20">
            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-semibold shadow-xs backdrop-blur-md {{ $project->image || $project->preview_type === 'toba' ? 'bg-[#2D1E17]/80 text-[#F6F0E4]' : 'bg-[#FFFDF8]/92 text-[#2D1E17]' }}">
                <span>{{ $isRoblox ? '🎮' : '💻' }}</span>
                <span>{{ $isRoblox ? 'Roblox Map' : 'Web App' }}</span>
            </span>
        </div>
    </div>

    {{-- Clean Card Content (No Internal Hairline Borders!) --}}
    <div class="flex flex-1 flex-col px-2.5 pb-2 pt-5">
        <h3 class="font-display text-xl font-bold leading-snug text-[#2D1E17] transition group-hover:text-[#C46D3B]">
            {{ $project->title }}
        </h3>
        <p class="mt-0.5 text-xs font-medium text-[#8B7160]">{{ $project->subtitle }}</p>

        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-[#5C4638]">
            {{ $project->description }}
        </p>

        {{-- Soft Biscuit Tech Chips --}}
        <div class="mt-4 flex flex-wrap gap-1.5">
            @foreach (collect($project->tech_stack)->take(3) as $tag)
                <span class="rounded-full bg-[#F3EBDD] px-3 py-1 text-[11px] font-medium text-[#5C4638]">
                    {{ $tag }}
                </span>
            @endforeach
        </div>

        {{-- Actions --}}
        <div class="mt-auto flex items-center gap-2 pt-5">
            <button
                type="button"
                data-open-project="{{ $project->slug }}"
                class="flex flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-full bg-[#F3EBDD] px-4 py-2.5 text-xs font-semibold text-[#2D1E17] transition hover:bg-[#2D1E17] hover:text-[#F6F0E4]"
            >
                <span>Lihat detail</span>
                <span>→</span>
            </button>

            @if ($isExternalLive)
                <a
                    href="{{ $project->live_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex shrink-0 items-center gap-1 rounded-full px-4 py-2.5 text-xs font-semibold text-[#FFFDF8] transition hover:brightness-110 {{ $isRoblox ? 'bg-[#C46D3B]' : 'bg-[#5C735B]' }}"
                >
                    {{ $liveLabel }}
                </a>
            @endif
        </div>
    </div>
</article>
