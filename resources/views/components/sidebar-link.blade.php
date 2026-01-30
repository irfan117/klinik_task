@props(['href', 'active' => false])

<a href="{{ $href }}" {{ $attributes->merge([
    'class' => 'flex items-center gap-3 px-3 py-2.5 rounded-lg font-medium transition-colors ' .
        ($active
            ? 'bg-primary-50 text-primary-600'
            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900')
]) }}>
    {{ $slot }}
</a>