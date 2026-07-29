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
                $statusColors = [
                    'draft' => 'bg-amber-100 text-amber-700',
                    'submitted' => 'bg-blue-100 text-blue-700',
                    'returned' => 'bg-red-100 text-red-700',
                    'approved' => 'bg-emerald-100 text-emerald-700',
                ];
            @endphp

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            <section class="flex items-center gap-4">
                <a href="{{ route('admin.performance-plans.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $plan->employee->full_name ?? 'Employee deleted' }}'s Plan</h1>
                    <p class="text-gray-500 mt-1">
                        {{ $plan->cycle->name ?? 'Cycle deleted' }}
                        @if ($plan->employee)
                            &middot; {{ $plan->employee->job_title }}
                            &middot; {{ $plan->employee->subsidiary?->name ?? '—' }}
                            @if ($plan->employee->manager)
                                &middot; Reports to {{ $plan->employee->manager->name }}
                            @endif
                        @endif
                    </p>
                </div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusColors[$plan->status] ?? 'bg-gray-100 text-gray-500' }}">
                    {{ \App\Models\PerformancePlan::STATUSES[$plan->status] ?? $plan->status }}
                </span>
                <form action="{{ route('admin.performance-plans.destroy', $plan) }}" method="POST"
                      onsubmit="return confirm('Permanently delete this performance contract? This cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                        Delete
                    </button>
                </form>
            </section>

            @if ($plan->status === 'returned' && $plan->supervisor_comments)
                <div class="glass-panel rounded-2xl px-6 py-4 border border-red-200 bg-red-50">
                    <p class="text-sm text-red-800"><strong>Supervisor comments:</strong> {{ $plan->supervisor_comments }}</p>
                </div>
            @endif

            {{-- ── Performance Ratings (compact) ── --}}
            @if ($plan->cycle)
                @php
                    $midYearSelfScore = $plan->midYearSelfOverallScore();
                    $midYearSupervisorScore = $plan->midYearSupervisorOverallScore();
                    $midYearSelfBand = $midYearSelfScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $midYearSelfScore) : null;
                    $midYearSupervisorBand = $midYearSupervisorScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $midYearSupervisorScore) : null;

                    $endYearSelfScore = $plan->endYearSelfOverallScore();
                    $endYearSupervisorScore = $plan->endYearSupervisorOverallScore();
                    $endYearSelfBand = $endYearSelfScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $endYearSelfScore) : null;
                    $endYearSupervisorBand = $endYearSupervisorScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $endYearSupervisorScore) : null;
                    $endYearCalibratedScore = $plan->isEndYearCalibrated() ? $plan->endYearCalibrationFinalScore() : null;
                    $endYearCalibratedBand = $endYearCalibratedScore !== null ? \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $endYearCalibratedScore) : null;
                @endphp

                @if ($midYearSelfScore !== null || $midYearSupervisorScore !== null)
                    <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">Mid-Year Total</p>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @include('components.score-rating-block', ['label' => 'Self', 'labelColor' => 'text-blue-400', 'score' => $midYearSelfScore, 'band' => $midYearSelfBand])
                            @include('components.score-rating-block', ['label' => 'Supervisor', 'labelColor' => 'text-gray-400', 'score' => $midYearSupervisorScore, 'band' => $midYearSupervisorBand])
                        </div>
                    </div>
                @endif

                @if ($endYearSelfScore !== null || $endYearSupervisorScore !== null)
                    <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                        <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-3">End-Year Total</p>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            @include('components.score-rating-block', ['label' => 'Self', 'labelColor' => 'text-blue-400', 'score' => $endYearSelfScore, 'band' => $endYearSelfBand])
                            @include('components.score-rating-block', ['label' => 'Supervisor', 'labelColor' => 'text-gray-400', 'score' => $endYearSupervisorScore, 'band' => $endYearSupervisorBand])
                            @include('components.score-rating-block', ['label' => 'Calibrated', 'labelColor' => 'text-[#8B0000]/60', 'score' => $endYearCalibratedScore, 'band' => $endYearCalibratedBand, 'notReadyText' => 'Not calibrated'])
                        </div>
                    </div>
                @endif
            @endif

            {{-- ── Core Values ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">LMI Core Values <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->core_values_weight ?? '—' }}%)</span></h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                <th class="w-10 px-6 py-3 text-left">#</th>
                                <th class="px-3 py-3 text-left">Key Performance Area</th>
                                <th class="px-3 py-3 text-left">Target / Objective</th>
                                <th class="w-20 px-3 py-3 text-right">Weight</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($plan->coreValues as $cv)
                                <tr>
                                    <td class="px-6 py-4 text-xs font-bold text-gray-300 align-top">{{ $loop->iteration }}.</td>
                                    <td class="px-3 py-4 font-bold text-gray-900 align-top">{{ $cv->core_value }}</td>
                                    <td class="px-3 py-4 text-gray-500 align-top">{{ $cv->target }}</td>
                                    <td class="px-3 py-4 text-right font-semibold text-gray-700 align-top">{{ $cv->weight }}%</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-6 py-8 text-center text-sm text-gray-400">No core values recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ── Individual Performance Targets ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50" x-data="{ adding: false }">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-lg font-bold text-gray-900">Individual Performance Targets</h2>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-black {{ $plan->targetsWeightTotal() === ($plan->cycle->individual_targets_weight ?? null) ? 'text-emerald-600' : 'text-[#8B0000]' }}">
                            {{ $plan->targetsWeightTotal() }}%
                        </span>
                        <button type="button" @click="adding = ! adding" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            + Add Target
                        </button>
                    </div>
                </div>

                <form x-show="adding" x-cloak action="{{ route('admin.performance-plans.targets.store', $plan) }}" method="POST"
                          class="p-6 border-b border-gray-100 bg-gray-50/50">
                        @csrf
                        <table class="w-full text-sm border-collapse">
                            <tbody>
                                <tr>
                                    <td class="align-top pr-3" style="width:30%">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Key Performance Area</label>
                                        <input type="text" name="key_performance_area" maxlength="255" placeholder="e.g. Recruitment and Selection" required
                                               class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                    </td>
                                    <td class="align-top pr-3" style="width:45%">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Target / Objective</label>
                                        <textarea name="objective" rows="2" placeholder="e.g. Complete all recruitment requests by close of Q3" required
                                                  class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white resize-none"></textarea>
                                    </td>
                                    <td class="align-top" style="width:25%">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Weight %</label>
                                        <input type="number" name="weight" value="0" min="0" max="100" required class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="submit" class="mt-4 px-4 py-2 text-xs font-semibold text-white bg-[#8B0000] rounded-lg hover:bg-[#5C0000]">Add Target</button>
                    </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                <th class="w-10 px-6 py-3 text-left">#</th>
                                <th class="px-3 py-3 text-left">Key Performance Area</th>
                                <th class="px-3 py-3 text-left">Target / Objective</th>
                                <th class="w-20 px-3 py-3 text-right">Weight</th>
                                <th class="w-20 px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($plan->targets as $target)
                                <tr x-data="{ editing: false }">
                                    <td class="px-6 py-4 text-xs font-bold text-gray-300 align-top">{{ $loop->iteration }}.</td>

                                    <template x-if="! editing">
                                        <td class="px-3 py-4 font-bold text-gray-900 align-top">{{ $target->key_performance_area }}</td>
                                    </template>
                                    <template x-if="editing">
                                        <td class="px-3 py-4 align-top">
                                            <form :id="'edit-target-{{ $target->id }}'" action="{{ route('admin.performance-plans.targets.update', [$plan, $target]) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="key_performance_area" maxlength="255" value="{{ $target->key_performance_area }}"
                                                       class="w-full px-2 py-1.5 text-sm rounded-lg border border-gray-200 bg-white" required>
                                            </form>
                                        </td>
                                    </template>

                                    <template x-if="! editing">
                                        <td class="px-3 py-4 text-gray-500 align-top">{{ $target->objective }}</td>
                                    </template>
                                    <template x-if="editing">
                                        <td class="px-3 py-4 align-top">
                                            <textarea name="objective" form="edit-target-{{ $target->id }}" rows="2" required
                                                      class="w-full px-2 py-1.5 text-sm rounded-lg border border-gray-200 bg-white resize-none">{{ $target->objective }}</textarea>
                                        </td>
                                    </template>

                                    <template x-if="! editing">
                                        <td class="px-3 py-4 text-right font-semibold text-gray-700 align-top">{{ $target->weight }}%</td>
                                    </template>
                                    <template x-if="editing">
                                        <td class="px-3 py-4 align-top">
                                            <input type="number" name="weight" form="edit-target-{{ $target->id }}" value="{{ $target->weight }}" min="0" max="100" required
                                                   class="w-16 px-2 py-1.5 text-sm rounded-lg border border-gray-200 bg-white text-right">
                                        </td>
                                    </template>

                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-center justify-end gap-2">
                                            <template x-if="editing">
                                                <button type="submit" form="edit-target-{{ $target->id }}" class="text-emerald-600 hover:text-emerald-700" title="Save">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </button>
                                            </template>
                                            <button type="button" @click="editing = ! editing" class="text-gray-400 hover:text-[#8B0000]" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <form action="{{ route('admin.performance-plans.targets.destroy', [$plan, $target]) }}" method="POST"
                                                  onsubmit="return confirm('Remove this target?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600" title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400">No targets recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- ── Learning & Development ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50" x-data="{ adding: false }">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-lg font-bold text-gray-900">Learning &amp; Development</h2>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-black {{ $plan->ldWeightTotal() === ($plan->cycle->ld_weight ?? null) ? 'text-emerald-600' : 'text-[#8B0000]' }}">
                            {{ $plan->ldWeightTotal() }}%
                        </span>
                        <button type="button" @click="adding = ! adding" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            + Add Objective
                        </button>
                    </div>
                </div>

                <form x-show="adding" x-cloak action="{{ route('admin.performance-plans.ld.store', $plan) }}" method="POST"
                          class="p-6 border-b border-gray-100 bg-gray-50/50">
                        @csrf
                        <table class="w-full text-sm border-collapse">
                            <tbody>
                                <tr>
                                    <td class="align-top pr-3" style="width:30%">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Key Performance Area</label>
                                        <input type="text" name="learning_need" maxlength="255" required placeholder="e.g. Data Analysis"
                                               class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                    </td>
                                    <td class="align-top pr-3" style="width:45%">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Target / Objective</label>
                                        <textarea name="development_activity" rows="2" placeholder="e.g. Complete Excel for HR training by Q3" required
                                                  class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white resize-none"></textarea>
                                    </td>
                                    <td class="align-top" style="width:25%">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Weight %</label>
                                        <input type="number" name="weight" value="0" min="0" max="100" required class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <button type="submit" class="mt-4 px-4 py-2 text-xs font-semibold text-white bg-[#8B0000] rounded-lg hover:bg-[#5C0000]">Add Objective</button>
                    </form>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                <th class="w-10 px-6 py-3 text-left">#</th>
                                <th class="px-3 py-3 text-left">Key Performance Area</th>
                                <th class="px-3 py-3 text-left">Target / Objective</th>
                                <th class="w-20 px-3 py-3 text-right">Weight</th>
                                <th class="w-20 px-6 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($plan->ldObjectives as $ld)
                                <tr x-data="{ editing: false }">
                                    <td class="px-6 py-4 text-xs font-bold text-gray-300 align-top">{{ $loop->iteration }}.</td>

                                    <template x-if="! editing">
                                        <td class="px-3 py-4 font-bold text-gray-900 align-top">{{ $ld->learning_need }}</td>
                                    </template>
                                    <template x-if="editing">
                                        <td class="px-3 py-4 align-top">
                                            <form :id="'edit-ld-{{ $ld->id }}'" action="{{ route('admin.performance-plans.ld.update', [$plan, $ld]) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="learning_need" maxlength="255" value="{{ $ld->learning_need }}"
                                                       class="w-full px-2 py-1.5 text-sm rounded-lg border border-gray-200 bg-white" required>
                                            </form>
                                        </td>
                                    </template>

                                    <template x-if="! editing">
                                        <td class="px-3 py-4 text-gray-500 align-top">{{ $ld->development_activity }}</td>
                                    </template>
                                    <template x-if="editing">
                                        <td class="px-3 py-4 align-top">
                                            <textarea name="development_activity" form="edit-ld-{{ $ld->id }}" rows="2" required
                                                      class="w-full px-2 py-1.5 text-sm rounded-lg border border-gray-200 bg-white resize-none">{{ $ld->development_activity }}</textarea>
                                        </td>
                                    </template>

                                    <template x-if="! editing">
                                        <td class="px-3 py-4 text-right font-semibold text-gray-700 align-top">{{ $ld->weight }}%</td>
                                    </template>
                                    <template x-if="editing">
                                        <td class="px-3 py-4 align-top">
                                            <input type="number" name="weight" form="edit-ld-{{ $ld->id }}" value="{{ $ld->weight }}" min="0" max="100" required
                                                   class="w-16 px-2 py-1.5 text-sm rounded-lg border border-gray-200 bg-white text-right">
                                        </td>
                                    </template>

                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-center justify-end gap-2">
                                            <template x-if="editing">
                                                <button type="submit" form="edit-ld-{{ $ld->id }}" class="text-emerald-600 hover:text-emerald-700" title="Save">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                </button>
                                            </template>
                                            <button type="button" @click="editing = ! editing" class="text-gray-400 hover:text-[#8B0000]" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <form action="{{ route('admin.performance-plans.ld.destroy', [$plan, $ld]) }}" method="POST"
                                                  onsubmit="return confirm('Remove this objective?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600" title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400">No L&amp;D objectives recorded.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</body>
</html>
