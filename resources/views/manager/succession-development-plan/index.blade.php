<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">
            <div class="max-w-6xl mx-auto w-full space-y-8">

                {{-- Page Title --}}
                <div>
                    <h1 class="text-2xl font-bold uppercase tracking-widest" style="color:#8B0000;">
                        Succession Development Plan
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">Your team's 9-Box classification, competency-assessment recommendations, and succession-pipeline L&amp;D interventions.</p>
                </div>

                {{-- Stat Cards --}}
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Team Members</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $stats['total_employees'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">9-Box Classified</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $stats['classified'] }}</p>
                    </div>
                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">In Succession Pipeline</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $stats['in_pipeline'] }}</p>
                    </div>
                </div>

                {{-- Filter --}}
                <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                    <form method="GET" action="{{ route('manager.succession-development-plan.index') }}" class="flex flex-wrap gap-3">
                        @if ($selectedEmployeeId)
                            <input type="hidden" name="employee" value="{{ $selectedEmployeeId }}">
                        @endif
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search by name or job title…"
                               class="flex-1 min-w-[220px] px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                style="background:#8B0000;">
                            Filter
                        </button>
                        @if (request('search'))
                            <a href="{{ route('manager.succession-development-plan.index', $selectedEmployeeId ? ['employee' => $selectedEmployeeId] : []) }}"
                               class="px-5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                                Clear Search
                            </a>
                        @endif
                    </form>
                </div>

                @if (! $selectedEmployeeId)

                    {{-- Team directory --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-gray-50">
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Employee</th>
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Job Title</th>
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">9-Box Classification</th>
                                        <th class="text-right px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse ($employees as $teamMember)
                                        @php $memberBox = $teamMember->successorIdentification?->nineBox(); @endphp
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-4 py-3">
                                                <p class="font-semibold text-gray-800">{{ $teamMember->full_name }}</p>
                                                <p class="text-xs text-gray-400">{{ $teamMember->department?->name ?? '—' }}</p>
                                            </td>
                                            <td class="px-4 py-3 text-gray-600 text-xs">{{ $teamMember->job_title ?? '—' }}</td>
                                            <td class="px-4 py-3">
                                                @if ($memberBox)
                                                    <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#8B0000]/10 text-[#8B0000]">
                                                        {{ $memberBox['classification'] }}
                                                    </span>
                                                @else
                                                    <span class="text-xs text-gray-300">Not classified</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-right">
                                                <a href="{{ route('manager.succession-development-plan.index', array_filter(['employee' => $teamMember->id, 'search' => request('search')])) }}"
                                                   class="text-[#8B0000] hover:text-[#5C0000] text-xs font-bold uppercase tracking-wide transition-colors">
                                                    View Plan →
                                                </a>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-16 text-center text-gray-400 text-sm">
                                                @if (request('search'))
                                                    No team members match "{{ request('search') }}".
                                                @else
                                                    No team members found.
                                                @endif
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($employees->hasPages())
                            <div class="px-4 py-4 border-t border-gray-100">
                                {{ $employees->links() }}
                            </div>
                        @endif
                    </div>

                @else

                    {{-- Selected employee header --}}
                    <div class="flex items-center justify-between flex-wrap gap-3">
                        <div class="flex items-center gap-3">
                            <a href="{{ route('manager.succession-development-plan.index', request()->only('search')) }}"
                               class="w-9 h-9 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-all">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </a>
                            <div>
                                <p class="text-lg font-bold text-gray-900">{{ $selectedEmployee?->full_name ?? '—' }}</p>
                                <p class="text-xs text-gray-400">{{ $selectedEmployee?->job_title ?? '—' }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('manager.succession-development-plan.employees.export.excel', $selectedEmployee) }}"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-[#8B0000] text-[#8B0000] hover:bg-[#8B0000] hover:text-white transition"
                               title="Export as Excel">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                </svg>
                                Excel
                            </a>
                            <a href="{{ route('manager.succession-development-plan.employees.export.pdf', $selectedEmployee) }}"
                               class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-[#8B0000] text-[#8B0000] hover:bg-[#8B0000] hover:text-white transition"
                               title="Export as PDF">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                PDF
                            </a>
                        </div>
                    </div>

                    {{-- Development plan approval status --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white px-5 py-3">
                        <div>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                {{ $selectedEmployee->isDevelopmentPlanActive() ? 'bg-amber-100 text-amber-700' : ($selectedEmployee->isDevelopmentPlanPendingApproval() ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                                {{ $selectedEmployee->isDevelopmentPlanActive() ? 'Active' : ($selectedEmployee->isDevelopmentPlanPendingApproval() ? 'Pending Approval' : 'Approved') }}
                            </span>
                            @if ($selectedEmployee->isDevelopmentPlanPendingApproval())
                                <span class="text-xs text-gray-500 ml-2">
                                    Submitted by {{ $selectedEmployee->developmentPlanSubmittedBy?->name ?? 'Unknown' }} on {{ $selectedEmployee->development_plan_submitted_at?->format('d M Y') }}
                                </span>
                            @elseif ($selectedEmployee->isDevelopmentPlanApproved())
                                <span class="text-xs text-gray-500 ml-2">
                                    Approved by {{ $selectedEmployee->developmentPlanApprovedBy?->name ?? 'Unknown' }} on {{ $selectedEmployee->development_plan_approved_at?->format('d M Y') }}
                                </span>
                            @endif
                        </div>
                        @if ($selectedEmployee->isDevelopmentPlanApproved())
                            <form action="{{ route('manager.succession-development-plan.employees.reopen', $selectedEmployee) }}" method="POST">
                                @csrf
                                <button type="submit" onclick="return confirm('Reopen this development plan for editing?')"
                                        class="px-4 py-2 rounded-xl border border-gray-200 text-gray-600 text-sm font-semibold hover:bg-gray-50 transition">
                                    Reopen
                                </button>
                            </form>
                        @endif
                    </div>

                    {{-- 9-Box Position / Talent Classification (read-only) --}}
                    @php
                        $selectedIdentification = $selectedEmployee?->successorIdentification;
                        $selectedBox = $selectedIdentification?->nineBox();
                    @endphp
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white p-6">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">9-Box Position / Talent Classification</p>
                        @if ($selectedBox)
                            <p class="text-xs text-gray-500 mb-1">{{ $selectedIdentification->potential_rating }} / {{ $selectedIdentification->performance_rating }}</p>
                            <p class="text-lg font-black text-[#8B0000] mb-2">{{ $selectedBox['classification'] }}</p>
                            <p class="text-sm text-gray-600 mb-4">{{ $selectedBox['description'] }}</p>
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Recommended Development Action</p>
                            <p class="text-sm text-gray-700">{{ $selectedBox['action'] }}</p>
                        @else
                            <p class="text-sm text-gray-400">
                                This employee hasn't been classified on the 9-Box grid yet — a Performance Rating and Potential Rating are both required.
                            </p>
                        @endif
                    </div>

                    {{-- Toggle buttons for the two optional detail panels --}}
                    <div class="flex flex-wrap items-center gap-3" x-data="{ showRecommendations: false, showInterventions: false }">
                        <button type="button" @click="showRecommendations = !showRecommendations"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold border transition-all"
                                :class="showRecommendations ? 'bg-[#8B0000] text-white border-[#8B0000]' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">
                            <span x-text="showRecommendations ? 'Hide' : 'Show'"></span> Current Role L&amp;D Interventions
                            <span class="text-xs opacity-75">({{ $recommendations->total() }})</span>
                        </button>
                        <button type="button" @click="showInterventions = !showInterventions"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold border transition-all"
                                :class="showInterventions ? 'bg-[#8B0000] text-white border-[#8B0000]' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">
                            <span x-text="showInterventions ? 'Hide' : 'Show'"></span> Succession Pipeline L&amp;D Interventions
                            <span class="text-xs opacity-75">({{ $interventions->total() }})</span>
                        </button>

                        {{-- Current Role L&D Interventions (recommendations, read-only) --}}
                        <div x-show="showRecommendations" x-transition x-cloak class="w-full rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                                    {{ $recommendations->total() }} {{ Str::plural('RECOMMENDATION', $recommendations->total()) }} FROM COMPETENCY ASSESSMENTS
                                </p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-100 bg-gray-50">
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Competency</th>
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Recommended Activity</th>
                                            <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Target Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @forelse ($recommendations as $recommendation)
                                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                <td class="px-4 py-3 text-gray-700 text-xs font-semibold">{{ $recommendation->competency?->sub_competency ?? '—' }}</td>
                                                <td class="px-4 py-3 text-gray-600 text-xs">{{ $recommendation->recommended_activity }}</td>
                                                <td class="px-4 py-3 text-center text-gray-500 text-xs">{{ $recommendation->target_date_label ?? '—' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="3" class="px-4 py-16 text-center text-gray-400 text-sm">
                                                    No competency assessment recommendations recorded for this employee yet.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($recommendations->hasPages())
                                <div class="px-4 py-4 border-t border-gray-100">
                                    {{ $recommendations->links() }}
                                </div>
                            @endif
                        </div>

                        {{-- Succession Pipeline L&D Interventions (editable) --}}
                        <div x-show="showInterventions" x-transition x-cloak class="w-full rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                            <div class="px-4 py-3 border-b border-gray-100">
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                                    {{ $interventions->total() }} {{ Str::plural('INTERVENTION', $interventions->total()) }} FROM THE SUCCESSION PIPELINE
                                </p>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-100 bg-gray-50">
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Target Role</th>
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Competency</th>
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Intervention</th>
                                            <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Target Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @forelse ($interventions as $intervention)
                                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                <td class="px-4 py-3 text-gray-600 text-xs">
                                                    <a href="{{ route('manager.successors.show', $intervention->successor) }}" class="hover:text-[#8B0000] hover:underline">
                                                        {{ $intervention->successor->target_job_title ?? $intervention->successor->criticalRole?->job_title ?? '—' }}
                                                    </a>
                                                </td>
                                                <td class="px-4 py-3 text-gray-700 text-xs font-semibold">{{ $intervention->competency?->sub_competency ?? '—' }}</td>
                                                @if (! $selectedEmployee->isDevelopmentPlanApproved())
                                                    <td class="px-4 py-3">
                                                        <form id="intervention-form-{{ $intervention->id }}"
                                                              action="{{ route('manager.succession-development-plan.interventions.update', $intervention) }}"
                                                              method="POST">
                                                            @csrf
                                                            @method('PUT')
                                                        </form>
                                                        <input type="text" name="intervention" form="intervention-form-{{ $intervention->id }}"
                                                               value="{{ $intervention->intervention }}"
                                                               class="w-full px-3 py-2 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all"/>
                                                    </td>
                                                    <td class="px-4 py-3">
                                                        <div class="flex items-center gap-1.5 justify-center">
                                                            <select name="target_month" form="intervention-form-{{ $intervention->id }}"
                                                                    class="w-28 px-2 py-1.5 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all appearance-none">
                                                                <option value="">Month</option>
                                                                @foreach(\App\Models\SuccessorCompetencyScore::MONTHS as $num => $name)
                                                                    <option value="{{ $num }}" {{ $intervention->target_month === $num ? 'selected' : '' }}>{{ $name }}</option>
                                                                @endforeach
                                                            </select>
                                                            <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="4"
                                                                   name="target_year" form="intervention-form-{{ $intervention->id }}"
                                                                   value="{{ $intervention->target_year }}"
                                                                   placeholder="e.g. 2026"
                                                                   class="w-20 px-2 py-1.5 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 text-center focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all"/>
                                                            <button type="submit" form="intervention-form-{{ $intervention->id }}"
                                                                    title="Save"
                                                                    class="shrink-0 inline-flex items-center justify-center w-7 h-7 rounded-lg bg-[#8B0000]/10 hover:bg-[#8B0000]/20 text-[#8B0000] transition-all">
                                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                                                </svg>
                                                            </button>
                                                        </div>
                                                    </td>
                                                @else
                                                    <td class="px-4 py-3 text-gray-600 text-xs">{{ $intervention->intervention ?: '—' }}</td>
                                                    <td class="px-4 py-3 text-center text-gray-500 text-xs">{{ $intervention->target_date_label ?? '—' }}</td>
                                                @endif
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="px-4 py-16 text-center text-gray-400 text-sm">
                                                    No approved succession pipeline interventions recorded for this employee yet.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            @if ($interventions->hasPages())
                                <div class="px-4 py-4 border-t border-gray-100">
                                    {{ $interventions->links() }}
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Additional Notes --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white p-6">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">Additional Notes</p>
                        @if (! $selectedEmployee->isDevelopmentPlanApproved())
                            <form action="{{ route('manager.succession-development-plan.employees.approve', $selectedEmployee) }}" method="POST" class="space-y-3">
                                @csrf
                                <textarea name="development_plan_notes" rows="4"
                                          placeholder="Any additional context for this employee's development plan…"
                                          class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('development_plan_notes', $selectedEmployee->development_plan_notes) }}</textarea>
                                <button type="submit" onclick="return confirm('Approve this development plan? Any changes made above will be saved automatically.')"
                                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                        style="background:#8B0000;">
                                    Approve
                                </button>
                            </form>
                        @else
                            <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $selectedEmployee->development_plan_notes ?: 'No additional notes recorded.' }}</p>
                        @endif
                    </div>

                @endif

            </div>
        </div>
    </main>
</body>
</html>
