<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#8B0000]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">{{ $successor->employee?->full_name ?? 'Successor' }}</h1>
                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-semibold
                            {{ $successor->isActive() ? 'bg-amber-100 text-amber-700' : ($successor->isPendingApproval() ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                            {{ $successor->isActive() ? 'Active' : ($successor->isPendingApproval() ? 'Pending Approval' : 'Approved') }}
                        </span>
                    </div>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Readiness assessment for {{ $successor->criticalRole?->job_title ?? 'critical role' }}</p>
                </div>
                <div class="flex items-center gap-3">
                    @if($successor->isPendingApproval())
                        <span class="text-xs text-gray-500">
                            Submitted by {{ $successor->submittedForApprovalBy?->name ?? 'Unknown' }} on {{ $successor->submitted_for_approval_at?->format('d M Y') }}
                        </span>
                    @elseif($successor->isApproved())
                        <span class="text-xs text-gray-500">
                            Approved by {{ $successor->approvedBy?->name ?? 'Unknown' }} on {{ $successor->approved_at?->format('d M Y') }}
                        </span>
                        <form action="{{ route('manager.successors.reopen', $successor) }}" method="POST">
                            @csrf
                            <button type="submit" onclick="return confirm('Reopen this successor record for editing?')"
                                    class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                                Reopen
                            </button>
                        </form>
                    @else
                        <span class="text-xs text-gray-500">
                            Awaiting admin submission
                        </span>
                    @endif
                    <a href="{{ route('manager.successors.index') }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Back to Succession Pipeline
                    </a>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Summary cards --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                {{-- Current Employee Details --}}
                <div class="glass-panel rounded-2xl border border-white/50 shadow-md p-5">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Current Employee Details</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Job Title</p>
                            <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $successor->employee?->job_title ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Job Grade</p>
                            <p class="text-sm font-bold text-gray-900 mt-0.5">{{ $successor->employee?->job_grade ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Subsidiary / Company</p>
                            <p class="text-sm text-gray-700 mt-0.5">
                                {{ $successor->employee?->subsidiary?->name ?? '—' }}
                                @if($successor->employee?->company) / {{ $successor->employee->company->name }} @endif
                            </p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Department</p>
                            <p class="text-sm text-gray-700 mt-0.5">{{ $successor->employee?->department?->name ?? '—' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Years of Service</p>
                            <p class="text-sm text-gray-700 mt-0.5">{{ $successor->employee?->years_of_service !== null ? $successor->employee->years_of_service . ' yrs' : '—' }}</p>
                        </div>
                    </div>
                </div>

                {{-- Target Role --}}
                <div class="glass-panel rounded-2xl border border-white/50 shadow-md p-5">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-3">Target Role</p>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Target Job Title</p>
                            <p class="text-sm font-bold text-[#8B0000] mt-0.5">{{ $successor->target_job_title ?? 'Not set' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Target Job Grade</p>
                            <p class="text-sm font-bold text-[#8B0000] mt-0.5">{{ $successor->target_job_grade ?? 'Not set' }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] text-gray-400 uppercase tracking-widest">Readiness</p>
                            <p class="text-sm font-bold {{ $successor->readiness ? 'text-[#8B0000]' : 'text-gray-400' }} mt-0.5">{{ $successor->readiness_label }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Gap Analysis: stat cards + readiness gauge --}}
            @if($assessment['rows']->isNotEmpty())
                @php
                    $rows = $assessment['rows'];
                    $assessedRows = $rows->filter(fn ($r) => $r->assessment_score !== null);
                    $withGap = $rows->filter(fn ($r) => $r->assessment_score !== null && $r->gap > 0);
                    $noGap = $rows->filter(fn ($r) => $r->assessment_score !== null && $r->gap <= 0);
                    $notAssessedRows = $rows->filter(fn ($r) => $r->assessment_score === null);
                    $total = $rows->count();
                    $readinessPct = $assessment['readinessPct'] ?? 0;
                    $circumference = round(2 * 3.14159 * 50);
                    $dashOffset = round($circumference * (1 - $readinessPct / 100));
                    $ringColor = $readinessPct >= 80 ? '#22c55e' : ($readinessPct >= 60 ? '#f59e0b' : '#ef4444');
                @endphp

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="glass-panel rounded-2xl p-5 border border-white/50">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Total Competencies</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $total }}</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-5 border border-white/50">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Assessed</p>
                        <p class="text-3xl font-bold text-gray-900">{{ $assessedRows->count() }}</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-5 border border-red-100">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-red-400 mb-1">Gaps Identified</p>
                        <p class="text-3xl font-bold text-red-600">{{ $withGap->count() }}</p>
                    </div>
                    <div class="glass-panel rounded-2xl p-5 border border-green-100">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-green-500 mb-1">Meeting / Exceeding</p>
                        <p class="text-3xl font-bold text-green-600">{{ $noGap->count() }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
                    <div class="lg:col-span-2 glass-panel rounded-[2rem] border border-white/50 shadow-md p-6">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">Overall Readiness</p>
                        <div class="flex flex-col sm:flex-row items-center gap-6">
                            <div class="relative w-36 h-36 shrink-0">
                                <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
                                    <circle cx="60" cy="60" r="50" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                                    <circle cx="60" cy="60" r="50" fill="none"
                                        stroke="{{ $ringColor }}"
                                        stroke-width="10"
                                        stroke-linecap="round"
                                        stroke-dasharray="{{ $circumference }}"
                                        stroke-dashoffset="{{ $dashOffset }}"/>
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <span class="text-2xl font-bold text-gray-900">{{ $readinessPct }}%</span>
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Ready</span>
                                </div>
                            </div>
                            <div class="space-y-2 flex-1">
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-green-500"></span>
                                    <span class="text-sm text-gray-700">Meeting requirements</span>
                                    <span class="text-sm font-bold text-gray-900 ml-1">{{ $noGap->count() }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-red-800"></span>
                                    <span class="text-sm text-gray-700">Development gaps</span>
                                    <span class="text-sm font-bold text-gray-900 ml-1">{{ $withGap->count() }}</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span class="w-2.5 h-2.5 rounded-full bg-gray-300"></span>
                                    <span class="text-sm text-gray-700">Not yet assessed</span>
                                    <span class="text-sm font-bold text-gray-900 ml-1">{{ $notAssessedRows->count() }}</span>
                                </div>
                                <div class="pt-2 border-t border-gray-100 mt-2">
                                    @if($assessment['suggestedReadiness'])
                                        <p class="text-sm font-black text-[#8B0000]">{{ \App\Models\Successor::READINESS_LABELS[$assessment['suggestedReadiness']] }}</p>
                                    @else
                                        <p class="text-sm font-black text-gray-400">Not Assessed</p>
                                    @endif
                                    <p class="text-xs text-gray-500 mt-1">{{ $assessment['reason'] }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Percentage range legend --}}
                    <div class="glass-panel rounded-[2rem] border border-white/50 shadow-md p-6">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-4">What the Percentage Means</p>
                        <div class="space-y-2">
                            @foreach(\App\Models\Successor::READINESS_PCT_BANDS as $band)
                                @php
                                    $isActive = $readinessPct !== null && $readinessPct >= $band['min'] && $readinessPct <= $band['max'];
                                @endphp
                                <div class="flex items-center gap-3 rounded-xl px-4 py-2.5 {{ $isActive ? 'bg-[#8B0000] text-white' : 'bg-gray-50 text-gray-500' }}">
                                    <span class="text-xs font-black shrink-0">{{ $band['min'] }}-{{ $band['max'] }}%</span>
                                    <span class="text-xs {{ $isActive ? '' : 'text-gray-600' }}">{{ \App\Models\Successor::READINESS_LABELS[$band['readiness']] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif

            <form action="{{ route('manager.successors.assess.store', $successor) }}" method="POST">
                @csrf

                {{-- Readiness Assessment --}}
                <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">
                    <div class="px-8 py-6 border-b border-gray-100">
                        <h2 class="text-lg font-bold text-gray-900 tracking-tight">Readiness Assessment Detail</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Compares this successor's dedicated readiness scores against what's required for
                            <strong class="text-gray-700">{{ $successor->target_job_grade ?? '—' }}</strong>.
                            Scored separately from this employee's regular competency assessments.
                        </p>
                    </div>

                    @if(!$successor->target_job_grade)
                        <div class="px-8 py-12 text-center text-sm text-gray-500">
                            No target job grade set for this successor yet.
                        </div>
                    @elseif($assessment['rows']->isEmpty())
                        <div class="px-8 py-12 text-center text-sm text-gray-500">
                            No competency profile is defined for job grade "{{ $successor->target_job_grade }}" yet.
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/50">
                                        <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Competency</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Required</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-56">{{ ! $successor->isApproved() ? 'Score' : 'Actual' }}</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Gap</th>
                                        <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest w-64">L&amp;D Intervention</th>
                                        @if (! $successor->isApproved())
                                            <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-44">Target Date</th>
                                        @endif
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($assessment['rows'] as $row)
                                        <tr class="hover:bg-white/60 transition-colors">
                                            <td class="px-8 py-4">
                                                <span class="text-sm font-semibold text-gray-800">{{ $row->sub_competency }}</span>
                                                <span class="block text-xs text-gray-400">{{ $row->broad_competency }}</span>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="text-sm font-bold text-gray-700">{{ $row->required_score ?? '—' }}</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                @if (! $successor->isApproved())
                                                    <div class="flex items-center justify-center gap-1">
                                                        @foreach(['0','1','2','3','4','5'] as $score)
                                                            <label class="cursor-pointer">
                                                                <input type="radio"
                                                                       name="scores[{{ $row->competency_id }}]"
                                                                       value="{{ $score }}"
                                                                       class="sr-only peer"
                                                                       {{ old("scores.{$row->competency_id}", $row->assessment_score) !== null && (string) old("scores.{$row->competency_id}", $row->assessment_score) === $score ? 'checked' : '' }}>
                                                                <span class="flex items-center justify-center w-8 h-8 rounded-lg text-xs font-bold border-2 transition-all
                                                                    peer-checked:bg-[#8B0000] peer-checked:text-white peer-checked:border-[#8B0000]
                                                                    border-gray-200 text-gray-400 hover:border-[#8B0000] hover:text-[#8B0000]">
                                                                    {{ $score }}
                                                                </span>
                                                            </label>
                                                        @endforeach
                                                    </div>
                                                @else
                                                    <div class="text-center">
                                                        @if($row->assessment_score !== null)
                                                            <span class="text-sm font-bold text-gray-700">{{ $row->assessment_score }}</span>
                                                        @else
                                                            <span class="text-xs text-gray-300">Not assessed</span>
                                                        @endif
                                                    </div>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if($row->gap === null)
                                                    <span class="text-gray-300">—</span>
                                                @elseif($row->gap <= 0)
                                                    <span class="inline-flex px-2.5 py-0.5 text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 rounded-full">Met</span>
                                                @else
                                                    <span class="inline-flex px-2.5 py-0.5 text-[10px] font-black uppercase tracking-widest bg-[#8B0000]/10 text-[#8B0000] rounded-full">-{{ $row->gap }}</span>
                                                @endif
                                            </td>
                                            <td class="px-8 py-4">
                                                @if (! $successor->isApproved())
                                                    <input type="text"
                                                           name="interventions[{{ $row->competency_id }}]"
                                                           value="{{ old("interventions.{$row->competency_id}", $row->intervention) }}"
                                                           placeholder="Optional intervention..."
                                                           class="w-full px-3 py-2 rounded-xl border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all"/>
                                                @else
                                                    <span class="text-xs text-gray-600">{{ $row->intervention ?? '—' }}</span>
                                                    @if($row->target_date_label)
                                                        <span class="block text-[10px] text-gray-400 mt-0.5">Target: {{ $row->target_date_label }}</span>
                                                    @endif
                                                @endif
                                            </td>
                                            @if (! $successor->isApproved())
                                                <td class="px-6 py-4">
                                                    <div class="flex items-center gap-1.5 justify-center">
                                                        <select name="target_month[{{ $row->competency_id }}]"
                                                                class="w-24 px-2 py-2 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all appearance-none">
                                                            <option value="">Month</option>
                                                            @foreach(\App\Models\SuccessorCompetencyScore::MONTHS as $num => $name)
                                                                <option value="{{ $num }}" {{ (int) old("target_month.{$row->competency_id}") === $num ? 'selected' : '' }}>{{ $name }}</option>
                                                            @endforeach
                                                        </select>
                                                        <input type="text" inputmode="numeric" pattern="[0-9]*" maxlength="4"
                                                               name="target_year[{{ $row->competency_id }}]"
                                                               value="{{ old("target_year.{$row->competency_id}") }}"
                                                               placeholder="e.g. 2026"
                                                               class="w-16 px-2 py-2 rounded-lg border border-gray-200 bg-white text-xs text-gray-700 text-center focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all"/>
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                {{-- Notes --}}
                <div class="glass-panel rounded-[2rem] border border-white/50 shadow-md p-6 mt-8">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-2">Notes</p>
                    @if (! $successor->isApproved())
                        <textarea name="notes" rows="4" placeholder="Readiness gaps, strengths, development needs..."
                                  class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400 resize-none">{{ old('notes', $successor->notes) }}</textarea>
                    @else
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $successor->notes ?: 'No notes recorded.' }}</p>
                    @endif
                </div>

                @if (! $successor->isApproved() && $assessment['rows']->isNotEmpty())
                    <div class="mt-6">
                        <button type="submit" onclick="return confirm('Approve this successor readiness record? Any changes made above will be saved automatically.')"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Approve
                        </button>
                    </div>
                @endif
            </form>
        </div>
    </main>
</body>
</html>
