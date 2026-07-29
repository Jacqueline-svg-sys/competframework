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
       class="fixed inset-y-0 left-0 w-72 sidebar-glass text-white flex flex-col z-50 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0 lg:h-screen">
    <div class="p-6 flex items-center justify-between shrink-0">
        <img src="{{ asset('images/lmi-logo-white.png') }}" alt="LMI Logo" class="h-20 w-auto">
        <button @click="mobileMenu = false" class="lg:hidden p-2 hover:bg-white/10 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <nav class="flex-1 min-h-0 overflow-y-auto px-4 py-1 space-y-1 flex flex-col justify-between"
         style="scrollbar-width: thin; scrollbar-color: rgba(255,255,255,0.15) transparent;">

        <style>
            aside nav::-webkit-scrollbar { width: 4px; }
            aside nav::-webkit-scrollbar-track { background: transparent; }
            aside nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 99px; }
            aside nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.3); }
        </style>

      <div class="space-y-1">

        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-1.5 mt-2">Main</p>

        <a href="{{ route('manager.home') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('manager.home') ? 'bg-white/10 text-white shadow-sm' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            <span class="font-semibold text-sm">Home</span>
        </a>

        <a href="{{ route('manager.about') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('manager.about') ? 'bg-white/10 text-white shadow-sm' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-semibold text-sm">About</span>
        </a>

        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-1.5 mt-4">My Team/Competency Module</p>
         
 <a href="{{ route('manager.dashboard') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200 {{ request()->routeIs('manager.dashboard') ? 'bg-white/10 text-white shadow-sm' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="font-semibold text-sm">Dashboard</span>
        </a>

        <a href="{{ route('manager.assessments.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.assessments.*') || request()->routeIs('manager.reports.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <span class="font-semibold text-sm">Competency Assessments</span>
        </a>

        <a href="{{ route('manager.development-plans.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.development-plans.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.347.347A3.5 3.5 0 0114.5 20h-5a3.5 3.5 0 01-2.474-1.026l-.347-.347z"/>
            </svg>
            <span class="font-semibold text-sm">Development Plans</span>
        </a>

        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-1.5 mt-4">Training and Report/Training Module</p>

        <a href="{{ route('manager.team-trainings.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.team-trainings.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s4.332.477 5.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
            </svg>
            <span class="font-semibold text-sm">Team Trainings</span>
        </a>

        <a href="{{ route('manager.training-reports.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.training-reports.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span class="font-semibold text-sm">Team Reports</span>
        </a>

         <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-1.5 mt-4">Succession Planning</p>

        <a href="{{ route('manager.successors.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.successors.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
            </svg>
            <span class="font-semibold text-sm">Succession Pipeline</span>
        </a>

        <a href="{{ route('manager.succession-development-plan.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.succession-development-plan.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.347.347A3.5 3.5 0 0114.5 20h-5a3.5 3.5 0 01-2.474-1.026l-.347-.347z"/>
            </svg>
            <span class="font-semibold text-sm">Succession Development Plan</span>
        </a>

        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-1.5 mt-4">Performance Management</p>

        <a href="{{ route('manager.performance.plans.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.performance.plans.index') || request()->routeIs('manager.performance.plans.review') || request()->routeIs('manager.performance.plans.approve') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="font-semibold text-sm">Team Performance Contracts</span>
        </a>

        <a href="{{ route('manager.performance.plans.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.performance.plans.mid-year*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span class="font-semibold text-sm">Mid-Year Reviews</span>
        </a>

        <a href="{{ route('manager.performance.plans.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.performance.plans.end-year*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z"/>
            </svg>
            <span class="font-semibold text-sm">End-Year Reviews</span>
        </a>

        <a href="{{ route('manager.performance-improvement-plans.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.performance-improvement-plans.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
            </svg>
            <span class="font-semibold text-sm">Improvement Plans</span>
        </a>

        <a href="{{ route('manager.probations.index') }}"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all {{ request()->routeIs('manager.probations.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span class="font-semibold text-sm">Probation</span>
        </a>

        @if(Auth::user()->is_manager)
            <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-1.5 mt-4">My Account</p>
            <form method="POST" action="{{ route('switch.view') }}" data-full-reload>
                @csrf
                <input type="hidden" name="mode" value="employee">
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all text-white/60 hover:text-white hover:bg-white/5">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    <span class="font-semibold text-sm">Switch to Employee View</span>
                </button>
            </form>
        @endif

      </div>
    </nav>

    <div class="p-4 shrink-0">
        <div class="p-4 bg-gradient-to-br from-[#8B0000] to-[#5C0000] rounded-2xl border border-white/10 shadow-xl">
            <p class="text-xs text-white/60 mb-1">Signed in as</p>
            <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
            <a href="{{ route('logout') }}"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
               class="mt-2.5 inline-flex text-xs text-white/50 hover:text-white transition-colors">
                Sign out &rarr;
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden" data-full-reload>@csrf</form>
        </div>
    </div>

</aside>