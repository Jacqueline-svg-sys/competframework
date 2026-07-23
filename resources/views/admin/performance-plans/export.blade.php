<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8 max-w-2xl">

            <section class="flex items-center gap-4">
                <a href="{{ route('admin.performance-plans.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Export Performance Record</h1>
                    <p class="text-gray-500 mt-1">{{ $employee->full_name }} &middot; {{ $employee->job_title }}</p>
                </div>
            </section>

            <form method="GET" action="{{ route('admin.performance-plans.employee.export.excel', $employee) }}"
                  class="glass-panel rounded-[2rem] p-8 border border-white/50 space-y-6">

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Year / Cycle</label>
                    <select name="cycle_id" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                        <option value="">All Cycles</option>
                        @foreach ($cycles as $cycle)
                            <option value="{{ $cycle->id }}">{{ $cycle->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">Section</label>
                    <select name="section" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                        <option value="all">All Sections</option>
                        <option value="target-setting">Target Setting Only</option>
                        <option value="mid-year">Mid-Year Review Only</option>
                        <option value="end-year">End-Year Review Only</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-2">PDF Page Orientation</label>
                    <select name="orientation" class="w-full px-4 py-3 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                        <option value="portrait">Portrait</option>
                        <option value="landscape">Landscape</option>
                    </select>
                    <p class="text-xs text-gray-400 mt-1.5">Only applies to the PDF download — landscape gives comments more room to breathe.</p>
                </div>

                <label class="flex items-start gap-3 cursor-pointer">
                    <input type="checkbox" name="show_comments" value="1"
                           class="mt-0.5 w-4 h-4 rounded border-gray-300 text-[#8B0000] focus:ring-[#8B0000]/40">
                    <span class="text-sm text-gray-700">
                        Include comments
                        <span class="block text-xs text-gray-400">Adds each self, supervisor, and calibration comment alongside its score — recommended with Landscape.</span>
                    </span>
                </label>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="submit" formaction="{{ route('admin.performance-plans.employee.export.excel', $employee) }}"
                            class="flex-1 inline-flex items-center justify-center gap-2 bg-white hover:bg-gray-50 text-gray-700 text-sm font-semibold px-6 py-3 rounded-xl border border-gray-200 transition-all">
                        Download Excel
                    </button>
                    <button type="submit" formaction="{{ route('admin.performance-plans.employee.export.pdf', $employee) }}"
                            class="flex-1 inline-flex items-center justify-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-3 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95">
                        Download PDF
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
