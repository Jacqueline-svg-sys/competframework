<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            {{-- Page Header --}}
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.trainings.index') }}"
                       class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Revenue</h1>
                        <p class="text-gray-500 mt-1 text-sm font-medium">Update this revenue entry.</p>
                    </div>
                </div>
            </section>

            {{-- Form Card --}}
            <div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.revenues.update', $revenue) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div
                        class="grid grid-cols-1 md:grid-cols-2 gap-6"
                        x-data="{
                            companyId: '{{ old('company_id', $revenue->company_id) }}',
                            subsidiaryId: '{{ old('subsidiary_id', $revenue->subsidiary_id) }}',
                            companyMap: {
                                @foreach($companies as $c)
                                    {{ $c->id }}: {{ $c->subsidiary_id ?? 'null' }},
                                @endforeach
                            },
                            onCompanyChange() {
                                const mapped = this.companyMap[this.companyId];
                                if (mapped) this.subsidiaryId = String(mapped);
                            }
                        }"
                    >

                        {{-- Company --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Company</label>
                            <select name="company_id" x-model="companyId" @change="onCompanyChange()"
                                    class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">Select Company</option>
                                @foreach ($companies as $company)
                                    <option value="{{ $company->id }}">{{ $company->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Subsidiary (auto-filled) --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Subsidiary <span class="text-red-500">*</span></label>
                            <select name="subsidiary_id" x-model="subsidiaryId" required
                                    class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">Select Subsidiary</option>
                                @foreach ($subsidiaries as $subsidiary)
                                    <option value="{{ $subsidiary->id }}">{{ $subsidiary->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Fiscal Year --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Fiscal Year <span class="text-red-500">*</span></label>
                            <input type="text" name="fiscal_year" value="{{ old('fiscal_year', $revenue->fiscal_year) }}" placeholder="e.g. 2024/2025" required
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                        {{-- Month --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Month <span class="text-red-500">*</span></label>
                            <select name="month" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">Select Month</option>
                                @foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m)
                                    <option value="{{ $m }}" {{ old('month', $revenue->month) == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Revenue --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Revenue (GHS) <span class="text-red-500">*</span></label>
                            <input type="number" name="revenue" value="{{ old('revenue', $revenue->revenue) }}" placeholder="0.00" min="0" step="0.01" required
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Update Revenue
                        </button>
                        <a href="{{ route('admin.trainings.index') }}"
                           class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>

        </div>
    </main>

</body>
</html>