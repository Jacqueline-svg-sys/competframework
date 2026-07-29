<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('employee.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#7a1020]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">
            <div class="max-w-6xl mx-auto w-full space-y-8">

                <div class="flex items-center justify-between flex-wrap gap-3">
                    <div>
                        <h1 class="text-2xl font-bold uppercase tracking-widest" style="color:#7a1020;">
                            My Succession Development Plan
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">Your 9-Box classification and full succession readiness assessment.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('employee.succession-development-plan.export.excel') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border transition"
                           style="border-color:#7a1020; color:#7a1020;"
                           title="Export as Excel">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            </svg>
                            Excel
                        </a>
                        <a href="{{ route('employee.succession-development-plan.export.pdf') }}"
                           class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold border transition"
                           style="border-color:#7a1020; color:#7a1020;"
                           title="Export as PDF">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            PDF
                        </a>
                    </div>
                </div>

                {{-- 9-Box Position / Talent Classification --}}
                <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white p-6">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">9-Box Position / Talent Classification</p>
                    @if ($box)
                        <p class="text-xs text-gray-500 mb-1">{{ $identification->potential_rating }} / {{ $identification->performance_rating }}</p>
                        <p class="text-lg font-black mb-2" style="color:#7a1020;">{{ $box['classification'] }}</p>
                        <p class="text-sm text-gray-600 mb-4">{{ $box['description'] }}</p>
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Recommended Development Action</p>
                        <p class="text-sm text-gray-700">{{ $box['action'] }}</p>
                    @else
                        <p class="text-sm text-gray-400">
                            You haven't been classified on the 9-Box grid yet — a Performance Rating and Potential Rating are both required.
                        </p>
                    @endif
                </div>

                {{-- Full Readiness Assessment, per Successor nomination --}}
                @forelse ($successorAssessments as $entry)
                    @php
                        $successor = $entry->successor;
                        $assessment = $entry->assessment;
                    @endphp
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                        <div class="px-4 py-4 border-b border-gray-100 flex items-center justify-between flex-wrap gap-2">
                            <div>
                                <p class="text-sm font-bold text-gray-900">
                                    Readiness for {{ $successor->target_job_title ?? $successor->criticalRole?->job_title ?? '—' }}
                                    @if ($successor->target_job_grade)
                                        <span class="text-xs font-normal text-gray-400">(Grade {{ $successor->target_job_grade }})</span>
                                    @endif
                                </p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $assessment['reason'] ?? '' }}</p>
                            </div>
                            <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full {{ $successor->readiness ? 'bg-blue-50 text-blue-600 border-blue-100' : 'bg-gray-50 text-gray-400 border-gray-100' }}">
                                {{ $successor->readiness_label }}
                            </span>
                        </div>

                        @if ($assessment['rows']->isEmpty())
                            <div class="px-4 py-12 text-center text-sm text-gray-400">
                                No competency profile is defined for job grade "{{ $successor->target_job_grade }}" yet.
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="w-full text-sm">
                                    <thead>
                                        <tr class="border-b border-gray-100 bg-gray-50">
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Competency</th>
                                            <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Required</th>
                                            <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Actual</th>
                                            <th class="text-center px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Gap</th>
                                            <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Comment / Intervention</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-50">
                                        @foreach ($assessment['rows'] as $row)
                                            <tr class="hover:bg-gray-50 transition-colors duration-150">
                                                <td class="px-4 py-3">
                                                    <span class="text-gray-700 text-xs font-semibold">{{ $row->sub_competency }}</span>
                                                    <span class="block text-[11px] text-gray-400">{{ $row->broad_competency }}</span>
                                                </td>
                                                <td class="px-4 py-3 text-center text-gray-700 text-xs font-bold">{{ $row->required_score ?? '—' }}</td>
                                                <td class="px-4 py-3 text-center text-xs">
                                                    @if ($row->assessment_score !== null)
                                                        <span class="font-bold text-gray-700">{{ $row->assessment_score }}</span>
                                                    @else
                                                        <span class="text-gray-300">Not assessed</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-center">
                                                    @if ($row->gap === null)
                                                        <span class="text-gray-300 text-xs">—</span>
                                                    @elseif ($row->gap <= 0)
                                                        <span class="inline-flex px-2 py-0.5 text-[10px] font-black uppercase tracking-widest bg-emerald-50 text-emerald-600 rounded-full">Met</span>
                                                    @else
                                                        <span class="inline-flex px-2 py-0.5 text-[10px] font-black uppercase tracking-widest bg-red-50 text-red-600 rounded-full">-{{ $row->gap }}</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3 text-gray-600 text-xs">
                                                    {{ $row->intervention ?? '—' }}
                                                    @if ($row->target_date_label)
                                                        <span class="block text-[11px] text-gray-400 mt-0.5">Target: {{ $row->target_date_label }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif

                        @if ($successor->notes)
                            <div class="px-4 py-4 border-t border-gray-100">
                                <p class="text-[11px] font-black uppercase tracking-widest text-gray-400 mb-1">Notes</p>
                                <p class="text-sm text-gray-700">{{ $successor->notes }}</p>
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white px-4 py-16 text-center text-sm text-gray-400">
                        You aren't nominated as a successor for any critical role yet.
                    </div>
                @endforelse

                {{-- Additional Notes (admin-entered, read only) --}}
                <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white p-6">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">Additional Notes</p>
                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $employee->development_plan_notes ?: 'No additional notes recorded.' }}</p>
                </div>

            </div>
        </div>
    </main>
</body>
</html>
