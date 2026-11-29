@props(['status'])
@php
$map = ['blue' => 'bg-blue-50 text-blue-700 ring-blue-200', 'amber' => 'bg-amber-50 text-amber-700 ring-amber-200',
        'green' => 'bg-emerald-50 text-emerald-700 ring-emerald-200', 'slate' => 'bg-slate-100 text-slate-600 ring-slate-200'];
@endphp
<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium ring-1 ring-inset {{ $map[$status->color] ?? $map['slate'] }}">{{ $status->name }}</span>
