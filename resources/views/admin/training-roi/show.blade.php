<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">
    @include('components.nav')
    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>
        @include('components.header')

        <div class="p-4 lg:p-8 space-y-6">

            {{-- ── Page Header ──────────────────────────────────────────── --}}
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.trainings.index') }}"
                       class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">ROI Detail</h1>
                        <p class="text-gray-500 mt-1 text-sm font-medium">
                            {{ $trainingRoi->training->training_title ?? 'Standalone ROI Entry' }}
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.training-roi.edit', $trainingRoi) }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    <form action="{{ route('admin.training-roi.destroy', $trainingRoi) }}" method="POST"
                          x-data @submit.prevent="if (confirm('Delete this ROI record? This cannot be undone.')) $el.submit()">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-white border border-red-200 text-red-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-red-50 transition-all active:scale-95 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
            </section>

            {{-- ── KPI Score Cards ──────────────────────────────────────── --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Total Cost</p>
                    <p class="text-2xl font-bold text-gray-900">GHS {{ number_format($trainingRoi->total_training_cost, 2) }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-center">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Benefit Value</p>
                    <p class="text-2xl font-bold text-gray-900">GHS {{ number_format($trainingRoi->benefit_value, 2) }}</p>
                </div>
                <div class="rounded-2xl border shadow-sm p-6 text-center
                    {{ ($trainingRoi->roi_percentage ?? 0) >= 0
                        ? 'bg-emerald-50 border-emerald-200'
                        : 'bg-red-50 border-red-200' }}">
                    <p class="text-xs font-black uppercase tracking-widest mb-2
                        {{ ($trainingRoi->roi_percentage ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                        ROI %
                    </p>
                    <p class="text-2xl font-bold
                        {{ ($trainingRoi->roi_percentage ?? 0) >= 0 ? 'text-emerald-700' : 'text-red-700' }}">
                        {{ $trainingRoi->roi_percentage !== null ? number_format($trainingRoi->roi_percentage, 2) . '%' : '—' }}
                    </p>
                </div>
            </div>

            {{-- ── Detail Card ──────────────────────────────────────────── --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-6">
                <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Record Details</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-6">

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Training</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->training->training_title ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widests text-gray-400 mb-1">Subsidiary</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->subsidiary->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Company</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->company->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Benefit Type</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $trainingRoi->benefit_type }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Month</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $trainingRoi->month ?? '—' }}</p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Quarter</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->quarter ? 'Q' . $trainingRoi->quarter : '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Period Start</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->period_start?->format('d M Y') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Period End</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->period_end?->format('d M Y') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Measurement Date</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->measurement_date?->format('d M Y') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Assessed By</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->assessedBy->name ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Created At</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->created_at?->format('d M Y, h:i A') ?? '—' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Last Updated</p>
                        <p class="text-sm font-semibold text-gray-800">
                            {{ $trainingRoi->updated_at?->format('d M Y, h:i A') ?? '—' }}
                        </p>
                    </div>

                </div>

                {{-- Benefit Description --}}
                @if ($trainingRoi->benefit_description)
                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Benefit Description</p>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $trainingRoi->benefit_description }}</p>
                    </div>
                @endif

                {{-- Notes --}}
                @if ($trainingRoi->notes)
                    <div class="pt-4 border-t border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-2">Notes</p>
                        <p class="text-sm text-gray-700 leading-relaxed">{{ $trainingRoi->notes }}</p>
                    </div>
                @endif

            </div>

        </div>
    </main>
</body>
</html>