<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('employee.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">My Trainings</h1>
                    <p class="text-gray-500 mt-1">All the trainings you've been enrolled in.</p>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel rounded-2xl px-6 py-4 border border-emerald-200 bg-emerald-50/60 text-emerald-700 text-sm font-semibold">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Stat Cards --}}
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl">
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center mb-3">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <p class="text-xs font-bold uppercase tracking-widest text-gray-400 mb-1">Total Trainings</p>
                    <p class="text-4xl font-bold text-gray-900">{{ $stats['total'] }}</p>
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
            </div>

            {{-- Filter --}}
            <div class="glass-panel rounded-[2rem] p-6 border border-white/50 shadow-xl">
                <form method="GET" class="flex items-center gap-3">
                    <select name="completion_status" onchange="this.form.submit()"
                            class="px-4 py-2.5 text-sm border border-gray-200 rounded-xl bg-gray-50 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 w-full sm:w-56">
                        <option value="">All Statuses</option>
                        <option value="completed" @selected(request('completion_status') === 'completed')>Completed</option>
                        <option value="ongoing" @selected(request('completion_status') === 'ongoing')>Ongoing</option>
                        <option value="not_started" @selected(request('completion_status') === 'not_started')>Not Started</option>
                    </select>

                    @if (request('completion_status'))
                        <a href="{{ route('employee.trainings') }}"
                           class="px-4 py-2.5 text-sm font-semibold text-gray-500 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all whitespace-nowrap">
                            Clear
                        </a>
                    @endif
                </form>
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
                                        <form method="POST"
                                              action="{{ route('employee.trainings.update-completion-status', $participant) }}"
                                              class="inline-block">
                                            @csrf
                                            @method('PATCH')
                                            <select name="completion_status" onchange="this.form.submit()"
                                                    class="px-3 py-1.5 text-xs font-bold rounded-full border-0 cursor-pointer {{ $style['bg'] }} {{ $style['text'] }} focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30">
                                                <option value="not_started" @selected($participant->completion_status === 'not_started')>Not Started</option>
                                                <option value="ongoing" @selected($participant->completion_status === 'ongoing')>Ongoing</option>
                                                <option value="completed" @selected($participant->completion_status === 'completed')>Completed</option>
                                            </select>
                                        </form>
                                    </td>
                                    <td class="px-8 py-5 text-sm text-gray-600">
                                        {{ $participant->certificate_issued ? 'Yes' : 'No' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="px-8 py-16 text-center text-gray-400 text-sm">
                                        @if (request('completion_status'))
                                            No trainings match this filter.
                                        @else
                                            You haven't been enrolled in any trainings yet.
                                        @endif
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

        </div>
    </main>
</body>
</html>