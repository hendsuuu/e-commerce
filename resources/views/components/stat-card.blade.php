@props(['title', 'value', 'icon' => null, 'color' => 'indigo'])

@php
$colorClasses = [
    'indigo' => 'bg-indigo-50 text-indigo-600',
    'green' => 'bg-green-50 text-green-600',
    'amber' => 'bg-amber-50 text-amber-600',
    'rose' => 'bg-rose-50 text-rose-600',
];
@endphp

<div class="bg-white rounded-xl border border-gray-200 p-6">
    <div class="flex items-center gap-4">
        @if($icon)
        <div class="p-3 rounded-xl {{ $colorClasses[$color] ?? $colorClasses['indigo'] }}">
            {!! $icon !!}
        </div>
        @endif
        <div>
            <p class="text-sm text-gray-500">{{ $title }}</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $value }}</p>
        </div>
    </div>
</div>
