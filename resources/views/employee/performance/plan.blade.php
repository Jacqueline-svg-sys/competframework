<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('employee.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#7a1020]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Performance Contract</h1>
                    <p class="text-gray-500 mt-1">{{ $employee->full_name }} &middot; {{ $employee->job_title }}</p>
                </div>
            </section>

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

            @if (! $cycle)
                <div class="glass-panel rounded-[2rem] px-8 py-16 border border-white/50 text-center">
                    <div class="w-16 h-16 bg-gray-50 text-gray-300 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <h3 class="text-gray-900 font-bold text-lg">No Open Target Setting Window</h3>
                    <p class="text-gray-500 text-sm mt-1">There is not a performance cycle currently open for target setting. Check back once HR opens the window.</p>
                </div>
            @else
                @php
                    $statusColors = [
                        'draft' => 'bg-amber-100 text-amber-700',
                        'submitted' => 'bg-blue-100 text-blue-700',
                        'returned' => 'bg-red-100 text-red-700',
                        'approved' => 'bg-emerald-100 text-emerald-700',
                    ];
                    $editable = $plan->isEditableByEmployee();
                    $targetsTotal = $plan->targetsWeightTotal();
                    $ldTotal = $plan->ldWeightTotal();
                @endphp

                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50 flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <span class="text-xs text-gray-400 font-semibold uppercase tracking-widest">{{ $cycle->name }}</span>
                        <div class="mt-1">
                            <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusColors[$plan->status] ?? 'bg-gray-100 text-gray-500' }}">
                                {{ \App\Models\PerformancePlan::STATUSES[$plan->status] ?? $plan->status }}
                            </span>
                        </div>
                    </div>
                    @if ($plan->status === 'returned' && $plan->supervisor_comments)
                        <div class="max-w-md text-sm text-red-700 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                            <strong>Supervisor comments:</strong> {{ $plan->supervisor_comments }}
                        </div>
                    @endif
                </div>

                {{-- ── Core Values (Appraisal Template layout) ── --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">LMI Core Values <span class="text-gray-400 font-normal text-sm">({{ $cycle->core_values_weight }}%)</span></h2>
                            <p class="text-xs text-gray-400 mt-1">Pre-defined by HR. You will self-assess these during your Mid-Year and End-Year review.</p>
                        </div>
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
                                @foreach ($plan->coreValues as $cv)
                                    <tr>
                                        <td class="px-6 py-4 text-xs font-bold text-gray-300 align-top">{{ $loop->iteration }}.</td>
                                        <td class="px-3 py-4 font-bold text-gray-900 align-top">{{ $cv->core_value }}</td>
                                        <td class="px-3 py-4 text-gray-500 align-top">{{ $cv->target }}</td>
                                        <td class="px-3 py-4 text-right font-semibold text-gray-700 align-top">{{ $cv->weight }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ── Individual Performance Targets ── --}}
                @php
                    $targetsCount = $plan->targets->count();
                    $targetsCountValid = (! $cycle->min_targets || $targetsCount >= $cycle->min_targets)
                        && (! $cycle->max_targets || $targetsCount <= $cycle->max_targets);
                @endphp
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50" x-data="{ adding: false }">
                    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Individual Performance Targets</h2>
                            <p class="text-xs text-gray-400 mt-1">
                                Must total exactly {{ $cycle->individual_targets_weight }}%. Currently {{ $targetsTotal }}%.
                                @if ($cycle->min_targets || $cycle->max_targets)
                                    <span class="{{ $targetsCountValid ? 'text-gray-400' : 'text-[#7a1020] font-semibold' }}">
                                        Requires
                                        @if ($cycle->min_targets && $cycle->max_targets) between {{ $cycle->min_targets }} and {{ $cycle->max_targets }} targets
                                        @elseif ($cycle->min_targets) at least {{ $cycle->min_targets }} targets
                                        @else at most {{ $cycle->max_targets }} targets
                                        @endif
                                        (currently {{ $targetsCount }}).
                                    </span>
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-black {{ $targetsTotal === $cycle->individual_targets_weight ? 'text-emerald-600' : 'text-[#7a1020]' }}">{{ $targetsTotal }}%</span>
                            @if ($editable)
                                <button type="button" @click="adding = ! adding" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                                    + Add Target
                                </button>
                            @endif
                        </div>
                    </div>

                    @if ($editable)
                        <form x-show="adding" x-cloak action="{{ route('employee.performance.plan.targets.store') }}" method="POST"
                              class="p-6 border-b border-gray-100 bg-gray-50/50 space-y-4">
                            @csrf
                            <table class="w-full text-sm border-collapse">
                                <tbody>
                                    <tr>
                                        <td class="align-top pr-3" style="width:30%">
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Key Performance Area</label>
                                            <input type="text" name="key_performance_area" maxlength="50" placeholder="e.g. Recruitment and Selection" required
                                                   class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                            <p class="text-[10px] text-gray-400 mt-1">Max 50 characters</p>
                                        </td>
                                        <td class="align-top pr-3" style="width:45%">
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Target / Objective</label>
                                            <textarea name="objective" rows="2" maxlength="300" required placeholder="e.g. Complete all recruitment requests by close of Q3"
                                                      class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white resize-none"></textarea>
                                            <p class="text-[10px] text-gray-400 mt-1">Max 300 characters</p>
                                        </td>
                                        <td class="align-top" style="width:25%">
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Weight %</label>
                                            <input type="number" name="weight" value="0" min="0" max="100" required class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#7a1020] rounded-lg hover:bg-[#5C0000]">Save Target</button>
                        </form>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                    <th class="w-10 px-6 py-3 text-left">#</th>
                                    <th class="px-3 py-3 text-left">Key Performance Area</th>
                                    <th class="px-3 py-3 text-left">Target / Objective</th>
                                    <th class="w-20 px-3 py-3 text-right">Weight</th>
                                    @if ($editable)
                                        <th class="w-20 px-6 py-3 text-right">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($plan->targets as $target)
                                    <tr x-data="{ editing: false }">
                                        <td class="px-6 py-4 text-xs font-bold text-gray-300 align-top">{{ $loop->iteration }}.</td>

                                        <template x-if="! editing">
                                            <td class="px-3 py-4 align-top">
                                                <p class="font-bold text-gray-900">{{ $target->key_performance_area }}</p>
                                            </td>
                                        </template>
                                        <template x-if="editing">
                                            <td class="px-3 py-4 align-top">
                                                <form :id="'edit-target-{{ $target->id }}'" action="{{ route('employee.performance.plan.targets.update', $target) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="key_performance_area" maxlength="50" value="{{ $target->key_performance_area }}"
                                                           class="w-full px-2 py-1.5 text-sm rounded-lg border border-gray-200 bg-white" required>
                                                </form>
                                            </td>
                                        </template>

                                        <template x-if="! editing">
                                            <td class="px-3 py-4 text-gray-500 align-top">
                                                {{ $target->objective }}
                                            </td>
                                        </template>
                                        <template x-if="editing">
                                            <td class="px-3 py-4 align-top">
                                                <textarea name="objective" form="edit-target-{{ $target->id }}" rows="2" maxlength="300" required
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

                                        @if ($editable)
                                            <td class="px-6 py-4 align-top">
                                                <div class="flex items-center justify-end gap-2">
                                                    <template x-if="editing">
                                                        <button type="submit" form="edit-target-{{ $target->id }}" class="text-emerald-600 hover:text-emerald-700" title="Save">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        </button>
                                                    </template>
                                                    <button type="button" @click="editing = ! editing" class="text-gray-400 hover:text-[#7a1020]" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </button>
                                                    <form action="{{ route('employee.performance.plan.targets.destroy', $target) }}" method="POST"
                                                          onsubmit="return confirm('Remove this target?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-gray-400 hover:text-red-600" title="Delete">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $editable ? 5 : 4 }}" class="px-6 py-8 text-center text-sm text-gray-400">No targets added yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- ── Learning & Development ── --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50" x-data="{ adding: false }">
                    <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                        <div>
                            <h2 class="text-lg font-bold text-gray-900">Learning &amp; Development</h2>
                            <p class="text-xs text-gray-400 mt-1">Must total exactly {{ $cycle->ld_weight }}%. Currently {{ $ldTotal }}%.</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-black {{ $ldTotal === $cycle->ld_weight ? 'text-emerald-600' : 'text-[#7a1020]' }}">{{ $ldTotal }}%</span>
                            @if ($editable)
                                <button type="button" @click="adding = ! adding" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                                    + Add Objective
                                </button>
                            @endif
                        </div>
                    </div>

                    @if ($editable)
                        <form x-show="adding" x-cloak action="{{ route('employee.performance.plan.ld.store') }}" method="POST"
                              class="p-6 border-b border-gray-100 bg-gray-50/50 space-y-4">
                            @csrf
                            <table class="w-full text-sm border-collapse">
                                <tbody>
                                    <tr>
                                        <td class="align-top pr-3" style="width:30%">
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Key Performance Area</label>
                                            <input type="text" name="learning_need" maxlength="50" required placeholder="e.g. Data Analysis"
                                                   class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                        </td>
                                        <td class="align-top pr-3" style="width:45%">
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Target / Objective</label>
                                            <textarea name="development_activity" rows="2" maxlength="300" required placeholder="e.g. Complete Excel for HR training by Q3"
                                                      class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white resize-none"></textarea>
                                        </td>
                                        <td class="align-top" style="width:25%">
                                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Weight %</label>
                                            <input type="number" name="weight" value="0" min="0" max="100" required class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                        </td>
                                    </tr>
                                </tbody>
                            </table>

                            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-[#7a1020] rounded-lg hover:bg-[#5C0000]">Save Objective</button>
                        </form>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                    <th class="w-10 px-6 py-3 text-left">#</th>
                                    <th class="px-3 py-3 text-left">Key Performance Area</th>
                                    <th class="px-3 py-3 text-left">Target / Objective</th>
                                    <th class="w-20 px-3 py-3 text-right">Weight</th>
                                    @if ($editable)
                                        <th class="w-20 px-6 py-3 text-right">Actions</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($plan->ldObjectives as $ld)
                                    <tr x-data="{ editing: false }">
                                        <td class="px-6 py-4 text-xs font-bold text-gray-300 align-top">{{ $loop->iteration }}.</td>

                                        <template x-if="! editing">
                                            <td class="px-3 py-4 align-top">
                                                <p class="font-bold text-gray-900">{{ $ld->learning_need }}</p>
                                            </td>
                                        </template>
                                        <template x-if="editing">
                                            <td class="px-3 py-4 align-top">
                                                <form :id="'edit-ld-{{ $ld->id }}'" action="{{ route('employee.performance.plan.ld.update', $ld) }}" method="POST">
                                                    @csrf
                                                    @method('PUT')
                                                    <input type="text" name="learning_need" maxlength="50" value="{{ $ld->learning_need }}"
                                                           class="w-full px-2 py-1.5 text-sm rounded-lg border border-gray-200 bg-white" required>
                                                </form>
                                            </td>
                                        </template>

                                        <template x-if="! editing">
                                            <td class="px-3 py-4 text-gray-500 align-top">
                                                {{ $ld->development_activity }}
                                            </td>
                                        </template>
                                        <template x-if="editing">
                                            <td class="px-3 py-4 align-top">
                                                <textarea name="development_activity" form="edit-ld-{{ $ld->id }}" rows="2" maxlength="300" required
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

                                        @if ($editable)
                                            <td class="px-6 py-4 align-top">
                                                <div class="flex items-center justify-end gap-2">
                                                    <template x-if="editing">
                                                        <button type="submit" form="edit-ld-{{ $ld->id }}" class="text-emerald-600 hover:text-emerald-700" title="Save">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                                                        </button>
                                                    </template>
                                                    <button type="button" @click="editing = ! editing" class="text-gray-400 hover:text-[#7a1020]" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </button>
                                                    <form action="{{ route('employee.performance.plan.ld.destroy', $ld) }}" method="POST"
                                                          onsubmit="return confirm('Remove this objective?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-gray-400 hover:text-red-600" title="Delete">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ $editable ? 5 : 4 }}" class="px-6 py-8 text-center text-sm text-gray-400">No Learning &amp; Development objectives added yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($editable)
                    <form action="{{ route('employee.performance.plan.submit') }}" method="POST" class="pb-8">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Submit this plan to your supervisor for approval?')"
                                class="inline-flex items-center gap-2 bg-[#7a1020] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-[#7a1020]/20 transition-all active:scale-95">
                            Submit for Approval
                        </button>
                    </form>
                @endif
            @endif
        </div>
    </main>
</body>
</html>