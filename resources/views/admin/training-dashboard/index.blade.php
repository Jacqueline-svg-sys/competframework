<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body
    class="bg-[#f5f5f7] min-h-screen flex overflow-hidden"
    x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: false }"
>

@include('components.nav')

<main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">

    <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

    @include('components.header')

    <div class="p-4 lg:p-8 space-y-6">

        {{-- ── Page Header ────────────────────────────────────────────── --}}
        <section class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Training Dashboard</h1>
                <p class="mt-1 text-sm font-medium text-gray-500">
                    Quarterly overview of training activity, investment, and ROI.
                </p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.training-dashboard.export', request()->query()) }}"
                   class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Export Excel
                </a>
                <a href="{{ route('admin.training-dashboard.export-pdf', request()->query()) }}"
                   class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    Export PDF
                </a>
            </div>
        </section>

        {{-- ── Filter Bar ─────────────────────────────────────────────── --}}
        <form method="GET" action="{{ route('admin.training-dashboard') }}"
              class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <div class="flex flex-wrap items-end gap-4">
                <div class="flex-1 min-w-[160px]">
                    <label class="block mb-1.5 text-xs font-black uppercase tracking-widest text-gray-400">Fiscal Year</label>
                    <select name="fiscal_year"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        <option value="">All Years</option>
                        @foreach($fiscalYears as $fy)
                            <option value="{{ $fy }}" {{ $selectedYear == $fy ? 'selected' : '' }}>{{ $fy }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex-1 min-w-[160px]">
                    <label class="block mb-1.5 text-xs font-black uppercase tracking-widest text-gray-400">Quarter</label>
                    <select name="quarter"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        <option value="">Full Year</option>
                        <option value="Q1" {{ $selectedQuarter === 'Q1' ? 'selected' : '' }}>Q1 — Jan to Mar</option>
                        <option value="Q2" {{ $selectedQuarter === 'Q2' ? 'selected' : '' }}>Q2 — Apr to Jun</option>
                        <option value="Q3" {{ $selectedQuarter === 'Q3' ? 'selected' : '' }}>Q3 — Jul to Sep</option>
                        <option value="Q4" {{ $selectedQuarter === 'Q4' ? 'selected' : '' }}>Q4 — Oct to Dec</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/>
                        </svg>
                        Apply
                    </button>
                    @if($selectedYear || $selectedQuarter)
                        <a href="{{ route('admin.training-dashboard') }}"
                           class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                            Clear
                        </a>
                    @endif
                </div>
            </div>
            @if($selectedYear || $selectedQuarter)
                <div class="mt-3 flex items-center gap-2">
                    <span class="text-xs text-gray-400">Showing:</span>
                    <span class="px-3 py-1 bg-[#8B0000]/10 text-[#8B0000] rounded-full text-xs font-semibold">
                        {{ $selectedYear ?? 'All Years' }}{{ $selectedQuarter ? ' · ' . $selectedQuarter : ' · Full Year' }}
                    </span>
                </div>
            @endif
        </form>

        {{-- ── KPI Summary Cards ──────────────────────────────────────── --}}
        @php
            $kpis = [
                ['label' => 'Total Trainings',    'value' => number_format($totalTrainings),                 'color' => 'text-gray-900',   'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
                ['label' => 'Total Participants','value' => number_format($totalParticipants),              'color' => 'text-blue-600',   'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z'],
                ['label' => 'Total Hours',        'value' => number_format($totalHours, 1),                  'color' => 'text-purple-600', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
                ['label' => 'Training Investment','value' => 'GHS ' . number_format($trainingInvestment, 2),'color' => 'text-[#8B0000]',  'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
            ];
        @endphp
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($kpis as $kpi)
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400">{{ $kpi['label'] }}</p>
                            <p class="mt-2 text-xl font-black {{ $kpi['color'] }} leading-tight">{{ $kpi['value'] }}</p>
                        </div>
                        <div class="p-2 bg-gray-50 rounded-xl">
                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $kpi['icon'] }}"/>
                            </svg>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- ── Payment & Revenue Cards ─────────────────────────────────── --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Payments --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="mb-5 text-xs font-black uppercase tracking-widest text-gray-400">Payment Summary</h2>
                <div class="space-y-4">
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-center">
                            <p class="text-xs font-semibold text-gray-400 mb-1">Total Due</p>
                            <p class="text-lg font-black text-gray-900">GHS {{ number_format($paymentSummary->total_due, 2) }}</p>
                        </div>
                        <div class="bg-green-50 rounded-xl p-3 border border-green-100 text-center">
                            <p class="text-xs font-semibold text-green-600 mb-1">Total Paid</p>
                            <p class="text-lg font-black text-green-700">GHS {{ number_format($paymentSummary->total_paid, 2) }}</p>
                        </div>
                        <div class="bg-red-50 rounded-xl p-3 border border-red-100 text-center">
                            <p class="text-xs font-semibold text-red-500 mb-1">Outstanding</p>
                            <p class="text-lg font-black text-red-700">GHS {{ number_format($paymentSummary->total_outstanding, 2) }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-3 gap-3">
                        <div class="bg-blue-50 rounded-xl p-3 border border-blue-100 text-center">
                            <p class="text-xs font-semibold text-blue-500 mb-1">Paid</p>
                            <p class="text-xl font-black text-blue-700">{{ $paymentSummary->paid_count }}</p>
                        </div>
                        <div class="bg-amber-50 rounded-xl p-3 border border-amber-100 text-center">
                            <p class="text-xs font-semibold text-amber-600 mb-1">Partial</p>
                            <p class="text-xl font-black text-amber-700">{{ $paymentSummary->partial_count }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100 text-center">
                            <p class="text-xs font-semibold text-gray-400 mb-1">Pending</p>
                            <p class="text-xl font-black text-gray-700">{{ $paymentSummary->pending_count }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Revenue --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="mb-5 text-xs font-black uppercase tracking-widest text-gray-400">Revenue Summary</h2>
                <div class="flex items-center justify-center h-[calc(100%-40px)]">
                    <div class="text-center">
                        <p class="text-xs font-semibold text-gray-400 mb-2">
                            {{ $selectedYear ?? 'All Years' }}{{ $selectedQuarter ? ' · ' . $selectedQuarter : ' · Full Year' }}
                        </p>
                        <p class="text-4xl font-black text-[#8B0000]">
                            GHS {{ number_format($revenueSummary->total_revenue, 2) }}
                        </p>
                        <p class="mt-2 text-sm text-gray-400">Total Revenue</p>
                        @php
                            $overallRoi = $trainingInvestment > 0
                                ? round((($revenueSummary->total_revenue - $trainingInvestment) / $trainingInvestment) * 100, 2)
                                : null;
                        @endphp
                        @if($overallRoi !== null)
                            <div class="mt-4 inline-flex items-center gap-2 px-4 py-2 rounded-full text-sm font-bold
                                {{ $overallRoi >= 0 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                                {{ $overallRoi >= 0 ? '↑' : '↓' }} {{ $overallRoi }}% Overall ROI
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Quarter Breakdown Cards ─────────────────────────────────── --}}
        <div>
            <h2 class="mb-4 text-xs font-black uppercase tracking-widest text-gray-400">Quarter Breakdown</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($quarterBreakdown as $qRow)
                    <div class="rounded-2xl border shadow-sm p-5 {{ $selectedQuarter && $selectedQuarter !== $qRow->quarter ? 'bg-gray-50 border-gray-100 opacity-50' : 'bg-white border-gray-100' }}">
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#8B0000]/10 text-[#8B0000]">{{ $qRow->quarter }}</span>
                            <span class="text-xs text-gray-400 font-medium">{{ $qRow->label }}</span>
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">Trainings</span>
                                <span class="text-sm font-bold text-gray-900">{{ number_format($qRow->trainings) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">Total Participants</span>
                                <span class="text-sm font-bold text-blue-600">{{ number_format($qRow->participants) }}</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-xs text-gray-500">Hours</span>
                                <span class="text-sm font-bold text-purple-600">{{ number_format($qRow->hours, 1) }}</span>
                            </div>
                            <div class="pt-2 border-t border-gray-100 flex justify-between items-center">
                                <span class="text-xs text-gray-500">Investment</span>
                                <span class="text-sm font-bold text-[#8B0000]">GHS {{ number_format($qRow->investment, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ── Trainings in Selected Quarter ──────────────────────────── --}}
        @if($selectedQuarter)
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-xs font-black uppercase tracking-widest text-gray-400">
                        Training Programs — {{ $selectedQuarter }}{{ $selectedYear ? ' · ' . $selectedYear : '' }}
                    </h2>
                    <span class="px-3 py-1 bg-[#8B0000]/10 text-[#8B0000] rounded-full text-xs font-bold">
                        {{ $quarterTrainings->count() }} {{ Str::plural('training', $quarterTrainings->count()) }}
                    </span>
                </div>

                @if($quarterTrainings->isEmpty())
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <svg class="w-12 h-12 text-gray-200 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <p class="text-sm font-semibold text-gray-400">No training programs found for {{ $selectedQuarter }}{{ $selectedYear ? " ($selectedYear)" : '' }}.</p>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b-2 border-gray-100">
                                    <th class="pb-3 pr-3 text-left text-xs font-black uppercase tracking-widest text-gray-400 w-8">#</th>
                                    <th class="pb-3 pr-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Training Name</th>
                                    <th class="pb-3 pr-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Provider</th>
                                    <th class="pb-3 pr-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Mode</th>
                                    <th class="pb-3 pr-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Month</th>
                                    <th class="pb-3 pr-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Start Date</th>
                                    <th class="pb-3 pr-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">End Date</th>
                                    <th class="pb-3 pr-3 text-center text-xs font-black uppercase tracking-widest text-gray-400">Hours</th>
                                    <th class="pb-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Cost (GHS)</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($quarterTrainings as $i => $t)
                                    <tr class="hover:bg-gray-50/70 transition-colors group">
                                        <td class="py-3 pr-3 text-xs text-gray-400">{{ $i + 1 }}</td>
                                        <td class="py-3 pr-3">
                                            <a href="{{ route('admin.trainings.show', $t->id) }}"
                                               class="font-semibold text-gray-900 hover:text-[#8B0000] transition-colors line-clamp-2 max-w-[220px] block">
                                                {{ $t->training_title }}
                                            </a>
                                            @if($t->category)
                                                <span class="text-xs text-gray-400">{{ $t->category->name }}</span>
                                            @endif
                                        </td>
                                        <td class="py-3 pr-3 text-gray-600 text-xs">
                                            {{ $t->provider?->name ?? '—' }}
                                        </td>
                                        <td class="py-3 pr-3">
                                            @if($t->mode_of_training)
                                                <span class="inline-flex items-center px-2 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-700 whitespace-nowrap">
                                                    {{ $t->mode_of_training }}
                                                </span>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endif
                                        </td>
                                        <td class="py-3 pr-3 text-gray-600 text-xs whitespace-nowrap">{{ $t->month ?? '—' }}</td>
                                        <td class="py-3 pr-3 text-gray-600 text-xs whitespace-nowrap">
                                            {{ $t->training_date ? \Carbon\Carbon::parse($t->training_date)->format('d M Y') : '—' }}
                                        </td>
                                        <td class="py-3 pr-3 text-gray-600 text-xs whitespace-nowrap">
                                            {{ $t->end_date ? \Carbon\Carbon::parse($t->end_date)->format('d M Y') : '—' }}
                                        </td>
                                        <td class="py-3 pr-3 text-center text-gray-700 text-xs font-semibold">
                                            {{ $t->hours ? number_format($t->hours, 1) : '—' }}
                                        </td>
                                        <td class="py-3 text-right font-bold text-gray-900 whitespace-nowrap">
                                            GHS {{ number_format($t->total_cost, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="border-t-2 border-gray-200 bg-gray-50/50">
                                    <td colspan="7" class="pt-3 pb-2 pr-3 text-xs font-black uppercase tracking-widest text-gray-500 text-right">
                                        Totals
                                    </td>
                                    <td class="pt-3 pb-2 pr-3 text-center font-black text-purple-700">
                                        {{ number_format($quarterTrainings->sum('hours'), 1) }}
                                    </td>
                                    <td class="pt-3 pb-2 text-right font-black text-[#8B0000] whitespace-nowrap">
                                        GHS {{ number_format($quarterTrainings->sum('total_cost'), 2) }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif
            </div>
        @endif

        {{-- ── ROI by Quarter (cards + full-year bar chart) ───────────── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="mb-5 text-xs font-black uppercase tracking-widest text-gray-400">ROI by Quarter</h2>

            {{-- Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                @foreach($roiByQuarter as $roiRow)
                    @php
                        $roiColor = $roiRow->roi_percentage === null ? 'text-gray-400' : ($roiRow->roi_percentage >= 0 ? 'text-green-600' : 'text-red-600');
                        $roiBg    = $roiRow->roi_percentage === null ? 'bg-gray-50'    : ($roiRow->roi_percentage >= 0 ? 'bg-green-50'   : 'bg-red-50');
                    @endphp
                    <div class="rounded-xl border border-gray-100 p-4 {{ $roiBg }}">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-bold text-gray-500">{{ $roiRow->label }}</span>
                        </div>
                        <p class="text-2xl font-black {{ $roiColor }}">
                            {{ $roiRow->roi_percentage !== null ? $roiRow->roi_percentage . '%' : '—' }}
                        </p>
                        <div class="mt-3 space-y-1 text-xs text-gray-500">
                            <div class="flex justify-between">
                                <span>Cost</span>
                                <span class="font-semibold text-gray-800">GHS {{ number_format($roiRow->total_cost, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Revenue</span>
                                <span class="font-semibold text-gray-800">GHS {{ number_format($roiRow->total_revenue, 2) }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Full-year ROI Chart --}}
            @php
                $chartQuarters = ['Q1', 'Q2', 'Q3', 'Q4'];
                $chartRoiData  = [];
                $chartCostData = [];
                $chartRevData  = [];
                $roiIndexed    = collect($roiByQuarter)->keyBy('quarter');

                foreach ($chartQuarters as $qk) {
                    $row = $roiIndexed->get($qk);
                    $chartCostData[] = $row ? round($row->total_cost, 2) : 0;
                    $chartRevData[]  = $row ? round($row->total_revenue, 2) : 0;
                    $chartRoiData[]  = $row && $row->roi_percentage !== null ? $row->roi_percentage : null;
                }
            @endphp

            <div class="border-t border-gray-100 pt-5">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Full-Year ROI Chart</p>
                <div style="position: relative; height: 260px;">
                    <canvas id="roiQuarterChart"></canvas>
                </div>
            </div>
        </div>

        {{-- ── Two Columns: Provider + Classification ─────────────────── --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Top Providers --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="mb-5 text-xs font-black uppercase tracking-widest text-gray-400">Top Training Providers</h2>
                @if($providerBreakdown->isEmpty())
                    <p class="text-sm text-gray-400 text-center py-6">No provider data for this period.</p>
                @else
                    <div class="space-y-3">
                        @foreach($providerBreakdown->take(10) as $i => $prov)
                            @php
                                $maxTrainings = $providerBreakdown->max('total_trainings');
                                $pct = $maxTrainings > 0 ? ($prov->total_trainings / $maxTrainings) * 100 : 0;
                            @endphp
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <div class="flex items-center gap-2">
                                        <span class="text-xs font-bold text-gray-400 w-4">{{ $i + 1 }}</span>
                                        <span class="text-sm font-semibold text-gray-900 truncate max-w-[160px]">{{ $prov->provider_name }}</span>
                                    </div>
                                    <div class="text-right">
                                        <span class="text-sm font-bold text-gray-900">{{ $prov->total_trainings }}</span>
                                        <span class="text-xs text-gray-400 ml-1">trainings</span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="bg-[#8B0000] h-1.5 rounded-full transition-all" style="width: {{ round($pct) }}%"></div>
                                </div>
                                <p class="text-xs text-gray-400 mt-0.5">GHS {{ number_format($prov->total_cost, 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Classification Breakdown --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                <h2 class="mb-5 text-xs font-black uppercase tracking-widest text-gray-400">Training by Classification (Type)</h2>
                @if($classificationBreakdown->isEmpty())
                    <p class="text-sm text-gray-400 text-center py-6">No classification data for this period.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100">
                                    <th class="pb-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Type</th>
                                    <th class="pb-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Trainings</th>
                                    <th class="pb-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Hours</th>
                                    <th class="pb-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Cost</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach($classificationBreakdown as $cls)
                                    <tr>
                                        <td class="py-3 font-semibold text-gray-900">{{ $cls->type }}</td>
                                        <td class="py-3 text-right text-gray-700">{{ number_format($cls->total_trainings) }}</td>
                                        <td class="py-3 text-right text-gray-700">{{ number_format($cls->total_hours, 1) }}</td>
                                        <td class="py-3 text-right text-gray-700">GHS {{ number_format($cls->total_cost, 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- ── Mode of Training — Bar Chart ───────────────────────────── --}}
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
            <h2 class="mb-5 text-xs font-black uppercase tracking-widest text-gray-400">Mode of Training</h2>
            @if($modeBreakdown->isEmpty())
                <p class="text-sm text-gray-400 text-center py-6">No mode data for this period.</p>
            @else
                @php
                    $modeLabels = $modeBreakdown->pluck('mode')->toJson();
                    $modeCounts = $modeBreakdown->pluck('total_trainings')->toJson();
                    $modeCosts  = $modeBreakdown->map(fn($m) => round($m->total_cost, 2))->toJson();
                @endphp
                <div style="position: relative; height: 260px;">
                    <canvas id="modeBarChart"></canvas>
                </div>
            @endif
        </div>

    </div>{{-- /page content --}}
</main>

{{-- ── Chart.js ────────────────────────────────────────────────────────── --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // ── Mode of Training Bar Chart ─────────────────────────────────────
    const modeCanvas = document.getElementById('modeBarChart');
    if (modeCanvas) {
        new Chart(modeCanvas, {
            type: 'bar',
            data: {
                labels: {!! $modeLabels ?? '[]' !!},
                datasets: [
                    {
                        label: 'Trainings',
                        data: {!! $modeCounts ?? '[]' !!},
                        backgroundColor: 'rgba(139, 0, 0, 0.8)',
                        borderColor: 'rgba(139, 0, 0, 1)',
                        borderWidth: 1,
                        borderRadius: 6,
                        yAxisID: 'y',
                    },
                    {
                        label: 'Cost (GHS)',
                        data: {!! $modeCosts ?? '[]' !!},
                        backgroundColor: 'rgba(139, 0, 0, 0.15)',
                        borderColor: 'rgba(139, 0, 0, 0.5)',
                        borderWidth: 1,
                        borderRadius: 6,
                        yAxisID: 'y1',
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'top', labels: { font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.datasetIndex === 1
                                ? ` GHS ${ctx.parsed.y.toLocaleString()}`
                                : ` ${ctx.parsed.y} trainings`
                        }
                    }
                },
                scales: {
                    y:  { beginAtZero: true, position: 'left',  ticks: { stepSize: 1, font: { size: 11 } }, title: { display: true, text: 'Trainings' } },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, ticks: { font: { size: 11 }, callback: v => 'GHS ' + v.toLocaleString() }, title: { display: true, text: 'Cost (GHS)' } },
                    x:  { ticks: { font: { size: 11 } } }
                }
            }
        });
    }


    

    // ── Full-Year ROI by Quarter Chart ────────────────────────────────
    const roiCanvas = document.getElementById('roiQuarterChart');
    if (roiCanvas) {
        const roiData  = @json($chartRoiData);
        const costData = @json($chartCostData);
        const revData  = @json($chartRevData);

        new Chart(roiCanvas, {
            type: 'line',
            data: {
                labels: ['Q1 (Jan–Mar)', 'Q2 (Apr–Jun)', 'Q3 (Jul–Sep)', 'Q4 (Oct–Dec)'],
                datasets: [
                    {
                        label: 'Cost (GHS)',
                        data: costData,
                        borderColor: 'rgba(139, 0, 0, 1)',
                        backgroundColor: 'rgba(139, 0, 0, 0.1)',
                        borderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: 'rgba(139, 0, 0, 1)',
                        fill: false,
                        tension: 0.3,
                        yAxisID: 'y',
                        spanGaps: true,
                    },
                    {
                        label: 'Revenue (GHS)',
                        data: revData,
                        borderColor: 'rgba(22, 163, 74, 1)',
                        backgroundColor: 'rgba(22, 163, 74, 0.1)',
                        borderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: 'rgba(22, 163, 74, 1)',
                        fill: false,
                        tension: 0.3,
                        yAxisID: 'y',
                        spanGaps: true,
                    },
                    {
                        label: 'ROI (%)',
                        data: roiData,
                        borderColor: 'rgba(99, 102, 241, 1)',
                        backgroundColor: 'rgba(99, 102, 241, 0.1)',
                        borderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        pointBackgroundColor: 'rgba(99, 102, 241, 1)',
                        fill: false,
                        tension: 0.3,
                        yAxisID: 'y1',
                        spanGaps: true,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'top', labels: { font: { size: 11 } } },
                    tooltip: {
                        callbacks: {
                            label: ctx => ctx.dataset.label === 'ROI (%)'
                                ? ` ROI: ${ctx.parsed.y !== null ? ctx.parsed.y + '%' : 'N/A'}`
                                : ` ${ctx.dataset.label}: GHS ${ctx.parsed.y.toLocaleString()}`
                        }
                    }
                },
                scales: {
                    y:  { beginAtZero: true, position: 'left',  ticks: { font: { size: 11 }, callback: v => 'GHS ' + v.toLocaleString() }, title: { display: true, text: 'Amount (GHS)' } },
                    y1: { position: 'right', grid: { drawOnChartArea: false }, ticks: { font: { size: 11 }, callback: v => v + '%' }, title: { display: true, text: 'ROI (%)' } },
                    x:  { ticks: { font: { size: 11 } } }
                }
            }
        });
    }


});
</script>

</body>
</html>