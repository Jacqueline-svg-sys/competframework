<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <a href="{{ route('manager.probations.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $probation->employee->full_name }}'s Probation</h1>
                    <p class="text-gray-500 mt-1">{{ $probation->employee->job_title }}</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold
                        {{ $probation->isActive() ? 'bg-amber-100 text-amber-700' : ($probation->isPendingDecision() ? 'bg-blue-100 text-blue-700' : ($probation->decision === 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($probation->decision === 'extended' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700'))) }}">
                        {{ $probation->statusLabel() }}
                    </span>
                    <div class="mt-2 flex items-center justify-end gap-2">
                        <a href="{{ route('manager.probations.export.excel', $probation) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            Excel
                        </a>
                        <a href="{{ route('manager.probations.export.pdf', $probation) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            PDF
                        </a>
                    </div>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl">
                    <ul class="text-sm font-medium text-red-800 list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if ($employeeProbations->count() > 1)
                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">All Probation Records for {{ $probation->employee->full_name }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($employeeProbations as $p)
                            <a href="{{ route('manager.probations.show', $p) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $p->id === $probation->id ? 'bg-[#8B0000] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ $p->start_date?->format('d M Y') }} &ndash; {{ $p->end_date?->format('d M Y') }} &middot; {{ $p->statusLabel() }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Join / Start Date</p>
                        <p class="text-sm text-gray-700">{{ $probation->start_date?->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Review Due Date</p>
                        <p class="text-sm text-gray-700">{{ $probation->end_date?->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            @include('probations.partials.score-card', ['probation' => $probation, 'isEmployeeView' => false])

            @if ($probation->isManagerSubmitted())
                {{-- ── Read-only recap — self vs. manager, side by side ── --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Your Evaluation</h2>
                        <p class="text-xs text-gray-400 mt-1">Submitted {{ $probation->manager_submitted_at?->format('d M Y') }}</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach (\App\Models\Probation::FACTORS as $code => $factor)
                            @include('probations.partials.section-b-row', ['probation' => $probation, 'code' => $code, 'factor' => $factor, 'isEmployeeView' => false])
                        @endforeach
                    </div>
                    <div class="px-6 py-4 bg-gray-50/50 flex flex-wrap items-center justify-between gap-2 text-sm">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="text-gray-700">Self: <span class="font-bold text-blue-700">{{ $probation->self_total_score ?? '—' }}</span> &middot; Yours: <span class="font-bold text-[#8B0000]">{{ $probation->total_score ?? '—' }}</span> / {{ \App\Models\Probation::MAX_TOTAL_SCORE }}</span>
                    </div>
                </div>

                {{-- ── Section C recap — self vs. manager, side by side ── --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Section C — Employee Development</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @php
                            $sectionCPairs = [
                                ['question' => 'Does this employee demonstrate the expertise and general skill level you expected?', 'manager' => 'meets_expectations', 'self' => 'self_meets_expectations'],
                                ['question' => 'Has additional training, mentorship, or coaching been planned?', 'manager' => 'training_planned', 'self' => 'self_training_planned'],
                                ['question' => 'Have areas of concern been discussed with the employee outside this review?', 'manager' => 'concerns_discussed', 'self' => 'self_concerns_discussed'],
                                ['question' => 'Are there identified areas of improvement?', 'manager' => 'improvement_areas_identified', 'self' => 'self_improvement_areas_identified'],
                            ];
                        @endphp
                        @foreach ($sectionCPairs as $pair)
                            @include('probations.partials.section-c-row', ['probation' => $probation, 'pair' => $pair, 'isEmployeeView' => false])
                        @endforeach
                    </div>
                </div>

                @include('manager.probations._section-d')
            @elseif ($probation->isActive())
                {{-- ── Section B & C: Evaluation form ── --}}
                <form action="{{ route('manager.probations.submit-evaluation', $probation) }}" method="POST"
                      onsubmit="return confirm('Submit this evaluation? You will not be able to edit it afterwards.')"
                      class="space-y-8">
                    @csrf

                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Section B — Rate the Employee</h2>
                            <p class="text-xs text-gray-400 mt-1">5 = Consistently exceeds &middot; 4 = Significantly higher &middot; 3 = Fully meets &middot; 2 = Partly meets &middot; 1 = Below standard.</p>
                        </div>
                        <div class="p-6 space-y-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Evaluation Date</label>
                                <input type="date" name="evaluation_date" value="{{ old('evaluation_date', now()->format('Y-m-d')) }}" required
                                       class="w-full sm:w-64 px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                            </div>

                            @foreach (\App\Models\Probation::FACTORS as $code => $factor)
                                @php
                                    $ratingDescriptions = [];
                                    for ($n = 1; $n <= $factor['max']; $n++) {
                                        $ratingDescriptions[(string) $n] = \App\Models\Probation::ratingScaleDescription($n, $factor['max']);
                                    }
                                    $currentRating = old("factor_scores.$code");
                                @endphp
                                <div class="pb-4 border-b border-gray-100 last:border-b-0 last:pb-0"
                                     x-data="{
                                         hovered: null,
                                         selected: {{ $currentRating !== null ? "'" . $currentRating . "'" : 'null' }},
                                         descriptions: {{ Js::from($ratingDescriptions) }},
                                         get active() { return this.hovered ?? this.selected ?? null; },
                                         get activeDesc() { return this.active !== null ? this.descriptions[this.active] : null; }
                                     }">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $factor['label'] }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5 mb-2.5">{{ $factor['description'] }}</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        @for ($n = 1; $n <= $factor['max']; $n++)
                                            <label class="cursor-pointer" @mouseenter="hovered = '{{ $n }}'" @mouseleave="hovered = null">
                                                <input type="radio" name="factor_scores[{{ $code }}]" value="{{ $n }}" class="peer sr-only" required
                                                       @change="selected = '{{ $n }}'"
                                                       {{ $currentRating === (string) $n ? 'checked' : '' }}>
                                                <span class="flex items-center justify-center w-9 h-9 text-sm font-bold rounded-lg border border-gray-200 text-gray-500 bg-white/70 transition-all hover:border-[#8B0000]/40 peer-checked:bg-[#8B0000] peer-checked:text-white peer-checked:border-[#8B0000]">{{ $n }}</span>
                                            </label>
                                        @endfor
                                    </div>
                                    <div x-show="active !== null" x-transition class="mt-2">
                                        <p class="text-[11px] text-gray-500 leading-relaxed" x-text="activeDesc"></p>
                                    </div>
                                    <textarea name="factor_comments[{{ $code }}]" rows="2" required placeholder="Comment on the employee's {{ $factor['label'] }}..."
                                              class="w-full mt-2.5 px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old("factor_comments.$code") }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Section C — Employee Development</h2>
                        </div>
                        <div class="p-6 space-y-5">
                            @php
                                $sectionCFields = [
                                    'meets_expectations_comment' => [
                                        'question' => 'Does this employee demonstrate the expertise and general skill level you expected, based on the job requirements?',
                                        'placeholder' => 'Describe how the employee\'s performance compares to what was expected of the role...',
                                    ],
                                    'training_planned_comment' => [
                                        'question' => 'Have you planned for the employee to receive additional training, job mentorship, or job coaching?',
                                        'placeholder' => 'Describe any training, mentorship, or coaching planned (or state that none is planned)...',
                                    ],
                                    'concerns_discussed_comment' => [
                                        'question' => 'Have you engaged the employee about areas of concern or challenges at any time other than during this review?',
                                        'placeholder' => 'Describe any concerns discussed and the employee\'s reaction (or state that none have been raised)...',
                                    ],
                                    'improvement_areas_comment' => [
                                        'question' => 'Are there any identified areas of improvement for the employee?',
                                        'placeholder' => 'Describe any identified areas of improvement (or state that none have been identified)...',
                                    ],
                                ];
                            @endphp
                            @foreach ($sectionCFields as $field => $meta)
                                <div class="pb-5 border-b border-gray-100 last:border-b-0 last:pb-0">
                                    <p class="font-semibold text-gray-800 text-sm mb-2">{{ $meta['question'] }}</p>
                                    <textarea name="{{ $field }}" rows="2" required placeholder="{{ $meta['placeholder'] }}"
                                              class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old($field) }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    @include('manager.probations._section-d')

                    <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-[#8B0000] rounded-xl hover:bg-[#5C0000] shadow-lg shadow-[#8B0000]/20">
                        Submit Evaluation
                    </button>
                </form>
            @else
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Outcome</h2>
                    </div>
                    <div class="p-6">
                        <p class="text-sm font-semibold {{ $probation->decision === 'confirmed' ? 'text-emerald-700' : ($probation->decision === 'extended' ? 'text-amber-700' : 'text-red-700') }}">
                            {{ $probation->decisionLabel() }}
                        </p>
                        @if ($probation->approved_by_name)
                            <p class="text-xs text-gray-400 mt-2">Approved by {{ $probation->approved_by_name }}</p>
                        @endif
                        @if ($probation->decision_notes)
                            <p class="text-sm text-gray-600 mt-2">{{ $probation->decision_notes }}</p>
                        @endif
                    </div>
                </div>

                @include('manager.probations._section-d')
            @endif
        </div>
    </main>
</body>
</html>
