{{--
    employee/components/bottom-nav.blade.php
    Mobile bottom navigation — 4 primary destinations.
    Matches the same routes as sidebar-nav.blade.php.
--}}

@php
$nav = [
    ['route' => 'employee.dashboard',   'label' => 'Home',        'icon' => 'home'],
    ['route' => 'employee.assessments', 'label' => 'Assessments', 'icon' => 'chart'],
   // ['route' => 'employee.profile',     'label' => 'Profile',     'icon' => 'user'],
   // ['route' => 'employee.documents',   'label' => 'Documents',   'icon' => 'folder'],
];
@endphp

@foreach($nav as $item)
    @php $active = request()->routeIs($item['route'] . '*'); @endphp
    <a href="{{ route($item['route']) }}"
       class="flex-1 flex flex-col items-center justify-center gap-1 text-center transition-colors
              {{ $active ? 'text-[#8B0000]' : 'text-gray-400 hover:text-gray-700' }}">

        @if($item['icon'] === 'home')
            <svg class="w-5 h-5" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
        @elseif($item['icon'] === 'chart')
            <svg class="w-5 h-5" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        @elseif($item['icon'] === 'user')
            <svg class="w-5 h-5" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        @elseif($item['icon'] === 'folder')
            <svg class="w-5 h-5" fill="{{ $active ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
            </svg>
        @endif

        <span class="text-[9px] font-semibold leading-none">{{ $item['label'] }}</span>
    </a>
@endforeach

{{-- Switch to Manager View — only shown to managers --}}
@if(Auth::user()->is_manager)
    <form method="POST" action="{{ route('switch.view') }}" data-full-reload
          class="flex-1 flex flex-col items-center justify-center">
        @csrf
        <input type="hidden" name="mode" value="manager">
        <button type="submit"
                class="flex flex-col items-center justify-center gap-1 text-center text-[#8B0000] hover:text-[#5C0000] transition-colors w-full">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.75" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round"
                      d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0"/>
            </svg>
            <span class="text-[9px] font-semibold leading-none">Team View</span>
        </button>
    </form>
@endif