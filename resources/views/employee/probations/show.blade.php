<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('employee.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#7a1020]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <a href="{{ route('employee.probations.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">My Probation</h1>
                </div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold
                    {{ $probation->isActive() ? 'bg-amber-100 text-amber-700' : ($probation->isPendingDecision() ? 'bg-blue-100 text-blue-700' : ($probation->decision === 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($probation->decision === 'extended' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700'))) }}">
                    {{ $probation->statusLabel() }}
                </span>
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
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">All Your Probation Records</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($employeeProbations as $p)
                            <a href="{{ route('employee.probations.show', $p) }}"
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

            @include('probations.partials.score-card', ['probation' => $probation, 'isEmployeeView' => true])

            @if ($probation->isEmployeeSubmitted())
                {{-- ── Section B: Evaluator Ratings — self vs. manager, side by side ── --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Section B — Evaluator Ratings</h2>
                            <p class="text-xs text-gray-400 mt-1">Your self-rating and your manager's rating, side by side.</p>
                        </div>
                        @if ($probation->isManagerSubmitted())
                            <span class="text-xs text-gray-500">Manager submitted {{ $probation->manager_submitted_at?->format('d M Y') }}</span>
                        @else
                            <span class="text-xs text-amber-600 font-semibold">Manager hasn't submitted yet</span>
                        @endif
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach (\App\Models\Probation::FACTORS as $code => $factor)
                            @include('probations.partials.section-b-row', ['probation' => $probation, 'code' => $code, 'factor' => $factor, 'isEmployeeView' => true])
                        @endforeach
                    </div>
                    <div class="px-6 py-4 bg-gray-50/50 flex flex-wrap items-center justify-between gap-2 text-sm">
                        <span class="font-bold text-gray-900">Total</span>
                        <span class="text-gray-700">You: <span class="font-bold text-blue-700">{{ $probation->self_total_score ?? '—' }}</span> &middot; Manager: <span class="font-bold text-[#7a1020]">{{ $probation->total_score ?? '—' }}</span> / {{ \App\Models\Probation::MAX_TOTAL_SCORE }}</span>
                    </div>
                </div>

                {{-- ── Section C: Employee Development — self vs. manager, side by side ── --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Section C — Employee Development</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @php
                            $sectionCPairs = [
                                ['question' => 'Does this employee demonstrate the expertise and general skill level expected?', 'manager' => 'meets_expectations', 'self' => 'self_meets_expectations'],
                                ['question' => 'Has additional training, mentorship, or coaching been planned?', 'manager' => 'training_planned', 'self' => 'self_training_planned'],
                                ['question' => 'Have areas of concern been discussed outside this review?', 'manager' => 'concerns_discussed', 'self' => 'self_concerns_discussed'],
                                ['question' => 'Are there identified areas of improvement?', 'manager' => 'improvement_areas_identified', 'self' => 'self_improvement_areas_identified'],
                            ];
                        @endphp
                        @foreach ($sectionCPairs as $pair)
                            @include('probations.partials.section-c-row', ['probation' => $probation, 'pair' => $pair, 'isEmployeeView' => true])
                        @endforeach
                    </div>
                </div>

                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Your Feedback</h2>
                        <p class="text-xs text-gray-400 mt-1">Submitted {{ $probation->employee_submitted_at?->format('d M Y') }}</p>
                    </div>
                    <div class="p-6 space-y-4 text-sm">
                        <div>
                            <p class="font-semibold text-gray-700">HR orientation</p>
                            <p class="text-gray-500 mt-1">{{ $probation->hr_orientation_comment }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700">Departmental orientation</p>
                            <p class="text-gray-500 mt-1">{{ $probation->dept_orientation_comment }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700">Job description</p>
                            <p class="text-gray-500 mt-1">{{ $probation->job_description_differs_comment }}</p>
                        </div>
                        <div>
                            <p class="font-semibold text-gray-700">Proficiency</p>
                            <p class="text-gray-500 mt-1">{{ $probation->additional_support_comment }}</p>
                        </div>
                    </div>
                </div>
            @elseif ($probation->isActive())
                <form action="{{ route('employee.probations.submit-feedback', $probation) }}" method="POST"
                      onsubmit="return confirm('Submit your self-rating and feedback? You will not be able to edit it afterwards.')"
                      class="space-y-8">
                    @csrf

                    {{-- ── Section B: Your Self-Rating ── --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Section B — Your Self-Rating</h2>
                            <p class="text-xs text-gray-400 mt-1">Rate yourself on the same factors your manager evaluates. 5 = Consistently exceeds &middot; 4 = Significantly higher &middot; 3 = Fully meets &middot; 2 = Partly meets &middot; 1 = Below standard.</p>
                        </div>
                        <div class="p-6 space-y-5">
                            @foreach (\App\Models\Probation::FACTORS as $code => $factor)
                                @php
                                    $selfRatingDescriptions = [];
                                    for ($n = 1; $n <= $factor['max']; $n++) {
                                        $selfRatingDescriptions[(string) $n] = \App\Models\Probation::ratingScaleDescription($n, $factor['max']);
                                    }
                                    $currentSelfRating = old("self_factor_scores.$code");
                                @endphp
                                <div class="pb-4 border-b border-gray-100 last:border-b-0 last:pb-0"
                                     x-data="{
                                         hovered: null,
                                         selected: {{ $currentSelfRating !== null ? "'" . $currentSelfRating . "'" : 'null' }},
                                         descriptions: {{ Js::from($selfRatingDescriptions) }},
                                         get active() { return this.hovered ?? this.selected ?? null; },
                                         get activeDesc() { return this.active !== null ? this.descriptions[this.active] : null; }
                                     }">
                                    <p class="font-semibold text-gray-800 text-sm">{{ $factor['label'] }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5 mb-2.5">{{ $factor['description'] }}</p>
                                    <div class="flex flex-wrap gap-1.5">
                                        @for ($n = 1; $n <= $factor['max']; $n++)
                                            <label class="cursor-pointer" @mouseenter="hovered = '{{ $n }}'" @mouseleave="hovered = null">
                                                <input type="radio" name="self_factor_scores[{{ $code }}]" value="{{ $n }}" class="peer sr-only" required
                                                       @change="selected = '{{ $n }}'"
                                                       {{ $currentSelfRating === (string) $n ? 'checked' : '' }}>
                                                <span class="flex items-center justify-center w-9 h-9 text-sm font-bold rounded-lg border border-gray-200 text-gray-500 bg-white/70 transition-all hover:border-[#8B0000]/40 peer-checked:bg-[#8B0000] peer-checked:text-white peer-checked:border-[#8B0000]">{{ $n }}</span>
                                            </label>
                                        @endfor
                                    </div>
                                    <div x-show="active !== null" x-transition class="mt-2">
                                        <p class="text-[11px] text-gray-500 leading-relaxed" x-text="activeDesc"></p>
                                    </div>
                                    <textarea name="self_factor_comments[{{ $code }}]" rows="2" required placeholder="Comment on your {{ $factor['label'] }}..."
                                              class="w-full mt-2.5 px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old("self_factor_comments.$code") }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- ── Section C: Your Self-Answers ── --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="px-6 py-5 border-b border-gray-100">
                            <h2 class="text-lg font-bold text-gray-900">Section C — Your Self-Answers</h2>
                            <p class="text-xs text-gray-400 mt-1">The same development questions your manager answers, from your own perspective.</p>
                        </div>
                        <div class="p-6 space-y-5">
                            @php
                                $selfSectionCFields = [
                                    'self_meets_expectations_comment' => [
                                        'question' => 'Do you feel you demonstrate the expertise and general skill level expected, based on your job requirements?',
                                        'placeholder' => 'Describe how you feel your performance compares to what is expected of your role...',
                                    ],
                                    'self_training_planned_comment' => [
                                        'question' => 'Do you feel you need additional training, mentorship, or job coaching?',
                                        'placeholder' => 'Describe any training, mentorship, or coaching you feel would help (or state that you don\'t need any)...',
                                    ],
                                    'self_concerns_discussed_comment' => [
                                        'question' => 'Have you raised any concerns or challenges with your manager outside this review?',
                                        'placeholder' => 'Describe any concerns you\'ve raised (or state that you haven\'t raised any)...',
                                    ],
                                    'self_improvement_areas_comment' => [
                                        'question' => 'Do you have any areas you would like to improve?',
                                        'placeholder' => 'Describe any areas you\'d like to improve (or state that you don\'t have any right now)...',
                                    ],
                                ];
                            @endphp
                            @foreach ($selfSectionCFields as $field => $meta)
                                <div class="pb-5 border-b border-gray-100 last:border-b-0 last:pb-0">
                                    <p class="font-semibold text-gray-800 text-sm mb-2">{{ $meta['question'] }}</p>
                                    <textarea name="{{ $field }}" rows="2" required placeholder="{{ $meta['placeholder'] }}"
                                              class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old($field) }}</textarea>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- ── Section D: Your Feedback ── --}}
                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-6 py-5 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900">Section D — Your Feedback</h2>
                        <p class="text-xs text-gray-400 mt-1">Please share your experience so far. Your line manager and HR will also review this record.</p>
                    </div>
                    <div class="p-6 space-y-5">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Did you undergo a formal HR orientation? Was it helpful?</label>
                            <textarea name="hr_orientation_comment" rows="2" required
                                      class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old('hr_orientation_comment') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Did you undergo a formal departmental orientation and introduction to your job role? Was it helpful?</label>
                            <textarea name="dept_orientation_comment" rows="2" required
                                      class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old('dept_orientation_comment') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Did you receive a job description? Is the job you are doing different from what was described to you?</label>
                            <textarea name="job_description_differs_comment" rows="2" required placeholder="Describe whether you received a job description and whether the job differs from what was described..."
                                      class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old('job_description_differs_comment') }}</textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1.5">Do you feel that you have the knowledge/skills to be proficient at your job?</label>
                            <textarea name="additional_support_comment" rows="2" required placeholder="Describe how proficient you feel and any additional support or training you might need..."
                                      class="w-full px-4 py-2.5 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old('additional_support_comment') }}</textarea>
                        </div>

                        <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-[#8B0000] rounded-xl hover:bg-[#5C0000] shadow-lg shadow-[#8B0000]/20">
                            Submit Self-Rating &amp; Feedback
                        </button>
                    </div>
                    </div>
                </form>
            @endif

            @if ($probation->isClosed())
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
            @endif
        </div>
    </main>
</body>
</html>
