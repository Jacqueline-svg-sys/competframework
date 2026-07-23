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
            <section class="flex items-center justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.trainings.index', ['tab' => 'budget']) }}"
                       class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <div class="flex items-center gap-3">
                            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Budget Record</h1>
                            @if($trainingBudget->budget_code)
                                <span class="px-2.5 py-1 bg-gray-100 border border-gray-200 rounded-lg text-xs font-mono font-semibold text-gray-500">
                                    {{ $trainingBudget->budget_code }}
                                </span>
                            @endif
                        </div>
                        <p class="text-gray-500 mt-1 text-sm font-medium">
                            {{ $trainingBudget->company->name ?? '—' }}
                            @if($trainingBudget->subsidiary)
                                <span class="text-gray-300 mx-1">/</span>
                                {{ $trainingBudget->subsidiary->name }}
                            @endif
                            &mdash; FY {{ $trainingBudget->fiscal_year }}
                        </p>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.training-budgets.edit', $trainingBudget) }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit
                    </a>

                    <form action="{{ route('admin.training-budgets.destroy', $trainingBudget) }}" method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this budget record? This cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-4 py-2.5 bg-white border border-red-200 text-red-600 rounded-xl text-sm font-semibold hover:bg-red-50 transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>
            </section>

            {{-- Flash success --}}
            @if(session('success'))
                <div class="bg-green-50 border border-green-200 rounded-2xl p-4 flex items-center gap-3">
                    <svg class="w-5 h-5 text-green-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-sm font-semibold text-green-700">{{ session('success') }}</p>
                </div>
            @endif

            <div class="max-w-3xl space-y-6">

                {{-- Key Metrics --}}
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Opening Balance</p>
                        <p class="text-xl font-black text-gray-900">{{ number_format($trainingBudget->opening_balance, 2) }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">GHS</p>
                    </div>
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Current Year</p>
                        <p class="text-xl font-black text-gray-900">{{ number_format($trainingBudget->current_year_budget, 2) }}</p>
                        <p class="text-xs text-gray-400 mt-0.5">GHS</p>
                    </div>
                    <div class="bg-red-50 border border-red-100 rounded-2xl p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-red-700/70 mb-1">Outstanding</p>
                        <p class="text-xl font-black text-red-600">{{ number_format($trainingBudget->outstanding_balance, 2) }}</p>
                        <p class="text-xs text-red-400 mt-0.5">GHS</p>
                    </div>
                    <div class="bg-[#8B0000]/5 border border-[#8B0000]/10 rounded-2xl p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-[#8B0000]/70 mb-1">Total Budget</p>
                        <p class="text-xl font-black text-[#8B0000]">{{ number_format($trainingBudget->total_budget, 2) }}</p>
                        <p class="text-xs text-[#8B0000]/50 mt-0.5">GHS</p>
                    </div>
                </div>

                {{-- Budget Identity --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-5">Budget Identity</h3>
                    <dl class="grid grid-cols-2 sm:grid-cols-4 gap-5">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Company</dt>
                            <dd class="text-sm font-semibold text-gray-900">{{ $trainingBudget->company->name ?? '—' }}</dd>
                            @if($trainingBudget->company?->code)
                                <dd class="text-xs font-mono text-gray-400 mt-0.5">{{ $trainingBudget->company->code }}</dd>
                            @endif
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Subsidiary</dt>
                            <dd class="text-sm font-semibold text-gray-900">{{ $trainingBudget->subsidiary->name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Fiscal Year</dt>
                            <dd class="text-sm font-semibold text-gray-900">{{ $trainingBudget->fiscal_year }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-1">Budget Code</dt>
                            <dd class="text-sm font-mono font-semibold text-gray-900">{{ $trainingBudget->budget_code ?: '—' }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Budget Figures --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-5">Budget Figures</h3>

                    <div class="space-y-0 divide-y divide-gray-50">
                        @php
                            $rows = [
                                ['label' => 'Opening Balance',     'value' => $trainingBudget->opening_balance,     'hint' => 'Unspent balance from previous year'],
                                ['label' => 'Current Year Budget', 'value' => $trainingBudget->current_year_budget,  'hint' => 'Newly allocated budget this year'],
                                ['label' => 'Outstanding Balance', 'value' => $trainingBudget->outstanding_balance,  'hint' => 'Amount already paid / committed'],
                            ];
                        @endphp

                        @foreach($rows as $row)
                            <div class="flex items-center justify-between py-3.5">
                                <div>
                                    <p class="text-sm font-semibold text-gray-800">{{ $row['label'] }}</p>
                                    <p class="text-xs text-gray-400">{{ $row['hint'] }}</p>
                                </div>
                                <p class="text-sm font-bold text-gray-900 tabular-nums">
                                    GHS {{ number_format($row['value'], 2) }}
                                </p>
                            </div>
                        @endforeach

                        {{-- Total row --}}
                        <div class="flex items-center justify-between py-3.5 bg-[#8B0000]/5 -mx-6 px-6 mt-2">
                            <div>
                                <p class="text-sm font-bold text-[#8B0000]">Total Budget</p>
                                <p class="text-xs text-[#8B0000]/60">Opening Balance + Current Year Budget + Outstanding Balance</p>
                            </div>
                            <p class="text-sm font-black text-[#8B0000] tabular-nums">
                                GHS {{ number_format($trainingBudget->total_budget, 2) }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Notes --}}
                @if($trainingBudget->notes)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                        <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">Notes</h3>
                        <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-wrap">{{ $trainingBudget->notes }}</p>
                    </div>
                @endif

                {{-- Record Meta --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-400 mb-4">Record Info</h3>
                    <dl class="grid grid-cols-2 sm:grid-cols-3 gap-5 text-sm">
                        <div>
                            <dt class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-0.5">Created By</dt>
                            <dd class="text-gray-700 font-medium">{{ $trainingBudget->createdBy->name ?? '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-0.5">Created At</dt>
                            <dd class="text-gray-700 font-medium">{{ $trainingBudget->created_at->format('d M Y, H:i') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-gray-400 font-semibold uppercase tracking-wider mb-0.5">Last Updated</dt>
                            <dd class="text-gray-700 font-medium">{{ $trainingBudget->updated_at->format('d M Y, H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Bottom actions --}}
                <div class="flex items-center justify-end gap-3 pb-8">
                    <a href="{{ route('admin.trainings.index', ['tab' => 'budget']) }}"
                       class="px-6 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                        Back to List
                    </a>
                    <a href="{{ route('admin.training-budgets.edit', $trainingBudget) }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-8 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Record
                    </a>
                </div>

            </div>
        </div>
    </main>

</body>
</html>