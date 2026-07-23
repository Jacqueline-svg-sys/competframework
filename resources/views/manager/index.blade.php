<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8">
            <div class="max-w-5xl mx-auto w-full">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold uppercase tracking-widest" style="color:#8B0000;">
                        My Team's Trainings
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">Training participation for your direct reports.</p>
                </div>

                @if (session('success'))
                    <div class="bg-green-50 border border-green-300 text-green-700 rounded-xl p-4 mb-6 text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Filters --}}
                <form method="GET" class="mb-6">
                    <div class="flex flex-wrap gap-3">
                        <select name="employee"
                                class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Team Members</option>
                            @foreach ($teamMembers as $member)
                                <option value="{{ $member->id }}" {{ request('employee') == $member->id ? 'selected' : '' }}>
                                    {{ $member->last_name }}, {{ $member->first_name }}
                                </option>
                            @endforeach
                        </select>

                        <select name="completion_status"
                                class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Statuses</option>
                            @foreach (['Not Started', 'In Progress', 'Completed', 'Failed'] as $status)
                                <option value="{{ $status }}" {{ request('completion_status') === $status ? 'selected' : '' }}>
                                    {{ $status }}
                                </option>
                            @endforeach
                        </select>

                        <button type="submit"
                                class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                style="background:#8B0000;">
                            Filter
                        </button>

                        @if (request()->hasAny(['employee', 'completion_status']))
                            <a href="{{ route('manager.team-trainings') }}"
                               class="px-5 py-2.5 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50 transition">
                                Clear
                            </a>
                        @endif
                    </div>
                </form>

                {{-- Table --}}
                <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white">

                    <div class="px-4 py-3 border-b border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                            {{ $participants->total() }} RECORD{{ $participants->total() !== 1 ? 'S' : '' }}
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50">
                                    <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Employee</th>
                                    <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Training</th>
                                    <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Attendance</th>
                                    <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Completion</th>
                                    <th class="text-left px-4 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Certificate</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse ($participants as $p)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-4 py-3 font-semibold text-gray-900">
                                            {{ $p->employee?->first_name }} {{ $p->employee?->last_name }}
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 text-xs">
                                            {{ $p->training?->training_title ?? '—' }}
                                        </td>
                                        <td class="px-4 py-3 text-xs">
                                            <span class="px-2 py-1 rounded-full bg-gray-100 text-gray-700">
                                                {{ $p->attendance_status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs">
                                            <span @class([
                                                'px-2 py-1 rounded-full' => true,
                                                'bg-green-100 text-green-700' => $p->completion_status === 'Completed',
                                                'bg-yellow-100 text-yellow-700' => $p->completion_status === 'In Progress',
                                                'bg-red-100 text-red-700' => $p->completion_status === 'Failed',
                                                'bg-gray-100 text-gray-700' => $p->completion_status === 'Not Started',
                                            ])>
                                                {{ $p->completion_status }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs">
                                            {{ $p->certificate_issued ? 'Yes' : 'No' }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-20 text-center">
                                            <div class="flex flex-col items-center gap-3">
                                                <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1">
                                                    <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <p class="text-gray-400 text-sm font-semibold">
                                                    No training records found for your team.
                                                </p>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if ($participants->hasPages())
                        <div class="px-4 py-4 border-t border-gray-100">
                            {{ $participants->links() }}
                        </div>
                    @endif

                </div>

            </div>
        </div>
    </main>

</body>
</html>