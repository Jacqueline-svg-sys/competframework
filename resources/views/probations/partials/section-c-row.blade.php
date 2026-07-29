@php
    $selfComment = $probation->{$pair['self'] . '_comment'};
    $managerComment = $probation->{$pair['manager'] . '_comment'};
@endphp
<div class="px-6 py-5 border-b border-gray-100 last:border-b-0">
    <p class="font-bold text-gray-900 text-sm mb-3">{{ $pair['question'] }}</p>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-3">
            <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1.5">Employee</p>
            <p class="text-xs text-gray-600">{{ $selfComment ?: 'Not yet submitted.' }}</p>
        </div>
        @if ($isEmployeeView ?? false)
            <div class="rounded-xl border border-[#7a1020]/10 bg-[#7a1020]/5 p-3">
                <p class="text-[10px] font-bold text-[#7a1020]/60 uppercase tracking-widest mb-1.5">Manager</p>
                <p class="text-xs text-gray-600">{{ $managerComment ?: 'Not yet submitted.' }}</p>
            </div>
        @else
            <div class="rounded-xl border border-[#8B0000]/10 bg-[#8B0000]/5 p-3">
                <p class="text-[10px] font-bold text-[#8B0000]/60 uppercase tracking-widest mb-1.5">Manager</p>
                <p class="text-xs text-gray-600">{{ $managerComment ?: 'Not yet submitted.' }}</p>
            </div>
        @endif
    </div>
</div>
