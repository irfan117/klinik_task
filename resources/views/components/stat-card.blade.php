@props(['title', 'value', 'icon' => null, 'color' => 'blue', 'trend' => null])

@php
    $colors = [
        'blue' => 'bg-blue-100 text-blue-600',
        'green' => 'bg-green-100 text-green-600',
        'yellow' => 'bg-yellow-100 text-yellow-600',
        'purple' => 'bg-purple-100 text-purple-600',
        'red' => 'bg-red-100 text-red-600',
        'pink' => 'bg-pink-100 text-pink-600',
    ];
    $colorClass = $colors[$color] ?? $colors['blue'];
@endphp

<div class="bg-white rounded-xl border border-gray-200 p-5">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm font-medium text-gray-500">{{ $title }}</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">{{ $value }}</p>
            @if($trend)
                <p class="text-xs text-green-600 mt-1">{{ $trend }}</p>
            @endif
        </div>
        @if($icon)
            <div class="p-3 rounded-xl {{ $colorClass }}">
                {{ $icon }}
            </div>
        @endif
    </div>
</div>