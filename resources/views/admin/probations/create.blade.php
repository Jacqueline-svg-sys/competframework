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
                <a href="{{ route('admin.probations.index') }}"
                   class="p-2 text-gray-400 hover:text-gray-700 hover:bg-white rounded-xl border border-transparent hover:border-gray-100 transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">New Probation Record</h1>
                    <p class="text-gray-500 mt-1">Start tracking a new hire's probation period.</p>
                </div>
            </section>

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl">
                    <ul class="text-sm font-medium text-red-800 list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="glass-panel rounded-[2rem] overflow-hidden shadow-xl border border-white/50">
                <form action="{{ route('admin.probations.store') }}" method="POST" class="p-6 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Employee</label>
                        @php
                            $oldEmployeeId = old('employee_id');
                            $oldEmployee = $oldEmployeeId ? $employees->firstWhere('id', (int) $oldEmployeeId) : null;
                        @endphp
                        <div class="relative"
                             x-data="{
                                 open: false,
                                 search: {{ Js::from($oldEmployee ? $oldEmployee->first_name . ' ' . $oldEmployee->last_name : '') }},
                                 selectedId: {{ Js::from($oldEmployeeId ?? '') }},
                                 employees: {{ Js::from($employees->map(fn ($e) => ['id' => $e->id, 'name' => $e->first_name . ' ' . $e->last_name])->values()) }},
                                 get filtered() {
                                     if (this.selectedId || ! this.search) return [];
                                     const q = this.search.toLowerCase();
                                     return this.employees.filter(e => e.name.toLowerCase().includes(q)).slice(0, 20);
                                 },
                                 select(emp) {
                                     this.selectedId = emp.id;
                                     this.search = emp.name;
                                     this.open = false;
                                 },
                                 onInput() {
                                     this.selectedId = '';
                                     this.open = true;
                                 }
                             }"
                             @click.outside="open = false">
                            <input type="text"
                                   x-model="search"
                                   @input="onInput()"
                                   @focus="open = true"
                                   placeholder="Type an employee's name..."
                                   autocomplete="off"
                                   class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                            <input type="hidden" name="employee_id" :value="selectedId">

                            <div x-show="open && filtered.length > 0" x-transition
                                 class="absolute z-10 mt-1 w-full max-h-60 overflow-y-auto rounded-lg border border-gray-200 bg-white shadow-lg">
                                <template x-for="emp in filtered" :key="emp.id">
                                    <button type="button" @click="select(emp)"
                                            class="block w-full text-left px-3 py-2 text-sm text-gray-700 hover:bg-[#8B0000]/5"
                                            x-text="emp.name"></button>
                                </template>
                            </div>
                            <p x-show="open && search && !selectedId && filtered.length === 0" class="text-xs text-gray-400 mt-1">No matching employees.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">Start Date</label>
                            <input type="date" name="start_date" value="{{ old('start_date') }}" required
                                   class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase tracking-widest mb-1.5">End Date</label>
                            <input type="date" name="end_date" value="{{ old('end_date') }}" required
                                   class="w-full px-3 py-2 text-sm rounded-lg border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 text-gray-700">
                        </div>
                    </div>

                    <button type="submit" class="px-5 py-2.5 text-sm font-semibold text-white bg-[#8B0000] rounded-xl hover:bg-[#5C0000] shadow-lg shadow-[#8B0000]/20">
                        Create Probation Record
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
