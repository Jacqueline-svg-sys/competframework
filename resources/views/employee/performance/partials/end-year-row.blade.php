@php
    $score = $row->end_year_self_score;
    $comment = $row->end_year_self_comment;
    $supervisorScore = $row->end_year_supervisor_score;
    $supervisorComment = $row->end_year_supervisor_comment;
    $isCoreValue = $namePrefix === 'core_values';
    $completed = $completed ?? false;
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

    @if ($editable)
        <input type="hidden" name="{{ $namePrefix }}[{{ $index }}][id]" value="{{ $row->id }}">
        <div class="mt-3 grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-3">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Score</label>
                @if ($isCoreValue)
                    <select name="{{ $namePrefix }}[{{ $index }}][score]" data-score-input data-ratio="true" data-weight="{{ $row->weight }}"
                            class="w-full px-3 py-2.5 text-base rounded-xl border border-gray-400 bg-white focus:outline-none focus:border-[#7a1020]/40 text-gray-700">
                        <option value="">Select</option>
                        @foreach (\App\Models\PerformancePlanCoreValue::FREQUENCY_SCALE as $value => $label)
                            <option value="{{ $value }}" {{ (string) old("$namePrefix.$index.score", $score) === (string) $value ? 'selected' : '' }}>
                                {{ $label }} ({{ number_format($value, 1) }})
                            </option>
                        @endforeach
                    </select>
                @else
                    <input type="number" name="{{ $namePrefix }}[{{ $index }}][score]" value="{{ old("$namePrefix.$index.score", $score) }}"
                           min="0" max="200" data-score-input data-weight="{{ $row->weight }}"
                           class="w-full px-3 py-2.5 text-base rounded-xl border border-gray-400 bg-white focus:outline-none focus:border-[#7a1020]/40 text-gray-700">
                @endif
            </div>
            <div class="md:col-span-9">
                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Actual Result</label>
                <textarea name="{{ $namePrefix }}[{{ $index }}][comment]" rows="2"
                          class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#7a1020]/40 text-gray-700 resize-none">{{ old("$namePrefix.$index.comment", $comment) }}</textarea>
            </div>
        </div>
    @elseif ($completed)
        <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-20">
            <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-3">
                <p class="text-[10px] font-bold text-blue-400 uppercase tracking-widest mb-1.5">Your Self-Assessment</p>
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center min-w-[6rem] px-3 py-2 rounded-lg text-base font-bold {{ ! is_null($score) ? 'bg-blue-100 text-blue-700 border border-blue-200' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                        {{ $isCoreValue ? (\App\Models\PerformancePlanCoreValue::frequencyLabel($score) ?? '—') : (! is_null($score) ? $score . '%' : '—') }}
                    </span>
                    <p class="text-xs text-gray-600">{{ $comment ?: 'No comment provided.' }}</p>
                </div>
            </div>
            <div class="rounded-xl border border-[#7a1020]/10 bg-[#7a1020]/5 p-3">
                <p class="text-[10px] font-bold text-[#7a1020]/60 uppercase tracking-widest mb-1.5">Supervisor Assessment</p>
                <div class="flex items-start gap-3">
                    <span class="inline-flex items-center justify-center min-w-[6rem] px-3 py-2 rounded-lg text-base font-bold {{ ! is_null($supervisorScore) ? 'bg-[#7a1020]/10 text-[#7a1020] border border-[#7a1020]/20' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                        {{ $isCoreValue ? (\App\Models\PerformancePlanCoreValue::frequencyLabel($supervisorScore) ?? '—') : (! is_null($supervisorScore) ? $supervisorScore . '%' : '—') }}
                    </span>
                    <p class="text-xs text-gray-600">{{ $supervisorComment ?: 'No comment provided.' }}</p>
                </div>
            </div>
        </div>
    @else
        <div class="mt-3 flex flex-wrap items-start gap-4 text-xs">
            <span class="inline-flex items-center justify-center min-w-[6rem] px-3 py-2 rounded-lg text-base font-bold {{ ! is_null($score) ? 'bg-blue-50 text-blue-700 border border-blue-200' : 'bg-gray-50 text-gray-300 border border-gray-200' }}">
                {{ $isCoreValue ? (\App\Models\PerformancePlanCoreValue::frequencyLabel($score) ?? '—') : (! is_null($score) ? $score . '%' : '—') }}
            </span>
            <p class="text-gray-500 flex-1">{{ $comment ?: 'No comment provided.' }}</p>
        </div>
    @endif
</div>
