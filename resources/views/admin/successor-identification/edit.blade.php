<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Successor Identification</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">{{ $identification->employee?->full_name }}</p>
                </div>
                <a href="{{ route('admin.successor-identification.show', $identification) }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Back to Dashboard
                </a>
            </section>

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                        </svg>
                        <h4 class="text-sm font-bold text-red-800 uppercase tracking-tight">Invalid Fields</h4>
                    </div>
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8 max-w-4xl">
                <form action="{{ route('admin.successor-identification.update', $identification) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Section 1: Performance Assessment --}}
                    <div class="space-y-5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-[#8B0000]/10 text-[#8B0000] flex items-center justify-center text-xs font-black">1</div>
                            <h3 class="text-sm font-bold text-gray-900 uppercase tracking-widest">Performance Assessment</h3>
                        </div>
                        <p class="text-xs text-gray-500">Enter the score (%) for each completed performance cycle on record. If Years 2–4 are all filled in, their average determines the Performance Rating; otherwise whichever years you do have are averaged instead.</p>

                        <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
                            @for($year = 1; $year <= 4; $year++)
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Year {{ $year }} Score (%)</label>
                                    <input type="number" name="performance_year_{{ $year }}" id="performance_year_{{ $year }}" min="0" max="100"
                                           value="{{ old('performance_year_' . $year, $identification->{'performance_year_' . $year}) }}"
                                           placeholder="0–100"
                                           class="w-full px-4 py-3 text-sm rounded-xl border {{ $errors->has('performance_year_' . $year) ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-white/70' }} focus:outline-none focus:border-[#8B0000]/40 text-gray-700 placeholder-gray-400">
                                    @error('performance_year_' . $year)
                                        <p class="mt-1 text-xs text-red-500 font-semibold">{{ $message }}</p>
                                    @enderror
                                </div>
                            @endfor
                        </div>

                        <div class="rounded-2xl bg-[#8B0000]/5 border border-[#8B0000]/10 px-5 py-4">
                            <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">Average Performance Score</p>
                            <p id="avg-performance-score" class="text-lg font-black text-gray-400">—</p>
                            <p id="performance-rating-desc" class="text-xs text-gray-500 mt-1">Enter at least one year's score to calculate.</p>
                        </div>
                    </div>

                    <div class="mt-10 flex items-center gap-3">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Proceed
                        </button>
                    </div>
                    <p class="mt-3 text-[11px] text-gray-400">Saves your changes and takes you to the profile page, where you can finalize this record or add it to the Succession Pipeline.</p>
                </form>
            </div>
        </div>
    </main>

    <script>
        (function () {
            const yearInputs = [1, 2, 3, 4].map(year => document.getElementById('performance_year_' + year));
            const avgEl = document.getElementById('avg-performance-score');
            const descEl = document.getElementById('performance-rating-desc');

            function ratingForScore(score) {
                if (score >= 80) return 'High Performance';
                if (score >= 60) return 'Moderate Performance';
                return 'Low Performance';
            }

            // Mirrors SuccessorIdentification::averagePerformanceScore() —
            // prefers the standard Year 2-4 average when all three are
            // filled, otherwise falls back to averaging whichever years
            // are filled in (including Year 1).
            function updateAverage() {
                const [y1, y2, y3, y4] = yearInputs.map(el => el.value === '' ? null : parseFloat(el.value));

                let avg = null;
                if (y2 !== null && !isNaN(y2) && y3 !== null && !isNaN(y3) && y4 !== null && !isNaN(y4)) {
                    avg = (y2 + y3 + y4) / 3;
                } else {
                    const filled = [y1, y2, y3, y4].filter(v => v !== null && !isNaN(v));
                    if (filled.length > 0) {
                        avg = filled.reduce((a, b) => a + b, 0) / filled.length;
                    }
                }

                if (avg === null) {
                    avgEl.textContent = '—';
                    avgEl.classList.add('text-gray-400');
                    descEl.textContent = "Enter at least one year's score to calculate.";
                    return;
                }

                avgEl.textContent = avg.toFixed(1) + '%';
                avgEl.classList.remove('text-gray-400');
                descEl.textContent = ratingForScore(avg) + ' — this will be saved as the Performance Rating and Succession Readiness.';
            }

            yearInputs.forEach(el => el.addEventListener('input', updateAverage));
            updateAverage();
        })();
    </script>
</body>
</html>
