<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Performance Improvement Plans</h1>
                    <p class="mt-1 text-sm font-medium text-gray-500">Auto-flagged whenever an employee's End-Year Calibration final score is below 60%.</p>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl">
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">

                <div class="px-8 py-5 border-b border-gray-100">
                    <form method="GET" action="{{ route('admin.performance-improvement-plans.index') }}" class="flex flex-wrap items-center gap-3">
                        <div class="relative flex-1 min-w-[220px]">
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Search by employee name or job title..."
                                   class="w-full pl-4 pr-4 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 placeholder-gray-400 text-gray-700">
                        </div>

                        <select name="subsidiary_id" class="px-3 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 text-gray-700 focus:outline-none focus:border-[#8B0000]/40">
                            <option value="">All Subsidiaries</option>
                            @foreach ($subsidiaries as $subsidiary)
                                <option value="{{ $subsidiary->id }}" {{ (string) request('subsidiary_id') === (string) $subsidiary->id ? 'selected' : '' }}>{{ $subsidiary->name }}</option>
                            @endforeach
                        </select>

                        <select name="status" class="px-3 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 text-gray-700 focus:outline-none focus:border-[#8B0000]/40">
                            <option value="" {{ ! request()->filled('status') ? 'selected' : '' }}>Active + Pending Approval</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="pending_approval" {{ request('status') === 'pending_approval' ? 'selected' : '' }}>Pending Approval</option>
                            <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Closed</option>
                        </select>

                        <button type="submit" class="px-4 py-2 bg-[#8B0000] text-white text-xs font-bold rounded-xl hover:bg-[#5C0000] transition-all shadow-sm whitespace-nowrap">
                            Filter
                        </button>
                        @if (request()->anyFilled(['search', 'subsidiary_id', 'status']))
                            <a href="{{ route('admin.performance-improvement-plans.index') }}" class="text-xs font-semibold text-gray-500 hover:text-gray-700">Clear</a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Org</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Final Score</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Period</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($plans as $plan)
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-8 py-5">
                                        <p class="font-bold text-gray-900 text-sm">{{ $plan->employee->full_name ?? 'Employee deleted' }}</p>
                                        <p class="text-xs text-gray-400">{{ $plan->employee->job_title ?? '—' }}</p>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-600">
                                        {{ $plan->employee?->subsidiary?->name ?? '—' }}
                                        @if ($plan->employee?->department)
                                            <span class="text-gray-400">&middot; {{ $plan->employee->department->name }}</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5 text-sm font-bold text-[#8B0000]">{{ number_format($plan->final_score, 1) }}%</td>
                                    <td class="px-6 py-5 text-sm text-gray-600">{{ $plan->start_date?->format('d M Y') ?? '—' }} &ndash; {{ $plan->end_date?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold
                                            {{ $plan->isActive() ? 'bg-amber-100 text-amber-700' : ($plan->isPendingApproval() ? 'bg-blue-100 text-blue-700' : 'bg-emerald-100 text-emerald-700') }}">
                                            {{ $plan->isActive() ? 'Active' : ($plan->isPendingApproval() ? 'Pending Approval' : 'Closed') }}
                                        </span>
                                        @if ($plan->isClosed())
                                            <p class="text-[11px] text-gray-400 mt-1">Approved by {{ $plan->approved_by_name ?? $plan->closedBy?->name ?? 'Unknown' }}</p>
                                        @endif
                                    </td>
                                    <td class="px-8 py-5 text-right space-x-2 whitespace-nowrap">
                                        <a href="{{ route('admin.performance-improvement-plans.show', $plan) }}"
                                           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-[#8B0000] bg-[#8B0000]/5 border border-[#8B0000]/20 rounded-lg hover:bg-[#8B0000]/10">
                                            View
                                        </a>
                                        <form action="{{ route('admin.performance-improvement-plans.destroy', $plan) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Permanently delete this Performance Improvement Plan? This cannot be undone.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-8 py-16 text-center text-sm text-gray-400">No Performance Improvement Plans match these filters.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($plans->hasPages())
                    <div class="px-8 py-5 border-t border-gray-100">
                        {{ $plans->links() }}
                    </div>
                @endif
            </div>
        </div>
    </main>
</body>
</html>
