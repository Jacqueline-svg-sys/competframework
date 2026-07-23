<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        @php
            $employee = $identification->employee;
            $box = $identification->nineBox();
        @endphp

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">{{ $employee?->full_name }}</h1>
                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full {{ $identification->isFinalized() ? 'bg-emerald-50 text-emerald-600 border-emerald-100' : 'bg-amber-50 text-amber-600 border-amber-100' }}">{{ $identification->isFinalized() ? 'Finalized' : 'Draft' }}</span>
                        @if($identification->isFinalized() && $identification->isFutureLeader())
                            <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full bg-[#8B0000]/10 text-[#8B0000] border-[#8B0000]/20">In Succession Pipeline</span>
                        @endif
                    </div>
                    <p class="text-gray-500 mt-1 text-sm font-medium">{{ $employee?->job_title }} @if($employee?->job_grade) &middot; Grade {{ $employee->job_grade }} @endif</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.successor-identification.edit', $identification) }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Edit
                    </a>
                    <a href="{{ route('admin.successor-identification.index') }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Back to List
                    </a>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in shadow-md">
                    <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path></svg>
                    </div>
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Employee Profile (read-only, from HRIS) --}}
            <div class="glass-panel rounded-[2rem] border border-white/50 shadow-md p-6">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Employee Profile</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Employee ID</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee?->employee_id ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Subsidiary</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee?->subsidiary?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Business Unit</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee?->company?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Department</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee?->department?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Employment Type</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee?->employment_type ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Employment Status</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee ? ucfirst(str_replace('_', ' ', $employee->employment_status)) : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Date of Employment</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee?->hire_date?->format('M j, Y') ?? '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Years of Service</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee?->years_of_service !== null ? $employee->years_of_service . ' yrs' : '—' }}</p>
                    </div>
                    <div>
                        <p class="text-[10px] text-gray-400 uppercase tracking-widest">Current Line Manager</p>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $employee?->manager?->name ?? '—' }}</p>
                    </div>
                </div>
            </div>

            {{-- Talent Summary Dashboard --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-5">Talent Summary Dashboard</p>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                    <div class="glass-panel rounded-2xl border border-white/50 shadow-md p-5">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Performance</p>
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs text-gray-500">Average Performance Score</span>
                            <span class="text-lg font-black text-gray-800">{{ $identification->average_performance_score !== null ? number_format($identification->average_performance_score, 1) . '%' : 'Not Assessed' }}</span>
                        </div>
                        <div class="flex items-baseline justify-between mt-2">
                            <span class="text-xs text-gray-500">Performance Rating</span>
                            <span class="text-lg font-black {{ $identification->performance_rating ? 'text-[#8B0000]' : 'text-gray-400' }}">{{ $identification->performance_rating ?? 'Not Assessed' }}</span>
                        </div>
                    </div>
                    <div class="glass-panel rounded-2xl border border-white/50 shadow-md p-5">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Potential</p>
                        <div class="flex items-baseline justify-between">
                            <span class="text-xs text-gray-500">Overall Potential Score</span>
                            <span class="text-lg font-black text-gray-800">{{ $identification->overall_potential_score !== null ? number_format($identification->overall_potential_score, 1) . '%' : 'Not Assessed' }}</span>
                        </div>
                        <div class="flex items-baseline justify-between mt-2">
                            <span class="text-xs text-gray-500">Potential Rating</span>
                            <span class="text-lg font-black {{ $identification->potential_rating ? 'text-[#8B0000]' : 'text-gray-400' }}">{{ $identification->potential_rating ?? 'Not Assessed' }}</span>
                        </div>
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-gray-100">
                            <span class="text-[11px] text-gray-400">Core: {{ $identification->core_competency_score !== null ? number_format($identification->core_competency_score, 1) . '%' : '—' }}</span>
                            <span class="text-[11px] text-gray-400">Leadership: {{ $identification->leadership_competency_score !== null ? number_format($identification->leadership_competency_score, 1) . '%' : '—' }}</span>
                        </div>
                    </div>
                </div>

                @if($box)
                    <div class="mt-6 rounded-2xl bg-[#8B0000]/5 border border-[#8B0000]/10 px-6 py-5">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">9-Box Position / Talent Classification</p>
                        <p class="text-xs text-gray-500 mb-1">{{ $identification->potential_rating }} / {{ $identification->performance_rating }}</p>
                        <p class="text-xl font-black text-[#8B0000]">{{ $box['classification'] }}</p>
                        <p class="text-sm text-gray-600 mt-2">{{ $box['description'] }}</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mt-4 mb-1">Recommended Development Action</p>
                        <p class="text-sm text-gray-700">{{ $box['action'] }}</p>
                    </div>
                @else
                    <div class="mt-6 rounded-2xl border border-dashed border-gray-200 px-6 py-5 text-sm text-gray-500">
                        The 9-Box classification will appear once both a Performance Rating and a Potential Rating are available.
                        Performance requires at least one year's score; Potential requires manager-assessed Core and Leadership competency scores.
                    </div>
                @endif
            </div>

            {{-- 9-Box Talent Grid --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-5">9-Box Talent Grid</p>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse min-w-[720px]">
                        <thead>
                            <tr>
                                <th class="w-32"></th>
                                @foreach(['Low Performance', 'Moderate Performance', 'High Performance'] as $perf)
                                    <th class="px-4 py-3 text-[10px] font-black uppercase tracking-widest text-gray-400 text-center">{{ $perf }}</th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach(['High Potential', 'Moderate Potential', 'Low Potential'] as $pot)
                                <tr>
                                    <th class="px-4 py-3 text-[10px] font-black uppercase tracking-widest text-gray-400 text-left align-middle">{{ $pot }}</th>
                                    @foreach(['Low Performance', 'Moderate Performance', 'High Performance'] as $perf)
                                        @php
                                            $cell = \App\Models\SuccessorIdentification::NINE_BOX_GRID[$pot][$perf];
                                            $isActive = $identification->potential_rating === $pot && $identification->performance_rating === $perf;
                                        @endphp
                                        <td class="p-2 align-top">
                                            <div class="rounded-2xl border px-4 py-3 h-full {{ $isActive ? 'bg-[#8B0000] border-[#8B0000] text-white shadow-lg' : 'bg-white/70 border-gray-100 text-gray-600' }}">
                                                <p class="text-xs font-bold {{ $isActive ? 'text-white' : 'text-gray-800' }}">{{ $cell['classification'] }}</p>
                                                <p class="text-[11px] mt-1 {{ $isActive ? 'text-white/85' : 'text-gray-500' }}">{{ $cell['description'] }}</p>
                                            </div>
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Performance History --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-5">Performance History</p>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @for($year = 1; $year <= 4; $year++)
                        <div class="glass-panel rounded-2xl border border-white/50 shadow-md p-5">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Year {{ $year }}</p>
                            <p class="text-lg font-black text-gray-800 mt-1">{{ $identification->{'performance_year_' . $year} !== null ? $identification->{'performance_year_' . $year} . '%' : '—' }}</p>
                        </div>
                    @endfor
                </div>
            </div>

            @php
                $summaryRows = [
                    [
                        'label' => 'Average Performance Score',
                        'source' => 'Calculated',
                        'value' => $identification->average_performance_score !== null ? number_format($identification->average_performance_score, 0) . '%' : 'Not Assessed',
                    ],
                    [
                        'label' => 'Performance Rating',
                        'source' => 'System Generated',
                        'value' => $identification->performance_rating ? str_replace(' Performance', '', $identification->performance_rating) : 'Not Assessed',
                    ],
                    [
                        'label' => 'Overall Potential Score',
                        'source' => 'Competency Module',
                        'value' => $identification->overall_potential_score !== null ? number_format($identification->overall_potential_score, 0) . '%' : 'Not Assessed',
                    ],
                    [
                        'label' => 'Potential Rating',
                        'source' => 'System Generated',
                        'value' => $identification->potential_rating ? str_replace(' Potential', '', $identification->potential_rating) : 'Not Assessed',
                    ],
                    [
                        'label' => '9-Box Position',
                        'source' => 'System Generated',
                        'value' => $box ? $box['classification'] : 'Pending',
                    ],
                    [
                        'label' => 'Talent Classification',
                        'source' => 'System Generated',
                        'value' => $box ? $box['classification'] : 'Pending',
                    ],
                    [
                        'label' => 'Succession Readiness Status',
                        'source' => 'System Generated',
                        'value' => $identification->readiness_label,
                    ],
                    [
                        'label' => 'Recommended Development Action',
                        'source' => 'System Generated',
                        'value' => $box ? $box['action'] : 'Pending',
                    ],
                ];
            @endphp

            {{-- Talent Summary Dashboard (template) --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                <h2 class="text-base font-bold text-gray-900 mb-5">Talent Summary Dashboard</h2>

                <div class="divide-y divide-gray-100">
                    @foreach($summaryRows as $row)
                        <div class="flex items-center justify-between gap-6 py-4 first:pt-0 last:pb-0">
                            <div class="flex items-center gap-3 shrink-0">
                                <span class="text-sm text-gray-600">{{ $row['label'] }}</span>
                                <span class="text-[10px] font-semibold text-gray-400 bg-gray-100 px-2 py-1 rounded-md uppercase tracking-wide whitespace-nowrap">{{ $row['source'] }}</span>
                            </div>
                            <span class="text-sm font-bold text-gray-900 text-right">{{ $row['value'] }}</span>
                        </div>
                    @endforeach
                </div>

                @if(! $box)
                    <div class="mt-6 rounded-2xl border border-dashed border-gray-200 px-6 py-5 text-sm text-gray-500">
                        The 9-Box classification will appear once both a Performance Rating and a Potential Rating are available.
                        Performance requires at least one year's score; Potential requires manager-assessed Core and Leadership competency scores.
                    </div>
                @endif
            </div>

            {{-- Recommended Development Action (template) --}}
            @if($box)
                <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                    <h2 class="text-base font-bold text-gray-900 mb-5">Recommended Development Action</h2>

                    <div class="flex items-start gap-4 rounded-2xl bg-[#8B0000]/5 border border-[#8B0000]/10 px-6 py-5">
                        <div class="w-6 h-6 rounded-full bg-[#8B0000]/10 text-[#8B0000] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                        </div>
                        <p class="text-sm text-gray-700 leading-relaxed">
                            <span class="font-black text-[#8B0000] uppercase">{{ $box['classification'] }}</span> —
                            {{ $box['action'] }}
                        </p>
                    </div>
                </div>
            @endif

            {{-- Status & Danger Zone --}}
            <div class="flex items-center justify-between gap-4">
                @if($identification->isFinalized())
                    <form action="{{ route('admin.successor-identification.update', $identification) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @for($year = 1; $year <= 4; $year++)
                            <input type="hidden" name="performance_year_{{ $year }}" value="{{ $identification->{'performance_year_' . $year} }}">
                        @endfor
                        <button type="submit" name="action" value="draft"
                                class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                            Save as Draft
                        </button>
                    </form>
                @else
                    <form action="{{ route('admin.successor-identification.update', $identification) }}" method="POST">
                        @csrf
                        @method('PUT')
                        @for($year = 1; $year <= 4; $year++)
                            <input type="hidden" name="performance_year_{{ $year }}" value="{{ $identification->{'performance_year_' . $year} }}">
                        @endfor
                        <button type="submit" name="action" value="finalize"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Add to Succession Pipeline
                        </button>
                    </form>
                @endif

                <form action="{{ route('admin.successor-identification.destroy', $identification) }}" method="POST"
                      onsubmit="return confirm('Remove this successor identification profile?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-sm font-semibold text-red-500 hover:text-red-700 transition-all">
                        Remove Profile
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
