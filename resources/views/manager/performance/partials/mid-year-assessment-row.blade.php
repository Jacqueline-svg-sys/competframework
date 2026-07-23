@php
    $selfScore = $row->mid_year_self_score;
    $selfComment = $row->mid_year_self_comment;
    $supervisorScore = $row->mid_year_supervisor_score;
    $supervisorComment = $row->mid_year_supervisor_comment;
    $isCoreValue = $namePrefix === 'core_values';
@endphp
<div class="px-6 py-5">
    <div class="flex items-start justify-between gap-4">
        <div class="flex gap-3">
            <span class="text-xs font-bold text-gray-300 mt-0.5">{{ $index + 1 }}.</span>
            <div>
                <p class="font-bold text-gray-900 text-sm">{{ $title }}</p>
                @if ($subtitle)
                    <p class="text-xs text-gray-500 mt-1">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
        <span class="shrink-0 text-xs font-semibold text-gray-500">{{ $row->weight }}%</span>
    </div>

    <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-20">
        {{-- Self assessment (read-only) --}}
        <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-3">
            <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1.5">Self-Assessment</p>
            <div class="flex items-start gap-3">
                <span class="inline-flex items-center justify-center min-w-[6rem] px-3 py-2 rounded-lg text-base font-bold {{ ! is_null($selfScore) ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                    {{ $isCoreValue ? (\App\Models\PerformancePlanCoreValue::frequencyLabel($selfScore) ?? '—') : (! is_null($selfScore) ? $selfScore . '%' : '—') }}
                </span>
                <p class="text-xs text-gray-600">{{ $selfComment ?: 'No comment provided.' }}</p>
            </div>
        </div>

        {{-- Supervisor assessment --}}
        <div class="rounded-xl border border-[#8B0000]/10 bg-[#8B0000]/5 p-3">
            <p class="text-[10px] font-bold text-[#8B0000]/60 uppercase tracking-widest mb-1.5">Manager Assessment</p>
            @if ($editable)
                <input type="hidden" name="{{ $namePrefix }}[{{ $index }}][id]" value="{{ $row->id }}">
                <div class="flex items-start gap-3">
                    @if ($isCoreValue)
                        <select name="{{ $namePrefix }}[{{ $index }}][score]"
                                class="w-48 shrink-0 px-3 py-2.5 text-base rounded-xl border border-gray-400 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                            <option value="">Select</option>
                            @foreach (\App\Models\PerformancePlanCoreValue::FREQUENCY_SCALE as $value => $label)
                                <option value="{{ $value }}" {{ (string) old("$namePrefix.$index.score", $supervisorScore) === (string) $value ? 'selected' : '' }}>
                                    {{ $label }} ({{ number_format($value, 1) }})
                                </option>
                            @endforeach
                        </select>
                    @else
                        <input type="number" name="{{ $namePrefix }}[{{ $index }}][score]" value="{{ old("$namePrefix.$index.score", $supervisorScore) }}"
                               min="0" max="200" data-score-input data-weight="{{ $row->weight }}"
                               class="w-24 shrink-0 px-3 py-2.5 text-base text-center rounded-xl border border-gray-400 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                    @endif
                    <textarea name="{{ $namePrefix }}[{{ $index }}][comment]" rows="2" placeholder="Actual Result"
                              class="flex-1 px-3 py-1.5 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old("$namePrefix.$index.comment", $supervisorComment) }}</textarea>
                </div>
            @else
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center min-w-[6rem] px-3 py-2 rounded-lg text-base font-bold {{ ! is_null($supervisorScore) ? 'bg-[#8B0000]/10 text-[#8B0000] border border-[#8B0000]/20' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                        {{ $isCoreValue ? (\App\Models\PerformancePlanCoreValue::frequencyLabel($supervisorScore) ?? '—') : (! is_null($supervisorScore) ? $supervisorScore . '%' : '—') }}
                    </span>
                    <p class="text-xs text-gray-600">{{ $supervisorComment ?: 'No comment provided.' }}</p>
                </div>
            @endif
        </div>
    </div>
</div>