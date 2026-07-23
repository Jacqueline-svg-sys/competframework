<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            @php
                $editable = $plan->isEndYearCalibrationOpenFor($plan->employee);
                $selfScore = $plan->endYearSelfOverallScore();
                $selfBand = $selfScore !== null ? \App\Models\PerformanceRatingBand::bandFor($cycle, $selfScore) : null;
                $preScore = $plan->endYearCalibrationPreScore();
                $preBand = $preScore !== null ? \App\Models\PerformanceRatingBand::bandFor($cycle, $preScore) : null;
                $finalScore = $plan->endYearCalibrationFinalScore();
                $finalBand = $finalScore !== null ? \App\Models\PerformanceRatingBand::bandFor($cycle, $finalScore) : null;
                $committeeScore = $plan->endYearCommitteeCalibrationScore();
            @endphp

            <section class="flex items-center gap-4">
                <a href="{{ route('admin.performance-cycles.end-year-calibration.index', $cycle) }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $plan->employee->full_name }}'s End-Year Calibration</h1>
                    <p class="text-gray-500 mt-1">{{ $cycle->name }} &middot; {{ $plan->employee->job_title }}</p>
                </div>
                @if ($plan->isEndYearCalibrated())
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Calibrated</span>
                @else
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">Pending</span>
                @endif
            </section>

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl">
                    @foreach ($errors->all() as $error)
                        <p class="text-sm font-medium text-red-800">{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50 grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-xl border border-blue-100 bg-blue-50/40 p-3">
                    @include('components.score-rating-block', ['label' => 'Employee Score', 'labelColor' => 'text-blue-400', 'score' => $selfScore, 'band' => $selfBand, 'notReadyText' => 'Not scored'])
                </div>
                <div class="rounded-xl border border-gray-200 bg-gray-50/50 p-3">
                    @include('components.score-rating-block', ['label' => 'Manager Score', 'labelColor' => 'text-gray-400', 'score' => $preScore, 'band' => $preBand, 'notReadyText' => 'Not scored'])
                </div>
                <div class="rounded-xl border border-[#8B0000]/10 bg-[#8B0000]/5 p-3">
                    @include('components.score-rating-block', ['label' => $plan->isEndYearCalibrated() ? 'Final Calibration Score' : 'Projected Calibration Score', 'labelColor' => 'text-[#8B0000]/60', 'score' => $finalScore, 'band' => $finalBand, 'notReadyText' => 'Not scored'])
                </div>
            </div>

            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-lg font-bold text-gray-900">LMI Core Values <span class="text-gray-400 font-normal text-sm">({{ $cycle->core_values_weight }}%)</span></h2>
                    @if ($editable)
                        <span class="text-xs text-gray-400">The committee may adjust any Core Value's score and comment below — none are required.</span>
                    @endif
                </div>
                @if ($editable)
                    <form action="{{ route('admin.performance-cycles.end-year-calibration.core-values.update', [$cycle, $plan]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->coreValues as $cv)
                                @include('admin.performance-cycles.end-year-calibration.partials.core-value-edit-row', ['cv' => $cv, 'index' => $loop->index])
                            @endforeach
                        </div>
                        <div class="px-6 py-4 border-t border-gray-100">
                            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#8B0000] rounded-lg hover:bg-[#5C0000]">
                                Save Core Value Scores
                            </button>
                        </div>
                    </form>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($plan->coreValues as $cv)
                            @include('admin.performance-cycles.end-year-calibration.partials.score-row', ['row' => $cv, 'title' => $cv->core_value, 'subtitle' => $cv->target])
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-lg font-bold text-gray-900">Individual Performance Targets <span class="text-gray-400 font-normal text-sm">({{ $cycle->individual_targets_weight }}%)</span></h2>
                    @if ($editable)
                        <span class="text-xs text-gray-400">The committee may adjust any target's supervisor score below — none are required.</span>
                    @endif
                </div>
                @if ($editable)
                    <form action="{{ route('admin.performance-cycles.end-year-calibration.targets.update', [$cycle, $plan]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->targets as $target)
                                @include('admin.performance-cycles.end-year-calibration.partials.target-edit-row', ['target' => $target, 'index' => $loop->index])
                            @endforeach
                        </div>
                        <div class="px-6 py-4 border-t border-gray-100">
                            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#8B0000] rounded-lg hover:bg-[#5C0000]">
                                Save Target Scores
                            </button>
                        </div>
                    </form>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($plan->targets as $target)
                            @include('admin.performance-cycles.end-year-calibration.partials.score-row', ['row' => $target, 'title' => $target->key_performance_area, 'subtitle' => $target->objective])
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-lg font-bold text-gray-900">Learning &amp; Development <span class="text-gray-400 font-normal text-sm">({{ $cycle->ld_weight }}%)</span></h2>
                    @if ($editable)
                        <span class="text-xs text-gray-400">The committee may adjust any objective's supervisor score and comment below — none are required.</span>
                    @endif
                </div>
                @if ($editable)
                    <form action="{{ route('admin.performance-cycles.end-year-calibration.ld.update', [$cycle, $plan]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="divide-y divide-gray-100">
                            @foreach ($plan->ldObjectives as $ld)
                                @include('admin.performance-cycles.end-year-calibration.partials.ld-edit-row', ['ld' => $ld, 'index' => $loop->index])
                            @endforeach
                        </div>
                        <div class="px-6 py-4 border-t border-gray-100">
                            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#8B0000] rounded-lg hover:bg-[#5C0000]">
                                Save L&amp;D Scores
                            </button>
                        </div>
                    </form>
                @else
                    <div class="divide-y divide-gray-100">
                        @foreach ($plan->ldObjectives as $ld)
                            @include('admin.performance-cycles.end-year-calibration.partials.score-row', ['row' => $ld, 'title' => $ld->learning_need, 'subtitle' => $ld->development_activity])
                        @endforeach
                    </div>
                @endif
            </div>

            @include('components.plan-attachments-list', ['plan' => $plan])

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                <h2 class="text-lg font-bold text-gray-900 mb-1">End-Year Calibration Decision</h2>

                @if ($plan->isEndYearCalibrated())
                    <p class="text-sm text-gray-500 mb-4">Approved by {{ $plan->end_year_calibrated_by_name ?? $plan->endYearCalibratedBy?->name ?? 'Unknown' }} on {{ $plan->end_year_calibrated_at->format('d M Y H:i') }}.</p>
                    <div class="rounded-xl border border-gray-200 bg-gray-50/50 p-4 mb-4">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-1">Justification</p>
                        <p class="text-sm text-gray-700">{{ $plan->end_year_calibration_comment ?: 'No adjustment — approved at the pre-calibration score.' }}</p>
                    </div>
                @endif

                @if ($editable)
                    <p class="text-sm text-gray-500 mb-4">
                        @if ($plan->isEndYearCalibrated())
                            The committee member may revise the approved rating below — a justification comment is required for any change from the pre-calibration score.
                        @else
                            Adjust the score only if calibration warrants it. A justification comment is required for any change from the pre-calibration score.
                        @endif
                    </p>
                    <form action="{{ route('admin.performance-cycles.end-year-calibration.update', [$cycle, $plan]) }}" method="POST" class="space-y-4"
                          x-data="{ score: '{{ old('calibration_score', $plan->end_year_calibration_score ?? $committeeScore ?? $preScore) }}' }">
                        @csrf
                        @method('PUT')
                        <div class="max-w-xs">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Final Score (%)</label>
                            <div class="flex items-center gap-2">
                                <input type="number" step="0.1" name="calibration_score" x-model="score"
                                       class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                @if ($committeeScore !== null)
                                    <button type="button" @click="score = {{ $committeeScore }}"
                                            class="shrink-0 px-3 py-3 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-xl hover:bg-gray-50 whitespace-nowrap"
                                            title="Use the committee's calculated score ({{ number_format($committeeScore, 1) }}%)">
                                        Use Committee Score
                                    </button>
                                @endif
                            </div>
                            <p class="text-[11px] text-gray-400 mt-1.5">Enter a score manually, or use the committee's calculated score (sum of its Core Value, Target, and L&amp;D scores above — any row left as "No change" uses the Manager Score for that row){{ $committeeScore === null ? ' — not available until the Manager Score itself is complete' : '' }}.</p>
                        </div>
                        <div class="max-w-xs">
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Approved By (Name)</label>
                            <input type="text" name="calibrated_by_name" value="{{ old('calibrated_by_name', $plan->end_year_calibrated_by_name) }}" required
                                   placeholder="Committee member's name"
                                   class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Justification Comment</label>
                            <textarea name="calibration_comment" rows="3" placeholder="Required only if you change the score above"
                                      class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old('calibration_comment', $plan->end_year_calibration_comment) }}</textarea>
                        </div>
                        <button type="submit" onclick="return confirm('{{ $plan->isEndYearCalibrated() ? 'Save this revised rating?' : 'Approve this final rating?' }}')"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            {{ $plan->isEndYearCalibrated() ? 'Save Revised Rating' : 'Approve Final Rating' }}
                        </button>
                    </form>
                @elseif (! $plan->isEndYearCalibrated())
                    <p class="text-sm text-gray-500">End-Year Calibration is not currently open for this employee.</p>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
