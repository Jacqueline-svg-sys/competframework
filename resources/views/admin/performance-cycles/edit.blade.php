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
                    'draft' => 'bg-gray-100 text-gray-600',
                    'active' => 'bg-emerald-100 text-emerald-700',
                    'archived' => 'bg-gray-200 text-gray-500',
                ];
                $phaseStatusColors = [
                    'not_started' => 'bg-gray-100 text-gray-500',
                    'open' => 'bg-emerald-100 text-emerald-700',
                    'closed' => 'bg-red-100 text-red-700',
                ];
            @endphp

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3 flex-wrap">
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">{{ $cycle->name }}</h1>
                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $statusColors[$cycle->status] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ \App\Models\PerformanceCycle::STATUSES[$cycle->status] ?? $cycle->status }}
                        </span>
                    </div>
                    <p class="text-gray-500 mt-1 text-sm font-medium">
                        {{ $cycle->start_date->format('d M Y') }} – {{ $cycle->end_date->format('d M Y') }}
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    @if ($cycle->status === 'draft')
                        <form action="{{ route('admin.performance-cycles.activate', $cycle) }}" method="POST">
                            @csrf @method('PUT')
                            <button type="submit" class="px-4 py-2.5 bg-emerald-600 text-white rounded-xl text-sm font-semibold hover:bg-emerald-700 transition-all shadow-sm">
                                Activate Cycle
                            </button>
                        </form>
                    @elseif ($cycle->status === 'active')
                        <form action="{{ route('admin.performance-cycles.archive', $cycle) }}" method="POST">
                            @csrf @method('PUT')
                            <button type="submit" class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                                Archive Cycle
                            </button>
                        </form>
                    @endif
                    <a href="{{ route('admin.performance-cycles.completion', $cycle) }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        View Completion
                    </a>
                    <a href="{{ route('admin.performance-cycles.index') }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Back to Cycles
                    </a>
                </div>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl shadow-md">
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            @if (session('error'))
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-md">
                    <p class="text-sm font-bold text-red-800 uppercase tracking-tight">{{ session('error') }}</p>
                </div>
            @endif

            {{-- ── General & Weighting ── --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                <h2 class="text-lg font-bold text-gray-900 mb-6">General &amp; Weighting</h2>
                <form action="{{ route('admin.performance-cycles.update', $cycle) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.performance-cycles.form')
                    <div class="mt-8">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Save Changes
                        </button>
                    </div>
                </form>
            </div>

            {{-- ── Phases ── --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">
                <div class="px-8 py-6 border-b border-gray-100">
                    <h2 class="text-lg font-bold text-gray-900">Phases</h2>
                    <p class="text-sm text-gray-500 mt-1">Each phase is a single open/close window for that period of the year. A closed phase can be reopened for a specific scope.</p>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach ($cycle->phases as $phase)
                        @php
                            $canOpen = $phase->start_date && $phase->end_date
                                && now()->startOfDay()->between($phase->start_date, $phase->end_date);
                        @endphp
                        <div class="px-8 py-6 flex flex-col lg:flex-row lg:items-center gap-4">
                            <div class="lg:w-56 shrink-0">
                                <p class="font-bold text-gray-900">{{ $phase->label() }}</p>
                                <span class="inline-flex items-center mt-1 px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $phaseStatusColors[$phase->status] ?? 'bg-gray-100 text-gray-500' }}">
                                    {{ \App\Models\PerformanceCyclePhase::STATUSES[$phase->status] ?? $phase->status }}
                                </span>
                            </div>

                            <form action="{{ route('admin.performance-cycles.phases.update', [$cycle, $phase]) }}" method="POST"
                                  class="flex flex-col sm:flex-row items-start sm:items-center gap-3 flex-1">
                                @csrf
                                @method('PUT')
                                <input type="date" name="start_date" value="{{ optional($phase->start_date)->format('Y-m-d') }}" required
                                       class="px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                <span class="text-gray-300 hidden sm:inline">–</span>
                                <input type="date" name="end_date" value="{{ optional($phase->end_date)->format('Y-m-d') }}" required
                                       class="px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                <button type="submit" class="px-3 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                                    Save Dates
                                </button>
                            </form>

                            <div class="flex items-center gap-2 shrink-0">
                                @if (! $phase->isOpen())
                                    <form action="{{ route('admin.performance-cycles.phases.open', [$cycle, $phase]) }}" method="POST">
                                        @csrf
                                        <button type="submit" @disabled(! $canOpen)
                                                title="{{ $canOpen ? '' : 'Set a start and end date covering today before this phase can be opened.' }}"
                                                class="px-3 py-2 text-xs font-semibold rounded-lg border {{ $canOpen ? 'text-emerald-700 bg-emerald-50 border-emerald-200 hover:bg-emerald-100' : 'text-gray-300 bg-gray-50 border-gray-200 cursor-not-allowed' }}">
                                            Open
                                        </button>
                                    </form>
                                @endif
                                @if (! $phase->isClosed())
                                    <form action="{{ route('admin.performance-cycles.phases.close', [$cycle, $phase]) }}" method="POST"
                                          onsubmit="return confirm('Close this phase for everyone? This can only be undone via a scoped reopening.')">
                                        @csrf
                                        <button type="submit" class="px-3 py-2 text-xs font-semibold text-red-700 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                                            Close
                                        </button>
                                    </form>
                                @endif
                                @if ($phase->isClosed())
                                    <a href="{{ route('admin.performance-cycles.phases.reopenings.create', [$cycle, $phase]) }}"
                                       class="px-3 py-2 text-xs font-semibold text-[#8B0000] bg-[#8B0000]/5 border border-[#8B0000]/20 rounded-lg hover:bg-[#8B0000]/10">
                                        Reopen{{ $phase->activeReopenings->count() ? ' (' . $phase->activeReopenings->count() . ')' : '' }}
                                    </a>
                                @endif
                                @if ($phase->type === 'end_year')
                                    <a href="{{ route('admin.performance-cycles.end-year-calibration.index', $cycle) }}"
                                       class="px-3 py-2 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100">
                                        View Calibration
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ── Rating Scale ── --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Rating Scale</h2>
                        <p class="text-sm text-gray-500 mt-1">Score bands and labels used to calculate the final rating for this cycle.</p>
                    </div>
                    <button type="button" id="reset-bands-btn" class="text-xs font-semibold text-gray-500 hover:text-[#8B0000]">
                        Reset to Default
                    </button>
                </div>

                <form action="{{ route('admin.performance-cycles.rating-bands.update', $cycle) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div id="bands-wrapper" class="space-y-3">
                        @foreach ($cycle->ratingBands as $band)
                            <div class="rating-band-row grid grid-cols-1 md:grid-cols-12 gap-3 items-start rounded-xl border border-gray-200 bg-white/70 p-4">
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Rating</label>
                                    <input type="number" name="bands[{{ $loop->index }}][rating_value]" value="{{ $band->rating_value }}" min="1" required
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                </div>
                                <div class="md:col-span-4">
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Label</label>
                                    <input type="text" name="bands[{{ $loop->index }}][label]" value="{{ $band->label }}" required
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Min %</label>
                                    <input type="number" name="bands[{{ $loop->index }}][min_score]" value="{{ $band->min_score }}" min="0" max="1000"
                                           placeholder="—"
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Max %</label>
                                    <input type="number" name="bands[{{ $loop->index }}][max_score]" value="{{ $band->max_score }}" min="0" max="1000"
                                           placeholder="—"
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                </div>
                                <div class="md:col-span-2 flex items-end h-full">
                                    <button type="button" class="remove-band-row w-full px-3 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                                        Remove
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @error('bands')
                        <p class="mt-2 text-xs text-red-500 font-semibold">{{ $message }}</p>
                    @enderror

                    <div class="mt-4 flex items-center gap-3">
                        <button type="button" id="add-band-btn"
                                class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            + Add Band
                        </button>
                    </div>

                    <div class="mt-8">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Save Rating Scale
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </main>

    <script>
    (function () {
        const wrapper = document.getElementById('bands-wrapper');
        const addBtn = document.getElementById('add-band-btn');
        const resetBtn = document.getElementById('reset-bands-btn');
        let rowIndex = {{ $cycle->ratingBands->count() }};

        const defaultBands = {!! json_encode(\App\Models\PerformanceCycle::DEFAULT_RATING_BANDS) !!};

        function makeRow(band) {
            band = band || { rating_value: '', label: '', min_score: '', max_score: '' };
            const row = document.createElement('div');
            row.className = 'rating-band-row grid grid-cols-1 md:grid-cols-12 gap-3 items-start rounded-xl border border-gray-200 bg-white/70 p-4';
            row.innerHTML = `
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Rating</label>
                    <input type="number" name="bands[${rowIndex}][rating_value]" value="${band.rating_value}" min="1" required
                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                </div>
                <div class="md:col-span-4">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Label</label>
                    <input type="text" name="bands[${rowIndex}][label]" value="${band.label}" required
                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Min %</label>
                    <input type="number" name="bands[${rowIndex}][min_score]" value="${band.min_score ?? ''}" min="0" max="1000" placeholder="—"
                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Max %</label>
                    <input type="number" name="bands[${rowIndex}][max_score]" value="${band.max_score ?? ''}" min="0" max="1000" placeholder="—"
                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                </div>
                <div class="md:col-span-2 flex items-end h-full">
                    <button type="button" class="remove-band-row w-full px-3 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                        Remove
                    </button>
                </div>
            `;
            rowIndex++;
            return row;
        }

        wrapper.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-band-row')) {
                e.target.closest('.rating-band-row').remove();
            }
        });

        addBtn.addEventListener('click', function () {
            wrapper.appendChild(makeRow());
        });

        resetBtn.addEventListener('click', function () {
            if (! confirm('Replace all bands below with the FRS default rating scale? This does not save until you click "Save Rating Scale".')) return;
            wrapper.innerHTML = '';
            defaultBands.forEach(band => wrapper.appendChild(makeRow(band)));
        });
    })();
    </script>
</body>
</html>
