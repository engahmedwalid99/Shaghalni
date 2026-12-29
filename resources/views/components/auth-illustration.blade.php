@props(['type' => 'login', 'title' => '', 'subtitle' => ''])

<div class="hidden lg:flex flex-col items-center justify-center rounded-3xl border border-[var(--shg-border)] bg-gradient-to-br from-[#0e1914] via-[#0b1310] to-[#08110d] p-10 text-center space-y-6 relative overflow-hidden">
    <div class="pointer-events-none absolute -top-24 -left-24 h-64 w-64 rounded-full bg-emerald-500/10 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -right-24 h-64 w-64 rounded-full bg-emerald-400/10 blur-3xl"></div>

    @if ($type === 'login')
        <svg viewBox="0 0 360 280" class="relative w-full max-w-sm" fill="none">
            <rect x="40" y="34" width="280" height="205" rx="22" fill="#101a16" stroke="#22362d" stroke-width="2"/>
            <rect x="64" y="58" width="232" height="20" rx="10" fill="#182721"/>
            <circle cx="80" cy="68" r="4" fill="#10b981"/>
            <circle cx="94" cy="68" r="4" fill="#334d42"/>
            <circle cx="108" cy="68" r="4" fill="#334d42"/>
            <rect x="132" y="102" width="96" height="96" rx="24" fill="#10b981" fill-opacity="0.12" stroke="#10b981" stroke-width="2"/>
            <rect x="158" y="146" width="44" height="32" rx="8" fill="#10b981"/>
            <path d="M167 146v-10a13 13 0 0 1 26 0v10" stroke="#10b981" stroke-width="5" stroke-linecap="round"/>
            <circle cx="180" cy="161" r="4" fill="#04130d"/>
            <rect x="86" y="214" width="188" height="10" rx="5" fill="#1f3129"/>
            <circle cx="300" cy="54" r="22" fill="#10b981" fill-opacity="0.18" stroke="#10b981" stroke-width="2"/>
            <path d="m291 54 6 6 12-13" stroke="#6ee7b7" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    @elseif ($type === 'register')
        <svg viewBox="0 0 360 280" class="relative w-full max-w-sm" fill="none">
            <rect x="36" y="42" width="288" height="196" rx="22" fill="#101a16" stroke="#22362d" stroke-width="2"/>
            <circle cx="122" cy="122" r="34" fill="#10b981" fill-opacity="0.16" stroke="#10b981" stroke-width="2.5"/>
            <circle cx="122" cy="112" r="12" fill="#6ee7b7"/>
            <path d="M98 142c4-12 44-12 48 0" stroke="#6ee7b7" stroke-width="4" stroke-linecap="round"/>
            <rect x="178" y="92" width="114" height="16" rx="8" fill="#1b2c25"/>
            <rect x="178" y="120" width="88" height="12" rx="6" fill="#182721"/>
            <rect x="178" y="144" width="102" height="12" rx="6" fill="#182721"/>
            <rect x="70" y="182" width="220" height="30" rx="12" fill="#10b981"/>
            <path d="m168 197 6 6 14-14" stroke="#04130d" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"/>
            <circle cx="308" cy="56" r="18" fill="#f59e0b" fill-opacity="0.18" stroke="#f59e0b" stroke-width="2"/>
            <path d="m308 46 3 6 6 1-4 4 1 6-6-3-6 3 1-6-4-4 6-1 3-6Z" fill="#fcd34d"/>
        </svg>
    @elseif ($type === 'forgot' || $type === 'reset')
        <svg viewBox="0 0 360 280" class="relative w-full max-w-sm" fill="none">
            <rect x="52" y="54" width="256" height="172" rx="22" fill="#101a16" stroke="#22362d" stroke-width="2"/>
            <path d="M126 154a36 36 0 1 1 56-30l56 56v22h-22v-16h-16v-16h-16l-20-20a36 36 0 0 1-38 4Z" fill="#10b981" fill-opacity="0.16" stroke="#10b981" stroke-width="2.5" stroke-linejoin="round"/>
            <circle cx="136" cy="126" r="9" fill="#6ee7b7"/>
            <rect x="86" y="198" width="188" height="10" rx="5" fill="#1f3129"/>
            <circle cx="288" cy="68" r="20" fill="#0ea5e9" fill-opacity="0.18" stroke="#0ea5e9" stroke-width="2"/>
            <path d="M280 68h16M288 60v16" stroke="#7dd3fc" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
    @else
        <svg viewBox="0 0 360 280" class="relative w-full max-w-sm" fill="none">
            <rect x="44" y="48" width="272" height="184" rx="22" fill="#101a16" stroke="#22362d" stroke-width="2"/>
            <rect x="74" y="78" width="164" height="58" rx="16" fill="#10b981" fill-opacity="0.15" stroke="#10b981" stroke-width="2"/>
            <rect x="92" y="96" width="120" height="8" rx="4" fill="#6ee7b7"/>
            <rect x="92" y="112" width="84" height="8" rx="4" fill="#2d4f41"/>
            <rect x="122" y="152" width="164" height="52" rx="16" fill="#182721" stroke="#2c443a" stroke-width="2"/>
            <rect x="142" y="168" width="124" height="8" rx="4" fill="#93a89c"/>
            <rect x="142" y="182" width="80" height="8" rx="4" fill="#334d42"/>
            <circle cx="294" cy="70" r="20" fill="#10b981"/>
            <path d="m286 70 14-7-5 14-3-5-6-2Z" fill="#04130d"/>
        </svg>
    @endif

    @if ($title !== '')
        <div class="relative space-y-2 max-w-sm">
            <h2 class="text-xl font-extrabold text-[var(--shg-text)]">{{ $title }}</h2>
            <p class="text-sm text-[var(--shg-muted)] leading-relaxed">{{ $subtitle }}</p>
        </div>
    @endif
</div>
