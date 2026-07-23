<header class="h-20 glass-panel flex items-center justify-between px-4 lg:px-8 sticky top-0 z-30 shrink-0">
    <div class="flex items-center gap-4">
        {{-- Mobile menu button --}}
        <button @click="mobileMenu = true" class="lg:hidden p-2 text-gray-600 hover:bg-gray-100 rounded-xl">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
        </button>

        {{-- Desktop sidebar toggle button --}}
        <button @click="sidebarOpen = !sidebarOpen"
                class="hidden lg:flex p-2 text-gray-600 hover:bg-gray-100 rounded-xl transition-colors"
                :title="sidebarOpen ? 'Hide sidebar' : 'Show sidebar'">
            <svg x-show="sidebarOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11 19l-7-7 7-7M4 12h16"/>
            </svg>
            <svg x-show="!sidebarOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M20 12H4"/>
            </svg>
        </button>

        <h2 class="text-lg lg:text-xl font-semibold text-gray-800 tracking-tight">LMI Elevate360</h2>
    </div>

    <div class="flex items-center gap-2 lg:gap-4">

        {{-- Fullscreen Button --}}
        <button onclick="toggleFullscreen()" class="p-2 hover:bg-gray-100 rounded-xl transition-all text-gray-500 hover:text-gray-800" title="Toggle Fullscreen">
            <svg id="fs-expand" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
            </svg>
            <svg id="fs-compress" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 9V4m0 0H4m5 0L3 10m12-1V4m0 0h5m-5 0l6 5M9 15v5m0 0H4m5 0l-6-5m12 5v-5m0 5h5m-5 0l6-5"></path>
            </svg>
        </button>

        {{-- Notification Bell --}}
        @auth
        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
        <div class="relative" x-data="{ open: false }" @click.outside="open = false">

            <button @click="open = !open"
                    class="relative p-2 text-gray-500 hover:text-[#8B0000] transition-colors rounded-xl hover:bg-gray-100 focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if($unreadCount > 0)
                    <span class="absolute -top-0.5 -right-0.5 min-w-[16px] h-4 bg-[#8B0000] text-white text-[9px] font-black rounded-full flex items-center justify-center px-0.5">
                        {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                    </span>
                @endif
            </button>

            {{-- Dropdown Panel --}}
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-150"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-100"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                 class="absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden"
                 style="display: none;">

                {{-- Header --}}
                <div class="flex items-center justify-between px-4 py-3 border-b border-gray-100">
                    <h3 class="text-xs font-black text-gray-800 uppercase tracking-widest">Notifications</h3>
                    @if($unreadCount > 0)
                        <form action="{{ route('notifications.markAllRead') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="text-[10px] font-bold text-[#8B0000] hover:text-[#5C0000] uppercase tracking-wider transition-colors">
                                Mark all read
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Notification List --}}
                <div class="max-h-80 overflow-y-auto divide-y divide-gray-50">
                    @forelse(auth()->user()->notifications()->latest()->take(10)->get() as $notification)
                        <div class="flex items-start gap-3 px-4 py-3 {{ $notification->read_at ? 'bg-white' : 'bg-[#8B0000]/[0.03]' }} hover:bg-gray-50 transition-colors">

                            {{-- Icon --}}
                            <div class="w-8 h-8 rounded-xl shrink-0 mt-0.5 flex items-center justify-center
                                        {{ $notification->read_at ? 'bg-gray-100 text-gray-400' : 'bg-[#8B0000]/10 text-[#8B0000]' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>

                            {{-- Content --}}
                            <div class="flex-1 min-w-0">
                                <p class="text-xs font-bold text-gray-800 leading-snug">
                                    {{ $notification->data['title'] ?? 'Notification' }}
                                </p>
                                <p class="text-[11px] text-gray-500 mt-0.5 leading-snug">
                                    {{ $notification->data['message'] ?? '' }}
                                </p>
                                <div class="flex items-center gap-3 mt-1.5">
                                    <span class="text-[10px] text-gray-400">
                                        {{ $notification->created_at->diffForHumans() }}
                                    </span>
                                    @if(isset($notification->data['action_url']))
                                        <a href="{{ route('notifications.markRead', $notification->id) }}"
                                           class="text-[10px] font-bold text-[#8B0000] hover:text-[#5C0000] uppercase tracking-wider transition-colors">
                                            {{ $notification->data['action_text'] ?? 'View' }} →
                                        </a>
                                    @endif
                                </div>
                            </div>

                            {{-- Unread dot --}}
                            @if(!$notification->read_at)
                                <div class="w-2 h-2 bg-[#8B0000] rounded-full shrink-0 mt-2"></div>
                            @endif
                        </div>
                    @empty
                        <div class="px-4 py-10 text-center">
                            <div class="w-10 h-10 bg-gray-50 rounded-2xl flex items-center justify-center mx-auto mb-3">
                                <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                                </svg>
                            </div>
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-widest">No notifications yet</p>
                        </div>
                    @endforelse
                </div>

                {{-- View All Footer --}}
                <div class="px-4 py-3 border-t border-gray-100 text-center">
                    <a href="{{ route('notifications.index') }}"
                       class="text-[10px] font-black text-[#8B0000] uppercase tracking-widest hover:text-[#5C0000] transition-colors">
                        View All Notifications
                    </a>
                </div>
            </div>
        </div>
        @endauth

        {{-- Profile Dropdown --}}
        <div class="relative" @click.away="profileMenu = false">
            <button @click="profileMenu = !profileMenu" class="flex items-center gap-3 p-1 pr-3 hover:bg-gray-100 rounded-2xl transition-all border border-transparent hover:border-gray-200">
                <div class="h-9 w-9 rounded-xl bg-gradient-to-tr from-[#8B0000] to-[#C41E1E] flex items-center justify-center text-white font-bold shadow-md uppercase">
                    {{ substr(Auth::user()->name, 0, 2) }}
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                   <p class="text-[11px] text-gray-500">
    {{ Auth::user()->is_manager ? 'Manager' : ucfirst(Auth::user()->role) }}
</p>
                </div>
                <svg class="w-4 h-4 text-gray-400 hidden sm:block transition-transform duration-200" :class="profileMenu ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
            </button>

            <div x-show="profileMenu"
                 x-cloak
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 class="absolute right-0 mt-3 w-64 glass-panel rounded-3xl shadow-2xl py-3 border border-white z-50">

                <div class="px-5 py-3 border-b border-gray-100">
                    <p class="text-xs font-semibold text-[#8B0000] uppercase tracking-wider">Signed in as</p>
                    <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->email }}</p>
                </div>

                <div class="p-2 border-t border-gray-100">
                    <form method="POST" action="{{ route('logout') }}" data-full-reload>
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-[#C41E1E] font-semibold hover:bg-red-50 rounded-xl transition-colors text-left">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>

    </div>
</header>