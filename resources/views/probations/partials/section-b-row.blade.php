@php
    $selfScore = $probation->self_factor_scores[$code] ?? null;
    $managerScore = $probation->factor_scores[$code] ?? null;
    $selfComment = $probation->self_factor_comments[$code] ?? null;
    $managerComment = $probation->factor_comments[$code] ?? null;
@endphp
<div class="px-6 py-5 border-b border-gray-100 last:border-b-0">
    <div class="flex items-start justify-between gap-4 mb-3">
        <div>
            <p class="font-bold text-gray-900 text-sm">{{ $factor['label'] }}</p>
            <p class="text-xs text-gray-400 mt-0.5">{{ $factor['description'] }}</p>
        </div>
        <span class="shrink-0 text-xs font-semibold text-gray-500">Max {{ $factor['max'] }}</span>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-3">
            <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1.5">Employee Self-Rating</p>
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ ! is_null($selfScore) ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                    {{ ! is_null($selfScore) ? $selfScore : '—' }}
                </span>
                <p class="text-xs text-gray-600">{{ $selfComment ?: 'No comment provided.' }}</p>
            </div>
        </div>
        @if ($isEmployeeView ?? false)
            <div class="rounded-xl border border-[#7a1020]/10 bg-[#7a1020]/5 p-3">
                <p class="text-[10px] font-bold text-[#7a1020]/60 uppercase tracking-widest mb-1.5">Manager Rating</p>
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ ! is_null($managerScore) ? 'bg-[#7a1020]/10 text-[#7a1020] border border-[#7a1020]/20' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                        {{ ! is_null($managerScore) ? $managerScore : '—' }}
                    </span>
                    <p class="text-xs text-gray-600">{{ $managerComment ?: 'No comment provided.' }}</p>
                </div>
            </div>
        @else
            <div class="rounded-xl border border-[#8B0000]/10 bg-[#8B0000]/5 p-3">
                <p class="text-[10px] font-bold text-[#8B0000]/60 uppercase tracking-widest mb-1.5">Manager Rating</p>
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ ! is_null($managerScore) ? 'bg-[#8B0000]/10 text-[#8B0000] border border-[#8B0000]/20' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                        {{ ! is_null($managerScore) ? $managerScore : '—' }}
                    </span>
                    <p class="text-xs text-gray-600">{{ $managerComment ?: 'No comment provided.' }}</p>
                </div>
            </div>
        @endif
    </div>
</div>
