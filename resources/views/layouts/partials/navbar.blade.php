{{-- ============================================ --}}
{{-- NAVBAR - Zona Atas (Fixed) --}}
{{-- ============================================ --}}
<nav class="fixed top-0 left-0 right-0 z-50 h-16 bg-white border-b border-gray-200">
    <div class="h-full px-4 flex items-center justify-between">

        {{-- Left: Logo & Mobile Toggle --}}
        <div class="flex items-center gap-3">
            {{-- Mobile menu button --}}
            <button type="button" class="sm:hidden p-2 text-gray-500 rounded-lg hover:bg-gray-100">
                <x-icons.menu class="w-6 h-6" />
            </button>

            {{-- Logo --}}
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="w-9 h-9 bg-primary-600 rounded-lg flex items-center justify-center">
                    <x-icons.heart class="w-5 h-5 text-white" />
                </div>
                <span class="text-xl font-bold text-gray-900">Klinik<span class="text-primary-600">Pro</span></span>
            </a>
        </div>

        {{-- Right: User Menu --}}
        <div class="flex items-center gap-3">
            {{-- Notifications --}}
            <button class="relative p-2 text-gray-500 hover:bg-gray-100 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9">
                    </path>
                </svg>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            {{-- User --}}
            <div class="flex items-center gap-2 p-1.5 rounded-lg hover:bg-gray-100 cursor-pointer">
                <img class="w-8 h-8 rounded-full"
                    src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name ?? 'User') }}&background=dbeafe&color=2563eb&bold=true"
                    alt="Avatar">
                <div class="hidden md:block">
                    <p class="text-sm font-medium text-gray-900">{{ Auth::user()->name ?? 'User' }}</p>
                </div>
            </div>
        </div>

    </div>
</nav>