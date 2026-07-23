<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body
    class="bg-[#f5f5f7] min-h-screen flex overflow-hidden"
    x-data="{ mobileMenu: false, profileMenu: false }"
>

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">

        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-6">

            {{-- Page Header --}}
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-sm text-gray-400 mb-1">
                        <a href="{{ route('admin.trainings.index', ['tab' => 'payments']) }}"
                           class="hover:text-[#8B0000] transition-colors">Payments</a>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="M9 5l7 7-7 7"/>
                        </svg>
                        <a href="{{ route('admin.training-payments.show', $trainingPayment) }}"
                           class="hover:text-[#8B0000] transition-colors truncate max-w-[180px]">
                            {{ $trainingPayment->company?->name ?? '—' }} · {{ $trainingPayment->month }} {{ $trainingPayment->fiscal_year }}
                        </a>
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="text-gray-600 font-medium">Edit</span>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Payment</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">
                        Update the payment record for
                        <span class="text-gray-700 font-semibold">
                            {{ $trainingPayment->company?->name ?? '—' }}
                            @if($trainingPayment->subsidiary)
                                <span class="text-gray-400 font-normal">/</span>
                                {{ $trainingPayment->subsidiary->name }}
                            @endif
                        </span>.
                    </p>
                </div>

                <a href="{{ route('admin.training-payments.show', $trainingPayment) }}"
                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm self-start">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Back to Record
                </a>
            </section>

            {{-- Validation Errors --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-2xl px-6 py-4">
                    <p class="text-sm font-bold text-red-700 mb-2 uppercase tracking-tight">Please fix the following errors:</p>
                    <ul class="space-y-1">
                        @foreach ($errors->all() as $error)
                            <li class="text-sm text-red-600 flex items-start gap-2">
                                <svg class="w-4 h-4 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                </svg>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Form --}}
            <form
                action="{{ route('admin.training-payments.update', $trainingPayment) }}"
                method="POST"
                x-data="editPaymentForm()"
            >
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                    {{-- Left Column --}}
                    <div class="lg:col-span-1 space-y-5">

                        {{-- Company / Subsidiary --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4"
                             x-data="{
                                 selectedCompany: '{{ old('company_id', $trainingPayment->company_id) }}',
                                 selectedSubsidiary: '{{ old('subsidiary_id', $trainingPayment->subsidiary_id) }}',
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

                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Company</h2>

                            {{-- Company --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Company <span class="text-red-500">*</span>
                                </label>
                                <select name="company_id"
                                        x-model="selectedCompany"
                                        @change="onCompanyChange()"
                                        required
                                        class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] @error('company_id') border-red-400 bg-red-50 @enderror">
                                    <option value="">— Select Company —</option>
                                    @foreach ($companies as $company)
                                        <option value="{{ $company->id }}">
                                            {{ $company->name }}{{ $company->code ? ' ('.$company->code.')' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('company_id')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Subsidiary --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Subsidiary <span class="text-red-500">*</span>
                                </label>
                                <select name="subsidiary_id"
                                        x-model="selectedSubsidiary"
                                        required
                                        class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] @error('subsidiary_id') border-red-400 bg-red-50 @enderror">
                                    <option value="">— Select Subsidiary —</option>
                                    @foreach ($subsidiaries as $sub)
                                        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                                    @endforeach
                                </select>
                                @error('subsidiary_id')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Payment Info --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Payment Info</h2>

                            {{-- Fiscal Year --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Fiscal Year <span class="text-red-500">*</span>
                                </label>
                                <select name="fiscal_year" required
                                    class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                    <option value="">— Select Year —</option>
                                    @foreach ($fiscalYears as $fy)
                                        <option value="{{ $fy }}"
                                            {{ old('fiscal_year', $trainingPayment->fiscal_year) == $fy ? 'selected' : '' }}>
                                            {{ $fy }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('fiscal_year')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Month --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Month <span class="text-red-500">*</span>
                                </label>
                                <select name="month" required
                                    class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                    <option value="">— Select Month —</option>
                                    @foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m)
                                        <option value="{{ $m }}"
                                            {{ old('month', $trainingPayment->month) == $m ? 'selected' : '' }}>
                                            {{ $m }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('month')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Payment Date --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Payment Date</label>
                                <input type="date" name="payment_date"
                                    value="{{ old('payment_date', $trainingPayment->payment_date?->format('Y-m-d')) }}"
                                    class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                @error('payment_date')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Notes --}}
                            <div>
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">Notes / Remarks</label>
                                <textarea name="notes" rows="3" placeholder="Optional notes..."
                                    class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] resize-none">{{ old('notes', $trainingPayment->notes) }}</textarea>
                                @error('notes')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Record Meta --}}
                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-3">
                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Record Info</h2>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400 font-medium">Created by</span>
                                <span class="font-semibold text-gray-700">{{ $trainingPayment->createdBy->name ?? '—' }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400 font-medium">Created</span>
                                <span class="font-semibold text-gray-700">{{ $trainingPayment->created_at->format('d M Y') }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-400 font-medium">Last updated</span>
                                <span class="font-semibold text-gray-700">{{ $trainingPayment->updated_at->format('d M Y, H:i') }}</span>
                            </div>
                        </div>

                    </div>

                    {{-- Right Column: Amounts --}}
                    <div class="lg:col-span-2 space-y-5">

                        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">

                            <div class="px-6 py-4 border-b border-gray-100">
                                <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Payment Amounts</h2>
                                <p class="text-xs text-gray-400 mt-0.5">Outstanding is calculated automatically.</p>
                            </div>

                            <div class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">

                                {{-- Amount Due --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                        Amount Due <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400">GHS</span>
                                        <input type="number" name="amount_due"
                                            x-model.number="amount_due"
                                            @input="recalc()"
                                            min="0" step="0.01" required
                                            value="{{ old('amount_due', $trainingPayment->amount_due) }}"
                                            class="w-full pl-10 pr-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                    </div>
                                    @error('amount_due')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Amount Paid --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                        Amount Paid <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400">GHS</span>
                                        <input type="number" name="amount_paid"
                                            x-model.number="amount_paid"
                                            @input="recalc()"
                                            min="0" step="0.01" required
                                            value="{{ old('amount_paid', $trainingPayment->amount_paid) }}"
                                            class="w-full pl-10 pr-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                    </div>
                                    @error('amount_paid')
                                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                {{-- Outstanding (readonly) --}}
                                <div>
                                    <label class="block text-xs font-bold text-gray-600 mb-1.5">Outstanding</label>
                                    <div class="relative">
                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-gray-400">GHS</span>
                                        <input type="text" readonly
                                            :value="formatAmount(outstanding)"
                                            :class="outstanding > 0 ? 'text-red-600' : 'text-gray-400'"
                                            class="w-full pl-10 pr-3 py-2.5 bg-gray-100 border border-gray-200 rounded-xl text-sm font-semibold cursor-not-allowed">
                                    </div>
                                </div>

                            </div>

                            {{-- Status --}}
                            <div class="px-6 pb-6">
                                <label class="block text-xs font-bold text-gray-600 mb-1.5">
                                    Status <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-center gap-3 flex-wrap">
                                    @foreach (['Pending', 'Partial', 'Paid'] as $statusOption)
                                        @php
                                            $colors = [
                                                'Pending' => 'peer-checked:bg-amber-50 peer-checked:border-amber-400 peer-checked:text-amber-700',
                                                'Partial' => 'peer-checked:bg-blue-50 peer-checked:border-blue-400 peer-checked:text-blue-700',
                                                'Paid'    => 'peer-checked:bg-emerald-50 peer-checked:border-emerald-400 peer-checked:text-emerald-700',
                                            ];
                                        @endphp
                                        <label class="relative cursor-pointer">
                                            <input type="radio" name="status" value="{{ $statusOption }}"
                                                x-model="status"
                                                class="peer sr-only">
                                            <span class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl border border-gray-200 text-sm font-semibold text-gray-500 transition-all {{ $colors[$statusOption] }}">
                                                {{ $statusOption }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('status')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- Actions --}}
                        <div class="flex items-center justify-between gap-3">

                            <form action="{{ route('admin.training-payments.destroy', $trainingPayment) }}"
                                  method="POST"
                                  x-data
                                  @submit.prevent="if (confirm('Delete this payment record? This cannot be undone.')) $el.submit()">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-red-200 text-red-500 rounded-xl text-sm font-semibold hover:bg-red-50 transition-all shadow-sm">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Delete Record
                                </button>
                            </form>

                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.training-payments.show', $trainingPayment) }}"
                                    class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                                    Cancel
                                </a>
                                <button type="submit"
                                    class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                        <path d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Save Changes
                                </button>
                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>
    </main>

</body>

<script>
function editPaymentForm() {
    return {
        amount_due:  {{ old('amount_due',  $trainingPayment->amount_due)  }},
        amount_paid: {{ old('amount_paid', $trainingPayment->amount_paid) }},
        outstanding: 0,
        status: '{{ old('status', $trainingPayment->status) }}',

        init() { this.recalc(); },

        recalc() {
            const due  = parseFloat(this.amount_due)  || 0;
            const paid = parseFloat(this.amount_paid) || 0;
            this.outstanding = Math.max(0, due - paid);
            if (paid <= 0)       this.status = 'Pending';
            else if (paid < due) this.status = 'Partial';
            else                 this.status = 'Paid';
        },

        formatAmount(val) {
            return parseFloat(val || 0).toFixed(2);
        }
    }
}
</script>

</html>