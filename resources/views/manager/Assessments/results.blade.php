<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            {{-- ── Page Header ──────────────────────────────────────── --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('manager.assessments.index') }}"
                       class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">
                            Assessment Results: {{ $employee->full_name }}
                        </h1>
                        <p class="text-gray-500 mt-1">
                            {{ $employee->job_title }} &middot; Grade: {{ $employee->job_grade ?? 'Not set' }}
                            @if($lastAssessed)
                                &middot; Last assessed: {{ $lastAssessed->assessed_at?->format('d M Y') ?? 'N/A' }}
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ route('manager.assessments.edit', $employee) }}"
                   class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                    </svg>
                    Edit Assessment
                </a>
            </section>

            {{-- ── Summary Stats ────────────────────────────────────── --}}
            @php
                $total        = $competencies->count();
                $withGap      = collect($gaps)->filter(fn($r) => !is_null($r['gap']) && $r['gap'] > 0);
                $noGap        = collect($gaps)->filter(fn($r) => !is_null($r['gap']) && $r['gap'] <= 0);
                $notAssessed  = collect($gaps)->filter(fn($r) => is_null($r['manager_score']));
                $assessedCount = collect($gaps)->filter(fn($r) => !is_null($r['manager_score']))->count();

                $readinessPct  = $total > 0 ? round(($noGap->count() / $total) * 100) : 0;
                $circumference = round(2 * 3.14159 * 50);
                $dashOffset    = round($circumference * (1 - $readinessPct / 100));
                $ringColor     = $readinessPct === 100 ? '#22c55e' : ($readinessPct >= 50 ? '#f59e0b' : '#ef4444');
            @endphp

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="glass-panel rounded-2xl p-5 border border-white/50">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Total Competencies</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $total }}</p>
                </div>
                <div class="glass-panel rounded-2xl p-5 border border-white/50">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-1">Assessed</p>
                    <p class="text-3xl font-bold text-gray-900">{{ $assessedCount }}</p>
                </div>
                <div class="glass-panel rounded-2xl p-5 border border-red-100">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-red-400 mb-1">Gaps Identified</p>
                    <p class="text-3xl font-bold text-red-600">{{ $withGap->count() }}</p>
                </div>
                <div class="glass-panel rounded-2xl p-5 border border-green-100">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-green-500 mb-1">Meeting / Exceeding</p>
                    <p class="text-3xl font-bold text-green-600">{{ $noGap->count() }}</p>
                </div>
            </div>

            {{-- ── Overall Readiness Widget ─────────────────────────── --}}
            <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl flex flex-col sm:flex-row items-center gap-8">
                <div class="flex flex-col items-center">
                    <p class="text-[10px] font-bold uppercase tracking-widest text-gray-400 mb-4">Overall Readiness</p>
                    <div class="relative w-36 h-36">
                        <svg class="w-full h-full -rotate-90" viewBox="0 0 120 120">
                            <circle cx="60" cy="60" r="50" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                            <circle cx="60" cy="60" r="50" fill="none"
                                stroke="{{ $ringColor }}"
                                stroke-width="10"
                                stroke-linecap="round"
                                stroke-dasharray="{{ $circumference }}"
                                stroke-dashoffset="{{ $dashOffset }}"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-bold text-gray-900">{{ $readinessPct }}%</span>
                            <span class="text-[10px] font-bold uppercase tracking-widest text-gray-400">Ready</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-4 text-sm">
                    <div class="flex items-center justify-between gap-16">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-green-500 inline-block"></span>
                            <span class="text-gray-600">Meeting requirements</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $noGap->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-16">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-800 inline-block"></span>
                            <span class="text-gray-600">Development gaps</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $withGap->count() }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-16">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-gray-300 inline-block"></span>
                            <span class="text-gray-600">Not yet assessed</span>
                        </div>
                        <span class="font-bold text-gray-900">{{ $notAssessed->count() }}</span>
                    </div>
                </div>
            </div>

            {{-- ── Results Table grouped by competency type ─────────── --}}
            @php
                $grouped = collect($gaps)->groupBy(fn($r) => $r['competency']->competency_type);
            @endphp

            @foreach($grouped as $type => $typeRows)
                <div class="space-y-4">
                    <div class="flex items-center gap-4">
                        <span class="px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest border
                            {{ $type === 'Core Competency'
                                ? 'bg-indigo-100 text-indigo-700 border-indigo-200'
                                : 'bg-amber-100 text-amber-700 border-amber-200' }}">
                            {{ $type }}
                        </span>
                        <div class="flex-1 h-px bg-gray-200"></div>
                    </div>

                    <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="bg-gray-50/30">
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">#</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Competency</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-28">Required</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-28">Self Score</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-28">Manager Score</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center w-24">Gap</th>
                                        <th class="px-6 py-4 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Recommended Activity</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach($typeRows as $row)
                                        @php
                                            $gap          = $row['gap'];
                                            $selfScore    = $row['self_score'];
                                            $managerScore = $row['manager_score'];
                                            $assessed     = !is_null($managerScore);

                                            $gapColor = match(true) {
                                                !$assessed     => 'text-gray-300',
                                                $gap > 0       => 'text-red-600',
                                                $gap === 0     => 'text-green-600',
                                                default        => 'text-blue-600',
                                            };

                                            $gapBg = match(true) {
                                                !$assessed => '',
                                                $gap > 0   => 'bg-red-50',
                                                $gap === 0 => 'bg-green-50',
                                                default    => 'bg-blue-50',
                                            };

                                            $gapLabel = match(true) {
                                                !$assessed     => '—',
                                                $gap > 0       => '-' . $gap,
                                                $gap === 0     => '✓',
                                                default        => '+' . abs($gap),
                                            };
                                        @endphp
                                        <tr class="hover:bg-white/60 transition-colors {{ $gap > 0 && $assessed ? 'bg-red-50/30' : '' }}">
                                            <td class="px-6 py-4">
                                                <span class="text-xs font-bold text-gray-400">{{ $loop->iteration }}</span>
                                            </td>
                                            <td class="px-6 py-4">
                                                <p class="font-bold text-gray-900 text-sm">{{ $row['competency']->name }}</p>
                                                <p class="text-xs text-gray-400 mt-0.5">{{ $row['competency']->competency_type }}</p>
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if(!is_null($row['required']))
                                                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-sm font-bold bg-indigo-100 text-indigo-700">
                                                        {{ $row['required'] }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-300 text-xs">N/A</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if(!is_null($selfScore))
                                                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-sm font-bold bg-gray-100 text-gray-700">
                                                        {{ $selfScore }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-300 text-xs">—</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                @if($assessed)
                                                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl text-sm font-bold bg-gray-100 text-gray-700">
                                                        {{ $managerScore }}
                                                    </span>
                                                @else
                                                    <span class="text-gray-300 text-xs">—</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-center">
                                                <span class="inline-flex items-center justify-center w-10 h-9 rounded-xl text-sm font-bold {{ $gapBg }} {{ $gapColor }}">
                                                    {{ $gapLabel }}
                                                </span>
                                            </td>
                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                {{ $row['activity'] ?? '—' }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endforeach

        </div>
    </main>
</body>
</html>