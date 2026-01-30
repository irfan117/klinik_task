<aside id="logo-sidebar"
    class="fixed top-0 left-0 z-40 w-64 h-screen pt-20 transition-transform -translate-x-full bg-white border-r border-gray-200 sm:translate-x-0"
    aria-label="Sidebar">
    <div class="h-full px-3 pb-4 overflow-y-auto bg-white">
        <ul class="space-y-1 font-medium">
            <li>
                <a href="{{ route('dashboard') }}"
                    class="flex items-center p-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-primary-50 text-primary-600 shadow-sm' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icons.squares
                        class="w-5 h-5 {{ request()->routeIs('dashboard') ? 'text-primary-600' : 'text-gray-500' }}" />
                    <span class="ms-3 font-medium">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="{{ route('pasien.index') }}"
                    class="flex items-center p-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('pasien.*') ? 'bg-primary-50 text-primary-600 shadow-sm' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icons.users
                        class="w-5 h-5 {{ request()->routeIs('pasien.*') ? 'text-primary-600' : 'text-gray-500' }}" />
                    <span class="ms-3 font-medium">Pasien</span>
                </a>
            </li>
            <li>
                <a href="{{ route('antrian.index') }}"
                    class="flex items-center p-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('antrian.*') ? 'bg-primary-50 text-primary-600 shadow-sm' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icons.clipboard
                        class="w-5 h-5 {{ request()->routeIs('antrian.*') ? 'text-primary-600' : 'text-gray-500' }}" />
                    <span class="ms-3 font-medium">Antrian</span>
                </a>
            </li>
            <li>
                <a href="{{ route('rekam-medis.index') }}"
                    class="flex items-center p-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('rekam-medis.*') ? 'bg-primary-50 text-primary-600 shadow-sm' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icons.document
                        class="w-5 h-5 {{ request()->routeIs('rekam-medis.*') ? 'text-primary-600' : 'text-gray-500' }}" />
                    <span class="ms-3 font-medium">Rekam Medis</span>
                </a>
            </li>
            <li>
                <a href="{{ route('obat.index') }}"
                    class="flex items-center p-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('obat.*') ? 'bg-primary-50 text-primary-600 shadow-sm' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icons.beaker
                        class="w-5 h-5 {{ request()->routeIs('obat.*') ? 'text-primary-600' : 'text-gray-500' }}" />
                    <span class="ms-3 font-medium">Obat</span>
                </a>
            </li>
            <li>
                <a href="{{ route('resep.index') }}"
                    class="flex items-center p-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('resep.*') ? 'bg-primary-50 text-primary-600 shadow-sm' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icons.duplicate
                        class="w-5 h-5 {{ request()->routeIs('resep.*') ? 'text-primary-600' : 'text-gray-500' }}" />
                    <span class="ms-3 font-medium">Resep</span>
                </a>
            </li>
            <li>
                <a href="{{ route('pembayaran.index') }}"
                    class="flex items-center p-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('pembayaran.*') ? 'bg-primary-50 text-primary-600 shadow-sm' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icons.credit-card
                        class="w-5 h-5 {{ request()->routeIs('pembayaran.*') ? 'text-primary-600' : 'text-gray-500' }}" />
                    <span class="ms-3 font-medium">Pembayaran</span>
                </a>
            </li>
            <li>
                <a href="{{ route('user.index') }}"
                    class="flex items-center p-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('user.*') ? 'bg-primary-50 text-primary-600 shadow-sm' : 'text-gray-700 hover:bg-gray-100' }}">
                    <x-icons.user-group
                        class="w-5 h-5 {{ request()->routeIs('user.*') ? 'text-primary-600' : 'text-gray-500' }}" />
                    <span class="ms-3 font-medium">User</span>
                </a>
            </li>
        </ul>
    </div>
</aside>