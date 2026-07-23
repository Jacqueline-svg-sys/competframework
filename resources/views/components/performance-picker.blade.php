{{-- Cycle/plan picker shown when more than one is eligible at once.
     Expects: $items (each an object/array with ->id/['id'] and ->label/['label'], optional ->sublabel),
     $paramName, $routeName, $title, $description --}}
<div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
    <div class="px-6 py-5 border-b border-gray-100">
        <h2 class="text-lg font-bold text-gray-900">{{ $title }}</h2>
        <p class="text-xs text-gray-400 mt-1">{{ $description }}</p>
    </div>
    <div class="divide-y divide-gray-100">
        @foreach ($items as $item)
            @php $item = (object) $item; @endphp
            <a href="{{ route($routeName, [$paramName => $item->id]) }}"
               class="flex items-center justify-between px-6 py-4 hover:bg-gray-50/70 transition-colors">
                <div>
                    <p class="font-bold text-gray-900 text-sm">{{ $item->label }}</p>
                    @if ($item->sublabel ?? null)
                        <p class="text-xs text-gray-500 mt-1">{{ $item->sublabel }}</p>
                    @endif
                </div>
                <svg class="w-5 h-5 text-gray-300 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        @endforeach
    </div>
</div>
