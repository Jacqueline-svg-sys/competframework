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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">Edit Company</h1>
                    <p class="text-gray-500 mt-1">Updating records for <span class="text-[#8B0000] font-semibold">{{ $company->name }}</span></p>
                </div>
                <a href="{{ route('admin.companies.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#8B0000] transition-colors bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to List
                </a>
            </section>

            {{-- Notifications --}}
            @if (session('success'))
                <div class="glass-panel border-l-4 border-green-500 px-6 py-4 rounded-2xl shadow-lg flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    <p class="text-sm font-bold text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if ($errors->any())
                <div class="glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl shadow-lg">
                    <ul class="text-sm text-red-600 list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="font-medium">{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.companies.update', $company) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

                    {{-- Identity Card --}}
                    <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 space-y-6">
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Company Identity</h4>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Company Name *</label>
                            <input type="text" name="name" value="{{ old('name', $company->name) }}" required
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Company Code</label>
                            <input type="text" name="code" value="{{ old('code', $company->code) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                        </div>
                    </div>

                    {{-- Placement Card --}}
                    <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 space-y-6">
                        <h4 class="text-lg font-bold text-gray-900 mb-2">Hierarchy & Location</h4>

                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Parent Subsidiary *</label>
                            <div class="relative">
                                <select name="subsidiary_id" required
                                        class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none cursor-pointer">
                                    <option value="">— Select Subsidiary —</option>
                                    @foreach($subsidiaries as $subsidiary)
                                    <option value="{{ $subsidiary->id }}"
                                            {{ old('subsidiary_id', $company->subsidiary_id) == $subsidiary->id ? 'selected' : '' }}>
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
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Physical Location</label>
                            <input type="text" name="location" value="{{ old('location', $company->location) }}"
                                   class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none"
                                   placeholder="e.g. Accra, Ghana">
                        </div>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-8 flex flex-col sm:flex-row items-center justify-end gap-4">
                    <a href="{{ route('admin.companies.index') }}" class="text-sm font-bold text-gray-500 hover:text-gray-800 transition-all px-6 py-4">
                        Discard Changes
                    </a>
                    <button type="submit"
                            class="w-full sm:w-auto bg-[#8B0000] text-white font-bold px-12 py-4 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-[0.98] transition-all">
                        Update Records
                    </button>
                </div>
            </form>

            {{-- Delete Section --}}
            <div class="pt-12 border-t border-gray-200 flex flex-col items-center">
                <p class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-4">Danger Zone</p>
                <form action="{{ route('admin.companies.destroy', $company) }}" method="POST" onsubmit="return confirm('Warning: This action will permanently remove {{ $company->name }} and all associated records. Proceed?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="group flex items-center gap-2 text-sm font-bold text-red-400 hover:text-red-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/></svg>
                        Delete Company Permanently
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
