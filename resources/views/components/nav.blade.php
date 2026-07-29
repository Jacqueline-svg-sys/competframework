{{-- Mobile Overlay --}}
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
       class="fixed inset-y-0 left-0 w-72 sidebar-glass text-white flex flex-col z-50 transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0"
       x-data="{
           openSection: '{{
               request()->routeIs('admin.subsidiaries.*','admin.companies.*','admin.departments.*') ? 'org' :
               (request()->routeIs('admin.employees.*') ? 'employees' :
               (request()->routeIs('admin.dashboard','admin.competencies.*','admin.competency-profiles.*','admin.assessments.*') ? 'competency' :
               (request()->routeIs(
                   'admin.training-categories.*','admin.training-providers.*',
                   'admin.training-dashboard*','admin.trainings.*',
                   'admin.training-evaluations.*','admin.training-reports.*'
               ) ? 'training' :
               (request()->routeIs(
                   'admin.criticality-dimensions.*','admin.critical-roles.*',
                   'admin.successor-identification.*',
                   'admin.successors.*','admin.development-plans.*'
               ) ? 'succession' :
               (request()->routeIs('admin.performance-cycles.*','admin.performance-plans.*','admin.performance-core-values.*','admin.performance-improvement-plans.*','admin.probations.*') ? 'pms' :
               (request()->routeIs('admin.users.*') ? 'system' : 'competency'))))))
           }}'
       }">

    {{-- Logo --}}
    <div class="p-8 flex items-center justify-between flex-shrink-0">
        <img src="{{ asset('images/lmi-logo-white.png') }}" alt="LMI Logo" class="h-25 w-auto">
        <button @click="mobileMenu = false" class="lg:hidden p-2 hover:bg-white/10 rounded-full">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    </div>

    {{-- Scrollable nav --}}
    <nav class="flex-1 min-h-0 px-4 py-2 space-y-1 overflow-y-auto"
         style="scrollbar-width: thin; scrollbar-color: rgba(255,255,255,0.15) transparent;">

        <style>
            aside nav::-webkit-scrollbar { width: 4px; }
            aside nav::-webkit-scrollbar-track { background: transparent; }
            aside nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.15); border-radius: 99px; }
            aside nav::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.3); }
        </style>

        {{-- ── ORGANIZATION ── --}}
        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">Organization</p>

        <div>
            <button @click="openSection = openSection === 'org' ? '' : 'org'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200
                           {{ request()->routeIs('admin.subsidiaries.*','admin.companies.*','admin.departments.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                </svg>
                <span class="font-semibold text-sm flex-1 text-left">Organization</span>
                <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200" :class="openSection === 'org' ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div x-show="openSection === 'org'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mt-1 ml-4 pl-4 border-l border-white/10 space-y-1">

                <a href="{{ route('admin.subsidiaries.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.subsidiaries.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span class="font-medium text-sm">Subsidiary Groups</span>
                </a>

                <a href="{{ route('admin.companies.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.companies.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Subsidiary Companies</span>
                </a>

                <a href="{{ route('admin.departments.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.departments.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    <span class="font-medium text-sm">Departments</span>
                </a>
            </div>
        </div>

        {{-- ── TEAM ROSTER ── --}}
        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">Team Roster</p>

        <div>
            <button @click="openSection = openSection === 'employees' ? '' : 'employees'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200
                           {{ request()->routeIs('admin.employees.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span class="font-semibold text-sm flex-1 text-left">Employee Data</span>
                <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200" :class="openSection === 'employees' ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div x-show="openSection === 'employees'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mt-1 ml-4 pl-4 border-l border-white/10 space-y-1">

                <a href="{{ route('admin.employees.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.employees.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="font-medium text-sm">Employee Data</span>
                </a>
            </div>
        </div>

        {{-- ── COMPETENCY MODEL ── --}}
        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">Competency Module</p>

        <div>
            <button @click="openSection = openSection === 'competency' ? '' : 'competency'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200
                           {{ request()->routeIs('admin.dashboard','admin.competencies.*','admin.competency-profiles.*','admin.assessments.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                </svg>
                <span class="font-semibold text-sm flex-1 text-left">Competency Module</span>
                <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200" :class="openSection === 'competency' ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div x-show="openSection === 'competency'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mt-1 ml-4 pl-4 border-l border-white/10 space-y-1">

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span class="font-medium text-sm">Competency Dashboard</span>
                </a>

                <a href="{{ route('admin.competencies.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.competencies.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    <span class="font-medium text-sm">Competencies</span>
                </a>

                <a href="{{ route('admin.competency-profiles.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.competency-profiles.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <span class="font-medium text-sm">Competency Profile</span>
                </a>

                <a href="{{ route('admin.assessments.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.assessments.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
                    </svg>
                    <span class="font-medium text-sm">Assessment</span>
                </a>
            </div>
        </div>

        {{-- ── TRAINING MODEL ── --}}
        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">Training Module</p>

        <div>
            <button @click="openSection = openSection === 'training' ? '' : 'training'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200
                           {{ request()->routeIs(
                               'admin.training-categories.*','admin.training-providers.*',
                               'admin.training-dashboard*','admin.trainings.*',
                               'admin.training-evaluations.*','admin.training-reports.*'
                           ) ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                </svg>
                <span class="font-semibold text-sm flex-1 text-left">Training Module</span>
                <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200" :class="openSection === 'training' ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div x-show="openSection === 'training'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mt-1 ml-4 pl-4 border-l border-white/10 space-y-1">

                <a href="{{ route('admin.training-dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.training-dashboard*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Training Dashboard</span>
                </a>

                <a href="{{ route('admin.training-categories.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.training-categories.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a2 2 0 012-2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Training Categories</span>
                </a>

                <a href="{{ route('admin.training-providers.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.training-providers.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span class="font-medium text-sm">Training Providers</span>
                </a>

                <a href="{{ route('admin.trainings.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.trainings.index','admin.trainings.create','admin.trainings.show','admin.trainings.edit') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Trainings Tracker</span>
                </a>

                <a href="{{ route('admin.training-evaluations.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.training-evaluations.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                        <path d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                    </svg>
                    <span class="font-medium text-sm">Training Evaluation</span>
                </a>

                <a href="{{ route('admin.training-reports.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.training-reports.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Training Report</span>
                </a>

            </div>
        </div>

        {{-- ── CAREER DEVELOPMENT & SUCCESSION PLANNING ── --}}
        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">Career Development Module</p>

        <div>
            <button @click="openSection = openSection === 'succession' ? '' : 'succession'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200
                           {{ request()->routeIs(
                               'admin.criticality-dimensions.*','admin.critical-roles.*',
                               'admin.successor-identification.*',
                               'admin.successors.*','admin.development-plans.*'
                           ) ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                </svg>
                <span class="font-semibold text-sm flex-1 text-left">Succession Planning</span>
                <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200" :class="openSection === 'succession' ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div x-show="openSection === 'succession'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mt-1 ml-4 pl-4 border-l border-white/10 space-y-1">

                 
                <a href="{{ route('admin.criticality-dimensions.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.criticality-dimensions.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                    <span class="font-medium text-sm">Criticality Dimensions</span>
                </a>

                <a href="{{ route('admin.critical-roles.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.critical-roles.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span class="font-medium text-sm">Roles Identification</span>
                </a>

                <a href="{{ route('admin.successor-identification.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.successor-identification.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span class="font-medium text-sm">Successor Identification</span>
                </a>

                <a href="{{ route('admin.successors.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.successors.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                    </svg>
                    <span class="font-medium text-sm">Succession Pipeline</span>
                </a>

                <a href="{{ route('admin.development-plans.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.development-plans.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Development Plans</span>
                </a>

            </div>
        </div>

        {{-- ── PERFORMANCE MANAGEMENT ── --}}
        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">PMS Module</p>

        <div>
            <button @click="openSection = openSection === 'pms' ? '' : 'pms'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200
                           {{ request()->routeIs('admin.performance-cycles.*','admin.performance-plans.*','admin.performance-core-values.*','admin.performance-improvement-plans.*','admin.probations.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                </svg>
                <span class="font-semibold text-sm flex-1 text-left">PMS Module</span>
                <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200" :class="openSection === 'pms' ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div x-show="openSection === 'pms'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mt-1 ml-4 pl-4 border-l border-white/10 space-y-1">

                <a href="{{ route('admin.performance-cycles.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.performance-cycles.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Performance Cycles</span>
                </a>

                <a href="{{ route('admin.performance-core-values.edit') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.performance-core-values.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 15a3 3 0 100-6 3 3 0 000 6z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.4 15a1.65 1.65 0 00.33 1.82l.06.06a2 2 0 11-2.83 2.83l-.06-.06a1.65 1.65 0 00-1.82-.33 1.65 1.65 0 00-1 1.51V21a2 2 0 11-4 0v-.09a1.65 1.65 0 00-1-1.51 1.65 1.65 0 00-1.82.33l-.06.06a2 2 0 11-2.83-2.83l.06-.06a1.65 1.65 0 00.33-1.82 1.65 1.65 0 00-1.51-1H3a2 2 0 110-4h.09a1.65 1.65 0 001.51-1 1.65 1.65 0 00-.33-1.82l-.06-.06a2 2 0 112.83-2.83l.06.06a1.65 1.65 0 001.82.33H9a1.65 1.65 0 001-1.51V3a2 2 0 114 0v.09a1.65 1.65 0 001 1.51 1.65 1.65 0 001.82-.33l.06-.06a2 2 0 112.83 2.83l-.06.06a1.65 1.65 0 00-.33 1.82V9a1.65 1.65 0 001.51 1H21a2 2 0 110 4h-.09a1.65 1.65 0 00-1.51 1z"></path>
                    </svg>
                    <span class="font-medium text-sm">Core Values Template</span>
                </a>

                <a href="{{ route('admin.performance-plans.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.performance-plans.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium text-sm">All Performance Contracts</span>
                </a>

                <a href="{{ route('admin.performance-improvement-plans.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.performance-improvement-plans.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"></path>
                    </svg>
                    <span class="font-medium text-sm">Improvement Plans</span>
                </a>

                <a href="{{ route('admin.probations.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.probations.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="font-medium text-sm">Probation</span>
                </a>

            </div>
        </div>

        {{-- ── SYSTEM ── --}}
        <p class="px-4 text-[10px] font-black uppercase tracking-[0.2em] text-white/30 mb-2 mt-6">System</p>

        <div>
            <button @click="openSection = openSection === 'system' ? '' : 'system'"
                    class="w-full flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200
                           {{ request()->routeIs('admin.users.*') ? 'bg-white/10 text-white' : 'text-white/60 hover:text-white hover:bg-white/5' }}">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                <span class="font-semibold text-sm flex-1 text-left">System Users</span>
                <svg class="w-4 h-4 flex-shrink-0 transition-transform duration-200" :class="openSection === 'system' ? 'rotate-180' : ''"
                     fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>
            <div x-show="openSection === 'system'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-2"
                 class="mt-1 ml-4 pl-4 border-l border-white/10 space-y-1">

                <a href="{{ route('admin.users.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-xl transition-all duration-200
                          {{ request()->routeIs('admin.users.*') ? 'bg-white/10 text-white' : 'text-white/50 hover:text-white hover:bg-white/5' }}">
                    <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    </svg>
                    <span class="font-medium text-sm">User Access</span>
                </a>
            </div>
        </div>

        <div class="h-4"></div>

    </nav>

    {{-- Side Panel Footer --}}
    <div class="p-6 flex-shrink-0">
        <div class="p-5 bg-gradient-to-br from-[#8B0000] to-[#5C0000] rounded-3xl border border-white/10 shadow-xl">
        </div>
    </div>

</aside>