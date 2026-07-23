<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Team Performance Contracts</h1>
                    <p class="text-gray-500 mt-1">Review and approve your direct reports' performance contracts.</p>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @php
                $statusColors = [
                    'draft' => 'bg-amber-100 text-amber-700',
                    'submitted' => 'bg-blue-100 text-blue-700',
                    'returned' => 'bg-red-100 text-red-700',
                    'approved' => 'bg-emerald-100 text-emerald-700',
                ];
            @endphp

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Cycle</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Submitted</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($plans as $plan)
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-8 py-5">
                                        <p class="font-bold text-gray-900 text-sm">{{ $plan->employee->full_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $plan->employee->job_title }}</p>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-600">{{ $plan->cycle->name ?? 'Cycle deleted' }}</td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusColors[$plan->status] ?? 'bg-gray-100 text-gray-500' }}">
                                            {{ \App\Models\PerformancePlan::STATUSES[$plan->status] ?? $plan->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-500">{{ $plan->submitted_at?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-8 py-5 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('manager.performance.plans.review', $plan) }}"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#8B0000] bg-[#8B0000]/5 border border-[#8B0000]/20 rounded-lg hover:bg-[#8B0000]/10">
                                            {{ $plan->status === 'submitted' ? 'Review' : 'View' }}
                                        </a>
                                        @if ($plan->status === 'approved' && ($plan->isMidYearOpenFor($plan->employee) || $plan->mid_year_self_submitted_at))
                                            <a href="{{ route('manager.performance.plans.mid-year', $plan) }}"
                                               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100">
                                                Mid-Year Review
                                            </a>
                                        @endif
                                        @if ($plan->isEndYearPrerequisiteMetFor($plan->employee) && ($plan->isEndYearOpenFor($plan->employee) || $plan->end_year_self_submitted_at))
                                            <a href="{{ route('manager.performance.plans.end-year', $plan) }}"
                                               class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100">
                                                End-Year Review
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center text-sm text-gray-400">None of your direct reports have started a performance plan yet.</td>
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
