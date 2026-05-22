@extends('employee.layouts.app')

@section('title', 'Notifications')

@section('content')
<div class="max-w-3xl mx-auto py-8 px-4">

    {{-- Header --}}
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">Notifications</h1>
            <p class="text-sm text-gray-500 mt-1">
                Stay up to date with your latest activity and updates.
            </p>
        </div>

        @if($notifications->isNotEmpty())
            <form action="{{ route('notifications.markAllRead') }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-white border border-gray-300 hover:bg-gray-50
                               text-gray-700 text-sm font-medium px-4 py-2 rounded-lg transition">
                    ✓ Mark all as read
                </button>
            </form>
        @endif
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-4 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Notifications List --}}
    @if($notifications->isEmpty())

        {{-- Empty state --}}
        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-12 text-center">
            <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-2xl">🔔</span>
            </div>
            <p class="text-gray-600 font-medium text-sm">You're all caught up!</p>
            <p class="text-gray-400 text-xs mt-1">No new notifications at the moment.</p>
        </div>

    @else

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
            <div class="divide-y divide-gray-100">

                @foreach($notifications as $notification)
                    @php
                        $isUnread = is_null($notification->read_at);
                        $data     = $notification->data;
                        $message  = $data['message']  ?? 'You have a new notification.';
                        $title    = $data['title']    ?? 'Notification';
                        $link     = $data['url']      ?? null;
                        $icon     = $data['icon']     ?? '🔔';
                    @endphp

                    <div class="flex items-start gap-4 px-5 py-4 {{ $isUnread ? 'bg-blue-50/50' : '' }} hover:bg-gray-50 transition">

                        {{-- Icon bubble --}}
                        <div class="shrink-0 w-9 h-9 rounded-full flex items-center justify-center
                                    {{ $isUnread ? 'bg-blue-100' : 'bg-gray-100' }} text-base mt-0.5">
                            {{ $icon }}
                        </div>

                        {{-- Content --}}
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-gray-900 leading-snug">
                                {{ $title }}
                            </p>
                            <p class="text-sm text-gray-600 mt-0.5 leading-snug">
                                {{ $message }}
                            </p>
                            <p class="text-xs text-gray-400 mt-1">
                                {{ $notification->created_at->diffForHumans() }}
                            </p>
                        </div>

                        {{-- Actions --}}
                        <div class="shrink-0 flex items-center gap-2">

                            @if($link)
                                <a href="{{ $link }}"
                                   class="text-xs text-blue-600 hover:text-blue-800 font-medium transition">
                                    View →
                                </a>
                            @endif

                            @if($isUnread)
                                <form action="{{ route('notifications.markRead', $notification->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            title="Mark as read"
                                            class="w-2 h-2 rounded-full bg-blue-500 hover:bg-blue-700 transition mt-0.5 block">
                                    </button>
                                </form>
                            @else
                                <span class="w-2 h-2 rounded-full bg-gray-200 block"></span>
                            @endif

                        </div>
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

    {{-- Back link --}}
    <div class="mt-6">
        <a href="{{ route('employee.dashboard') }}"
           class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition">
            ← Back to Dashboard
        </a>
    </div>

</div>
@endsection