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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Core Values Template</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Auto-populated onto every employee's plan when a cycle's Target Setting phase opens.</p>
                </div>
                <a href="{{ route('admin.performance-cycles.index') }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Back to Cycles
                </a>
            </section>

            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl shadow-md">
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8">
                <div class="flex items-center justify-between mb-6">
                    <span class="text-xs font-bold text-gray-500 uppercase tracking-widest">Total Weight</span>
                    <span id="weight-total" class="text-sm font-black text-emerald-600">10%</span>
                </div>

                @error('values')
                    <p class="mb-4 text-xs text-red-500 font-semibold">{{ $message }}</p>
                @enderror

                <form action="{{ route('admin.performance-core-values.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div id="values-wrapper" class="space-y-4">
                        @foreach ($values as $value)
                            <div class="core-value-row grid grid-cols-1 md:grid-cols-12 gap-3 items-start rounded-xl border border-gray-200 bg-white/70 p-4">
                                <div class="md:col-span-4">
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Core Value</label>
                                    <input type="text" name="values[{{ $loop->index }}][core_value]" value="{{ $value->core_value }}" required
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                </div>
                                <div class="md:col-span-6">
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Target</label>
                                    <textarea name="values[{{ $loop->index }}][target]" rows="2" required
                                              class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none">{{ $value->target }}</textarea>
                                </div>
                                <div class="md:col-span-1">
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Wt %</label>
                                    <input type="number" name="values[{{ $loop->index }}][weight]" value="{{ $value->weight }}" min="0" max="2" required
                                           data-weight-input
                                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                                </div>
                                <div class="md:col-span-1 flex items-end h-full">
                                    <button type="button" class="remove-value-row w-full px-3 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                                        &times;
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <button type="button" id="add-value-btn"
                                class="px-4 py-2 text-xs font-semibold text-gray-600 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                            + Add Core Value
                        </button>
                    </div>

                    <div class="mt-8">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Save Template
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
    (function () {
        const wrapper = document.getElementById('values-wrapper');
        const addBtn = document.getElementById('add-value-btn');
        const totalEl = document.getElementById('weight-total');
        let rowIndex = {{ $values->count() }};

        function updateTotal() {
            let total = 0;
            wrapper.querySelectorAll('[data-weight-input]').forEach(input => { total += parseInt(input.value, 10) || 0; });
            totalEl.textContent = total + '%';
            totalEl.className = total === 10 ? 'text-sm font-black text-emerald-600' : 'text-sm font-black text-[#8B0000]';
        }

        function makeRow() {
            const row = document.createElement('div');
            row.className = 'core-value-row grid grid-cols-1 md:grid-cols-12 gap-3 items-start rounded-xl border border-gray-200 bg-white/70 p-4';
            row.innerHTML = `
                <div class="md:col-span-4">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Core Value</label>
                    <input type="text" name="values[${rowIndex}][core_value]" required
                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                </div>
                <div class="md:col-span-6">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Target</label>
                    <textarea name="values[${rowIndex}][target]" rows="2" required
                              class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700 resize-none"></textarea>
                </div>
                <div class="md:col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1.5">Wt %</label>
                    <input type="number" name="values[${rowIndex}][weight]" value="0" min="0" max="2" required data-weight-input
                           class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                </div>
                <div class="md:col-span-1 flex items-end h-full">
                    <button type="button" class="remove-value-row w-full px-3 py-2 text-xs font-semibold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100">
                        &times;
                    </button>
                </div>
            `;
            rowIndex++;
            return row;
        }

        wrapper.addEventListener('click', function (e) {
            if (e.target.classList.contains('remove-value-row')) {
                e.target.closest('.core-value-row').remove();
                updateTotal();
            }
        });

        wrapper.addEventListener('input', function (e) {
            if (e.target.hasAttribute('data-weight-input')) updateTotal();
        });

        addBtn.addEventListener('click', function () {
            wrapper.appendChild(makeRow());
            updateTotal();
        });

        updateTotal();
    })();
    </script>
</body>
</html>
