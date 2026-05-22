<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 max-w-3xl mx-auto w-full space-y-8">

            {{-- Header Section --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Department</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Modifying: <span class="text-[#8B0000] font-bold">{{ $department->name }}</span> ({{ $department->code ?? 'No Code' }})</p>
                </div>
                <a href="{{ route('admin.departments.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#8B0000] transition-colors bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to List
                </a>
            </section>

            {{-- Alert Messaging --}}
            @if (session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 p-4 rounded-2xl bg-white/60 animate-fade-in">
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 p-6 rounded-2xl bg-white/60">
                    <p class="text-xs font-black text-red-700 uppercase tracking-widest mb-2">Correction Required:</p>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm text-red-600 font-medium">• {{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Main Form Panel --}}
            <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">
                <form action="{{ route('admin.departments.update', $department) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    {{-- Identity Section --}}
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-[#8B0000]/10 rounded-xl flex items-center justify-center text-[#8B0000]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 tracking-tight">Functional Identity</h4>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Department Name</label>
                                <input type="text" name="name" value="{{ old('name', $department->name) }}" required
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Unit Code</label>
                                <input type="text" name="code" value="{{ old('code', $department->code) }}"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm font-mono focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- Mapping Section --}}

                    <div class="pt-8 border-t border-gray-100 space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-8 h-8 bg-[#8B0000]/10 rounded-lg flex items-center justify-center text-[#8B0000]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900 tracking-tight">Structural Realignment</h4>
                        </div>

                        <div class="relative group">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Assign to Parent Company</label>
                            <select name="company_id" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none cursor-pointer group-hover:bg-white">
                                <option value="">— Select Company —</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}"
                                            {{ old('company_id', $department->company_id) == $company->id ? 'selected' : '' }}>
                                        {{ $company->name }} [Subsidiary: {{ $company->subsidiary->name }}]
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-4 top-[38px] pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </div>
                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="flex items-center justify-between pt-6">
                        <a href="{{ route('admin.departments.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-800 transition-all underline decoration-transparent hover:decoration-gray-300 underline-offset-4">
                            Cancel Changes
                        </a>
                        <button type="submit"
                                class="bg-[#8B0000] text-white font-bold px-12 py-4 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-95 transition-all">
                            Save Department
                        </button>
                    </div>
                </form>
            </div>

            {{-- Audit Footer --}}
            <div class="flex items-center gap-3 justify-center text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-[10px] font-bold uppercase tracking-widest italic">Note: Moving a department between companies may affect departmental reporting hierarchies.</p>
            </div>
        </div>
    </main>
</body>
</html>
