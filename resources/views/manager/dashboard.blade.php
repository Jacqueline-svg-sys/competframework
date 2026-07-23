<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        @include('manager.components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Dashboard</h1>
                    <p class="text-gray-500 mt-1">Overview of your team competency assessments and performance.</p>
                </div>
                <div class="flex items-center gap-3 self-start sm:self-auto">
                    <a href="{{ route('manager.dashboard.export-pdf') }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 text-sm font-semibold px-5 py-2.5 rounded-xl shadow transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                        </svg>
                        Export PDF
                    </a>
                    <a href="{{ route('manager.assessments.index') }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                        </svg>
                        Manage Assessments
                    </a>
                </div>
            </section>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Team Members</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $teamCount }}</p>
                </div>
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Competencies Tracked</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $competencyCount }}</p>
                </div>
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Avg. Score</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $avgScore ?? '-' }}</p>
                </div>
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Assessed / Total</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $assessedCount }}<span class="text-lg text-gray-400">/{{ $teamCount }}</span></p>
                    @if($unassessedCount > 0)
                        <p class="text-xs text-amber-500 mt-2 font-semibold">{{ $unassessedCount }} not yet assessed</p>
                    @else
                        <p class="text-xs text-emerald-500 mt-2 font-semibold">All assessed</p>
                    @endif
                </div>
            </div>

            {{-- Gap Summary + Recent Activity --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Gap Summary Table --}}
                <div class="lg:col-span-2 glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Gap Report Summary</p>
                            <p class="text-sm text-gray-500 mt-1">Assessment status per team member</p>
                        </div>
                        <form method="GET" action="{{ route('manager.dashboard') }}" class="flex items-center gap-2">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search employee..."
                                   class="px-4 py-2 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 w-48">
                            <button type="submit" class="px-4 py-2 text-sm font-semibold bg-[#8B0000] text-white rounded-xl hover:bg-[#5C0000] transition-all">Search</button>
                            @if(request('search'))
                                <a href="{{ route('manager.dashboard') }}" class="px-3 py-2 text-sm text-gray-500 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all">Clear</a>
                            @endif
                        </form>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/30">
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Department</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Assessed</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Avg Score</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($employeeGaps as $row)
                                    <tr class="hover:bg-white/60 transition-colors">
                                        <td class="px-8 py-5">
                                            <p class="font-bold text-gray-900 text-sm">{{ $row['employee']->full_name }}</p>
                                            <p class="text-xs text-gray-400 mt-0.5">{{ $row['employee']->job_title }}</p>
                                        </td>
                                        <td class="px-8 py-5 text-sm text-gray-500">{{ $row['employee']->department->name ?? '—' }}</td>
                                        <td class="px-8 py-5 text-center">
                                            @if($row['assessed'] > 0)
                                                <span class="px-3 py-1 bg-green-100 text-green-700 text-xs font-bold rounded-full">{{ $row['assessed'] }}</span>
                                            @else
                                                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">None</span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-5 text-center text-sm font-bold text-gray-900">{{ $row['avg_score'] ?? '—' }}</td>
                                        <td class="px-8 py-5 text-right">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ $row['assess_url'] }}" class="inline-flex items-center gap-1.5 bg-[#8B0000] hover:bg-[#5C0000] text-white text-xs font-semibold px-3 py-2 rounded-xl transition-all">Assess</a>
                                                <a href="{{ $row['report_url'] }}" class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold px-3 py-2 rounded-xl border border-gray-200 transition-all">Gap Report</a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-8 py-16 text-center text-gray-400 text-sm">
                                            @if(request('search'))
                                                No employees found matching "{{ request('search') }}".
                                            @else
                                                No team members assigned to you.
                                            @endif
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Recent Activity --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-5 border-b border-gray-100">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Recent Activity</p>
                        <p class="text-sm text-gray-500 mt-1">Latest assessment updates</p>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($recentActivity as $activity)
                            <div class="px-8 py-4">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-sm font-bold text-gray-900">{{ $activity->employee->full_name ?? '—' }}</span>
                                    <span class="bg-[#8B0000] text-white text-xs font-bold px-2 py-1 rounded-lg">{{ $activity->assessment_score }}</span>
                                </div>
                                <p class="text-xs text-gray-400">{{ $activity->competency->sub_competency ?? '—' }}</p>
                                <p class="text-xs text-gray-300 mt-1">{{ $activity->updated_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <div class="px-8 py-16 text-center text-gray-400 text-sm">No assessments recorded yet.</div>
                        @endforelse
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                {{-- Department Comparison --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-5 border-b border-gray-100">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Department Comparison</p>
                        <p class="text-sm text-gray-500 mt-1">Average competency score by department</p>
                    </div>
                    <div class="px-8 py-6 space-y-4">
                        @forelse($departmentComparison as $dept)
                            @php
                                $pct   = $dept['avg'] ? min(100, ($dept['avg'] / 5) * 100) : 0;
                                $color = $dept['avg'] >= 4 ? 'bg-emerald-500'
                                       : ($dept['avg'] >= 3 ? 'bg-blue-500'
                                       : ($dept['avg'] >= 2 ? 'bg-amber-500' : 'bg-red-400'));
                                $badge = $dept['avg'] >= 4 ? 'text-emerald-700 bg-emerald-100'
                                       : ($dept['avg'] >= 3 ? 'text-blue-700 bg-blue-100'
                                       : ($dept['avg'] >= 2 ? 'text-amber-700 bg-amber-100' : 'text-red-700 bg-red-100'));
                            @endphp
                            <div>
                                <div class="flex items-center justify-between mb-1.5">
                                    <span class="text-sm font-semibold text-gray-800">{{ $dept['department'] }}</span>
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs text-gray-400">{{ $dept['count'] }} members</span>
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-full {{ $badge }}">
                                            {{ $dept['avg'] ?? '—' }}
                                        </span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-2">
                                    <div class="{{ $color }} h-2 rounded-full transition-all duration-700"
                                         style="width: {{ $pct }}%"></div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400 py-8 text-center">No department data available.</p>
                        @endforelse
                    </div>
                </div>

                {{-- Individual Scores --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-5 border-b border-gray-100">
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Individual Scores</p>
                        <p class="text-sm text-gray-500 mt-1">
                            Team avg: <span class="font-bold text-gray-800">{{ $avgScore ?? '—' }}</span>
                        </p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead>
                                <tr class="bg-gray-50/30">
                                    <th class="px-8 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                    <th class="px-8 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Score</th>
                                    <th class="px-8 py-3 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($individualVsTeam as $row)
                                    <tr class="hover:bg-white/60 transition-colors">
                                        <td class="px-8 py-3">
                                            <p class="text-sm font-semibold text-gray-900">{{ $row['name'] }}</p>
                                        </td>
                                        <td class="px-8 py-3 text-center text-sm font-bold text-gray-900">
                                            {{ $row['avg_score'] ?? '—' }}
                                        </td>
                                        <td class="px-8 py-3 text-center">
                                            @if($row['status'] === 'No Data')
                                                <span class="px-2 py-1 text-[10px] font-bold bg-gray-100 text-gray-500 rounded-full">No Data</span>
                                            @elseif($row['status'] === 'Needs Training')
                                                <span class="px-2 py-1 text-[10px] font-bold bg-red-100 text-red-700 rounded-full">Needs Training</span>
                                            @else
                                                <span class="px-2 py-1 text-[10px] font-bold bg-emerald-100 text-emerald-700 rounded-full">Meets Requirements</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="px-8 py-12 text-center text-gray-400 text-sm">No data available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>

            {{-- Actionable Signals --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- At-Risk Employees --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-5 border-b border-gray-100 flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-red-50">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">At-Risk Employees</p>
                            <p class="text-xs text-gray-400">Scores declining over last 3 assessments</p>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($atRiskEmployees as $emp)
                            <div class="px-8 py-4 flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-bold text-gray-900">{{ $emp['name'] }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Δ {{ $emp['trend'] > 0 ? '+' : '' }}{{ $emp['trend'] }} over 3 periods</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-lg font-bold text-red-600">{{ $emp['latest_score'] }}</span>
                                    <div class="flex items-center gap-0.5 justify-end mt-0.5">
                                        @foreach($emp['recent_scores'] as $s)
                                            @php $h = max(2, min(16, (int)(($s / 5) * 16))); @endphp
                                            <div class="w-1.5 rounded-sm bg-red-300" style="height: {{ $h }}px"></div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="px-8 py-12 text-center">
                                <svg class="w-8 h-8 mx-auto text-emerald-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm text-gray-400">No at-risk employees.</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                {{-- Training Gaps --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-5 border-b border-gray-100 flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-amber-50">
                            <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Training Gaps</p>
                            <p class="text-xs text-gray-400">Score &lt; {{ $trainingThreshold }} triggers recommendation</p>
                        </div>
                    </div>
                    <div class="px-8 py-5">
                        <div class="flex items-center gap-4 mb-5">
                            <div class="text-center">
                                <p class="text-3xl font-bold text-amber-600">{{ $trainingGapCount }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">Gaps pending</p>
                            </div>
                            <div class="flex-1 bg-gray-100 rounded-full h-2">
                                @php $gapPct = $totalPossibleAssessments > 0 ? min(100, round(($trainingGapCount / max(1,$totalPossibleAssessments)) * 100)) : 0; @endphp
                                <div class="bg-amber-400 h-2 rounded-full" style="width: {{ $gapPct }}%"></div>
                            </div>
                        </div>
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-3">Top Competencies Needing Work</p>
                        <div class="space-y-2">
                            @forelse($weakestCompetencies as $comp)
                                <div class="flex items-center justify-between">
                                    <span class="text-xs text-gray-700 truncate max-w-[65%]">{{ $comp['name'] }}</span>
                                    <span class="text-xs font-bold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">avg {{ $comp['avg'] }}</span>
                                </div>
                            @empty
                                <p class="text-xs text-gray-400">No gap data available.</p>
                            @endforelse
                        </div>
                    </div>
                </div>

                {{-- Pending Manager Actions --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-5 border-b border-gray-100 flex items-center gap-3">
                        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-blue-50">
                            <svg class="w-4 h-4 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-gray-400">Pending Actions</p>
                            <p class="text-xs text-gray-400">Reviews &amp; sign-offs required</p>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @if($unassessedCount > 0)
                            <div class="px-8 py-4 flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">{{ $unassessedCount }}</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">Unassessed team members</p>
                                    <p class="text-xs text-gray-400 mt-0.5">No competency data recorded yet</p>
                                </div>
                            </div>
                        @endif

                        @if($overdueCount > 0)
                            <div class="px-8 py-4 flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700 text-[10px] font-bold">{{ $overdueCount }}</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">Overdue assessments</p>
                                    <p class="text-xs text-gray-400 mt-0.5">No assessment in the last 90 days</p>
                                </div>
                            </div>
                        @endif

                        @if(count($atRiskEmployees) > 0)
                            <div class="px-8 py-4 flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700 text-[10px] font-bold">{{ count($atRiskEmployees) }}</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">At-risk employees flagged</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Declining scores — review recommended</p>
                                </div>
                            </div>
                        @endif

                        @if($trainingGapCount > 0)
                            <div class="px-8 py-4 flex items-start gap-3">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-700 text-[10px] font-bold">{{ $trainingGapCount }}</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">Training gaps to close</p>
                                    <p class="text-xs text-gray-400 mt-0.5">Assessments below threshold ({{ $trainingThreshold }})</p>
                                </div>
                            </div>
                        @endif

                        @if($unassessedCount == 0 && $overdueCount == 0 && count($atRiskEmployees) == 0 && $trainingGapCount == 0)
                            <div class="px-8 py-12 text-center">
                                <svg class="w-8 h-8 mx-auto text-emerald-300 mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="text-sm text-emerald-600 font-semibold">All clear!</p>
                                <p class="text-xs text-gray-400 mt-1">No pending actions right now.</p>
                            </div>
                        @endif

                        <div class="px-8 py-4">
                            <a href="{{ route('manager.assessments.index') }}"
                               class="w-full inline-flex items-center justify-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-xs font-semibold px-4 py-2.5 rounded-xl transition-all">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                                </svg>
                                Go to Assessments
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Completion Rate + Overdue + Score Trend --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-teal-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-teal-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Completion Rate</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $completionRate }}<span class="text-lg text-gray-400">%</span></p>
                    <div class="mt-3 w-full bg-gray-100 rounded-full h-1.5">
                        <div class="bg-teal-500 h-1.5 rounded-full transition-all" style="width: {{ $completionRate }}%"></div>
                    </div>
                </div>

                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Overdue</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $overdueCount }}</p>
                    <p class="text-xs text-red-400 mt-2 font-semibold">No assessment in 90 days</p>
                </div>

                <div class="col-span-2 glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 12l3-3 3 3 4-4"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Score Trend</p>
                    <p class="text-xs text-gray-400 mb-3">Last 6 months</p>
                    @if($scoreTrend->count() > 1)
                        @php
                            $trendValues = $scoreTrend->pluck('avg')->toArray();
                            $trendLabels = $scoreTrend->pluck('label')->toArray();
                            $min   = min($trendValues);
                            $max   = max($trendValues);
                            $range = max($max - $min, 0.1);
                            $svgH  = 40; $svgW = 160;
                            $count = count($trendValues);
                            $points = collect($trendValues)->map(function($v, $i) use ($count, $min, $range, $svgW, $svgH) {
                                $x = $count > 1 ? round($i / ($count - 1) * $svgW) : $svgW / 2;
                                $y = round($svgH - (($v - $min) / $range) * ($svgH - 6) - 3);
                                return "$x,$y";
                            })->implode(' ');
                        @endphp
                        <svg viewBox="0 0 {{ $svgW }} {{ $svgH }}" class="w-full h-10">
                            <polyline points="{{ $points }}" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <div class="flex justify-between mt-1">
                            @foreach($trendLabels as $label)
                                <span class="text-[9px] text-gray-300">{{ $label }}</span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-300 mt-2">Not enough data yet</p>
                    @endif
                </div>

            </div>

        </div>
    </main>
</body>
</html>