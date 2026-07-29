<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex items-center gap-4">
                <a href="{{ route('manager.performance-improvement-plans.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">{{ $pip->employee->full_name }}'s Improvement Plan</h1>
                    <p class="text-gray-500 mt-1">{{ $pip->employee->job_title }}</p>
                </div>
                <div class="text-right">
                    <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold
                        {{ $pip->isActive() ? 'bg-amber-100 text-amber-700' : ($pip->isPendingApproval() ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                        {{ $pip->isActive() ? 'Active' : ($pip->isPendingApproval() ? 'Pending Approval' : 'Closed') }}
                    </span>
                    @if ($pip->isClosed())
                        <p class="text-xs text-gray-400 mt-1">Approved by {{ $pip->approved_by_name ?? $pip->closedBy?->name ?? 'Unknown' }}</p>
                    @endif
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if ($employeePlans->count() > 1)
                <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">All Improvement Plans for {{ $pip->employee->full_name }}</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($employeePlans as $plan)
                            <a href="{{ route('manager.performance-improvement-plans.show', $plan) }}"
                               class="px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors {{ $plan->id === $pip->id ? 'bg-[#8B0000] text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                                {{ $plan->created_at->format('d M Y') }} &middot; {{ number_format($plan->final_score, 1) }}% &middot; {{ $plan->isActive() ? 'Active' : ($plan->isPendingApproval() ? 'Pending Approval' : 'Closed') }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50">
                <p class="text-[10px] font-bold text-[#8B0000]/60 uppercase tracking-widest">Final Calibration Score</p>
                <p class="text-xl font-black text-gray-900 mt-1">{{ number_format($pip->final_score, 1) }}%</p>
                <p class="text-xs text-gray-400 mt-1">Below the 60% threshold — flagged automatically from End-Year Calibration.</p>
            </div>

            {{-- ── Plan Dates (read-only) ── --}}
            <div class="glass-panel rounded-2xl px-6 py-4 border border-white/50 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Start Date</p>
                    <p class="text-sm text-gray-700">{{ $pip->start_date?->format('d M Y') ?? '—' }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">End Date</p>
                    <p class="text-sm text-gray-700">{{ $pip->end_date?->format('d M Y') ?? '—' }}</p>
                </div>
            </div>

            {{-- ── Flagged Areas of Improvement ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Areas of Improvement</h2>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full table-fixed text-sm border-collapse">
                        <thead>
                            <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-widest">
                                <th class="w-[16%] px-6 py-3 text-left">Section</th>
                                <th class="w-[18%] px-3 py-3 text-left">Item</th>
                                <th class="w-[25%] px-3 py-3 text-left">Detail</th>
                                <th class="w-[10%] px-3 py-3 text-right">Score</th>
                                <th class="w-[31%] px-3 py-3 pr-6 text-left">Assessment</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($pip->items as $item)
                                <tr>
                                    <td class="px-6 py-4 text-gray-600 align-top whitespace-normal break-words">{{ $item->sectionLabel() }}</td>
                                    <td class="px-3 py-4 font-bold text-gray-900 align-top whitespace-normal break-words">{{ $item->title }}</td>
                                    <td class="px-3 py-4 text-gray-500 align-top whitespace-normal break-words">{{ $item->detail }}</td>
                                    <td class="px-3 py-4 text-right font-semibold text-[#8B0000] align-top whitespace-normal">{{ number_format($item->score, 1) }}%</td>
                                    <td class="px-3 py-4 pr-6 align-top whitespace-normal break-words">
                                        @if ($item->assessment)
                                            <div class="flex flex-wrap items-center gap-2">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $item->assessment === 'met' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                                    {{ $item->assessmentLabel() }}
                                                </span>
                                                <span class="text-[11px] text-gray-400">{{ $item->assessedBy?->name ?? 'Unknown' }} &middot; {{ $item->assessed_at?->format('d M Y') }}</span>
                                            </div>
                                        @endif

                                        @if ($pip->isActive())
                                            <div class="mt-2 space-y-2">
                                                <div class="flex gap-2">
                                                    <label class="flex-1">
                                                        <input type="radio" name="items[{{ $item->id }}][assessment]" value="met" class="peer sr-only" form="pip-submit-form" {{ old("items.{$item->id}.assessment", $item->assessment) === 'met' ? 'checked' : '' }}>
                                                        <span class="block text-center text-xs font-semibold py-1.5 rounded-lg border border-gray-200 text-gray-500 peer-checked:bg-emerald-100 peer-checked:text-emerald-700 peer-checked:border-emerald-200 cursor-pointer">Met</span>
                                                    </label>
                                                    <label class="flex-1">
                                                        <input type="radio" name="items[{{ $item->id }}][assessment]" value="not_met" class="peer sr-only" form="pip-submit-form" {{ old("items.{$item->id}.assessment", $item->assessment) === 'not_met' ? 'checked' : '' }}>
                                                        <span class="block text-center text-xs font-semibold py-1.5 rounded-lg border border-gray-200 text-gray-500 peer-checked:bg-red-100 peer-checked:text-red-700 peer-checked:border-red-200 cursor-pointer">Not Met</span>
                                                    </label>
                                                </div>
                                                <textarea name="items[{{ $item->id }}][assessment_comment]" form="pip-submit-form" rows="2" placeholder="Comment (required if assessed)..."
                                                          class="w-full px-3 py-2 text-xs rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old("items.{$item->id}.assessment_comment", $item->assessment_comment) }}</textarea>
                                                @error("items.{$item->id}.assessment_comment")
                                                    <p class="text-[11px] text-red-600">{{ $message }}</p>
                                                @enderror
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-6 py-8 text-center text-sm text-gray-400">No items recorded.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if ($pip->isActive())
                    <div class="px-6 py-3 border-t border-gray-100 bg-gray-50/50">
                        <p class="text-xs text-gray-400">Assessments save together with your comment and submission below.</p>
                    </div>
                @endif
            </div>

            {{-- ── Overall Comments — one per role, none can overwrite another's ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Overall Comments</h2>
                    <p class="text-xs text-gray-400 mt-1">Admin, manager, and employee each keep their own comment — saving one never overwrites another's.</p>
                </div>

                @if ($pip->isClosed() && $pip->closure_notes)
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1">Closure Notes</p>
                        <p class="text-sm text-gray-600">{{ $pip->closure_notes }}</p>
                    </div>
                @endif

                @foreach (['adminNote' => 'admin', 'managerNote' => 'manager'] as $relation => $roleKey)
                    @php $roleNote = $pip->{$relation}; @endphp
                    <div class="px-6 py-4 border-b border-gray-100 last:border-b-0">
                        <p class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">{{ \App\Models\PerformanceImprovementPlanNote::ROLE_LABELS[$roleKey] }}</p>
                        @if ($roleNote)
                            <div class="flex items-center gap-2">
                                @if ($roleNote->status)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold {{ $roleNote->status === 'pass' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                        {{ $roleNote->statusLabel() }}
                                    </span>
                                @endif
                                <p class="text-xs text-gray-400">{{ $roleNote->user?->name ?? 'Unknown' }} &middot; {{ $roleNote->updated_at->format('d M Y H:i') }}</p>
                            </div>
                            <p class="text-sm text-gray-700 mt-1.5">{{ $roleNote->note }}</p>
                        @else
                            <p class="text-sm text-gray-400">No comment yet.</p>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- ── Save & Decision — one action: saves your comment and submits for approval ── --}}
            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <div class="px-6 py-5 border-b border-gray-100 flex items-center justify-between gap-4 flex-wrap">
                    <h2 class="text-lg font-bold text-gray-900">Your Comment &amp; Decision</h2>
                    @if ($pip->isPendingApproval())
                        <span class="text-xs text-gray-500">
                            Submitted by {{ $pip->submittedForApprovalBy?->name ?? 'Unknown' }} on {{ $pip->submitted_for_approval_at?->format('d M Y') }} &middot; awaiting admin approval
                        </span>
                    @elseif ($pip->isClosed())
                        <span class="text-xs text-gray-500">
                            Closed by {{ $pip->approved_by_name ?? $pip->closedBy?->name ?? 'Unknown' }} on {{ $pip->closed_at?->format('d M Y') }}
                        </span>
                    @endif
                </div>

                @if ($pip->isActive())
                    <form id="pip-submit-form" action="{{ route('manager.performance-improvement-plans.submit-for-approval', $pip) }}" method="POST"
                          onsubmit="return confirm('Save your comment, assessments, and submit this Performance Improvement Plan to admin for approval? You won\'t be able to edit it afterwards.')"
                          class="p-6 space-y-3">
                        @csrf
                        <textarea name="note" rows="3" placeholder="Add your overall comment..."
                                  class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ old('note', $pip->managerNote?->note) }}</textarea>
                        <div class="flex gap-2">
                            <label class="flex-1">
                                <input type="radio" name="status" value="pass" class="peer sr-only" {{ old('status', $pip->managerNote?->status) === 'pass' ? 'checked' : '' }}>
                                <span class="block text-center text-xs font-semibold py-1.5 rounded-lg border border-gray-200 text-gray-500 peer-checked:bg-emerald-100 peer-checked:text-emerald-700 peer-checked:border-emerald-200 cursor-pointer">Meets Requirements</span>
                            </label>
                            <label class="flex-1">
                                <input type="radio" name="status" value="fail" class="peer sr-only" {{ old('status', $pip->managerNote?->status) === 'fail' ? 'checked' : '' }}>
                                <span class="block text-center text-xs font-semibold py-1.5 rounded-lg border border-gray-200 text-gray-500 peer-checked:bg-red-100 peer-checked:text-red-700 peer-checked:border-red-200 cursor-pointer">Does Not Meet Requirements</span>
                            </label>
                        </div>
                        <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-[#8B0000] rounded-xl hover:bg-[#5C0000] shadow-lg shadow-[#8B0000]/20">
                            Save &amp; Submit for Approval
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
