{{-- ============================================ --}}
{{-- SIDEBAR - Zona Kiri (Fixed) --}}
{{-- ============================================ --}}
<aside class="fixed top-16 left-0 z-40 w-64 h-[calc(100vh-4rem)] bg-white border-r border-gray-200 hidden sm:block">
    <div class="h-full px-4 py-6 overflow-y-auto">

        {{-- Menu Utama --}}
        <nav class="space-y-1">
            <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                <x-icons.squares class="w-5 h-5" />
                <span>Dashboard</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('pasien.index')" :active="request()->routeIs('pasien.*')">
                <x-icons.users class="w-5 h-5" />
                <span>Pasien</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('antrian.index')" :active="request()->routeIs('antrian.*')">
                <x-icons.clipboard class="w-5 h-5" />
                <span>Antrian</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('rekam-medis.index')" :active="request()->routeIs('rekam-medis.*')">
                <x-icons.document class="w-5 h-5" />
                <span>Rekam Medis</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('obat.index')" :active="request()->routeIs('obat.*')">
                <x-icons.beaker class="w-5 h-5" />
                <span>Obat</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('resep.index')" :active="request()->routeIs('resep.*')">
                <x-icons.duplicate class="w-5 h-5" />
                <span>Resep</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('pembayaran.index')" :active="request()->routeIs('pembayaran.*')">
                <x-icons.credit-card class="w-5 h-5" />
                <span>Pembayaran</span>
            </x-sidebar-link>

            <x-sidebar-link :href="route('user.index')" :active="request()->routeIs('user.*')">
                <x-icons.user-group class="w-5 h-5" />
                <span>User</span>
            </x-sidebar-link>
        </nav>

    </div>
</aside>