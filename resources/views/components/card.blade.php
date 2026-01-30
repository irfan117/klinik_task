@props(['title' => null, 'action' => null])

<div {{ $attributes->merge(['class' => 'bg-white rounded-xl border border-gray-200']) }}>
    @if($title || $action)
        <div class="px-5 py-4 border-b border-gray-200 flex items-center justify-between">
            @if($title)
                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
            @endif
            @if($action)
                <div>{{ $action }}</div>
            @endif
        </div>
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</div>