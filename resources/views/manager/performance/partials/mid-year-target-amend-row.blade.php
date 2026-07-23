<div class="px-6 py-5" x-data="{ history: false }">
    <div class="flex items-start justify-between gap-4">
        <div class="flex gap-3">
            <span class="text-xs font-bold text-gray-300 mt-0.5">{{ ($index ?? 0) + 1 }}.</span>
            <div>
                <p class="font-bold text-gray-900 text-sm">{{ $target->key_performance_area }}</p>
                <p class="text-xs text-gray-600 mt-1">{{ $target->objective }}</p>
            </div>
        </div>
        <span class="text-xs font-semibold text-gray-500 shrink-0">{{ $target->weight }}%</span>
    </div>

    @if ($target->amendments->isNotEmpty())
        <button type="button" @click="history = ! history" class="mt-2 text-[11px] font-semibold text-gray-400 hover:text-gray-600">
            <span x-text="history ? 'Hide amendment history' : 'Show amendment history (' + {{ $target->amendments->count() }} + ')'"></span>
        </button>
        <div x-show="history" x-transition class="mt-2 space-y-1">
            @foreach ($target->amendments as $amendment)
                <p class="text-[11px] text-gray-400">
                    <span class="font-semibold text-gray-500">{{ $amendment->field }}</span>
                    @if (! in_array($amendment->field, ['created', 'deleted']))
                        changed from <span class="italic">"{{ \Illuminate\Support\Str::limit($amendment->old_value, 40) }}"</span>
                        to <span class="italic">"{{ \Illuminate\Support\Str::limit($amendment->new_value, 40) }}"</span>
                    @endif
                    by {{ $amendment->changedBy?->name ?? 'Unknown' }} &middot; {{ $amendment->created_at->format('d M Y H:i') }}
                </p>
            @endforeach
        </div>
    @endif
</div>
