<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'Manager Dashboard') — LMI Holdings</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body { font-family: 'Inter', sans-serif; background: #f4f5f7; }
    .main-area { flex: 1; min-width: 0; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
    .topbar-right { display: flex; align-items: center; gap: 12px; }
    .content { flex: 1; overflow-y: auto; padding: 32px; }
</style>
</head>
<body>
    <div x-data="{ sidebarOpen: true, mobileMenu: false }" class="flex h-screen overflow-hidden">

        @include('manager.components.sidebar')

        <div class="main-area">
           <header style="background:#fff; border-bottom:1px solid #e8e9eb; border-left:4px solid #8B0000; padding:0 28px; height:64px; display:flex; align-items:center; justify-content:space-between; flex-shrink:0;">

    <span style="font-size:15px; font-weight:600; color:#1a1d23;">
        @yield('title', 'Dashboard')
    </span>

    <div class="topbar-right">

        {{-- Notifications Bell --}}
        @auth
        @php $unread = auth()->user()->unreadNotifications; @endphp
        <div x-data="{ open: false }" class="relative">
            <button @click="open = !open"
                    class="relative p-2.5 rounded-full hover:bg-gray-100 transition-colors"
                    style="border:1px solid #e8e9eb; background:none; cursor:pointer;">
                <svg class="w-5 h-5" fill="none" stroke="#4b5563" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.437L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
                @if($unread->count() > 0)
                <span class="absolute -top-1 -right-1 text-white text-[10px] font-bold rounded-full h-4 w-4 flex items-center justify-center"
                      style="background:#8B0000;">
                    {{ $unread->count() > 9 ? '9+' : $unread->count() }}
                </span>
                @endif
            </button>

            {{-- Dropdown panel --}}
            <div x-show="open"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 -translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 -translate-y-1"
                 @click.outside="open = false"
                 class="absolute right-0 top-full mt-2 w-80 bg-white rounded-2xl shadow-2xl z-50 overflow-hidden border border-gray-100">

                <div class="px-4 py-3 border-b flex items-center justify-between">
                    <span class="font-semibold text-sm text-gray-800">Notifications</span>
                    @if($unread->count() > 0)
                    <form method="POST" action="{{ route('notifications.markAllRead') }}">
                        @csrf
                        <button class="text-xs hover:underline font-medium" style="color:#8B0000;">Mark all read</button>
                    </form>
                    @endif
                </div>

                @if($unread->count() === 0)
                <div class="px-4 py-8 text-center">
                    <svg class="w-8 h-8 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.437L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <p class="text-sm text-gray-400">No new notifications</p>
                </div>
                @else
                <ul class="divide-y max-h-72 overflow-y-auto">
                    @foreach($unread as $notification)
                    <li>
                        <a href="{{ $notification->data['url'] ?? '#' }}"
                           class="flex gap-3 px-4 py-3 hover:bg-gray-50 transition-colors"
                           onclick="fetch('{{ route('notifications.markRead', $notification->id) }}', {
                               method: 'POST',
                               headers: {
                                   'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                   'Content-Type': 'application/json'
                               }
                           })">
                            <div class="mt-0.5 h-2 w-2 rounded-full flex-shrink-0" style="background:#8B0000;"></div>
                            <div>
                                <p class="text-sm font-semibold text-gray-800">{{ $notification->data['title'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5 leading-relaxed">{{ $notification->data['message'] }}</p>
                                <p class="text-[10px] text-gray-400 mt-1">{{ $notification->created_at->diffForHumans() }}</p>
                            </div>
                        </a>
                    </li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
        @endauth

    </div>
</header>

            <div class="content">
                @yield('content')
            </div>
        </div>

    </div>
</body>
</html>