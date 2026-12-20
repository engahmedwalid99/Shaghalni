@props(['status', 'kind' => 'project'])
@php
    $map = [
        'project.pending' => ['بانتظار موافقة الإدارة', 'bg-amber-50 text-amber-800 ring-amber-200'],
        'project.approved' => ['مفتوح للعروض', 'bg-emerald-50 text-emerald-800 ring-emerald-200'],
        'project.rejected' => ['مرفوض', 'bg-red-50 text-red-700 ring-red-200'],
        'project.in_progress' => ['قيد التنفيذ', 'bg-lapis-50 text-lapis-700 ring-lapis-100'],
        'project.completed' => ['مكتمل', 'bg-ink-100 text-ink-700 ring-ink-200'],
        'proposal.pending' => ['بانتظار الرد', 'bg-amber-50 text-amber-800 ring-amber-200'],
        'proposal.accepted' => ['مقبول', 'bg-emerald-50 text-emerald-800 ring-emerald-200'],
        'proposal.rejected' => ['مرفوض', 'bg-red-50 text-red-700 ring-red-200'],
    ];
    [$label, $classes] = $map["$kind.$status"] ?? [$status, 'bg-ink-100 text-ink-700 ring-ink-200'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset $classes"]) }}>{{ $label }}</span>
