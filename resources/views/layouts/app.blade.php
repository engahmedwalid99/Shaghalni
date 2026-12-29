<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @if (config('broadcasting.default') === 'reverb' && config('reverb.apps.apps.0.key'))
        <meta name="reverb-key" content="{{ config('reverb.apps.apps.0.key') }}">
        <meta name="reverb-host" content="{{ config('reverb.apps.apps.0.options.host', '127.0.0.1') }}">
        <meta name="reverb-port" content="{{ config('reverb.apps.apps.0.options.port', 8080) }}">
        <meta name="reverb-scheme" content="{{ config('reverb.apps.apps.0.options.scheme', 'http') }}">
    @endif
    <title>@yield('title', config('shagalni.name').' — '.config('shagalni.tagline'))</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="preload" href="/fonts/cairo-arabic-400.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/cairo-arabic-500.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/cairo-arabic-600.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/cairo-arabic-700.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/cairo-arabic-800.woff2" as="font" type="font/woff2" crossorigin>
    <meta name="description" content="@yield('description', 'شغلني منصة عربية للعمل الحر بنظام المشاريع والضمان المالي الآمن — اعمل بثقة.')">
    <style nonce="{{ $cspNonce ?? '' }}">
        @font-face {
            font-family: 'Cairo';
            font-style: normal;
            font-display: block;
            font-weight: 400;
            src: url('/fonts/cairo-arabic-400.woff2') format('woff2');
            unicode-range: U+0600-06FF, U+0750-077F, U+0870-088E, U+0890-0891, U+0898-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC, U+102E0-102FB, U+10E60-10E7E, U+10EFD-10EFF, U+1EE00-1EE03, U+1EE05-1EE1F, U+1EE21-1EE22, U+1EE24, U+1EE27, U+1EE29-1EE32, U+1EE34-1EE37, U+1EE39, U+1EE3B, U+1EE42, U+1EE47, U+1EE49, U+1EE4B, U+1EE4D-1EE4F, U+1EE51-1EE52, U+1EE54, U+1EE57, U+1EE59, U+1EE5B, U+1EE5D, U+1EE5F, U+1EE61-1EE62, U+1EE64, U+1EE67-1EE6A, U+1EE6C-1EE72, U+1EE74-1EE77, U+1EE79-1EE7C, U+1EE7E, U+1EE80-1EE89, U+1EE8B-1EE9B, U+1EEA1-1EEA3, U+1EEA5-1EEA9, U+1EEAB-1EEBB, U+1EEF0-1EEF1;
        }
        @font-face {
            font-family: 'Cairo';
            font-style: normal;
            font-display: block;
            font-weight: 500;
            src: url('/fonts/cairo-arabic-500.woff2') format('woff2');
            unicode-range: U+0600-06FF, U+0750-077F, U+0870-088E, U+0890-0891, U+0898-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC, U+102E0-102FB, U+10E60-10E7E, U+10EFD-10EFF, U+1EE00-1EE03, U+1EE05-1EE1F, U+1EE21-1EE22, U+1EE24, U+1EE27, U+1EE29-1EE32, U+1EE34-1EE37, U+1EE39, U+1EE3B, U+1EE42, U+1EE47, U+1EE49, U+1EE4B, U+1EE4D-1EE4F, U+1EE51-1EE52, U+1EE54, U+1EE57, U+1EE59, U+1EE5B, U+1EE5D, U+1EE5F, U+1EE61-1EE62, U+1EE64, U+1EE67-1EE6A, U+1EE6C-1EE72, U+1EE74-1EE77, U+1EE79-1EE7C, U+1EE7E, U+1EE80-1EE89, U+1EE8B-1EE9B, U+1EEA1-1EEA3, U+1EEA5-1EEA9, U+1EEAB-1EEBB, U+1EEF0-1EEF1;
        }
        @font-face {
            font-family: 'Cairo';
            font-style: normal;
            font-display: block;
            font-weight: 600;
            src: url('/fonts/cairo-arabic-600.woff2') format('woff2');
            unicode-range: U+0600-06FF, U+0750-077F, U+0870-088E, U+0890-0891, U+0898-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC, U+102E0-102FB, U+10E60-10E7E, U+10EFD-10EFF, U+1EE00-1EE03, U+1EE05-1EE1F, U+1EE21-1EE22, U+1EE24, U+1EE27, U+1EE29-1EE32, U+1EE34-1EE37, U+1EE39, U+1EE3B, U+1EE42, U+1EE47, U+1EE49, U+1EE4B, U+1EE4D-1EE4F, U+1EE51-1EE52, U+1EE54, U+1EE57, U+1EE59, U+1EE5B, U+1EE5D, U+1EE5F, U+1EE61-1EE62, U+1EE64, U+1EE67-1EE6A, U+1EE6C-1EE72, U+1EE74-1EE77, U+1EE79-1EE7C, U+1EE7E, U+1EE80-1EE89, U+1EE8B-1EE9B, U+1EEA1-1EEA3, U+1EEA5-1EEA9, U+1EEAB-1EEBB, U+1EEF0-1EEF1;
        }
        @font-face {
            font-family: 'Cairo';
            font-style: normal;
            font-display: block;
            font-weight: 700;
            src: url('/fonts/cairo-arabic-700.woff2') format('woff2');
            unicode-range: U+0600-06FF, U+0750-077F, U+0870-088E, U+0890-0891, U+0898-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC, U+102E0-102FB, U+10E60-10E7E, U+10EFD-10EFF, U+1EE00-1EE03, U+1EE05-1EE1F, U+1EE21-1EE22, U+1EE24, U+1EE27, U+1EE29-1EE32, U+1EE34-1EE37, U+1EE39, U+1EE3B, U+1EE42, U+1EE47, U+1EE49, U+1EE4B, U+1EE4D-1EE4F, U+1EE51-1EE52, U+1EE54, U+1EE57, U+1EE59, U+1EE5B, U+1EE5D, U+1EE5F, U+1EE61-1EE62, U+1EE64, U+1EE67-1EE6A, U+1EE6C-1EE72, U+1EE74-1EE77, U+1EE79-1EE7C, U+1EE7E, U+1EE80-1EE89, U+1EE8B-1EE9B, U+1EEA1-1EEA3, U+1EEA5-1EEA9, U+1EEAB-1EEBB, U+1EEF0-1EEF1;
        }
        @font-face {
            font-family: 'Cairo';
            font-style: normal;
            font-display: block;
            font-weight: 800;
            src: url('/fonts/cairo-arabic-800.woff2') format('woff2');
            unicode-range: U+0600-06FF, U+0750-077F, U+0870-088E, U+0890-0891, U+0898-08E1, U+08E3-08FF, U+200C-200E, U+2010-2011, U+204F, U+2E41, U+FB50-FDFF, U+FE70-FE74, U+FE76-FEFC, U+102E0-102FB, U+10E60-10E7E, U+10EFD-10EFF, U+1EE00-1EE03, U+1EE05-1EE1F, U+1EE21-1EE22, U+1EE24, U+1EE27, U+1EE29-1EE32, U+1EE34-1EE37, U+1EE39, U+1EE3B, U+1EE42, U+1EE47, U+1EE49, U+1EE4B, U+1EE4D-1EE4F, U+1EE51-1EE52, U+1EE54, U+1EE57, U+1EE59, U+1EE5B, U+1EE5D, U+1EE5F, U+1EE61-1EE62, U+1EE64, U+1EE67-1EE6A, U+1EE6C-1EE72, U+1EE74-1EE77, U+1EE79-1EE7C, U+1EE7E, U+1EE80-1EE89, U+1EE8B-1EE9B, U+1EEA1-1EEA3, U+1EEA5-1EEA9, U+1EEAB-1EEBB, U+1EEF0-1EEF1;
        }
        :root {
            --shg-primary: {{ config('shagalni.theme.primary') }};
            --shg-primary-hover: {{ config('shagalni.theme.primary_hover') }};
            --shg-primary-soft: {{ config('shagalni.theme.primary_soft') }};
            --shg-bg: {{ config('shagalni.theme.bg') }};
            --shg-surface: {{ config('shagalni.theme.surface') }};
            --shg-surface-elevated: {{ config('shagalni.theme.surface_elevated') }};
            --shg-border: {{ config('shagalni.theme.border') }};
            --shg-text: {{ config('shagalni.theme.text') }};
            --shg-muted: {{ config('shagalni.theme.muted') }};
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col antialiased selection:bg-emerald-500/30 selection:text-emerald-200">
    @php
        $navUser = auth()->user();
        $navUnreadNotifications = $navUser ? $navUser->unreadNotifications()->count() : 0;
        $navUnreadMessages = 0;
        if ($navUser && ! $navUser->isAdmin()) {
            $navUnreadMessages = $navUser->isClient()
                ? (int) \App\Models\Conversation::query()->where('client_id', $navUser->id)->sum('client_unread_count')
                : (int) \App\Models\Conversation::query()->where('freelancer_id', $navUser->id)->sum('freelancer_unread_count');
        }
    @endphp

    <header class="sticky top-0 z-40 border-b border-[var(--shg-border)] bg-[var(--shg-bg)]/90 backdrop-blur" x-data="{ open: false }">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <div class="flex items-center gap-6 shrink-0">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 whitespace-nowrap">
                    <x-logo size="md" />
                    <span class="flex flex-col leading-tight">
                        <span class="text-base font-extrabold tracking-tight text-[var(--shg-text)]">{{ config('shagalni.name') }}</span>
                        <span class="text-[11px] text-[var(--shg-muted)]">{{ config('shagalni.tagline') }}</span>
                    </span>
                </a>

                <nav class="hidden lg:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('projects.index') }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 whitespace-nowrap text-[var(--shg-muted)] hover:bg-[var(--shg-surface)] hover:text-[var(--shg-text)] transition"><x-icon name="briefcase" />المشاريع</a>
                    <a href="{{ route('freelancers.index') }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 whitespace-nowrap text-[var(--shg-muted)] hover:bg-[var(--shg-surface)] hover:text-[var(--shg-text)] transition"><x-icon name="users" />المستقلون</a>
                    <a href="{{ route('how-it-works') }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 whitespace-nowrap text-[var(--shg-muted)] hover:bg-[var(--shg-surface)] hover:text-[var(--shg-text)] transition"><x-icon name="help" />كيف تعمل</a>
                    <a href="{{ route('pricing') }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 whitespace-nowrap text-[var(--shg-muted)] hover:bg-[var(--shg-surface)] hover:text-[var(--shg-text)] transition"><x-icon name="dollar" />الأسعار</a>
                    <a href="{{ route('escrow') }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 whitespace-nowrap text-[var(--shg-muted)] hover:bg-[var(--shg-surface)] hover:text-[var(--shg-text)] transition"><x-icon name="shield" />الضمان</a>
                </nav>
            </div>

            <div class="hidden lg:flex items-center gap-2 text-sm shrink-0">
                @auth
                    @if ($navUser->isAdmin())
                        <a href="{{ route('admin.overview') }}" class="shg-btn-primary inline-flex items-center gap-1.5 rounded-xl px-4 py-2 whitespace-nowrap"><x-icon name="layout" />لوحة الأدمن</a>
                    @else
                        @if ($navUser->isClient())
                            <a href="{{ route('client.projects.create') }}" class="shg-btn-primary inline-flex items-center gap-1.5 rounded-xl px-4 py-2 whitespace-nowrap"><x-icon name="plus" />انشر مشروعك</a>
                        @endif
                        <a href="{{ route('messages.index') }}" title="الرسائل" aria-label="الرسائل" class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--shg-border)] bg-[var(--shg-surface)] text-[var(--shg-muted)] hover:border-emerald-500/50 hover:text-[var(--shg-text)] transition">
                            <x-icon name="message" class="h-4.5 w-4.5" />
                            @if ($navUnreadMessages > 0)
                                <span class="absolute -top-1.5 -left-1.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-emerald-500 px-1 text-[10px] font-bold text-[#04130d]">{{ $navUnreadMessages }}</span>
                            @endif
                        </a>
                        <a href="{{ route('notifications.index') }}" title="الإشعارات" aria-label="الإشعارات" class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--shg-border)] bg-[var(--shg-surface)] text-[var(--shg-muted)] hover:border-emerald-500/50 hover:text-[var(--shg-text)] transition">
                            <x-icon name="bell" class="h-4.5 w-4.5" />
                            @if ($navUnreadNotifications > 0)
                                <span class="absolute -top-1.5 -left-1.5 inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-amber-400 px-1 text-[10px] font-bold text-[#1a1302]">{{ $navUnreadNotifications }}</span>
                            @endif
                        </a>
                    @endif

                    <div class="relative" x-data="{ menu: false }">
                        <button type="button" @click="menu = !menu" @keydown.escape.window="menu = false" class="shg-btn-ghost inline-flex items-center gap-2 rounded-xl px-2.5 py-1.5 cursor-pointer whitespace-nowrap">
                            <x-avatar :user="$navUser" size="xs" rounded="lg" />
                            <span class="max-w-[110px] truncate text-sm font-medium">{{ $navUser->name }}</span>
                            <svg class="h-4 w-4 text-[var(--shg-muted)] transition" :class="menu ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
                        </button>

                        <div x-show="menu" x-cloak @click.outside="menu = false" x-transition class="absolute left-0 mt-2 w-56 rounded-2xl border border-[var(--shg-border)] bg-[var(--shg-surface-elevated)] p-2 shadow-2xl z-50 space-y-1 text-sm">
                            <div class="px-3 py-2 border-b border-[var(--shg-border)] mb-1">
                                <p class="font-bold text-xs truncate">{{ $navUser->name }}</p>
                                <p class="text-[11px] text-[var(--shg-muted)] truncate">{{ $navUser->role->label() }}</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-[var(--shg-bg)] transition"><x-icon name="layout" />لوحة الحساب</a>
                            @if ($navUser->isClient())
                                <a href="{{ route('client.projects.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-[var(--shg-bg)] transition"><x-icon name="briefcase" />مشاريعي</a>
                            @elseif ($navUser->isFreelancer())
                                <a href="{{ route('freelancer.proposals.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-[var(--shg-bg)] transition"><x-icon name="send" />عروضي</a>
                            @endif
                            @if (! $navUser->isAdmin())
                                <a href="{{ route('assessments.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-[var(--shg-bg)] transition"><x-icon name="award" />اختبار التخصص</a>
                                <a href="{{ route('wallet.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-[var(--shg-bg)] transition"><x-icon name="wallet" />المحفظة والرصيد</a>
                                <a href="{{ route('kyc.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-[var(--shg-bg)] transition"><x-icon name="badge-check" />توثيق الهوية</a>
                            @endif
                            <a href="{{ route('settings.index') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 hover:bg-[var(--shg-bg)] transition"><x-icon name="settings" />الإعدادات</a>
                            <div class="border-t border-[var(--shg-border)] pt-1 mt-1">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-rose-300 hover:bg-rose-500/10 cursor-pointer"><x-icon name="logout" />تسجيل الخروج</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="shg-btn-ghost inline-flex items-center gap-1.5 rounded-xl px-4 py-2 whitespace-nowrap"><x-icon name="login" />دخول</a>
                    <a href="{{ route('register') }}" class="shg-btn-primary inline-flex items-center gap-1.5 rounded-xl px-4 py-2 whitespace-nowrap"><x-icon name="sparkles" />ابدأ الآن</a>
                @endauth
            </div>

            <button type="button" @click="open = !open" aria-label="فتح القائمة" class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-xl border border-[var(--shg-border)] text-[var(--shg-text)] shrink-0">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div x-show="open" x-cloak class="lg:hidden border-t border-[var(--shg-border)] bg-[var(--shg-surface)] px-4 py-4 space-y-2 text-sm">
            <a href="{{ route('projects.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="briefcase" />المشاريع</a>
            <a href="{{ route('freelancers.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="users" />المستقلون</a>
            <a href="{{ route('how-it-works') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="help" />كيف تعمل</a>
            <a href="{{ route('pricing') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="dollar" />الأسعار</a>
            <a href="{{ route('escrow') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="shield" />الضمان</a>
            <div class="border-t border-[var(--shg-border)] pt-3 space-y-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="layout" />لوحة الحساب</a>
                    @if ($navUser->isAdmin())
                        <a href="{{ route('admin.overview') }}" class="flex items-center justify-center gap-2 rounded-xl shg-btn-primary px-4 py-2 text-center"><x-icon name="layout" />لوحة الأدمن</a>
                    @else
                        <a href="{{ route('messages.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="message" />الرسائل ({{ $navUnreadMessages }})</a>
                        <a href="{{ route('notifications.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="bell" />الإشعارات ({{ $navUnreadNotifications }})</a>
                        <a href="{{ route('wallet.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="wallet" />المحفظة</a>
                        @if ($navUser->isClient())
                            <a href="{{ route('client.projects.create') }}" class="flex items-center justify-center gap-2 rounded-xl shg-btn-primary px-4 py-2 text-center"><x-icon name="plus" />انشر مشروعك</a>
                        @endif
                    @endif
                    <a href="{{ route('settings.index') }}" class="flex items-center gap-2 rounded-lg px-3 py-2 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="settings" />الإعدادات</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex w-full items-center gap-2 text-right rounded-lg px-3 py-2 text-rose-300 hover:bg-[var(--shg-surface-elevated)]"><x-icon name="logout" />تسجيل الخروج</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 rounded-xl shg-btn-ghost px-4 py-2 text-center"><x-icon name="login" />دخول</a>
                    <a href="{{ route('register') }}" class="flex items-center justify-center gap-2 rounded-xl shg-btn-primary px-4 py-2 text-center"><x-icon name="sparkles" />ابدأ الآن</a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        @if (session('status'))
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-5" x-data="{ show: true }" x-show="show" x-transition>
                <div role="status" class="flex items-start justify-between gap-3 rounded-2xl border border-emerald-500/35 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-100 shadow-lg shadow-emerald-950/20 wrap-anywhere">
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-emerald-500/20 text-emerald-300">
                            <x-icon name="check-circle" class="h-4 w-4" />
                        </span>
                        <span class="leading-relaxed">{{ session('status') }}</span>
                    </div>
                    <button type="button" @click="show = false" aria-label="إغلاق" class="text-emerald-300/70 hover:text-emerald-200 cursor-pointer shrink-0">✕</button>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-5" x-data="{ show: true }" x-show="show" x-transition>
                <div role="alert" class="flex items-start justify-between gap-3 rounded-2xl border border-rose-500/35 bg-rose-500/10 px-4 py-3 text-sm text-rose-100 shadow-lg shadow-rose-950/20 wrap-anywhere">
                    <div class="flex items-start gap-2.5">
                        <span class="mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-lg bg-rose-500/20 text-rose-300">
                            <x-icon name="info" class="h-4 w-4" />
                        </span>
                        <div class="space-y-1">
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                    </div>
                    <button type="button" @click="show = false" aria-label="إغلاق" class="text-rose-300/70 hover:text-rose-200 cursor-pointer shrink-0">✕</button>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-16 border-t border-[var(--shg-border)] bg-[var(--shg-surface)]">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="space-y-3">
                    <div class="flex items-center gap-2.5">
                        <x-logo size="sm" />
                        <span class="font-extrabold text-lg">{{ config('shagalni.name') }}</span>
                    </div>
                    <p class="text-sm text-[var(--shg-muted)] leading-relaxed">منصة عربية للعمل الحر بنظام المشاريع والصفقات المضمونة ماليًا. {{ config('shagalni.tagline') }}.</p>
                </div>

                <div>
                    <h3 class="mb-3 text-sm font-semibold text-[var(--shg-text)]">المنصة</h3>
                    <ul class="space-y-2 text-sm text-[var(--shg-muted)]">
                        <li><a href="{{ route('projects.index') }}" class="hover:text-[var(--shg-text)]">تصفّح المشاريع</a></li>
                        <li><a href="{{ route('freelancers.index') }}" class="hover:text-[var(--shg-text)]">المستقلون</a></li>
                        <li><a href="{{ route('how-it-works') }}" class="hover:text-[var(--shg-text)]">كيف تعمل شغلني</a></li>
                        <li><a href="{{ route('pricing') }}" class="hover:text-[var(--shg-text)]">الأسعار والعمولة</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="mb-3 text-sm font-semibold text-[var(--shg-text)]">الثقة والمساعدة</h3>
                    <ul class="space-y-2 text-sm text-[var(--shg-muted)]">
                        <li><a href="{{ route('escrow') }}" class="hover:text-[var(--shg-text)]">الضمان وحل النزاعات</a></li>
                        <li><a href="{{ route('faq') }}" class="hover:text-[var(--shg-text)]">الأسئلة الشائعة</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[var(--shg-text)]">من نحن</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[var(--shg-text)]">تواصل معنا</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="mb-3 text-sm font-semibold text-[var(--shg-text)]">قانوني</h3>
                    <ul class="space-y-2 text-sm text-[var(--shg-muted)]">
                        <li><a href="{{ route('terms') }}" class="hover:text-[var(--shg-text)]">الشروط والأحكام</a></li>
                        <li><a href="{{ route('privacy') }}" class="hover:text-[var(--shg-text)]">سياسة الخصوصية</a></li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col gap-2 border-t border-[var(--shg-border)] pt-6 text-xs text-[var(--shg-muted)] sm:flex-row sm:items-center sm:justify-between">
                <p>© {{ date('Y') }} {{ config('shagalni.name') }} ({{ config('shagalni.name_en') }}). جميع الحقوق محفوظة.</p>
                <p>جميع المعاملات محمية بنظام الاحتجاز المالي (Escrow) ولا نُخزّن بيانات البطاقات البنكية.</p>
            </div>
        </div>
    </footer>
</body>
</html>
