{{-- resources/views/components/navbar.blade.php --}}
<nav class="bg-white rounded-xl shadow-lg border-b border-gray-200">
    <div class="max-w-full mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <a href="{{ route('admin.stok.dashboard') }}"
                        class="text-2xl font-bold text-indigo-600 flex items-center">
                        <img src="{{ asset('logo.png') }}" alt="logo" class="w-10">
                        <span class="font-tiktoksans text-lg uppercase text-gray-700">DISPERINDAG</span>
                    </a>
                </div>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:block">
                <div class="ml-10 flex items-baseline space-x-4">
                    <a href="{{ route('admin.stok.dashboard') }}"
                        class="menu-item {{ request()->routeIs('admin.stok.dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }} px-4 py-2 rounded-md text-sm font-medium transition-all duration-200">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.stok.index') }}"
                        class="menu-item {{ request()->routeIs('admin.stok.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }} px-4 py-2 rounded-md text-sm font-medium transition-all duration-200">
                        Data Stok
                    </a>
                    <a href="{{ route('admin.stok.laporan') }}"
                        class="menu-item {{ request()->routeIs('admin.laporan.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }} px-4 py-2 rounded-md text-sm font-medium transition-all duration-200">
                        Laporan
                    </a>
                    <a href="{{ route('admin.distributor.index') }}"
                        class="menu-item {{ request()->routeIs('admin.distrbutor.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }} px-4 py-2 rounded-md text-sm font-medium transition-all duration-200">
                        Distributor
                    </a>
                </div>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button id="mobile-menu-button"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-indigo-500 transition-colors duration-200">
                    <span class="sr-only">Buka menu utama</span>
                    <!-- Hamburger icon -->
                    <svg id="hamburger-icon" class="block h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <!-- Close icon -->
                    <svg id="close-icon" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobile-menu" class="md:hidden hidden transition-all duration-300 ease-in-out overflow-hidden">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3 bg-white border-t border-gray-200">
            <a href="{{ route('admin.stok.dashboard') }}"
                class="mobile-menu-item {{ request()->routeIs('dashboard') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }} block px-3 py-2 rounded-md text-base font-medium transition-colors duration-200">
                Dashboard
            </a>
            <a href="{{ route('admin.stok.index') }}"
                class="mobile-menu-item {{ request()->routeIs('admin.stok.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }} block px-3 py-2 rounded-md text-base font-medium transition-colors duration-200">
                Data Stok
            </a>
            <a href="{{ route('admin.stok.laporan') }}"
                class="mobile-menu-item {{ request()->routeIs('admin.laporan.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }} block px-3 py-2 rounded-md text-base font-medium transition-colors duration-200">
                Laporan
            </a>
            <a href="{{ route('admin.distributor.index') }}"
                class="mobile-menu-item {{ request()->routeIs('admin.distributor.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-indigo-50 hover:text-indigo-600' }} block px-3 py-2 rounded-md text-base font-medium transition-colors duration-200">
                Distributor
            </a>
        </div>
    </div>
</nav>

<style>
    /* Custom animation untuk smooth transition */
    .menu-item:hover {
        transform: translateY(-2px);
    }
</style>

<script>
    // Mobile menu toggle functionality
    document.addEventListener('DOMContentLoaded', function () {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const mobileMenu = document.getElementById('mobile-menu');
        const hamburgerIcon = document.getElementById('hamburger-icon');
        const closeIcon = document.getElementById('close-icon');

        let isMobileMenuOpen = false;

        if (mobileMenuButton) {
            mobileMenuButton.addEventListener('click', function () {
                isMobileMenuOpen = !isMobileMenuOpen;

                if (isMobileMenuOpen) {
                    // Show mobile menu
                    mobileMenu.classList.remove('hidden');
                    hamburgerIcon.classList.add('hidden');
                    closeIcon.classList.remove('hidden');

                    // Add slide-down animation
                    setTimeout(() => {
                        mobileMenu.style.maxHeight = mobileMenu.scrollHeight + 'px';
                    }, 10);
                } else {
                    // Hide mobile menu
                    hamburgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                    mobileMenu.style.maxHeight = '0';

                    // Hide after animation completes
                    setTimeout(() => {
                        if (!isMobileMenuOpen) {
                            mobileMenu.classList.add('hidden');
                        }
                    }, 300);
                }
            });

            // Close mobile menu when clicking outside
            document.addEventListener('click', function (event) {
                if (isMobileMenuOpen && !mobileMenuButton.contains(event.target) && !mobileMenu.contains(event.target)) {
                    isMobileMenuOpen = false;
                    hamburgerIcon.classList.remove('hidden');
                    closeIcon.classList.add('hidden');
                    mobileMenu.style.maxHeight = '0';

                    setTimeout(() => {
                        if (!isMobileMenuOpen) {
                            mobileMenu.classList.add('hidden');
                        }
                    }, 300);
                }
            });
        }
    });
</script>