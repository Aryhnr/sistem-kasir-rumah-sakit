@props(['pageTitle' => ''])

<header class="sticky top-0 z-40 bg-white/80 backdrop-blur-md border-b border-slate-200">
    <div class="flex items-center justify-between h-20 px-4 sm:px-6 lg:px-8">
        <div class="flex items-center">
            <button 
                type="button"
                class="lg:hidden -ml-2 mr-4 p-2.5 rounded-xl text-slate-500 hover:text-indigo-600 hover:bg-indigo-50 transition-all focus:outline-none"
                onclick="toggleMobileSidebar()"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>

            @if($pageTitle)
                <div>
                    <h1 class="text-xl font-bold text-slate-900 tracking-tight">{{ $pageTitle }}</h1>
                    <p class="hidden sm:block text-xs text-slate-500 font-medium">Manajemen Sistem RS Delta Surya</p>
                </div>
            @endif
        </div>

        <div class="flex items-center space-x-4 sm:space-x-6">
    
            <div class="hidden md:flex items-center px-4 py-2 rounded-2xl">
                <svg class="w-4 h-4 mr-2.5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span id="current-date" class="text-sm font-semibold text-slate-600 italic leading-none">
                    {{ now()->format('d M Y, H:i') }}
                </span>
            </div>

            <div class="lg:hidden w-10 h-10 rounded-xl bg-slate-900 flex items-center justify-center text-white text-sm font-bold shadow-lg shadow-slate-900/20 ring-2 ring-white transition-transform active:scale-95">
                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
            </div>

        </div>
    </div>
</header>

<div 
    id="mobile-sidebar-overlay" 
    class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-sm lg:hidden hidden transition-opacity duration-300"
    onclick="toggleMobileSidebar()"
></div>

<aside 
    id="mobile-sidebar"
    class="fixed inset-y-0 left-0 z-50 w-72 bg-slate-900 lg:hidden transform -translate-x-full transition-transform duration-300 ease-in-out shadow-2xl"
>
    <div class="flex flex-col h-full text-slate-300">
        <div class="flex items-center justify-between h-20 px-6 border-b border-slate-800">
            <div class="flex items-center space-x-3">
                <div class="p-2 bg-indigo-500 rounded-lg shadow-lg shadow-indigo-500/30">
                    <svg class="h-6 w-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h2 class="text-xl font-bold text-white tracking-wider">RS Delta Surya<span class="text-indigo-400">.</span></h2>
            </div>
            <button 
                type="button"
                class="p-2 rounded-lg text-slate-400 hover:bg-slate-800 hover:text-white transition-colors"
                onclick="toggleMobileSidebar()"
            >
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
            @php
                $isMarketing = auth()->user()->isMarketing();
                $isCashier = auth()->user()->isCashier();
            @endphp

            @if($isMarketing)
                <div class="px-4 mb-2 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Menu Marketing</div>
                
                <a href="{{ route('marketing.dashboard') }}" 
                   class="flex items-center px-4 py-3.5 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('marketing.dashboard') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('marketing.vouchers.index') }}" 
                   class="flex items-center px-4 py-3.5 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('marketing.vouchers.*') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                    </svg>
                    Voucher Diskon
                </a>

            @elseif($isCashier)
                <div class="px-4 mb-2 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em]">Menu Kasir</div>
                
                <a href="{{ route('cashier.transactions.create') }}" 
                   class="flex items-center px-4 py-3.5 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('cashier.transactions.create') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Transaksi Baru
                </a>

                <a href="{{ route('cashier.transactions.index') }}" 
                   class="flex items-center px-4 py-3.5 text-sm font-medium rounded-xl transition-all {{ request()->routeIs('cashier.transactions.index') ? 'bg-indigo-600 text-white' : 'hover:bg-slate-800 hover:text-white' }}">
                    <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                    </svg>
                    Riwayat Transaksi
                </a>
            @endif
        </nav>

        <div class="p-6 border-t border-slate-800">
            <div class="flex items-center mb-5 p-3 rounded-2xl bg-slate-800/50">
                <div class="flex-shrink-0">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500 flex items-center justify-center text-white font-bold ring-2 ring-slate-700">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
                <div class="ml-3 overflow-hidden">
                    <p class="text-sm font-bold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[10px] text-slate-500 uppercase font-bold tracking-tight">{{ auth()->user()->role }}</p>
                </div>
            </div>
            
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center px-4 py-3 text-sm font-bold text-rose-400 bg-rose-400/5 border border-rose-400/20 rounded-xl hover:bg-rose-500 hover:text-white transition-all duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>

@push('scripts')
<script>
    function toggleMobileSidebar() {
        const sidebar = document.getElementById('mobile-sidebar');
        const overlay = document.getElementById('mobile-sidebar-overlay');
        
        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');
        
        // Prevent scroll when sidebar is open
        if (!overlay.classList.contains('hidden')) {
            document.body.style.overflow = 'hidden';
        } else {
            document.body.style.overflow = 'auto';
        }
    }

    function updateCurrentTime() {
        const dateElement = document.getElementById('current-date');
        if (dateElement) {
            const now = new Date();
            const options = { 
                day: '2-digit', 
                month: 'short', 
                year: 'numeric', 
                hour: '2-digit', 
                minute: '2-digit',
                hour12: false 
            };
            dateElement.textContent = now.toLocaleDateString('id-ID', options).replace(/\./g, ':');
        }
    }
    
    setInterval(updateCurrentTime, 60000);
    updateCurrentTime(); // Initial call
</script>
@endpush