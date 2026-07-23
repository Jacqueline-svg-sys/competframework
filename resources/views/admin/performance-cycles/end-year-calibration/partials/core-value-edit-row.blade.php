@php
    $selfScore = $cv->end_year_self_score;
    $selfComment = $cv->end_year_self_comment;
    $supervisorScore = $cv->end_year_supervisor_score;
    $supervisorComment = $cv->end_year_supervisor_comment;
@endphp
<div class="px-6 py-5">
    <div class="flex items-center justify-between gap-4">
        <div>
            <p class="font-bold text-gray-900 text-sm">{{ $cv->core_value }}</p>
            @if ($cv->target)
                <p class="text-xs text-gray-500 mt-1">{{ $cv->target }}</p>
            @endif
        </div>
        <span class="shrink-0 text-xs font-semibold text-gray-500">{{ $cv->weight }}%</span>
    </div>

    <div class="mt-3 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-3">
            <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1.5">Employee Self-Score</p>
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ ! is_null($selfScore) ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                    {{ \App\Models\PerformancePlanCoreValue::frequencyLabel($selfScore) ?? '—' }}
                </span>
                <p class="text-xs text-gray-600">{{ $selfComment ?: 'No comment provided.' }}</p>
            </div>
        </div>
        <div class="rounded-xl border border-gray-200 bg-gray-50/50 p-3">
            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Supervisor Score</p>
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center min-w-[3rem] px-2 py-1 rounded-lg text-sm font-bold {{ ! is_null($supervisorScore) ? 'bg-gray-200 text-gray-700 border border-gray-300' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                    {{ \App\Models\PerformancePlanCoreValue::frequencyLabel($supervisorScore) ?? '—' }}
                </span>
                <p class="text-xs text-gray-600">{{ $supervisorComment ?: 'No comment provided.' }}</p>
            </div>
        </div>
        <div class="rounded-xl border border-[#8B0000]/10 bg-[#8B0000]/5 p-3">
            <p class="text-[10px] font-bold text-[#8B0000]/60 uppercase tracking-widest mb-1.5">
                Committee Score &amp; Comment <span class="normal-case font-normal text-gray-400">(both optional)</span>
            </p>
            <input type="hidden" name="core_values[{{ $index }}][id]" value="{{ $cv->id }}">
            <div class="flex items-start gap-3">
                <select name="core_values[{{ $index }}][score]"
                        class="w-32 shrink-0 px-2 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                    <option value="">No change</option>
                    @foreach (\App\Models\PerformancePlanCoreValue::FREQUENCY_SCALE as $value => $label)
                        <option value="{{ $value }}" {{ (string) old("core_values.$index.score", $cv->end_year_calibration_score) === (string) $value ? 'selected' : '' }}>
                            {{ $label }} ({{ number_format($value, 1) }})
                        </option>
                    @endforeach
                </select>
                <textarea name="core_values[{{ $index }}][comment]" rows="2" placeholder="Committee comment"
                          class="flex-1 px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old("core_values.$index.comment", $cv->end_year_calibration_comment) }}</textarea>
            </div>
        </div>
    </div>
</div>
