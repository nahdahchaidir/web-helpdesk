@props(['status'])
@php
$styles = [
    'blue'  => 'bg-blue-50 text-blue-700 ring-blue-200/80',
    'amber' => 'bg-amber-50 text-amber-700 ring-amber-200/80',
    'green' => 'bg-emerald-50 text-emerald-700 ring-emerald-200/80',
    'slate' => 'bg-slate-100 text-slate-600 ring-slate-200/80',
];
$dots = [
    'blue'  => 'bg-blue-500',
    'amber' => 'bg-amber-500',
    'green' => 'bg-emerald-500',
    'slate' => 'bg-slate-400',
];
$style = $styles[$status->color] ?? $styles['slate'];
$dot   = $dots[$status->color] ?? $dots['slate'];
@endphp
<span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset {{ $style }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $dot }}"></span>
    {{ $status->name }}
</span>
