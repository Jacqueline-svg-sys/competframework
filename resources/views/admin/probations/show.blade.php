<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8" x-data="{ showExtendField: {{ ($probation->total_score !== null && \App\Models\Probation::computeDecision($probation->total_score) === 'extended') ? 'true' : 'false' }} }">

            <section class="flex items-center gap-4">
                <a href="{{ route('admin.probations.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $probation->employee->full_name ?? 'Employee deleted' }}'s Probation</h1>
                    <p class="text-gray-500 mt-1">
                        {{ $probation->employee->job_title ?? '—' }}
                        @if ($probation->employee?->manager)
                            &middot; Reports to {{ $probation->employee->manager->name }}
                        @endif
                    </p>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold
                        {{ $probation->isActive() ? 'bg-amber-100 text-amber-700' : ($probation->isPendingDecision() ? 'bg-blue-100 text-blue-700' : ($probation->decision === 'confirmed' ? 'bg-emerald-100 text-emerald-700' : ($probation->decision === 'extended' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700'))) }}">
                        {{ $probation->statusLabel() }}
                    </span>
                    <div class="mt-2 flex items-center justify-end gap-2">
                        <a href="{{ route('admin.probations.export.excel', $probation) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            Excel
                        </a>
                        <a href="{{ route('admin.probations.export.pdf', $probation) }}"
                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            PDF
                        </a>
                    </div>
                    <form action="{{ route('admin.probations.destroy', $probation) }}" method="POST" class="mt-2"
                          onsubmit="return confirm('Permanently delete this probation record? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                            Delete
                        </button>
                    </form>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if ($probation->previousProbation)
                <div class="glass-panel border-l-4 border-blue-400 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-blue-800">This is a re-probation, extended from a
                        <a href="{{ route('admin.probations.show', $probation->previousProbation) }}" class="underline">previous cycle</a>.</p>
                </div>
            @endif
            @if ($probation->nextProbation)
                <div class="glass-panel border-l-4 border-blue-400 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-blue-800">This probation was extended into a
                        <a href="{{ route('admin.probations.show', $probation->nextProbation) }}" class="underline">new review cycle</a>.</p>
                </div>
            @endif

            @if ($employeeProbations->count() > 1)
                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">All Probation Records for {{ $probation->employee->full_name ?? 'this employee' }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($employeeProbations as $p)
                            <a href="{{ route('admin.probations.show', $p) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $p->id === $probation->id ? 'bg-[#8B0000] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ $p->start_date?->format('d M Y') }} &ndash; {{ $p->end_date?->format('d M Y') }} &middot; {{ $p->statusLabel() }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- ── Section A: Personal Details ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Section A — Personal Details</h2>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Employee Name</p>
                        <p class="text-sm text-gray-700">{{ $probation->employee->full_name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Job Title</p>
                        <p class="text-sm text-gray-700">{{ $probation->employee->job_title ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Line Manager</p>
                        <p class="text-sm text-gray-700">{{ $probation->employee?->manager?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Join / Start Date</p>
                        <p class="text-sm text-gray-700">{{ $probation->start_date?->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Subsidiary</p>
                        <p class="text-sm text-gray-700">{{ $probation->employee?->subsidiary?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Review Due Date</p>
                        <p class="text-sm text-gray-700">{{ $probation->end_date?->format('d M Y') }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Evaluation Date</p>
                        <p class="text-sm text-gray-700">{{ $probation->evaluation_date?->format('d M Y') ?? '—' }}</p>
                    </div>
                </div>
            </div>

            @include('probations.partials.score-card', ['probation' => $probation, 'isEmployeeView' => false])

            {{-- ── Section B: Evaluator Ratings — self vs. manager, side by side ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Section B — Evaluator Ratings</h2>
                        <p class="text-xs text-gray-400 mt-1">Employee self-rating and manager rating, side by side.</p>
                    </div>
                    @if ($probation->isManagerSubmitted())
                        <span class="text-xs text-gray-500">Submitted by {{ $probation->managerSignedBy?->name ?? 'Unknown' }} on {{ $probation->manager_submitted_at?->format('d M Y') }}</span>
                    @else
                        <span class="text-xs text-amber-600 font-semibold">Waiting for manager to submit</span>
                    @endif
                </div>

                <div class="divide-y divide-gray-100">
                    @foreach (\App\Models\Probation::FACTORS as $code => $factor)
                        @include('probations.partials.section-b-row', ['probation' => $probation, 'code' => $code, 'factor' => $factor, 'isEmployeeView' => false])
                    @endforeach
                </div>
                <div class="px-6 py-4 bg-gray-50/50 flex flex-wrap items-center justify-between gap-2 text-sm">
                    <span class="font-bold text-gray-900">Total</span>
                    <span class="text-gray-700">Self: <span class="font-bold text-blue-700">{{ $probation->self_total_score ?? '—' }}</span> &middot; Manager: <span class="font-bold text-[#8B0000]">{{ $probation->total_score ?? '—' }}</span> / {{ \App\Models\Probation::MAX_TOTAL_SCORE }}</span>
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
                            ['question' => 'Have areas of concern been discussed with the employee outside this review?', 'manager' => 'concerns_discussed', 'self' => 'self_concerns_discussed'],
                            ['question' => 'Are there identified areas of improvement?', 'manager' => 'improvement_areas_identified', 'self' => 'self_improvement_areas_identified'],
                        ];
                    @endphp
                    @foreach ($sectionCPairs as $pair)
                        @include('probations.partials.section-c-row', ['probation' => $probation, 'pair' => $pair, 'isEmployeeView' => false])
                    @endforeach
                </div>
            </div>

            {{-- ── Section D: Employee Feedback ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Section D — Employee Feedback</h2>
                        <p class="text-xs text-gray-400 mt-1">Completed by the employee.</p>
                    </div>
                    @if ($probation->isEmployeeSubmitted())
                        <span class="text-xs text-gray-500">Submitted {{ $probation->employee_submitted_at?->format('d M Y') }}</span>
                    @else
                        <span class="text-xs text-amber-600 font-semibold">Waiting for employee to submit</span>
                    @endif
                </div>
                @if ($probation->isEmployeeSubmitted())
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
                @else
                    <div class="p-6 text-sm text-gray-400">No feedback submitted yet.</div>
                @endif
            </div>

            {{-- ── Section E: Final Assessment ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Section E — Final Assessment</h2>
                    <p class="text-xs text-gray-400 mt-1">Decision Matrix: 30–50 Confirmed &middot; 20–29 Extended &middot; Below 20 Terminated — applied automatically from the total score.</p>
                </div>

                @if ($probation->isClosed())
                    <div class="p-6 space-y-4">
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Decision</p>
                            <p class="text-sm font-bold {{ $probation->decision === 'confirmed' ? 'text-emerald-700' : ($probation->decision === 'extended' ? 'text-amber-700' : 'text-red-700') }}">
                                {{ $probation->decisionLabel() }}
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Approved By</p>
                            <p class="text-sm text-gray-700">{{ $probation->approved_by_name ?? '—' }}</p>
                        </div>
                        @if ($probation->decision_notes)
                            <div>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Comment</p>
                                <p class="text-sm text-gray-700">{{ $probation->decision_notes }}</p>
                            </div>
                        @endif
                        <p class="text-xs text-gray-400">Decided by {{ $probation->decidedBy?->name ?? 'Unknown' }} on {{ $probation->decided_at?->format('d M Y') }}</p>
                    </div>
                @elseif ($probation->isPendingDecision())
                    @php $computedDecision = \App\Models\Probation::computeDecision($probation->total_score ?? 0); @endphp
                    <div class="p-6 space-y-4">
                        <div class="px-4 py-3 rounded-xl bg-gray-50 border border-gray-100">
                            <p class="text-xs text-gray-500">Total Score: <span class="font-bold text-gray-900">{{ $probation->total_score }} / {{ \App\Models\Probation::MAX_TOTAL_SCORE }}</span></p>
                            <p class="text-xs text-gray-500 mt-1">System-derived decision: <span class="font-bold {{ $computedDecision === 'confirmed' ? 'text-emerald-700' : ($computedDecision === 'extended' ? 'text-amber-700' : 'text-red-700') }}">{{ \App\Models\Probation::DECISION_LABELS[$computedDecision] }}</span></p>
                        </div>

                        <form action="{{ route('admin.probations.finalize', $probation) }}" method="POST"
                              onsubmit="return confirm('Record this decision? This closes the review.')"
                              class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Approved By</label>
                                <input type="text" name="approved_by_name" value="{{ old('approved_by_name', auth()->user()->name) }}" required
                                       placeholder="Name of the approver"
                                       class="w-full sm:w-80 px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Comment (optional)</label>
                                <p class="text-[11px] text-gray-400 mb-1.5">Visible to the manager and employee.</p>
                                <textarea name="decision_notes" rows="3"
                                          class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old('decision_notes') }}</textarea>
                            </div>

                            @if ($computedDecision === 'extended')
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">New Review Due Date</label>
                                    <input type="date" name="new_end_date" value="{{ old('new_end_date') }}" required
                                           class="w-full sm:w-64 px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                    <p class="text-[11px] text-gray-400 mt-1">Recording this decision will start a new review cycle ending on this date.</p>
                                </div>
                            @endif

                            <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-[#8B0000] rounded-xl hover:bg-[#5C0000] shadow-lg shadow-[#8B0000]/20">
                                Approve
                            </button>
                        </form>
                    </div>
                @else
                    <div class="p-6 text-sm text-gray-400">Waiting for the manager evaluation and employee feedback to be submitted before a decision can be recorded.</div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
