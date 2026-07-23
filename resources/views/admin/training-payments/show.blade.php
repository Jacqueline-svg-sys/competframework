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
                        <span class="text-gray-600 font-medium">
                            {{ $trainingPayment->fiscal_year }} — {{ $trainingPayment->month }}
                        </span>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Payment Details</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">
                        {{ $trainingPayment->company?->name ?? '—' }}
                        @if($trainingPayment->subsidiary)
                            <span class="text-gray-300 mx-1">/</span>
                            {{ $trainingPayment->subsidiary->name }}
                        @endif
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.training-payments.edit', $trainingPayment) }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>
                    <a href="{{ route('admin.trainings.index', ['tab' => 'payments']) }}"
                        class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back
                    </a>
                </div>
            </section>

            {{-- Flash --}}
            @if (session('success'))
                <div class="border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-md bg-white">
                    <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Left: Meta --}}
                <div class="lg:col-span-1 space-y-5">

                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 space-y-4">
                        <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Payment Info</h2>

                        <div class="space-y-3">
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Company</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $trainingPayment->company?->name ?? '—' }}</p>
                                @if($trainingPayment->company?->code)
                                    <p class="text-xs font-mono text-gray-400 mt-0.5">{{ $trainingPayment->company->code }}</p>
                                @endif
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Subsidiary</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $trainingPayment->subsidiary?->name ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Fiscal Year</p>
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700">
                                    {{ $trainingPayment->fiscal_year }}
                                </span>
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Month</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $trainingPayment->month }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Payment Date</p>
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $trainingPayment->payment_date?->format('d M Y') ?? '—' }}
                                </p>
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Logged By</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $trainingPayment->createdBy?->name ?? '—' }}</p>
                            </div>
                            <div>
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Created</p>
                                <p class="text-sm text-gray-600">{{ $trainingPayment->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                            @if ($trainingPayment->notes)
                                <div>
                                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Notes</p>
                                    <p class="text-sm text-gray-600 whitespace-pre-wrap">{{ $trainingPayment->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Danger Zone --}}
                    <div class="bg-white rounded-2xl border border-red-100 shadow-sm p-6">
                        <h2 class="text-sm font-black uppercase tracking-widest text-red-400 mb-3">Danger Zone</h2>
                        <form
                            action="{{ route('admin.training-payments.destroy', $trainingPayment) }}"
                            method="POST"
                            x-data
                            @submit.prevent="if (confirm('Delete this payment record? This cannot be undone.')) $el.submit()"
                        >
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="w-full px-4 py-2.5 bg-red-50 text-red-600 border border-red-200 rounded-xl text-sm font-semibold hover:bg-red-100 transition-all">
                                Delete This Record
                            </button>
                        </form>
                    </div>

                </div>

                {{-- Right: Summary + Breakdown --}}
                <div class="lg:col-span-2 space-y-5">

                    {{-- Overall Summary --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
                        <h2 class="text-sm font-black uppercase tracking-widest text-gray-400 mb-5">
                            Total Summary — {{ $trainingPayment->month }} {{ $trainingPayment->fiscal_year }}
                        </h2>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="bg-gray-50 rounded-2xl p-5">
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Total Due</p>
                                <p class="text-2xl font-black text-gray-900">GHS {{ number_format($summary['total_due'], 2) }}</p>
                            </div>
                            <div class="bg-emerald-50 rounded-2xl p-5">
                                <p class="text-xs font-black uppercase tracking-widest text-emerald-600 mb-1">Total Paid</p>
                                <p class="text-2xl font-black text-emerald-700">GHS {{ number_format($summary['total_paid'], 2) }}</p>
                            </div>
                            <div class="bg-red-50 rounded-2xl p-5">
                                <p class="text-xs font-black uppercase tracking-widest text-red-500 mb-1">Total Outstanding</p>
                                <p class="text-2xl font-black text-red-600">GHS {{ number_format($summary['total_outstanding'], 2) }}</p>
                            </div>
                        </div>

                        @php
                            $pct      = $summary['total_due'] > 0 ? min(100, round(($summary['total_paid'] / $summary['total_due']) * 100, 1)) : 0;
                            $barColor = $pct >= 100 ? 'bg-emerald-500' : ($pct >= 50 ? 'bg-amber-500' : 'bg-red-500');
                        @endphp

                        <div class="mt-5">
                            <div class="flex items-center justify-between mb-1.5">
                                <p class="text-xs font-black uppercase tracking-widest text-gray-400">Overall Payment Progress</p>
                                <span class="text-xs font-bold text-gray-600">{{ $pct }}%</span>
                            </div>
                            <div class="w-full bg-gray-100 rounded-full h-2 overflow-hidden">
                                <div class="h-2 rounded-full {{ $barColor }} transition-all" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Per-Subsidiary Breakdown --}}
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-100">
                            <h2 class="text-sm font-black uppercase tracking-widest text-gray-400">Breakdown by Subsidiary</h2>
                            <p class="text-xs text-gray-400 mt-0.5">
                                {{ $allRows->count() }} {{ Str::plural('record', $allRows->count()) }} in this payment period
                            </p>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-100">
                                        <th class="text-left px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Company</th>
                                        <th class="text-left px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Subsidiary</th>
                                        <th class="text-right px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Amount Due</th>
                                        <th class="text-right px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Amount Paid</th>
                                        <th class="text-right px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Outstanding</th>
                                        <th class="text-center px-5 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Status</th>
                                        <th class="px-5 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($allRows as $row)
                                        @php
                                            $rowStatus = match ($row->status) {
                                                'Paid'    => 'bg-emerald-100 text-emerald-700',
                                                'Partial' => 'bg-amber-100 text-amber-700',
                                                default   => 'bg-gray-100 text-gray-600',
                                            };
                                        @endphp
                                        <tr class="hover:bg-gray-50/50 transition-colors {{ $row->id === $trainingPayment->id ? 'bg-[#8B0000]/5' : '' }}">
                                            <td class="px-5 py-4 text-gray-700">
                                                {{ $row->company?->name ?? '—' }}
                                                @if($row->company?->code)
                                                    <span class="text-xs font-mono text-gray-400 ml-1">({{ $row->company->code }})</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-4 font-semibold text-gray-800">
                                                {{ $row->subsidiary?->name ?? '—' }}
                                                @if ($row->id === $trainingPayment->id)
                                                    <span class="ml-2 text-[10px] font-black uppercase tracking-widest text-[#8B0000] bg-[#8B0000]/10 px-1.5 py-0.5 rounded">Current</span>
                                                @endif
                                            </td>
                                            <td class="px-5 py-4 text-right text-gray-700">GHS {{ number_format($row->amount_due, 2) }}</td>
                                            <td class="px-5 py-4 text-right text-emerald-700 font-semibold">GHS {{ number_format($row->amount_paid, 2) }}</td>
                                            <td class="px-5 py-4 text-right font-semibold {{ $row->outstanding > 0 ? 'text-red-600' : 'text-gray-400' }}">
                                                GHS {{ number_format($row->outstanding, 2) }}
                                            </td>
                                            <td class="px-5 py-4 text-center">
                                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $rowStatus }}">
                                                    {{ $row->status }}
                                                </span>
                                            </td>
                                            <td class="px-5 py-4 text-right">
                                                <a href="{{ route('admin.training-payments.edit', $row) }}"
                                                   class="text-xs font-bold text-gray-400 hover:text-[#8B0000] transition-colors">
                                                    Edit
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach