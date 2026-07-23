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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Team Training Reports</h1>
                    <p class="text-gray-500 mt-1">Post-training reports submitted by everyone on your team.</p>
                </div>
            </section>

            @if (session('success'))
                <div class="bg-green-50 border border-green-300 text-green-700 rounded-xl p-4 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Stat Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Reports</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $stats['total_reports'] }}</p>
                </div>

                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Team Members</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $stats['unique_employees'] }}</p>
                </div>

                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Signed</p>
                    <p class="text-4xl font-bold text-emerald-600">{{ $stats['signed'] }}</p>
                </div>

                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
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
            <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
                    @if ($selectedEmployee)
                        <input type="hidden" name="employee" value="{{ $selectedEmployee->id }}">
                    @endif

                    <select name="signature_status" onchange="this.form.submit()"
                            class="px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 w-full sm:w-56">
                        <option value="">All Reports</option>
                        <option value="signed" @selected(request('signature_status') === 'signed')>Signed</option>
                        <option value="pending" @selected(request('signature_status') === 'pending')>Pending Signature</option>
                    </select>

                    @if (request('signature_status'))
                        <a href="{{ route('manager.training-reports.index', $selectedEmployee ? ['employee' => $selectedEmployee->id] : []) }}"
                           class="px-4 py-2.5 text-sm font-semibold text-gray-500 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all whitespace-nowrap">
                            Clear Status Filter
                        </a>
                    @endif
                </form>
            </div>

            @if (! $selectedEmployee)

                {{-- Team member overview cards ── click a name to see their reports --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @forelse ($teamMembers as $member)
                        @php
                            $memberName  = trim($member->first_name . ' ' . $member->last_name);
                            $memberStats = $employeeStats->get($memberName);
                        @endphp

                        <a href="{{ route('manager.training-reports.index', array_filter(['employee' => $member->id, 'signature_status' => request('signature_status')])) }}"
                           class="glass-panel rounded-[2rem] p-7 border border-white/50 shadow-xl flex items-center gap-4 hover:shadow-2xl hover:-translate-y-0.5 transition-all">

                            <div class="w-14 h-14 rounded-2xl bg-[#8B0000]/10 flex items-center justify-center shrink-0">
                                <span class="text-[#8B0000] font-bold text-lg">
                                    {{ strtoupper(substr($member->first_name, 0, 1) . substr($member->last_name, 0, 1)) }}
                                </span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-gray-900 text-base truncate">{{ $memberName }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $member->job_title ?? '—' }}</p>

                                <div class="flex items-center gap-3 mt-3">
                                    <span class="text-xs font-bold text-gray-700">
                                        {{ $memberStats->total ?? 0 }} {{ Str::plural('report', $memberStats->total ?? 0) }}
                                    </span>
                                    <span class="text-xs text-gray-300">•</span>
                                    <span class="text-xs font-bold text-gray-700">
                                        {{ $memberStats->signed ?? 0 }} signed
                                    </span>
                                </div>
                            </div>

                            <svg class="w-5 h-5 text-gray-300 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @empty
                        <div class="col-span-full">
                            <div class="glass-panel rounded-[2rem] p-16 text-center border border-white/50 shadow-xl">
                                <p class="text-sm text-gray-400">No team members found.</p>
                            </div>
                        </div>
                    @endforelse
                </div>

            @else

                {{-- Selected employee header --}}
                <div class="flex items-center gap-3">
                    <a href="{{ route('manager.training-reports.index') }}"
                       class="w-9 h-9 rounded-xl bg-white border border-gray-200 flex items-center justify-center hover:bg-gray-50 transition-all">
                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <p class="text-lg font-bold text-gray-900">
                            {{ $selectedEmployee->first_name }} {{ $selectedEmployee->last_name }}
                        </p>
                        <p class="text-xs text-gray-400">{{ $selectedEmployee->job_title ?? '—' }}</p>
                    </div>
                </div>

                {{-- Reports table --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">
                            {{ $reports->total() }} {{ Str::plural('Report', $reports->total()) }}
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/30">
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Training Program</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Training Date</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Subsidiary / Department</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($reports as $report)
                                    <tr class="hover:bg-white/60 transition-colors">
                                        <td class="px-8 py-5">
                                            <p class="font-bold text-gray-900 text-sm">{{ $report->training?->training_title ?? '—' }}</p>
                                        </td>
                                        <td class="px-8 py-5 text-sm text-gray-600">
                                            {{ $report->training?->training_date?->format('d M Y') ?? '—' }}
                                        </td>
                                        <td class="px-8 py-5 text-sm text-gray-600">
                                            {{ $report->subsidiary ?: '—' }} / {{ $report->department ?: '—' }}
                                        </td>
                                        <td class="px-8 py-5">
                                            @if ($report->signature)
                                                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full whitespace-nowrap">Signed</span>
                                            @else
                                                <span class="px-3 py-1 bg-amber-100 text-amber-700 text-xs font-bold rounded-full whitespace-nowrap">Pending</span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-5">
                                            <div class="flex items-center justify-end gap-2">
                                                <a href="{{ route('manager.training-reports.show', $report) }}"
                                                   class="inline-flex items-center gap-1.5 bg-white hover:bg-gray-50 text-gray-700 text-xs font-semibold px-3 py-2 rounded-xl border border-gray-200 transition-all">
                                                    View
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-8 py-16 text-center text-gray-400 text-sm">
                                            No training reports found for this employee.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($reports->hasPages())
                    <div>{{ $reports->links() }}</div>
                @endif

            @endif

        </div>
    </main>
</body>
</html>