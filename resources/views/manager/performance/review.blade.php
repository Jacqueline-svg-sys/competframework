<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            @php
                $statusColors = [
                    'draft' => 'bg-amber-100 text-amber-700',
                    'submitted' => 'bg-blue-100 text-blue-700',
                    'returned' => 'bg-red-100 text-red-700',
                    'approved' => 'bg-emerald-100 text-emerald-700',
                ];
            @endphp

            <section class="flex items-center gap-4">
                <a href="{{ route('manager.performance.plans.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $plan->employee->full_name }}'s Plan</h1>
                    <p class="text-gray-500 mt-1">{{ $plan->cycle->name ?? 'Cycle deleted' }}</p>
                </div>
                <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold {{ $statusColors[$plan->status] ?? 'bg-gray-100 text-gray-500' }}">
                    {{ \App\Models\PerformancePlan::STATUSES[$plan->status] ?? $plan->status }}
                </span>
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

            {{-- ── Core Values ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">LMI Core Values <span class="text-gray-400 font-normal text-sm">({{ $plan->cycle->core_values_weight }}%)</span></h2>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($plan->coreValues as $cv)
                        <div class="px-6 py-4">
                            <div class="flex items-start justify-between gap-4">
                                <div class="flex gap-3">
                                    <span class="text-xs font-bold text-gray-300 mt-0.5">{{ $loop->iteration }}.</span>
                                    <div>
                                        <p class="font-bold text-gray-900 text-sm">{{ $cv->core_value }}</p>
                                        <p class="text-xs text-gray-500 mt-1">{{ $cv->target }}</p>
                                    </div>
                                </div>
                                <span class="text-xs font-semibold text-gray-500 shrink-0">{{ $cv->weight }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @php $managerCanEdit = $plan->isEditableByManager(); @endphp

            {{-- ── Individual Performance Targets ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50" x-data="{ adding: false }">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-lg font-bold text-gray-900">Individual Performance Targets</h2>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-black {{ $plan->targetsWeightTotal() === $plan->cycle->individual_targets_weight ? 'text-emerald-600' : 'text-[#8B0000]' }}">
                            {{ $plan->targetsWeightTotal() }}%
                        </span>
                        @if ($managerCanEdit)
                            <button type="button" @click="adding = ! adding" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                                + Add Target
                            </button>
                        @endif
                    </div>
                </div>

                @if ($managerCanEdit)
                    <form x-show="adding" x-cloak action="{{ route('manager.performance.plans.targets.store', $plan) }}" method="POST"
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
                @endif

                <div class="divide-y divide-gray-100">
                    @forelse ($plan->targets as $target)
                        <div class="px-6 py-4" x-data="{ editing: false }">
                            <template x-if="! editing">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex gap-3">
                                        <span class="text-xs font-bold text-gray-300 mt-0.5">{{ $loop->iteration }}.</span>
                                        <div>
                                            <p class="font-bold text-gray-900 text-sm">{{ $target->key_performance_area }}</p>
                                            <p class="text-xs text-gray-600 mt-1">{{ $target->objective }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="text-xs font-semibold text-gray-500">{{ $target->weight }}%</span>
                                        @if ($managerCanEdit)
                                            <button type="button" @click="editing = true" class="text-gray-400 hover:text-[#8B0000]" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <form action="{{ route('manager.performance.plans.targets.destroy', [$plan, $target]) }}" method="POST"
                                                  onsubmit="return confirm('Remove this target?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600" title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </template>
                            @if ($managerCanEdit)
                                <template x-if="editing">
                                    <form action="{{ route('manager.performance.plans.targets.update', [$plan, $target]) }}" method="POST" class="space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <div class="flex gap-3">
                                            <span class="text-xs font-bold text-gray-300 mt-2.5">{{ $loop->iteration }}.</span>
                                            <div class="flex-1 grid grid-cols-1 sm:grid-cols-[1fr_1fr_auto] gap-3">
                                                <input type="text" name="key_performance_area" maxlength="255" value="{{ $target->key_performance_area }}" required
                                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                                <textarea name="objective" rows="2" required
                                                          class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white resize-none">{{ $target->objective }}</textarea>
                                                <input type="number" name="weight" value="{{ $target->weight }}" min="0" max="100" required
                                                       class="w-20 px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white text-right">
                                            </div>
                                        </div>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="editing = false" class="px-3 py-1.5 text-xs font-semibold text-gray-500 hover:text-gray-700">Cancel</button>
                                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-white bg-[#8B0000] rounded-lg hover:bg-[#5C0000]">Save</button>
                                        </div>
                                    </form>
                                </template>
                            @endif
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-gray-400">No targets recorded.</div>
                    @endforelse
                </div>
            </div>

            {{-- ── Learning & Development ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50" x-data="{ adding: false }">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                    <h2 class="text-lg font-bold text-gray-900">Learning &amp; Development</h2>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-black {{ $plan->ldWeightTotal() === $plan->cycle->ld_weight ? 'text-emerald-600' : 'text-[#8B0000]' }}">
                            {{ $plan->ldWeightTotal() }}%
                        </span>
                        @if ($managerCanEdit)
                            <button type="button" @click="adding = ! adding" class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                                + Add Objective
                            </button>
                        @endif
                    </div>
                </div>

                @if ($managerCanEdit)
                    <form x-show="adding" x-cloak action="{{ route('manager.performance.plans.ld.store', $plan) }}" method="POST"
                          class="p-6 border-b border-gray-100 bg-gray-50/50">
                        @csrf
                        <table class="w-full text-sm border-collapse">
                            <tbody>
                                <tr>
                                    <td class="align-top pr-3" style="width:30%">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Learning Need</label>
                                        <input type="text" name="learning_need" maxlength="255" required placeholder="e.g. Data Analysis"
                                               class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                    </td>
                                    <td class="align-top pr-3" style="width:45%">
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Development Activity</label>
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
                @endif

                <div class="divide-y divide-gray-100">
                    @forelse ($plan->ldObjectives as $ld)
                        <div class="px-6 py-4" x-data="{ editing: false }">
                            <template x-if="! editing">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex gap-3">
                                        <span class="text-xs font-bold text-gray-300 mt-0.5">{{ $loop->iteration }}.</span>
                                        <div>
                                            <p class="font-bold text-gray-900 text-sm">{{ $ld->learning_need }}</p>
                                            <p class="text-xs text-gray-600 mt-1">{{ $ld->development_activity }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-3 shrink-0">
                                        <span class="text-xs font-semibold text-gray-500">{{ $ld->weight }}%</span>
                                        @if ($managerCanEdit)
                                            <button type="button" @click="editing = true" class="text-gray-400 hover:text-[#8B0000]" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                            </button>
                                            <form action="{{ route('manager.performance.plans.ld.destroy', [$plan, $ld]) }}" method="POST"
                                                  onsubmit="return confirm('Remove this objective?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-600" title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            </template>
                            @if ($managerCanEdit)
                                <template x-if="editing">
                                    <form action="{{ route('manager.performance.plans.ld.update', [$plan, $ld]) }}" method="POST" class="space-y-2">
                                        @csrf
                                        @method('PUT')
                                        <div class="flex gap-3">
                                            <span class="text-xs font-bold text-gray-300 mt-2.5">{{ $loop->iteration }}.</span>
                                            <div class="flex-1 grid grid-cols-1 sm:grid-cols-[1fr_1fr_auto] gap-3">
                                                <input type="text" name="learning_need" maxlength="255" value="{{ $ld->learning_need }}" required
                                                       class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white">
                                                <textarea name="development_activity" rows="2" required
                                                          class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white resize-none">{{ $ld->development_activity }}</textarea>
                                                <input type="number" name="weight" value="{{ $ld->weight }}" min="0" max="100" required
                                                       class="w-20 px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white text-right">
                                            </div>
                                        </div>
                                        <div class="flex justify-end gap-2">
                                            <button type="button" @click="editing = false" class="px-3 py-1.5 text-xs font-semibold text-gray-500 hover:text-gray-700">Cancel</button>
                                            <button type="submit" class="px-3 py-1.5 text-xs font-semibold text-white bg-[#8B0000] rounded-lg hover:bg-[#5C0000]">Save</button>
                                        </div>
                                    </form>
                                </template>
                            @endif
                        </div>
                    @empty
                        <div class="px-6 py-8 text-center text-sm text-gray-400">No L&amp;D objectives recorded.</div>
                    @endforelse
                </div>
            </div>

            @if ($plan->status === 'submitted')
                <div class="glass-panel rounded-[2rem] p-6 border border-white/50 space-y-4">
                    <h2 class="text-lg font-bold text-gray-900">Decision</h2>

                    <div class="flex flex-col sm:flex-row gap-3">
                        <form action="{{ route('manager.performance.plans.approve', $plan) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit" onclick="return confirm('Approve this performance plan?')"
                                    class="w-full inline-flex items-center justify-center gap-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold px-6 py-2.5 rounded-xl shadow-lg shadow-emerald-600/20 transition-all active:scale-95">
                                Approve Contract
                            </button>
                        </form>
                    </div>

                    <form action="{{ route('manager.performance.plans.return', $plan) }}" method="POST" class="space-y-3">
                        @csrf
                        <label for="supervisor_comments" class="block text-xs font-bold text-gray-500 uppercase tracking-widest">Return with comments</label>
                        <textarea name="supervisor_comments" id="supervisor_comments" rows="3" required
                                  placeholder="Explain what needs to change before resubmission"
                                  class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none"></textarea>
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl border border-gray-200 transition-all">
                            Return to Employee
                        </button>
                    </form>
                </div>
            @elseif ($plan->status === 'returned' && $plan->supervisor_comments)
                <div class="glass-panel rounded-2xl px-6 py-4 border border-red-200 bg-red-50">
                    <p class="text-sm text-red-800"><strong>Your comments:</strong> {{ $plan->supervisor_comments }}</p>
                </div>
            @endif

        </div>
    </main>
</body>
</html>
