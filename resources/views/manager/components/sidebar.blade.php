<div x-show="mobileMenu"
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @click="mobileMenu = false"
     class="fixed inset-0 bg-black/20 backdrop-blur-sm z-40 lg:hidden"></div>

<aside :class="[mobileMenu ? 'translate-x-0' : '-translate-x-full', sidebarOpen ? 'lg:flex' : 'lg:hidden']"
       class="fixed inset-y-0 left-0 w-72 sidebar-glass text-white flex flex-col z-50 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0">

    <div class="p-8 flex items-center justify-between">
        <img src="{{ asset('images/lmi-logo-white.png') }}" alt="LMI Logo" class="h-25 w-auto">
        <button @click="mobileMenu = false" class="lg:hidden p-2 hover:bg-white/10 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <nav class="min-h-0 flex-1 px-4 py-2 space-y-1 overflow-y-auto custom-scrollbar">

        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-4">Main</p>

        <a href="{{ route('manager.home') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('manager.home') ? 'bg-white/10 text-white shadow-sm' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="font-semibold text-sm">Home</span>
        </a>

        <a href="{{ route('manager.about') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('manager.about') ? 'bg-white/10 text-white shadow-sm' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-semibold text-sm">About</span>
        </a>

        <a href="{{ route('manager.dashboard') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ request()->routeIs('manager.dashboard') ? 'bg-white/10 text-white shadow-sm' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="font-semibold text-sm">Dashboard</span>
        </a>

        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">My Team</p>

        <a href="{{ route('manager.assessments.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('manager.assessments.*') || request()->routeIs('manager.reports.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <span class="font-semibold text-sm">Competency Assessments</span>
        </a>

        {{-- ── AI Course Recommendations (NEW) ──────────────── --}}
        <a href="{{ route('manager.course-recommendations.index') }}"
           class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all {{ request()->routeIs('manager.course-recommendations.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.347.347A3.5 3.5 0 0114.5 20h-5a3.5 3.5 0 01-2.474-1.026l-.347-.347z"/>
            </svg>
            <span class="font-semibold text-sm">AI Course Recommendations</span>
        </a>

        @if(Auth::user()->is_manager)
            <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">My Account</p>
            <form method="POST" action="{{ route('switch.view') }}">
                @csrf
                <input type="hidden" name="mode" value="employee">
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all text-white/60 hover:text-white hover:bg-white/5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="font-semibold text-sm">Switch to Employee View</span>
                </button>
            </form>
        @endif

    </nav>

    <div class="p-6">
        <div class="p-5 bg-gradient-to-br from-[#8B0000] to-[#5C0000] rounded-3xl border border-white/10 shadow-xl">
            <p class="text-xs text-white/60 mb-1">Signed in as</p>
            <p class="text-sm font-bold text-white">{{ Auth::user()->name }}</p>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="mt-3 inline-flex text-xs text-white/50 hover:text-white transition-colors">
                Sign out &rarr;
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">@csrf</form>
        </div>
    </div>

</aside>