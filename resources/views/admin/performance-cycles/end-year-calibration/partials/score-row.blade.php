@php
    $selfScore = $row->end_year_self_score;
    $selfComment = $row->end_year_self_comment;
    $supervisorScore = $row->end_year_supervisor_score;
    $supervisorComment = $row->end_year_supervisor_comment;
    $isCoreValue = $row instanceof \App\Models\PerformancePlanCoreValue;
    $committeeOverridden = ! is_null($row->end_year_calibration_score);
    $committeeScore = $row->end_year_calibration_score ?? $supervisorScore;
    $committeeComment = $row->end_year_calibration_comment;
@endphp
<div class="px-6 py-5">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="font-bold text-gray-900 text-sm">{{ $title }}</p>
            @if ($subtitle)
                <p class="text-xs text-gray-500 mt-1">{{ $subtitle }}</p>
            @endif
        </div>
        <span class="shrink-0 text-xs font-semibold text-gray-500">{{ $row->weight }}%</span>
    </div>

    <div class="mt-3 grid grid-cols-1 {{ $committeeScore !== null || $committeeComment ? 'md:grid-cols-3' : 'md:grid-cols-2' }} gap-4">
        <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-3">
            <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1.5">Employee Self-Score</p>
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ ! is_null($selfScore) ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                    {{ $isCoreValue ? (\App\Models\PerformancePlanCoreValue::frequencyLabel($selfScore) ?? '—') : (! is_null($selfScore) ? $selfScore . '%' : '—') }}
                </span>
                <p class="text-xs text-gray-600">{{ $selfComment ?: 'No comment provided.' }}</p>
            </div>
        </div>
        <div class="rounded-xl border border-[#8B0000]/10 bg-[#8B0000]/5 p-3">
            <p class="text-[10px] font-bold text-[#8B0000]/60 uppercase tracking-widest mb-1.5">Supervisor Score</p>
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ ! is_null($supervisorScore) ? 'bg-[#8B0000]/10 text-[#8B0000] border border-[#8B0000]/20' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                    {{ $isCoreValue ? (\App\Models\PerformancePlanCoreValue::frequencyLabel($supervisorScore) ?? '—') : (! is_null($supervisorScore) ? $supervisorScore . '%' : '—') }}
                </span>
                <p class="text-xs text-gray-600">{{ $supervisorComment ?: 'No comment provided.' }}</p>
            </div>
        </div>
        @if ($committeeScore !== null || $committeeComment)
            <div class="rounded-xl border border-gray-200 bg-gray-50/50 p-3">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Committee Score</p>
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ $committeeScore !== null ? 'bg-gray-200 text-gray-700 border border-gray-300' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                        {{ $isCoreValue ? (\App\Models\PerformancePlanCoreValue::frequencyLabel($committeeScore) ?? '—') : ($committeeScore !== null ? $committeeScore . '%' : '—') }}
                    </span>
                    <p class="text-xs text-gray-600">
                        @if (! $committeeOverridden)
                            <span class="italic text-gray-400">No change — same as Manager Score.</span>
                        @else
                            {{ $committeeComment ?: 'No comment provided.' }}
                        @endif
                    </p>
                </div>
            </div>
        @endif
    </div>
</div>
