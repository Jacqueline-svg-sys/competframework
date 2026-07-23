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
                            Post-Training Reports
                        </h1>
                        <p class="text-sm text-gray-500 mt-1">All submitted post-training reports.</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.training-reports.export', request()->only('search', 'employee')) }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold border border-[#8B0000] text-[#8B0000] hover:bg-[#8B0000] hover:text-white transition"
                           title="Export to Excel">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z"/>
                            </svg>
                            Export Excel
                        </a>
                        <a href="{{ route('admin.training-reports.create') }}"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-white text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:opacity-90 transition"
                           style="background:#8B0000;">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 4v16m8-8H4"/>
                            </svg>
                            New Report
                        </a>
                    </div>
                </div>

                {{-- Flash message --}}
                @if (session('success'))
                    <div class="bg-green-50 border border-green-300 text-green-700 rounded-xl p-4 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Stat Cards --}}
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Reports</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $stats['total_reports'] }}</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Employees</p>
                        <p class="text-4xl font-bold text-gray-900">{{ $stats['unique_employees'] }}</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Signed</p>
                        <p class="text-4xl font-bold text-emerald-600">{{ $stats['signed'] }}</p>
                    </div>

                    <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                        <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Pending Signature</p>
                        <p class="text-4xl font-bold text-amber-600">{{ $stats['pending'] }}</p>
                    </div>
                </div>

                {{-- Filters --}}
                <div class="rounded-2xl bg-white p-6 border border-gray-100 shadow-sm">
                    <form method="GET" action="{{ route('admin.training-reports.index') }}" class="flex flex-wrap gap-3">
                        @if ($selectedName)
                            <input type="hidden" name="employee" value="{{ $selectedName }}">
                        @endif

                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               placeholder="Search by name, subsidiary, department, or training…"
                               class="flex-1 min-w-[220px] px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">

                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                style="background:#8B0000;">
                            Filter
                        </button>

                        @if (request('search'))
                            <a href="{{ route('admin.training-reports.index', $selectedName ? ['employee' => $selectedName] : []) }}"
                               class="px-5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                                Clear Search
                            </a>
                        @endif
                    </form>
                </div>

                @if (! $selectedName)

                    {{-- Employee overview cards ── click a name to see their reports --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @forelse ($employees as $employee)
                            @php
                                $fullName    = trim($employee->first_name . ' ' . $employee->last_name);
                                $memberStats = $employeeStats->get($fullName);
                            @endphp

                            @if ($memberStats)
                                <a href="{{ route('admin.training-reports.index', array_filter(['employee' => $fullName, 'search' => request('search')])) }}"
                                   class="rounded-2xl bg-white p-7 border border-gray-100 shadow-sm flex items-center gap-4 hover:shadow-md hover:-translate-y-0.5 transition-all">

                                    <div class="w-14 h-14 rounded-2xl bg-[#8B0000]/10 flex items-center justify-center shrink-0">
                                        <span class="text-[#8B0000] font-bold text-lg">
                                            {{ strtoupper(substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1)) }}
                                        </span>
                                    </div>

                                    <div class="min-w-0 flex-1">
                                        <p class="font-bold text-gray-900 text-base truncate">{{ $fullName }}</p>
                                        <p class="text-xs text-gray-400 mt-0.5">{{ $employee->job_title ?? '—' }}</p>

                                        <div class="flex items-center gap-3 mt-3">
                                            <span class="text-xs font-bold text-gray-700">
                                                {{ $memberStats->total }} {{ Str::plural('report', $memberStats->total) }}
                                            </span>
                                            <span class="text-xs text-gray-300">•</span>
                                            <span class="text-xs font-bold text-gray-700">
                                                {{ $memberStats->signed }} signed
                                            </span>
                                        </div>
                                    </div>

                                    <svg class="w-5 h-5 text-gray-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            @endif
                        @empty
                        @endforelse

                        @if ($employeeStats->isEmpty())
                            <div class="col-span-full">
                                <div class="rounded-2xl bg-white p-16 text-center border border-gray-100 shadow-sm">
                                    <p class="text-sm text-gray-400">
                                        @if (request('search'))
                                            No reports match "{{ request('search') }}".
                                        @else
                                            No training reports found.
                                        @endif
                                    </p>
                                    <a href="{{ route('admin.training-reports.create') }}"
                                       class="inline-block mt-3 text-[#8B0000] hover:text-[#5C0000] text-sm font-bold transition-colors uppercase tracking-wide">
                                        + Add Report
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

                @else

                    {{-- Selected employee header --}}
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.training-reports.index') }}"
                           class="w-9 h-9 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-all">
                            <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                        <div>
                            <p class="text-lg font-bold text-gray-900">{{ $selectedName }}</p>
                        </div>
                    </div>

                    {{-- Reports table --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">
                        <div class="px-4 py-3 border-b border-gray-100">
                            <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                                {{ $reports->total() }} {{ Str::plural('REPORT', $reports->total()) }}
                            </p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-gray-50">
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">#</th>
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Subsidiary / Department</th>
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Training Program</th>
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Training Date</th>
                                        <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Status</th>
                                        <th class="text-right px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @forelse ($reports as $report)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-4 py-3 text-gray-400 font-mono text-xs">
                                                {{ $reports->firstItem() + $loop->index }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600 text-xs">
                                                {{ $report->subsidiary ?: '—' }} / {{ $report->department ?: '—' }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600 text-xs">
                                                {{ $report->training?->training_title ?? '—' }}
                                            </td>
                                            <td class="px-4 py-3 text-gray-600 text-xs">
                                                {{ $report->training?->training_date?->format('d M Y') ?? '—' }}
                                            </td>
                                            <td class="px-4 py-3">
                                                @if ($report->signature)
                                                    <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full whitespace-nowrap">Signed</span>
                                                @else
                                                    <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full whitespace-nowrap">Pending</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex items-center justify-end gap-1">
                                                    <a href="{{ route('admin.training-reports.show', $report) }}"
                                                       class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="View">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                            <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                        </svg>
                                                    </a>
                                                    <a href="{{ route('admin.training-reports.edit', $report) }}"
                                                       class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                    </a>
                                                    <form action="{{ route('admin.training-reports.destroy', $report) }}"
                                                          method="POST"
                                                          x-data
                                                          @submit.prevent="if (confirm('Delete this report?')) $el.submit()">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                                <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="px-4 py-20 text-center text-gray-400 text-sm">
                                                No training reports found for this employee.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        @if ($reports->hasPages())
                            <div class="px-4 py-4 border-t border-gray-100">
                                {{ $reports->links() }}
                            </div>
                        @endif
                    </div>

                @endif

            </div>
        </div>
    </main>

</body>
</html>