<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">
            <div class="max-w-6xl mx-auto w-full space-y-8">

                {{-- Page Title --}}
                <div class="flex items-center justify-between mb-2 flex-wrap gap-3">
                    <div>
                        <h1 class="text-2xl font-bold uppercase tracking-widest" style="color:#8B0000;">
                            Development Contracts
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">Every employee's assessment-based recommendations and 9-Box recommended development action.</p>
                    </div>
                </div>

                {{-- Flash message --}}
                @if (session('success'))
                    <div class="bg-green-50 border border-green-300 text-green-700 rounded-xl p-4 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- ================================================================ --}}
                {{-- SECTION 1: Development Contracts — all employees, assessment-based    --}}
                {{-- recommendations + editable 9-Box recommended development action.  --}}
                {{-- ================================================================ --}}
                <section class="space-y-5">
                    <div class="flex items-center justify-between flex-wrap gap-3">
                        <h2 class="text-sm font-black uppercase tracking-widest text-gray-500">All Employees</h2>
                        <a href="{{ route('admin.development-plans.export', request()->only('plan_search')) }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold border border-[#8B0000] text-[#8B0000] hover:bg-[#8B0000] hover:text-white transition"
                           title="Export to Excel">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            </svg>
                            Export Excel
                        </a>
                    </div>

                    {{-- Stat Cards --}}
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Total Employees</p>
                            <p class="text-4xl font-bold text-gray-900">{{ $planStats['total_employees'] }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">With Recommendations</p>
                            <p class="text-4xl font-bold text-gray-900">{{ $planStats['with_recommendations'] }}</p>
                        </div>
                        <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">9-Box Classified</p>
                            <p class="text-4xl font-bold text-gray-900">{{ $planStats['classified'] }}</p>
                        </div>
                    </div>

                    {{-- Filter --}}
                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <form method="GET" action="{{ route('admin.development-plans.index') }}" class="flex flex-wrap gap-3">
                            @if ($selectedPlanEmployeeId)
                                <input type="hidden" name="plan_employee" value="{{ $selectedPlanEmployeeId }}">
                            @endif
                            <input type="text"
                                   name="plan_search"
                                   value="{{ request('plan_search') }}"
                                   placeholder="Search by name, subsidiary, or department…"
                                   class="flex-1 min-w-[220px] px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                    style="background:#8B0000;">
                                Filter
                            </button>
                            @if (request('plan_search'))
                                <a href="{{ route('admin.development-plans.index', $selectedPlanEmployeeId ? ['plan_employee' => $selectedPlanEmployeeId] : []) }}"
                                   class="px-5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                                    Clear Search
                                </a>
                            @endif
                        </form>
                    </div>

                    @if (! $selectedPlanEmployeeId)

                        {{-- Employee directory --}}
                        <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-100 bg-gray-50">
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Employee</th>
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Job Title</th>
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">9-Box Classification</th>
                                            <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Recommendations</th>
                                            <th class="text-right px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400"></th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @forelse ($planEmployees as $planEmployee)
                                            @php $planBox = $planEmployee->successorIdentification?->nineBox(); @endphp
                                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                <td class="px-4 py-3">
                                                    <p class="font-semibold text-gray-800">{{ $planEmployee->full_name }}</p>
                                                    <p class="text-xs text-gray-400">{{ $planEmployee->department?->name ?? '—' }}</p>
                                                </td>
                                                <td class="px-4 py-3 text-gray-600 text-xs">{{ $planEmployee->job_title ?? '—' }}</td>
                                                <td class="px-4 py-3">
                                                    @if ($planBox)
                                                        <span class="inline-flex px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#8B0000]/10 text-[#8B0000]">
                                                            {{ $planBox['classification'] }}
                                                        </span>
                                                    @else
                                                        <span class="text-xs text-gray-300">Not classified</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-center text-gray-700 text-xs font-bold">{{ $planEmployee->recommendation_count }}</td>
                                                <td class="px-4 py-3 text-right">
                                                    <a href="{{ route('admin.development-plans.index', array_filter(['plan_employee' => $planEmployee->id, 'plan_search' => request('plan_search')])) }}"
                                                       class="text-[#8B0000] hover:text-[#5C0000] text-xs font-bold uppercase tracking-wide transition-colors">
                                                        View Plan →
                                                    </a>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="5" class="px-4 py-16 text-center text-gray-400 text-sm">
                                                    No employees match "{{ request('plan_search') }}".
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>

                            @if ($planEmployees->hasPages())
                                <div class="px-4 py-4 border-t border-gray-100">
                                    {{ $planEmployees->links() }}
                                </div>
                            @endif
                        </div>

                    @else

                        {{-- Selected employee header --}}
                        <div class="flex items-center justify-between flex-wrap gap-3">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.development-plans.index', request()->only('plan_search')) }}"
                                   class="w-9 h-9 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-all">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                </a>
                                <div>
                                    <p class="text-lg font-bold text-gray-900">{{ $selectedPlanEmployee?->full_name ?? '—' }}</p>
                                    <p class="text-xs text-gray-400">{{ $selectedPlanEmployee?->job_title ?? '—' }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('admin.development-plans.employees.export.excel', $selectedPlanEmployee) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-[#8B0000] text-[#8B0000] hover:bg-[#8B0000] hover:text-white transition"
                                   title="Export as Excel">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                    </svg>
                                    Excel
                                </a>
                                <a href="{{ route('admin.development-plans.employees.export.pdf', $selectedPlanEmployee) }}"
                                   class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border border-[#8B0000] text-[#8B0000] hover:bg-[#8B0000] hover:text-white transition"
                                   title="Export as PDF">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                                    </svg>
                                    PDF
                                </a>
                            </div>
                        </div>

                        {{-- Development plan approval status --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-gray-200 bg-white px-5 py-3">
                            <div>
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $selectedPlanEmployee->isDevelopmentPlanActive() ? 'bg-amber-100 text-amber-700' : ($selectedPlanEmployee->isDevelopmentPlanPendingApproval() ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                                    {{ $selectedPlanEmployee->isDevelopmentPlanActive() ? 'Active' : ($selectedPlanEmployee->isDevelopmentPlanPendingApproval() ? 'Pending Approval' : 'Approved') }}
                                </span>
                                @if ($selectedPlanEmployee->isDevelopmentPlanPendingApproval())
                                    <span class="text-xs text-gray-500 ml-2">
                                        Submitted by {{ $selectedPlanEmployee->developmentPlanSubmittedBy?->name ?? 'Unknown' }} on {{ $selectedPlanEmployee->development_plan_submitted_at?->format('d M Y') }}
                                    </span>
                                @elseif ($selectedPlanEmployee->isDevelopmentPlanApproved())
                                    <span class="text-xs text-gray-500 ml-2">
                                        Approved by {{ $selectedPlanEmployee->developmentPlanApprovedBy?->name ?? 'Unknown' }} on {{ $selectedPlanEmployee->development_plan_approved_at?->format('d M Y') }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- 9-Box Position / Talent Classification (read-only) --}}
                        @php
                            $planIdentification = $selectedPlanEmployee?->successorIdentification;
                            $planBox = $planIdentification?->nineBox();
                        @endphp
                        <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white p-6">
                            <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">9-Box Position / Talent Classification</p>
                            @if ($planBox)
                                <p class="text-xs text-gray-500 mb-1">{{ $planIdentification->potential_rating }} / {{ $planIdentification->performance_rating }}</p>
                                <p class="text-lg font-black text-[#8B0000] mb-2">{{ $planBox['classification'] }}</p>
                                <p class="text-sm text-gray-600 mb-4">{{ $planBox['description'] }}</p>
                                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Recommended Development Action</p>
                                <p class="text-sm text-gray-700">{{ $planBox['action'] }}</p>
                            @else
                                <p class="text-sm text-gray-400">
                                    This employee hasn't been classified on the 9-Box grid yet — a Performance Rating and Potential Rating are both required.
                                    <a href="{{ route('admin.successor-identification.index') }}" class="text-[#8B0000] hover:text-[#5C0000] font-bold">Go to Successor Identification →</a>
                                </p>
                            @endif
                        </div>

                        {{-- Toggle buttons for the two optional detail panels --}}
                        <div class="flex flex-wrap items-center gap-3" x-data="{ showRecommendations: false, showInterventions: false }">
                            <button type="button" @click="showRecommendations = !showRecommendations"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold border transition-all"
                                    :class="showRecommendations ? 'bg-[#8B0000] text-white border-[#8B0000]' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">
                                <span x-text="showRecommendations ? 'Hide' : 'Show'"></span> Current Role L&D Interventions
                                <span class="text-xs opacity-75">({{ $planRecommendations->total() }})</span>
                            </button>
                            <button type="button" @click="showInterventions = !showInterventions"
                                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold border transition-all"
                                    :class="showInterventions ? 'bg-[#8B0000] text-white border-[#8B0000]' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">
                                <span x-text="showInterventions ? 'Hide' : 'Show'"></span> Succession Pipeline L&amp;D Interventions
                                <span class="text-xs opacity-75">({{ $planInterventions->total() }})</span>
                            </button>

                            {{-- Competency Assessment Recommendations (read-only) --}}
                            <div x-show="showRecommendations" x-transition x-cloak class="w-full rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                                        {{ $planRecommendations->total() }} {{ Str::plural('RECOMMENDATION', $planRecommendations->total()) }} FROM COMPETENCY ASSESSMENTS
                                    </p>
                                </div>
                                <div class="overflow-x-auto">
                                    <table class="w-full text-sm">
                                        <thead>
                                            <tr class="border-b border-gray-100 bg-gray-50">
                                                <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Competency</th>
                                                <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Recommended Activity</th>
                                                <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Target Date</th>
                                                <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Assessed</th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-50">
                                            @forelse ($planRecommendations as $recommendation)
                                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                    <td class="px-4 py-3 text-gray-700 text-xs font-semibold">{{ $recommendation->competency?->sub_competency ?? '—' }}</td>
                                                    <td class="px-4 py-3 text-gray-600 text-xs">{{ $recommendation->recommended_activity }}</td>
                                                    <td class="px-4 py-3 text-center text-gray-500 text-xs">{{ $recommendation->target_date_label ?? '—' }}</td>
                                                    <td class="px-4 py-3 text-center text-gray-400 text-xs">{{ $recommendation->assessed_at?->format('M j, Y') ?? '—' }}</td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="4" class="px-4 py-16 text-center text-gray-400 text-sm">
                                                        No competency assessment recommendations recorded for this employee yet.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if ($planRecommendations->hasPages())
                                    <div class="px-4 py-4 border-t border-gray-100">
                                        {{ $planRecommendations->links() }}
                                    </div>
                                @endif
                            </div>

                            {{-- Succession Pipeline L&D Interventions (read-only) --}}
                            <div x-show="showInterventions" x-transition x-cloak class="w-full rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                                        {{ $planInterventions->total() }} {{ Str::plural('INTERVENTION', $planInterventions->total()) }} FROM THE SUCCESSION PIPELINE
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
                                            @forelse ($planInterventions as $intervention)
                                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                    <td class="px-4 py-3 text-gray-600 text-xs">
                                                        <a href="{{ route('admin.successors.show', $intervention->successor) }}" class="hover:text-[#8B0000] hover:underline">
                                                            {{ $intervention->successor->target_job_title ?? $intervention->successor->criticalRole?->job_title ?? '—' }}
                                                        </a>
                                                    </td>
                                                    <td class="px-4 py-3 text-gray-700 text-xs font-semibold">{{ $intervention->competency?->sub_competency ?? '—' }}</td>
                                                    @if (! $selectedPlanEmployee->isDevelopmentPlanApproved())
                                                        <td class="px-4 py-3">
                                                            <form id="intervention-form-{{ $intervention->id }}"
                                                                  action="{{ route('admin.development-plans.interventions.update', $intervention) }}"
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
                                                        No succession pipeline interventions recorded for this employee yet.
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if ($planInterventions->hasPages())
                                    <div class="px-4 py-4 border-t border-gray-100">
                                        {{ $planInterventions->links() }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- Additional Notes (general, per employee) --}}
                        <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white p-6">
                            <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">Additional Notes</p>
                            @if (! $selectedPlanEmployee->isDevelopmentPlanApproved())
                                <form action="{{ route('admin.development-plans.employees.submit-for-approval', $selectedPlanEmployee) }}" method="POST" class="space-y-3">
                                    @csrf
                                    <textarea name="development_plan_notes" rows="4"
                                              placeholder="Any additional context for this employee's development plan…"
                                              class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('development_plan_notes', $selectedPlanEmployee->development_plan_notes) }}</textarea>
                                    <button type="submit" onclick="return confirm('Submit this development plan to the manager for approval? Any changes made above will be saved automatically.')"
                                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                            style="background:#8B0000;">
                                        Submit for Approval
                                    </button>
                                </form>
                            @else
                                <p class="text-sm text-gray-700 leading-relaxed">{{ $selectedPlanEmployee->development_plan_notes ?: 'No notes recorded.' }}</p>
                            @endif
                        </div>

                    @endif
                </section>

            </div>
        </div>
    </main>

</body>
</html>
