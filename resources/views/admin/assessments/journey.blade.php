<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">
    @include('components.nav')
    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto" x-data="journeyPage()">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>
        @include('components.header')
        <div class="p-4 lg:p-8 space-y-8">

        <div class="flex items-center justify-between mb-6">
            <div>
                <a href="{{ route('admin.assessments.index') }}" class="text-sm text-gray-500 hover:text-[#8B0000]">&larr; Back to Assessments</a>
                <h1 class="text-2xl font-semibold mt-1">{{ $employee->full_name }}'s Competency Journey</h1>
                <p class="text-gray-500 text-sm">{{ $employee->job_title }} &middot; Grade {{ $employee->job_grade }}</p>
            </div>
        </div>

        @if($allCycles->isEmpty())
            <div class="bg-white rounded-2xl p-8 text-center text-gray-500">
                No assessment history yet. Scores will appear here once self and manager assessments
                have been submitted for at least one cycle.
            </div>
        @else

        <div class="flex gap-2 mb-4">
            <template x-for="type in types" :key="type">
                <button
                    @click="selectedType = type"
                    :class="selectedType === type ? 'bg-[#8B0000] text-white' : 'bg-white text-gray-600'"
                    class="px-4 py-2 rounded-full text-sm font-medium transition">
                    <span x-text="type"></span>
                </button>
            </template>
        </div>

        <div class="bg-white rounded-2xl p-6 shadow-sm">
            <div class="flex items-center justify-between mb-4 gap-4 flex-wrap">
                <div>
                    <h2 class="text-lg font-semibold">Score Trend</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Manager-assessed score, by competency &middot; showing only competencies that have improved since their first assessment &middot; hover a bar for the required benchmark</p>
                </div>
            </div>
            <p x-show="improvingCompetencies.length === 0" class="text-sm text-gray-400 text-center py-8">No competencies in this group have improved yet.</p>
            <canvas id="trendChart" height="100" x-show="improvingCompetencies.length > 0"></canvas>
        </div>

        @endif
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script>
    function journeyPage() {
    // Kept outside the returned x-data object so Alpine never wraps them in
    // reactive Proxies — Chart.js's internal merge on update() recurses
    // infinitely if handed a proxied array.
    const journey = @json($journey->values());
    const cycles = @json($allCycles);

    return {
        types: @json($snapshotByType->keys()->values()),
        selectedType: null,
        trendChart: null,
        palette: ['#8B0000', '#2563eb', '#059669', '#d97706', '#7c3aed', '#db2777', '#0891b2', '#65a30d', '#dc2626', '#4338ca'],

        get competenciesForType() {
            return journey.filter(j => j.type === this.selectedType);
        },

        get improvingCompetencies() {
            return this.competenciesForType.filter(c => this.hasImproved(c.manager_series));
        },

        hasImproved(series) {
            const vals = series.filter(v => v !== null && v !== undefined);
            return vals.length >= 2 && vals[vals.length - 1] > vals[0];
        },

        init() {
            this.selectedType = this.types[0] ?? null;

            this.$watch('selectedType', () => this.renderTrend());

            this.$nextTick(() => this.renderTrend());
        },

        renderTrend() {
            const ctx = document.getElementById('trendChart');
            if (!ctx) return;

            const datasets = this.improvingCompetencies.map((comp, i) => ({
                label: comp.name,
                data: comp.manager_series,
                required: comp.required,
                backgroundColor: this.palette[i % this.palette.length],
            }));

            if (this.trendChart) {
                this.trendChart.data.labels = cycles;
                this.trendChart.data.datasets = datasets;
                this.trendChart.update();
                return;
            }

            this.trendChart = new Chart(ctx, {
                type: 'bar',
                data: { labels: cycles, datasets },
                options: {
                    scales: { y: { min: 0, max: 5, ticks: { stepSize: 1 } } },
                    plugins: {
                        legend: { position: 'bottom' },
                        tooltip: {
                            callbacks: {
                                afterLabel: (item) => {
                                    const required = item.dataset.required;
                                    return required != null ? `Required: ${required}` : '';
                                },
                            },
                        },
                    },
                },
            });
        },
    };
    }
    </script>

</body>
</html>
