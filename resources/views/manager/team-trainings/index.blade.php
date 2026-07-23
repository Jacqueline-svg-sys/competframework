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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Team Trainings</h1>
                    <p class="text-gray-500 mt-1">Training records for everyone on your team.</p>
                </div>
            </section>

            {{-- Stat Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-6 gap-4">
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Trainings</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $stats['total_trainings'] }}</p>
                </div>

                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-indigo-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Total Hours</p>
                    <p class="text-4xl font-bold text-gray-900">{{ number_format($stats['total_hours'], 1) }}</p>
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
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Completed</p>
                    <p class="text-4xl font-bold text-emerald-600">{{ $stats['completed'] }}</p>
                </div>

                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-amber-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Ongoing</p>
                    <p class="text-4xl font-bold text-amber-600">{{ $stats['ongoing'] }}</p>
                </div>

                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Not Started</p>
                    <p class="text-4xl font-bold text-gray-500">{{ $stats['not_started'] }}</p>
                </div>
            </div>

            {{-- Filters --}}
            <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                <form method="GET" class="flex flex-col sm:flex-row sm:items-center gap-3">
                    @if ($selectedEmployee)
                        <input type="hidden" name="employee" value="{{ $selectedEmployee->id }}">
                    @endif

                    <select name="completion_status" onchange="this.form.submit()"
                            class="px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 w-full sm:w-56">
                        <option value="">All Statuses</option>
                        <option value="completed" @selected(request('completion_status') === 'completed')>Completed</option>
                        <option value="ongoing" @selected(request('completion_status') === 'ongoing')>Ongoing</option>
                        <option value="not_started" @selected(request('completion_status') === 'not_started')>Not Started</option>
                    </select>

                    @if (request('completion_status'))
                        <a href="{{ route('manager.team-trainings.index', $selectedEmployee ? ['employee' => $selectedEmployee->id] : []) }}"
                           class="px-4 py-2.5 text-sm font-semibold text-gray-500 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all whitespace-nowrap">
                            Clear Status Filter
                        </a>
                    @endif
                </form>
            </div>

            @if (! $selectedEmployee)

                {{-- Team member overview cards ── click a name to drill into their trainings --}}
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    @forelse ($teamMembers as $member)
                        @php
                            $memberStats = $employeeStats->get($member->id);
                        @endphp

                        <a href="{{ route('manager.team-trainings.index', array_filter(['employee' => $member->id, 'completion_status' => request('completion_status')])) }}"
                           class="glass-panel rounded-[2rem] p-7 border border-white/50 shadow-xl flex items-center gap-4 hover:shadow-2xl hover:-translate-y-0.5 transition-all">

                            <div class="w-14 h-14 rounded-2xl bg-[#8B0000]/10 flex items-center justify-center shrink-0">
                                <span class="text-[#8B0000] font-bold text-lg">
                                    {{ strtoupper(substr($member->first_name, 0, 1) . substr($member->last_name, 0, 1)) }}
                                </span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="font-bold text-gray-900 text-base truncate">
                                    {{ $member->first_name }} {{ $member->last_name }}
                                </p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $member->job_title ?? '—' }}</p>

                                <div class="flex items-center gap-3 mt-3">
                                    <span class="text-xs font-bold text-gray-700">
                                        {{ $memberStats->total ?? 0 }} {{ Str::plural('training', $memberStats->total ?? 0) }}
                                    </span>
                                    <span class="text-xs text-gray-300">•</span>
                                    <span class="text-xs font-bold text-gray-700">
                                        {{ number_format($memberStats->hours ?? 0, 1) }} hrs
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
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('manager.team-trainings.index') }}"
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
                </div>

                {{-- Trainings table --}}
                <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                    <div class="px-8 py-4">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400">
                            {{ $participants->total() }} {{ Str::plural('Record', $participants->total()) }}
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/30">
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Training</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Category</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Provider</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Start Date</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">End Date</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Duration</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Hours</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Mode</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Attendance</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Completion</th>
                                    <th class="px-8 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Certificate</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse ($participants as $participant)
                                    @php
                                        $training = $participant->training;
                                        $statusStyles = [
                                            'completed'   => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'label' => 'Completed'],
                                            'ongoing'     => ['bg' => 'bg-amber-100',   'text' => 'text-amber-700',   'label' => 'Ongoing'],
                                            'not_started' => ['bg' => 'bg-gray-100',    'text' => 'text-gray-500',    'label' => 'Not Started'],
                                        ];
                                        $style = $statusStyles[$participant->completion_status] ?? $statusStyles['not_started'];

                                        $attendanceStyles = [
                                            'Attended' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700'],
                                            'Absent'   => ['bg' => 'bg-red-100',     'text' => 'text-red-700'],
                                        ];
                                        $attendanceStyle = $attendanceStyles[$participant->attendance_status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-500'];
                                    @endphp
                                    <tr class="hover:bg-white/60 transition-colors">
                                        <td class="px-8 py-5">
                                            <p class="font-bold text-gray-900 text-sm">{{ $training->training_title }}</p>
                                        </td>
                                        <td class="px-8 py-5 text-sm text-gray-600">{{ $training->category->name ?? '—' }}</td>
                                        <td class="px-8 py-5 text-sm text-gray-600">{{ $training->provider->name ?? '—' }}</td>
                                        <td class="px-8 py-5 text-sm text-gray-600">{{ optional($training->training_date)->format('d M Y') ?? '—' }}</td>
                                        <td class="px-8 py-5 text-sm text-gray-600">{{ optional($training->end_date)->format('d M Y') ?? '—' }}</td>
                                        <td class="px-8 py-5 text-sm text-gray-600">{{ $training->duration ?? '—' }}</td>
                                        <td class="px-8 py-5 text-sm text-gray-600">
                                            @if ($training->hours)
                                                <span class="px-3 py-1 bg-[#8B0000]/10 text-[#8B0000] text-xs font-bold rounded-full whitespace-nowrap">
                                                    {{ number_format($training->hours, 1) }} hrs
                                                </span>
                                            @else
                                                <span class="text-gray-300">—</span>
                                            @endif
                                        </td>
                                        <td class="px-8 py-5 text-sm text-gray-600">{{ $training->mode_of_training ?? '—' }}</td>
                                        <td class="px-8 py-5">
                                            <span class="px-3 py-1 {{ $attendanceStyle['bg'] }} {{ $attendanceStyle['text'] }} text-xs font-bold rounded-full whitespace-nowrap">
                                                {{ $participant->attendance_status ?? '—' }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-5">
                                            <span class="px-3 py-1 {{ $style['bg'] }} {{ $style['text'] }} text-xs font-bold rounded-full whitespace-nowrap">
                                                {{ $style['label'] }}
                                            </span>
                                        </td>
                                        <td class="px-8 py-5 text-sm text-gray-600">
                                            {{ $participant->certificate_issued ? 'Yes' : 'No' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="11" class="px-8 py-16 text-center text-gray-400 text-sm">
                                            No trainings found for this employee.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($participants->hasPages())
                    <div>{{ $participants->links() }}</div>
                @endif

            @endif

        </div>
    </main>
</body>
</html>