<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden"
      x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-6">

            {{-- Page Header --}}
            <section class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.trainings.index', ['tab' => 'budget']) }}"
                       class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Add Budget Record</h1>
                        <p class="text-gray-500 mt-1 text-sm font-medium">Create a new training budget for a subsidiary.</p>
                    </div>
                </div>
            </section>

            <form action="{{ route('admin.training-budgets.store') }}" method="POST" class="max-w-3xl space-y-6">
                @csrf

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="bg-red-50 border border-red-200 rounded-2xl p-4">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach($errors->all() as $error)
                                <li class="text-sm text-red-600">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Identity --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5"
                     x-data="{
                         selectedCompany: '{{ old('company_id') }}',
                         selectedSubsidiary: '{{ old('subsidiary_id') }}',

                         {{-- Map each company ID to its subsidiary_id --}}
                         companySubsidiaryMap: {
                             @foreach($companies as $company)
                                 '{{ $company->id }}': '{{ $company->subsidiary_id }}',
                             @endforeach
                         },

                         onCompanyChange() {
                             const mapped = this.companySubsidiaryMap[this.selectedCompany];
                             if (mapped) this.selectedSubsidiary = mapped;
                         }
                     }">

                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Budget Identity</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        {{-- Company --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                                Company <span class="text-red-500">*</span>
                            </label>
                            <select name="company_id"
                                    x-model="selectedCompany"
                                    @change="onCompanyChange()"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('company_id') border-red-400 bg-red-50 @enderror">
                                <option value="">— Select Company —</option>
                                @foreach($companies as $company)
                                    <option value="{{ $company->id }}">
                                        {{ $company->name }}{{ $company->code ? ' ('.$company->code.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('company_id')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Subsidiary (auto-filled, but still editable) --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                                Subsidiary <span class="text-red-500">*</span>
                            </label>
                            <select name="subsidiary_id"
                                    x-model="selectedSubsidiary"
                                    class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('subsidiary_id') border-red-400 bg-red-50 @enderror">
                                <option value="">— Select Subsidiary —</option>
                                @foreach($subsidiaries as $sub)
                                    <option value="{{ $sub->id }}">
                                        {{ $sub->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('subsidiary_id')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Fiscal Year --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                                Fiscal Year <span class="text-red-500">*</span>
                            </label>
                            <input
                                type="number"
                                name="fiscal_year"
                                value="{{ old('fiscal_year', $payment->fiscal_year ?? date('Y')) }}"
                                 min="2020"
                                 max="2099"
                                 placeholder="{{ date('Y') }}"
                                 class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-red-800"
                            />
                            @error('fiscal_year')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Budget Code --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">Budget Code</label>
                            <input type="text" name="budget_code" value="{{ old('budget_code') }}"
                                   placeholder="e.g. TRN-2025-001"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 font-mono focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('budget_code') border-red-400 bg-red-50 @enderror">
                            @error('budget_code')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Budget Figures --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Budget Figures</h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        {{-- Opening Balance --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                                Opening Balance (GHS) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="opening_balance" value="{{ old('opening_balance', 0) }}"
                                   step="0.01" min="0"
                                   placeholder="Unspent balance from previous year"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('opening_balance') border-red-400 bg-red-50 @enderror">
                            @error('opening_balance')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Outstanding Balance --}}
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                                Outstanding Balance (GHS)
                            </label>
                            <input type="number" name="outstanding_balance" value="{{ old('outstanding_balance', 0) }}"
                                   step="0.01" min="0"
                                   placeholder="Amount already paid / committed"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('outstanding_balance') border-red-400 bg-red-50 @enderror">
                            @error('outstanding_balance')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Current Year Budget --}}
                        <div class="sm:col-span-2">
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-500 mb-2">
                                Current Year Budget (GHS) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" name="current_year_budget" value="{{ old('current_year_budget', 0) }}"
                                   step="0.01" min="0"
                                   placeholder="Newly allocated budget this year"
                                   class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all @error('current_year_budget') border-red-400 bg-red-50 @enderror">
                            @error('current_year_budget')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Computed preview --}}
                    <div class="pt-4 border-t border-gray-100"
                         x-data="{
                             opening: 0,
                             outstanding: 0,
                             current: 0,
                             get total() { return parseFloat(this.opening || 0) + parseFloat(this.outstanding || 0) + parseFloat(this.current || 0); }
                         }"
                         x-init="
                             const ob  = document.querySelector('[name=opening_balance]');
                             const out = document.querySelector('[name=outstanding_balance]');
                             const cy  = document.querySelector('[name=current_year_budget]');
                             ob.addEventListener ('input', e => opening      = e.target.value);
                             out.addEventListener('input', e => outstanding  = e.target.value);
                             cy.addEventListener ('input', e => current      = e.target.value);
                             opening     = parseFloat(ob.value  || 0);
                             outstanding = parseFloat(out.value || 0);
                             current     = parseFloat(cy.value  || 0);
                         ">
                        <div class="bg-[#8B0000]/5 border border-[#8B0000]/10 rounded-xl p-4">
                            <p class="text-xs font-semibold uppercase tracking-widest text-[#8B0000]/70 mb-1">Total Budget (computed)</p>
                            <p class="text-lg font-black text-[#8B0000]">GHS <span x-text="total.toLocaleString('en-GH', {minimumFractionDigits:2, maximumFractionDigits:2})">0.00</span></p>
                            <p class="text-xs text-gray-400 mt-0.5">Opening Balance + Outstanding Balance + Current Year Budget</p>
                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Notes</h3>
                    <textarea name="notes" rows="4"
                              placeholder="Any remarks or additional context..."
                              class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all resize-none">{{ old('notes') }}</textarea>
                </div>

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 pb-8">
                    <a href="{{ route('admin.trainings.index', ['tab' => 'budget']) }}"
                       class="px-6 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                        Cancel
                    </a>
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-8 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M5 13l4 4L19 7"/>
                        </svg>
                        Save Budget
                    </button>
                </div>

            </form>

        </div>
    </main>

</body>
</html>