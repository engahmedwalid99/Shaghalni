<!DOCTYPE html>
<html lang="ar" dir="rtl" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name'))</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&family=Reem+Kufi:wght@500;700&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"IBM Plex Sans Arabic"', 'system-ui', 'sans-serif'],
                        display: ['"Reem Kufi"', '"IBM Plex Sans Arabic"', 'sans-serif'],
                    },
                    colors: {
                        ink: { DEFAULT: '#101B2D', 700: '#2B3850', 500: '#5B6779', 300: '#B7C0CD', 200: '#DDE2E9', 100: '#EBEEF3', 50: '#F4F6F8' },
                        lapis: { 50: '#EEF2FD', 100: '#DBE4FB', 200: '#B9C9F7', 500: '#3358E0', 600: '#2548CC', 700: '#1D3AA8', 800: '#162C80', 900: '#0F2054', 950: '#0A1640' },
                        saffron: { 300: '#FFD97A', 400: '#F5B324', 500: '#E39B0B' },
                    },
                },
            },
        }
    </script>
    <style type="text/tailwindcss">
        @layer components {
            .btn { @apply inline-flex items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-lapis-500 focus-visible:ring-offset-2 disabled:opacity-50; }
            .btn-primary { @apply bg-lapis-600 text-white shadow-lg shadow-lapis-600/25 hover:-translate-y-0.5 hover:bg-lapis-700; }
            .btn-accent { @apply bg-saffron-400 text-ink shadow-lg shadow-saffron-400/30 hover:-translate-y-0.5 hover:bg-saffron-500; }
            .btn-outline { @apply border border-ink-200 bg-white text-ink hover:border-lapis-500 hover:text-lapis-700; }
            .btn-danger { @apply bg-red-600 text-white hover:bg-red-700; }
            .btn-ghost { @apply text-ink-700 hover:bg-ink-100; }
            .btn-sm { @apply px-3 py-1.5 text-xs; }
            .btn-lg { @apply px-6 py-3.5 text-base; }
            .input { @apply block w-full rounded-lg border border-ink-200 bg-white px-3.5 py-2.5 text-sm text-ink placeholder:text-ink-300 transition focus:border-lapis-500 focus:outline-none focus:ring-4 focus:ring-lapis-500/15; }
            .label { @apply mb-1.5 block text-sm font-semibold text-ink-700; }
            .panel { @apply rounded-xl border border-ink-200 bg-white; }
            .card-hover { @apply transition duration-300 hover:-translate-y-1 hover:border-lapis-500/40 hover:shadow-xl hover:shadow-lapis-900/10; }
            .err { @apply mt-1 text-xs font-medium text-red-600; }
            .th { @apply px-4 py-3 text-start text-xs font-semibold text-ink-500; }
            .td { @apply px-4 py-3 text-sm; }
        }
    </style>
    <style>
        .bg-grid {
            background-image: linear-gradient(rgba(255,255,255,.07) 1px, transparent 1px), linear-gradient(90deg, rgba(255,255,255,.07) 1px, transparent 1px);
            background-size: 44px 44px;
            -webkit-mask-image: radial-gradient(ellipse at center, #000 35%, transparent 75%);
            mask-image: radial-gradient(ellipse at center, #000 35%, transparent 75%);
        }
        .text-gradient {
            background-image: linear-gradient(90deg, #F5B324, #FFD97A 45%, #9DB3FF);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        @keyframes float { 0%, 100% { transform: translateY(0) } 50% { transform: translateY(-12px) } }
        @keyframes pulse-glow { 0%, 100% { opacity: .55 } 50% { opacity: .9 } }
        .float { animation: float 6s ease-in-out infinite; }
        .float-delay { animation: float 7s ease-in-out -3s infinite; }
        .glow { animation: pulse-glow 7s ease-in-out infinite; }
        @media (prefers-reduced-motion: reduce) { .float, .float-delay, .glow { animation: none; } html { scroll-behavior: auto; } }
        details > summary { list-style: none; } details > summary::-webkit-details-marker { display: none; }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-ink-50 font-sans text-ink antialiased">

@php
    $u = auth()->user();
    $links = [['projects.index', 'تصفّح المشاريع', 'search', ['projects.*']]];

    if (! $u || ! $u->isAdmin()) {
        $links[] = ['how-it-works', 'كيف تعمل المنصة', 'sparkles', ['how-it-works']];
    }
    if ($u?->isClient()) {
        $links[] = ['client.projects.index', 'مشاريعي', 'folder-open', ['client.projects.index', 'client.projects.show', 'client.projects.edit']];
        $links[] = ['client.projects.create', 'أضف مشروع', 'plus', ['client.projects.create']];
    } elseif ($u?->isFreelancer()) {
        $links[] = ['freelancer.proposals.index', 'عروضي', 'file-text', ['freelancer.*']];
    } elseif ($u?->isAdmin()) {
        $links[] = ['admin.projects.index', 'مراجعة المشاريع', 'shield-check', ['admin.projects.*']];
        $links[] = ['admin.users.index', 'المستخدمون', 'users', ['admin.users.*']];
        $links[] = ['admin.categories.index', 'التصنيفات', 'tag', ['admin.categories.*']];
        $links[] = ['admin.messages.index', 'الرسائل', 'inbox', ['admin.messages.*']];
    }
@endphp

<header class="sticky top-0 z-40 border-b border-ink-200/70 bg-white/80 backdrop-blur-xl">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">

        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex size-9 items-center justify-center rounded-xl bg-gradient-to-br from-lapis-500 to-lapis-800 shadow-md shadow-lapis-600/30">
                <x-icon name="zap" class="size-5 text-saffron-400" />
            </span>
            <span class="font-display text-xl font-bold text-lapis-900">{{ config('app.name') }}</span>
        </a>

        <nav class="hidden items-center gap-1 lg:flex" aria-label="التنقل الرئيسي">
            @foreach ($links as [$route, $label, $icon, $patterns])
                <a href="{{ route($route) }}"
                   class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold transition {{ request()->routeIs(...$patterns) ? 'bg-lapis-50 text-lapis-700' : 'text-ink-500 hover:bg-ink-100 hover:text-ink' }}">
                    <x-icon :name="$icon" class="size-4" /> {{ $label }}
                </a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            @auth
                <details class="relative" id="user-menu">
                    <summary class="flex cursor-pointer items-center gap-2 rounded-full border border-ink-200 bg-white py-1 pe-3 ps-1 transition hover:border-lapis-500">
                        <span class="flex size-8 items-center justify-center rounded-full bg-lapis-600 text-sm font-bold text-white">{{ mb_substr($u->name, 0, 1) }}</span>
                        <span class="hidden max-w-[8rem] truncate text-sm font-semibold sm:block">{{ $u->name }}</span>
                        <x-icon name="chevron-down" class="size-4 text-ink-500" />
                    </summary>
                    <div class="absolute end-0 mt-2 w-56 overflow-hidden rounded-xl border border-ink-200 bg-white p-1.5 shadow-xl shadow-ink/10">
                        <div class="px-3 py-2">
                            <p class="truncate text-sm font-bold">{{ $u->name }}</p>
                            <p class="truncate text-xs text-ink-500">{{ ['admin' => 'مدير المنصة', 'client' => 'عميل', 'freelancer' => 'مستقل'][$u->role] ?? '' }}</p>
                        </div>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold hover:bg-ink-50">
                            <x-icon name="layout-dashboard" class="size-4 text-ink-500" /> لوحة التحكم
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="flex w-full items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">
                                <x-icon name="log-out" class="size-4" /> تسجيل الخروج
                            </button>
                        </form>
                    </div>
                </details>
            @else
                <a href="{{ route('login') }}" class="btn btn-ghost btn-sm hidden sm:inline-flex"><x-icon name="log-in" class="size-4" /> دخول</a>
                <a href="{{ route('register') }}" class="btn btn-primary btn-sm"><x-icon name="user-plus" class="size-4" /> إنشاء حساب</a>
            @endauth

            <button id="menu-btn" type="button" class="btn btn-outline btn-sm lg:hidden" aria-label="القائمة" aria-expanded="false" aria-controls="mobile-menu">
                <x-icon name="menu" class="size-5" />
            </button>
        </div>
    </div>

    <nav id="mobile-menu" class="hidden border-t border-ink-200 bg-white lg:hidden" aria-label="قائمة الموبايل">
        <div class="mx-auto max-w-6xl space-y-1 px-4 py-3">
            @foreach ($links as [$route, $label, $icon, $patterns])
                <a href="{{ route($route) }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold {{ request()->routeIs(...$patterns) ? 'bg-lapis-50 text-lapis-700' : 'text-ink-700 hover:bg-ink-50' }}">
                    <x-icon :name="$icon" class="size-5" /> {{ $label }}
                </a>
            @endforeach
            @guest
                <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm font-semibold text-ink-700 hover:bg-ink-50"><x-icon name="log-in" class="size-5" /> دخول</a>
            @endguest
        </div>
    </nav>
</header>

@if (session('success') || session('error'))
    <div class="mx-auto mt-4 w-full max-w-6xl space-y-2 px-4" role="status">
        @if (session('success'))
            <div class="flex items-center gap-2 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800">
                <x-icon name="circle-check" class="size-5 shrink-0" /> {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-800">
                <x-icon name="circle-alert" class="size-5 shrink-0" /> {{ session('error') }}
            </div>
        @endif
    </div>
@endif

<main class="flex-1">
    @yield('content')
</main>

<footer class="relative mt-20 overflow-hidden bg-lapis-950 text-lapis-200">
    <div class="pointer-events-none absolute -bottom-32 start-10 size-80 rounded-full bg-lapis-600/20 blur-3xl"></div>

    <div class="relative mx-auto max-w-6xl px-4 pt-14">
        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr]">
            <div>
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex size-10 items-center justify-center rounded-xl bg-gradient-to-br from-lapis-500 to-lapis-700">
                        <x-icon name="zap" class="size-5 text-saffron-400" />
                    </span>
                    <span class="font-display text-2xl font-bold text-white">{{ config('app.name') }}</span>
                </a>
                <p class="mt-4 max-w-sm text-sm leading-7 text-lapis-200/80">
                    منصة بتجمع أصحاب المشاريع بالمستقلين. كل مشروع بيتراجع من الإدارة قبل ما يتنشر، والعروض بتوصلك بسعر ومدة واضحين.
                </p>
                <a href="mailto:{{ config('mail.from.address') }}" class="mt-5 inline-flex items-center gap-2 text-sm font-semibold text-white hover:text-saffron-400">
                    <x-icon name="mail" class="size-4" /> {{ config('mail.from.address') }}
                </a>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">المنصة</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="{{ route('projects.index') }}" class="hover:text-white">تصفّح المشاريع</a></li>
                    <li><a href="{{ route('how-it-works') }}" class="hover:text-white">كيف تعمل المنصة</a></li>
                    <li><a href="{{ route('about') }}" class="hover:text-white">من نحن</a></li>
                    <li><a href="{{ route('faq') }}" class="hover:text-white">الأسئلة الشائعة</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">ابدأ دلوقتي</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    @guest
                        <li><a href="{{ route('register') }}" class="hover:text-white">إنشاء حساب</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white">تسجيل الدخول</a></li>
                    @else
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white">لوحة التحكم</a></li>
                    @endguest
                    @if (! $u || $u->isClient())
                        <li><a href="{{ $u ? route('client.projects.create') : route('register') }}" class="hover:text-white">انشر مشروع</a></li>
                    @endif
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">قانوني</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="{{ route('terms') }}" class="hover:text-white">الشروط والأحكام</a></li>
                    <li><a href="{{ route('privacy') }}" class="hover:text-white">سياسة الخصوصية</a></li>
                    <li><a href="{{ route('contact') }}" class="hover:text-white">اتصل بنا</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 py-6 text-xs text-lapis-200/70">
            <span>© {{ date('Y') }} {{ config('app.name') }}. كل الحقوق محفوظة.</span>
            <span class="flex items-center gap-4">
                <a href="{{ route('terms') }}" class="hover:text-white">الشروط</a>
                <a href="{{ route('privacy') }}" class="hover:text-white">الخصوصية</a>
                <a href="#top" onclick="window.scrollTo({top:0});return false;" class="flex items-center gap-1 hover:text-white">لفوق <x-icon name="arrow-up" class="size-3.5" /></a>
            </span>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/lucide@0.469.0/dist/umd/lucide.min.js"></script>
<script>
    lucide.createIcons();

    const btn = document.getElementById('menu-btn'), menu = document.getElementById('mobile-menu');
    btn?.addEventListener('click', () => {
        const open = menu.classList.toggle('hidden') === false;
        btn.setAttribute('aria-expanded', open);
    });

    document.addEventListener('click', (e) => {
        const d = document.getElementById('user-menu');
        if (d && !d.contains(e.target)) d.removeAttribute('open');
    });
</script>
</body>
</html>