<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @php
        $role = Auth::user()->role;
        $accent = $role === 'employee' ? '#7a1020' : '#8B0000';
    @endphp

    @if ($role === 'admin')
        @include('components.nav')
    @elseif ($role === 'manager')
        @include('manager.components.sidebar')
    @else
        @include('employee.components.sidebar')
    @endif

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] rounded-full blur-[120px] pointer-events-none" style="background: {{ $accent }}0D;"></div>

        @include('components.header')

        <div class="p-4 lg:p-8">
            <div class="max-w-3xl mx-auto w-full">

                {{-- Header --}}
                <div class="flex items-center justify-between mb-6 flex-wrap gap-3">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Notifications</h1>
                        <p class="text-sm text-gray-500 mt-1">
                            Stay up to date with your latest activity and updates.
                        </p>
                    </div>

                    @if($notifications->isNotEmpty())
                        <form action="{{ route('notifications.markAllRead') }}" method="POST">
                            @csrf
                            <button type="submit"
                                    class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50
                                           text-gray-700 text-sm font-medium px-4 py-2 rounded-xl transition">
                                Mark all as read
                            </button>
                        </form>
                    @endif
                </div>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-xl px-4 py-3 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Notifications List --}}
                @if($notifications->isEmpty())

                    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm p-12 text-center">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4" style="background: {{ $accent }}1A;">
                            <svg class="w-6 h-6" style="color: {{ $accent }};" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <p class="text-gray-600 font-medium text-sm">You're all caught up!</p>
                        <p class="text-gray-400 text-xs mt-1">No notifications yet.</p>
                    </div>

                @else

                    <div class="bg-white border border-gray-100 rounded-2xl shadow-sm overflow-hidden">
                        <div class="divide-y divide-gray-100">

                            @foreach($notifications as $notification)
                                @php
                                    $isUnread = is_null($notification->read_at);
                                    $data       = $notification->data;
                                    $title      = $data['title'] ?? 'Notification';
                                    $message    = $data['message'] ?? '';
                                    $actionUrl  = $data['action_url'] ?? null;
                                    $actionText = $data['action_text'] ?? 'View';
                                @endphp

                                <div class="flex items-start gap-3 px-5 py-4 {{ $isUnread ? '' : 'bg-white' }} hover:bg-gray-50 transition-colors" @if($isUnread) style="background: {{ $accent }}08;" @endif>

                                    {{-- Icon --}}
                                    <div class="w-9 h-9 rounded-xl shrink-0 mt-0.5 flex items-center justify-center {{ $isUnread ? '' : 'bg-gray-100 text-gray-400' }}"
                                         @if($isUnread) style="background: {{ $accent }}1A; color: {{ $accent }};" @endif>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>

                                    {{-- Content --}}
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-bold text-gray-900 leading-snug">{{ $title }}</p>
                                        <p class="text-sm text-gray-600 mt-0.5 leading-snug">{{ $message }}</p>
                                        <div class="flex items-center gap-3 mt-1.5">
                                            <span class="text-xs text-gray-400">{{ $notification->created_at->diffForHumans() }}</span>
                                            @if($actionUrl)
                                                <a href="{{ route('notifications.markRead', $notification->id) }}"
                                                   class="text-xs font-bold uppercase tracking-wide transition-colors"
                                                   style="color: {{ $accent }};">
                                                    {{ $actionText }} →
                                                </a>
                                            @endif
                                        </div>
                                    </div>

                                    {{-- Unread indicator / mark-as-read --}}
                                    @if($isUnread)
                                        <form action="{{ route('ajax.notifications.markRead', $notification->id) }}" method="POST" data-full-reload>
                                            @csrf
                                            <button type="submit"
                                                    title="Mark as read"
                                                    class="w-2.5 h-2.5 rounded-full block mt-2 shrink-0"
                                                    style="background: {{ $accent }};">
                                            </button>
                                        </form>
                                    @else
                                        <span class="w-2.5 h-2.5 rounded-full bg-gray-200 block mt-2 shrink-0"></span>
                                    @endif
                                </div>
                            @endforeach

                        </div>
                    </div>

                    {{-- Pagination --}}
                    @if($notifications->hasPages())
                        <div class="mt-6">
                            {{ $notifications->links() }}
                        </div>
                    @endif

                @endif

            </div>
        </div>
    </main>
</body>
</html>
