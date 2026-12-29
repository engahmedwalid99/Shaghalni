@php
    $admin = auth()->user();
    $links = [
        ['label' => 'نظرة عامة', 'route' => 'admin.overview', 'perm' => null],
        ['label' => 'مراجعة المشاريع', 'route' => 'admin.projects.index', 'perm' => 'review_projects'],
        ['label' => 'توثيق الهوية', 'route' => 'admin.kyc.index', 'perm' => 'kyc'],
        ['label' => 'طلبات السحب', 'route' => 'admin.withdrawals.index', 'perm' => 'withdrawals'],
        ['label' => 'البلاغات والدردشات', 'route' => 'admin.reports.index', 'perm' => 'reports'],
        ['label' => 'المستخدمون', 'route' => 'admin.users.index', 'perm' => 'users'],
        ['label' => 'المدفوعات والإعدادات', 'route' => 'admin.payments.index', 'perm' => 'payments'],
    ];
@endphp

<nav class="mb-6 flex flex-wrap gap-2 border-b border-[var(--shg-border)] pb-4 text-sm">
    @foreach ($links as $link)
        @if ($link['perm'] === null || $admin->hasAdminPermission($link['perm']))
            <a href="{{ route($link['route']) }}" class="rounded-xl px-3.5 py-2 border transition {{ request()->routeIs($link['route'].'*') ? 'border-emerald-500 bg-emerald-500/15 text-emerald-200 font-semibold' : 'border-[var(--shg-border)] text-[var(--shg-muted)] hover:text-[var(--shg-text)]' }}">
                {{ $link['label'] }}
            </a>
        @endif
    @endforeach
</nav>
