{{--
    Notification Bell Component
    ===========================
    Drop this anywhere inside your navbar/header:
        @include('components.notification-bell')

    Requires: Alpine.js (already in your layout via x-data on <body>)

    Each notification's data array should include:
        'title'       => 'Assessment Results Ready',
        'message'     => 'Your competency assessment scores have been submitted by Nicole Quartey.',
        'action_url'  => '/results/123',   // optional
        'action_text' => 'View Results',   // optional, defaults to 'View'
--}}

@auth
<div class="relative" x-data="{ open: false }" @click.outside="open = false">

    {{-- Bell Button --}}
    <button @click="open = !open"
            class="relative p-2 text-gray-500 hover:text-[#8B0000] transition-colors rounded-xl hover:bg-gray-100 focus:outline-none">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
        </svg>

        {{-- Unread count badge --}}
        @php $unreadCount = auth()->user()->unreadNotifications->count(); @endphp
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