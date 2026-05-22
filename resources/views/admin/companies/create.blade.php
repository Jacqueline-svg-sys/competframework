<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 max-w-5xl mx-auto w-full space-y-8">
            {{-- Header Section --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Create New Company</h1>
                    <p class="text-gray-500 mt-1">Register a new entity under your organizational framework.</p>
                </div>
                <a href="{{ route('admin.companies.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#8B0000] transition-colors bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to List
                </a>
            </section>

            {{-- Error Summary --}}
            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <div class="flex items-center gap-3 mb-2">
                        <svg class="w-5 h-5 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
                        <h4 class="text-sm font-bold text-red-800 uppercase tracking-tight">Please check the fields</h4>
                    </div>
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.companies.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    {{-- Basic Identity Panel --}}
                    <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 space-y-6">
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Identity & Branding</h4>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Company Name *</label>
                            <input type="text" name="name" value="{{ old('name') }}" required
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none"
                                   placeholder="e.g. Crimson Global Tech">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Company Code</label>
                            <input type="text" name="code" value="{{ old('code') }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none"
                                   placeholder="e.g. CGT-01">
                        </div>
                    </div>

                    {{-- Organizational Panel --}}
                    <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 space-y-6">
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Organization & Location</h4>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Parent Subsidiary *</label>
                            <div class="relative">
                                <select name="subsidiary_id" required
                                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none cursor-pointer">
                                    <option value="">— Select Subsidiary —</option>
                                    @foreach($subsidiaries as $subsidiary)
                                    <option value="{{ $subsidiary->id }}" {{ old('subsidiary_id') == $subsidiary->id ? 'selected' : '' }}>
                                        {{ $subsidiary->name }} {{ $subsidiary->is_main ? '(Head Office)' : '' }}
                                    </option>
                                    @endforeach
                                </select>
                                <div class="absolute right-4 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"></path></svg>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Location</label>
                            <input type="text" name="location" value="{{ old('location') }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none"
                                   placeholder="e.g. Accra, Ghana">
                        </div>
                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="mt-8 flex items-center justify-end gap-4">
                    <a href="{{ route('admin.companies.index') }}"
                       class="px-8 py-4 text-sm font-bold text-gray-500 hover:text-gray-800 transition-all">
                        Cancel
                    </a>
                    <button type="submit"
                            class="bg-[#8B0000] text-white font-bold px-10 py-4 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-[0.98] transition-all">
                        Create Company
                    </button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>
