@php
    $isEmployeeView = $isEmployeeView ?? false;
    $selfScore = $probation->self_total_score;
    $managerScore = $probation->total_score;
    $max = \App\Models\Probation::MAX_TOTAL_SCORE;
    $decision = $managerScore !== null ? \App\Models\Probation::computeDecision($managerScore) : null;
@endphp
@if ($selfScore !== null || $managerScore !== null)
    <div class="glass-panel rounded-2xl px-6 py-5 border border-white/50">
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Section B — Scores</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-4 text-center">
                <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1">{{ $isEmployeeView ? 'Your Self-Score' : 'Employee Self-Score' }}</p>
                <p class="text-2xl font-black text-blue-700">{{ $selfScore ?? '—' }}<span class="text-sm font-semibold text-blue-400">/{{ $max }}</span></p>
            </div>
            @if ($isEmployeeView)
                <div class="rounded-xl border border-[#7a1020]/10 bg-[#7a1020]/5 p-4 text-center">
                    <p class="text-[10px] font-bold text-[#7a1020]/60 uppercase tracking-widest mb-1">Manager's Score</p>
                    <p class="text-2xl font-black text-[#7a1020]">{{ $managerScore ?? '—' }}<span class="text-sm font-semibold text-[#7a1020]/50">/{{ $max }}</span></p>
                </div>
            @else
                <div class="rounded-xl border border-[#8B0000]/10 bg-[#8B0000]/5 p-4 text-center">
                    <p class="text-[10px] font-bold text-[#8B0000]/60 uppercase tracking-widest mb-1">Manager's Score</p>
                    <p class="text-2xl font-black text-[#8B0000]">{{ $managerScore ?? '—' }}<span class="text-sm font-semibold text-[#8B0000]/50">/{{ $max }}</span></p>
                </div>
            @endif
            <div class="rounded-xl border border-gray-200 bg-gray-50 p-4 text-center">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Decision Matrix</p>
                <p class="text-sm font-bold text-gray-700 mt-1.5">{{ $decision ? \App\Models\Probation::DECISION_LABELS[$decision] : 'Awaiting manager score' }}</p>
            </div>
        </div>
    </div>
@endif
