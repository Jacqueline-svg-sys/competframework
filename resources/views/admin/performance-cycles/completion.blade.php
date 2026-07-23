<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            @php
                $statusColors = [
                    'not_started' => 'bg-gray-100 text-gray-500',
                    'draft' => 'bg-amber-100 text-amber-700',
                    'submitted' => 'bg-blue-100 text-blue-700',
                    'returned' => 'bg-red-100 text-red-700',
                    'approved' => 'bg-emerald-100 text-emerald-700',
                ];
                $statusLabels = [
                    'not_started' => 'Not Started',
                    'draft' => 'Draft',
                    'submitted' => 'Submitted',
                    'returned' => 'Returned',
                    'approved' => 'Approved',
                ];
            @endphp

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Completion: {{ $cycle->name }}</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Target Setting plan status across all active employees.</p>
                </div>
                <a href="{{ route('admin.performance-cycles.edit', $cycle) }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Back to Cycle
                </a>
            </section>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                @foreach ($statusLabels as $key => $label)
                    <div class="glass-panel rounded-2xl p-5 border border-white/50 shadow-md">
                        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ $label }}</p>
                        <p class="text-2xl font-black text-gray-900 mt-1">{{ $summary[$key] ?? 0 }}</p>
                    </div>
                @endforeach
            </div>

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Employee</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Department</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Status</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Submitted</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Approved</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($rows as $row)
                                <tr class="hover:bg-white/60 transition-colors">
                                    <td class="px-8 py-5">
                                        <p class="font-bold text-gray-900 text-sm">{{ $row['employee']->full_name }}</p>
                                        <p class="text-xs text-gray-400">{{ $row['employee']->job_title }}</p>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-600">{{ $row['employee']->department?->name ?? '—' }}</td>
                                    <td class="px-6 py-5">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusColors[$row['status']] ?? 'bg-gray-100 text-gray-500' }}">
                                            {{ $statusLabels[$row['status']] ?? $row['status'] }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-5 text-sm text-gray-500">{{ $row['submitted_at']?->format('d M Y') ?? '—' }}</td>
                                    <td class="px-8 py-5 text-sm text-gray-500">{{ $row['approved_at']?->format('d M Y') ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-8 py-16 text-center text-sm text-gray-400">No active employees found.</td>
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
