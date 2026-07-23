<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body
    class="bg-[#f5f5f7] min-h-screen flex overflow-hidden"
    x-data="{
        mobileMenu: false,
        profileMenu: false,
        activeTab: '{{ request('tab', 'trainings') }}'
    }"
>

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">

        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-6">

            {{-- ── Page Header ───────────────────────────────────────────── --}}
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Training Tracker</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Manage training records, budgets, payments and revenue across the organisation.</p>
                </div>

                <div class="flex items-center gap-3">

                    <a href="{{ route('admin.training-dashboard') }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Training Dashboard
                    </a>

                    <template x-if="activeTab === 'trainings'">
                        <a href="{{ route('admin.trainings.create') }}"
                           class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                            Add Training
                        </a>
                    </template>

                    <template x-if="activeTab === 'budget'">
                        <a href="{{ route('admin.training-budgets.create') }}"
                           class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                            Add Budget
                        </a>
                    </template>

                    <template x-if="activeTab === 'payments'">
                        <a href="{{ route('admin.training-payments.create') }}"
                           class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                            Log Payment
                        </a>
                    </template>

                    <template x-if="activeTab === 'revenue'">
                        <a href="{{ route('admin.revenues.create') }}"
                           class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                            Add Revenue
                        </a>
                    </template>

                </div>
            </section>

            {{-- ── Flash Messages ────────────────────────────────────────── --}}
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

            {{-- ── Tabs ──────────────────────────────────────────────────── --}}
            <div class="flex items-center gap-1 bg-white border border-gray-100 rounded-2xl p-1.5 shadow-sm w-fit">

                <button @click="activeTab = 'trainings'"
                    :class="activeTab === 'trainings' ? 'bg-[#8B0000] text-white shadow-md shadow-[#8B0000]/20' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    All Trainings
                    <span class="ml-0.5 px-2 py-0.5 rounded-full text-[11px] font-bold"
                          :class="activeTab === 'trainings' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'">
                        {{ $trainings->total() }}
                    </span>
                </button>

                <button @click="activeTab = 'budget'"
                    :class="activeTab === 'budget' ? 'bg-[#8B0000] text-white shadow-md shadow-[#8B0000]/20' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Budget Overview
                    <span class="ml-0.5 px-2 py-0.5 rounded-full text-[11px] font-bold"
                          :class="activeTab === 'budget' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'">
                        {{ $budgets->count() }}
                    </span>
                </button>

                <button @click="activeTab = 'payments'"
                    :class="activeTab === 'payments' ? 'bg-[#8B0000] text-white shadow-md shadow-[#8B0000]/20' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/>
                    </svg>
                    Payments
                    <span class="ml-0.5 px-2 py-0.5 rounded-full text-[11px] font-bold"
                          :class="activeTab === 'payments' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'">
                        {{ $payments->total() }}
                    </span>
                </button>

                <button @click="activeTab = 'revenue'"
                    :class="activeTab === 'revenue' ? 'bg-[#8B0000] text-white shadow-md shadow-[#8B0000]/20' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Revenue
                    <span class="ml-0.5 px-2 py-0.5 rounded-full text-[11px] font-bold"
                          :class="activeTab === 'revenue' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'">
                        {{ $revenues->total() }}
                    </span>
                </button>

                <button @click="activeTab = 'roi'"
                    :class="activeTab === 'roi' ? 'bg-[#8B0000] text-white shadow-md shadow-[#8B0000]/20' : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                    class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    ROI
                    <span class="ml-0.5 px-2 py-0.5 rounded-full text-[11px] font-bold"
                          :class="activeTab === 'roi' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'">
                        {{ $rois->total() }}
                    </span>
                </button>

            </div>


            {{-- ══════════════════════════════════════════════════════════════ --}}
            {{-- TAB: ALL TRAININGS                                            --}}
            {{-- ══════════════════════════════════════════════════════════════ --}}
            <div x-show="activeTab === 'trainings'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-6">

                <form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <input type="hidden" name="tab" value="trainings">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Status</label>
                            <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Statuses</option>
                                @foreach (['Upcoming', 'Ongoing', 'Completed'] as $s)
                                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Type</label>
                            <select name="type" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Types</option>
                                @foreach (['On-the-Job', 'Classroom Training', 'Mentorship', 'Coaching', 'Shadowing', 'Onboarding'] as $t)
                                    <option value="{{ $t }}" {{ request('type') == $t ? 'selected' : '' }}>{{ $t }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Classification</label>
                            <select name="sponsorship" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All</option>
                                <option value="Sponsored"     {{ request('sponsorship') == 'Sponsored'     ? 'selected' : '' }}>Sponsored</option>
                                <option value="Non-Sponsored" {{ request('sponsorship') == 'Non-Sponsored' ? 'selected' : '' }}>Regular</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title..."
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>
                    </div>
                </form>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                            {{ $trainings->total() }} TRAINING{{ $trainings->total() !== 1 ? 'S' : '' }} TOTAL
                        </p>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-gray-100 bg-gray-50">
                                    <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">#</th>
                                    <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Title</th>
                                    <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Type</th>
                                    <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Mode</th>
                                    <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Date</th>
                                    <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Participants</th>
                                    <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Total Cost</th>
                                    <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Status</th>
                                    <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse ($trainings as $training)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $trainings->firstItem() + $loop->index }}</td>
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-gray-900">{{ $training->training_title }}</span>
                                            @if ($training->category)
                                                <p class="text-xs text-gray-400 mt-0.5">{{ $training->category->name }}</p>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-gray-600 text-xs">{{ $training->type }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-xs">{{ $training->mode_of_training }}</td>
                                        <td class="px-6 py-4 text-gray-600 text-xs">{{ $training->training_date?->format('d M Y') ?? '—' }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $training->no_of_participants ?? '—' }}</td>
                                        <td class="px-6 py-4 text-gray-600">{{ $training->total_cost ? 'GHS ' . number_format($training->total_cost, 2) : '—' }}</td>
                                        <td class="px-6 py-4">
                                            @php
                                                $statusColor = match ($training->status) {
                                                    'Completed' => 'bg-emerald-100 text-emerald-700',
                                                    'Ongoing'   => 'bg-amber-100 text-amber-700',
                                                    default     => 'bg-blue-100 text-blue-700',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ $statusColor }}">{{ $training->status }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex items-center justify-end gap-1">
                                                <a href="{{ route('admin.trainings.show', $training) }}" class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="View">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                </a>
                                                <a href="{{ route('admin.trainings.edit', $training) }}" class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="Edit">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                </a>
                                                <form action="{{ route('admin.trainings.destroy', $training) }}" method="POST" x-data @submit.prevent="if (confirm('Delete this training?')) $el.submit()">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-20 text-center">
                                            <div class="flex flex-col items-center gap-3">
                                                <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                                                <p class="text-gray-400 text-sm font-semibold">No trainings found.</p>
                                                <a href="{{ route('admin.trainings.create') }}" class="text-[#8B0000] hover:text-[#5C0000] text-sm font-bold transition-colors uppercase tracking-wide">+ Add Training</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($trainings->hasPages())
                        <div class="px-6 py-4 border-t border-gray-100">{{ $trainings->appends(request()->except('page'))->links() }}</div>
                    @endif
                </div>

            </div>{{-- /trainings tab --}}


            {{-- ══════════════════════════════════════════════════════════════ --}}
            {{-- TAB: BUDGET OVERVIEW                                          --}}
            {{-- ══════════════════════════════════════════════════════════════ --}}
            <div x-show="activeTab === 'budget'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-6">

                <form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <input type="hidden" name="tab" value="budget">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Fiscal Year</label>
                            <select name="fiscal_year" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Years</option>
                                @foreach ($fiscalYears as $fy)
                                    <option value="{{ $fy }}" {{ request('fiscal_year') == $fy ? 'selected' : '' }}>{{ $fy }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Subsidiary</label>
                            <select name="budget_subsidiary" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Subsidiaries</option>
                                @foreach ($subsidiaries as $sub)
                                    <option value="{{ $sub->id }}" {{ request('budget_subsidiary') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Budget Code</label>
                            <input type="text" name="budget_code" value="{{ request('budget_code') }}" placeholder="Search code..."
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>
                    </div>
                </form>

                @php
                    $totalOpening     = $budgets->sum('opening_balance');
                    $totalCurrentYear = $budgets->sum('current_year_budget');
                    $totalBudget      = $budgets->sum('total_budget');
                    $totalOutstanding = $budgets->sum('outstanding_balance');
                @endphp

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Opening Balance</p>
                        <p class="text-xl font-black text-gray-900">GHS {{ number_format($totalOpening, 2) }}</p>
                        <p class="text-xs text-gray-400 mt-1">Carried forward</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Current Year Budget</p>
                        <p class="text-xl font-black text-indigo-600">GHS {{ number_format($totalCurrentYear, 2) }}</p>
                        <p class="text-xs text-gray-400 mt-1">Newly allocated</p>
                    </div>
                    <div class="bg-red-50 border border-red-100 rounded-2xl p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-red-700/70 mb-1">Outstanding</p>
                        <p class="text-xl font-black text-red-600">GHS {{ number_format($totalOutstanding, 2) }}</p>
                        <p class="text-xs text-red-400 mt-1">Amount yet to be paid</p>
                    </div>
                    <div class="bg-[#8B0000]/5 border border-[#8B0000]/10 rounded-2xl p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-[#8B0000]/70 mb-1">Total Budget</p>
                        <p class="text-xl font-black text-[#8B0000]">GHS {{ number_format($totalBudget, 2) }}</p>
                        <p class="text-xs text-[#8B0000]/50 mt-1">Opening + Current Year</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                            {{ $budgets->count() }} BUDGET RECORD{{ $budgets->count() !== 1 ? 'S' : '' }}
                        </p>
                    </div>
                    @if ($budgets->isEmpty())
                        <div class="p-16 text-center">
                            <svg class="w-12 h-12 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <p class="text-gray-400 text-sm font-semibold">No budget records found.</p>
                            <a href="{{ route('admin.training-budgets.create') }}" class="text-[#8B0000] hover:text-[#5C0000] text-sm font-bold transition-colors uppercase tracking-wide mt-2 inline-block">+ Add Budget</a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-gray-50">
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">#</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Subsidiary</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Fiscal Year</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Budget Code</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Opening Balance</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Current Year Budget</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Outstanding</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Total Budget</th>
                                        <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($budgets as $i => $budget)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $i + 1 }}</td>
                                            <td class="px-6 py-4 font-semibold text-gray-900">{{ $budget->subsidiary?->name ?? '—' }}</td>
                                            <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $budget->fiscal_year }}</span></td>
                                            <td class="px-6 py-4 font-mono text-xs text-gray-600">{{ $budget->budget_code ?? '—' }}</td>
                                            <td class="px-6 py-4 text-gray-700 text-xs font-semibold">GHS {{ number_format($budget->opening_balance, 2) }}</td>
                                            <td class="px-6 py-4 text-indigo-700 text-xs font-semibold">GHS {{ number_format($budget->current_year_budget, 2) }}</td>
                                            <td class="px-6 py-4 text-xs">
                                                @if ($budget->outstanding_balance > 0)
                                                    <span class="text-red-600 font-semibold">GHS {{ number_format($budget->outstanding_balance, 2) }}</span>
                                                @else
                                                    <span class="text-emerald-600 font-semibold">—</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 font-bold text-[#8B0000] text-xs">GHS {{ number_format($budget->total_budget, 2) }}</td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-end gap-1">
                                                    <a href="{{ route('admin.training-budgets.show', $budget) }}" class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="View">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    </a>
                                                    <a href="{{ route('admin.training-budgets.edit', $budget) }}" class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </a>
                                                    <form action="{{ route('admin.training-budgets.destroy', $budget) }}" method="POST" x-data @submit.prevent="if (confirm('Delete this budget record?')) $el.submit()">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

            </div>{{-- /budget tab --}}


            {{-- ══════════════════════════════════════════════════════════════ --}}
            {{-- TAB: PAYMENTS                                                 --}}
            {{-- ══════════════════════════════════════════════════════════════ --}}
            <div x-show="activeTab === 'payments'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-6">

                <form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <input type="hidden" name="tab" value="payments">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Status</label>
                            <select name="payment_status" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Statuses</option>
                                @foreach (['Pending', 'Partial', 'Paid'] as $s)
                                    <option value="{{ $s }}" {{ request('payment_status') == $s ? 'selected' : '' }}>{{ $s }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Subsidiary</label>
                            <select name="payment_subsidiary" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Subsidiaries</option>
                                @foreach ($subsidiaries as $sub)
                                    <option value="{{ $sub->id }}" {{ request('payment_subsidiary') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Fiscal Year</label>
                            <select name="payment_fiscal_year" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Years</option>
                                @foreach ($paymentFiscalYears as $fy)
                                    <option value="{{ $fy }}" {{ request('payment_fiscal_year') == $fy ? 'selected' : '' }}>{{ $fy }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Month</label>
                            <select name="payment_month" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Months</option>
                                @foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m)
                                    <option value="{{ $m }}" {{ request('payment_month') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>

                @php
                    $pmtDue         = $payments->sum('amount_due');
                    $pmtPaid        = $payments->sum('amount_paid');
                    $pmtOutstanding = $payments->sum('outstanding');
                @endphp

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Total Due</p>
                        <p class="text-xl font-black text-gray-900">GHS {{ number_format($pmtDue, 2) }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Total Paid</p>
                        <p class="text-xl font-black text-emerald-600">GHS {{ number_format($pmtPaid, 2) }}</p>
                    </div>
                    <div class="bg-red-50 border border-red-100 rounded-2xl p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-red-700/70 mb-1">Outstanding</p>
                        <p class="text-xl font-black text-red-600">GHS {{ number_format($pmtOutstanding, 2) }}</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Records</p>
                        <p class="text-xl font-black text-gray-900">{{ $payments->total() }}</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">{{ $payments->total() }} PAYMENT RECORD{{ $payments->total() !== 1 ? 'S' : '' }}</p>
                    </div>
                    @if ($payments->isEmpty())
                        <div class="p-16 text-center">
                            <svg class="w-12 h-12 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                            <p class="text-gray-400 text-sm font-semibold">No payment records found.</p>
                            <a href="{{ route('admin.training-payments.create') }}" class="text-[#8B0000] hover:text-[#5C0000] text-sm font-bold transition-colors uppercase tracking-wide mt-2 inline-block">+ Log Payment</a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-gray-50">
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">#</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Subsidiary</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Fiscal Year</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Month</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Amount Due</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Amount Paid</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Outstanding</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Payment Date</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Status</th>
                                        <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($payments as $payment)
                                        @php
                                            $pmtColor = match ($payment->status) {
                                                'Paid'    => 'bg-emerald-100 text-emerald-700',
                                                'Partial' => 'bg-amber-100 text-amber-700',
                                                default   => 'bg-gray-100 text-gray-600',
                                            };
                                        @endphp
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $payments->firstItem() + $loop->index }}</td>
                                            <td class="px-6 py-4 font-semibold text-gray-900 text-xs">{{ $payment->subsidiary?->name ?? '—' }}</td>
                                            <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $payment->fiscal_year }}</span></td>
                                            <td class="px-6 py-4 text-gray-600 text-xs">{{ $payment->month }}</td>
                                            <td class="px-6 py-4 text-gray-700 text-xs font-semibold">GHS {{ number_format($payment->amount_due, 2) }}</td>
                                            <td class="px-6 py-4 text-emerald-700 text-xs font-semibold">GHS {{ number_format($payment->amount_paid, 2) }}</td>
                                            <td class="px-6 py-4 text-xs">
                                                @if ($payment->outstanding > 0)
                                                    <span class="text-red-600 font-semibold">GHS {{ number_format($payment->outstanding, 2) }}</span>
                                                @else
                                                    <span class="text-gray-400">—</span>
                                                @endif
                                            </td>
                                            <td class="px-6 py-4 text-gray-600 text-xs">{{ $payment->payment_date?->format('d M Y') ?? '—' }}</td>
                                            <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ $pmtColor }}">{{ $payment->status }}</span></td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-end gap-1">
                                                    <a href="{{ route('admin.training-payments.show', $payment) }}" class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="View">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                    </a>
                                                    <a href="{{ route('admin.training-payments.edit', $payment) }}" class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </a>
                                                    <form action="{{ route('admin.training-payments.destroy', $payment) }}" method="POST" x-data @submit.prevent="if (confirm('Delete this payment record?')) $el.submit()">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($payments->hasPages())
                            <div class="px-6 py-4 border-t border-gray-100">{{ $payments->appends(request()->except('page'))->links() }}</div>
                        @endif
                    @endif
                </div>

            </div>{{-- /payments tab --}}


            {{-- ══════════════════════════════════════════════════════════════ --}}
            {{-- TAB: REVENUE                                                  --}}
            {{-- ══════════════════════════════════════════════════════════════ --}}
            <div x-show="activeTab === 'revenue'"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-1"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 class="space-y-6">

                <form method="GET" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <input type="hidden" name="tab" value="revenue">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Subsidiary</label>
                            <select name="revenue_subsidiary" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Subsidiaries</option>
                                @foreach ($subsidiaries as $sub)
                                    <option value="{{ $sub->id }}" {{ request('revenue_subsidiary') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Fiscal Year</label>
                            <select name="revenue_fiscal_year" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Years</option>
                                @foreach ($revenueFiscalYears as $fy)
                                    <option value="{{ $fy }}" {{ request('revenue_fiscal_year') == $fy ? 'selected' : '' }}>{{ $fy }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Month</label>
                            <select name="revenue_month" onchange="this.form.submit()" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">All Months</option>
                                @foreach (['January','February','March','April','May','June','July','August','September','October','November','December'] as $m)
                                    <option value="{{ $m }}" {{ request('revenue_month') == $m ? 'selected' : '' }}>{{ $m }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>

                @php
                    $totalRevenue  = $revenues->sum('revenue');
                    $revenueCount  = $revenues->count();
                    $avgRevenue    = $revenueCount > 0 ? $totalRevenue / $revenueCount : 0;
                    $topSubRevenue = $revenues->groupBy('subsidiary_id')->map(fn($g) => $g->sum('revenue'))->sortDesc()->first() ?? 0;
                @endphp

                <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="bg-[#8B0000]/5 border border-[#8B0000]/10 rounded-2xl p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-[#8B0000]/70 mb-1">Total Revenue</p>
                        <p class="text-xl font-black text-[#8B0000]">GHS {{ number_format($totalRevenue, 2) }}</p>
                        <p class="text-xs text-[#8B0000]/50 mt-1">Across all subsidiaries</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Records</p>
                        <p class="text-xl font-black text-gray-900">{{ $revenueCount }}</p>
                        <p class="text-xs text-gray-400 mt-1">Total entries</p>
                    </div>
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Average Revenue</p>
                        <p class="text-xl font-black text-indigo-600">GHS {{ number_format($avgRevenue, 2) }}</p>
                        <p class="text-xs text-gray-400 mt-1">Per record</p>
                    </div>
                    <div class="bg-emerald-50 border border-emerald-100 rounded-2xl p-5">
                        <p class="text-xs font-semibold uppercase tracking-widest text-emerald-700/70 mb-1">Top Subsidiary</p>
                        <p class="text-xl font-black text-emerald-600">GHS {{ number_format($topSubRevenue, 2) }}</p>
                        <p class="text-xs text-emerald-400 mt-1">Highest contributor</p>
                    </div>
                </div>

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">{{ $revenueCount }} REVENUE RECORD{{ $revenueCount !== 1 ? 'S' : '' }}</p>
                    </div>
                    @if ($revenues->isEmpty())
                        <div class="p-16 text-center">
                            <svg class="w-12 h-12 text-gray-200 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            <p class="text-gray-400 text-sm font-semibold">No revenue records found.</p>
                            <a href="{{ route('admin.revenues.create') }}" class="text-[#8B0000] hover:text-[#5C0000] text-sm font-bold transition-colors uppercase tracking-wide mt-2 inline-block">+ Add Revenue</a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="border-b border-gray-100 bg-gray-50">
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">#</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Subsidiary</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Fiscal Year</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Month</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Revenue</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Recorded By</th>
                                        <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Date Added</th>
                                        <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($revenues as $i => $revenue)
                                        <tr class="hover:bg-gray-50 transition-colors duration-150">
                                            <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $i + 1 }}</td>
                                            <td class="px-6 py-4 font-semibold text-gray-900 text-xs">{{ $revenue->subsidiary?->name ?? '—' }}</td>
                                            <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $revenue->fiscal_year }}</span></td>
                                            <td class="px-6 py-4 text-gray-600 text-xs">{{ $revenue->month }}</td>
                                            <td class="px-6 py-4 font-bold text-[#8B0000] text-xs">GHS {{ number_format($revenue->revenue, 2) }}</td>
                                            <td class="px-6 py-4 text-gray-500 text-xs">{{ $revenue->createdBy?->name ?? '—' }}</td>
                                            <td class="px-6 py-4 text-gray-500 text-xs">{{ $revenue->created_at?->format('d M Y') ?? '—' }}</td>
                                            <td class="px-6 py-4">
                                                <div class="flex items-center justify-end gap-1">
                                                    <a href="{{ route('admin.revenues.edit', $revenue) }}" class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="Edit">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                                    </a>
                                                    <form action="{{ route('admin.revenues.destroy', $revenue) }}" method="POST" x-data @submit.prevent="if (confirm('Delete this revenue record?')) $el.submit()">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @if ($revenues->hasPages())
                            <div class="px-6 py-4 border-t border-gray-100">{{ $revenues->appends(request()->except('page'))->links() }}</div>
                        @endif
                    @endif
                </div>

            </div>{{-- /revenue tab --}}

{{-- ══════════════════════════════════════════════════════════════ --}}
{{-- TAB: ROI                                                      --}}
{{-- ══════════════════════════════════════════════════════════════ --}}
<div x-show="activeTab === 'roi'"
     x-transition:enter="transition ease-out duration-200"
     x-transition:enter-start="opacity-0 translate-y-1"
     x-transition:enter-end="opacity-100 translate-y-0"
     class="space-y-6">

    {{-- ── ROI Master Filter ──────────────────────────────────── --}}
    <form method="GET" id="roiFilterForm" class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 space-y-4"
          x-data="{
              roiScope: '{{ request('view', 'entire_group') }}',
              year: '{{ request('year') }}',
              fromDate: '{{ request('from_date') }}',
              toDate: '{{ request('to_date') }}',
              applyYear() {
                  if (this.year) {
                      this.fromDate = this.year + '-01-01';
                      this.toDate   = this.year + '-12-31';
                      this.$refs.roiFilterForm.submit();
                  }
              },
              clearYear() {
                  this.year = '';
              }
          }"
          x-ref="roiFilterForm">
        <input type="hidden" name="tab"  value="roi">
        <input type="hidden" name="view" :value="roiScope">

        {{-- Row 1: Date range --}}
        <div>
            <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">Date Range <span class="text-[#8B0000]">*</span></p>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">Quick Select: Year</label>
                    <select name="year" x-model="year" @change="applyYear()"
                            class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        <option value="">— Choose a year —</option>
                        @foreach ($fiscalYears as $fy)
                            <option value="{{ $fy }}" {{ request('year') == $fy ? 'selected' : '' }}>{{ $fy }}</option>
                        @endforeach
                    </select>
                    <p class="text-[11px] text-gray-400 mt-1">Selecting a year applies Jan 1 – Dec 31 automatically.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">From Date</label>
                    <input type="date" name="from_date" x-model="fromDate" @input="clearYear()"
                           class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1.5">To Date</label>
                    <input type="date" name="to_date" x-model="toDate" @input="clearYear()"
                           class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                </div>
            </div>
        </div>

        {{-- Row 2: Scope selector + conditional pickers --}}
        <div class="flex flex-col sm:flex-row sm:items-end gap-4">

            <div class="flex-1">
                <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-3">View Scope</p>
                <div class="flex items-center gap-1 bg-gray-50 border border-gray-200 rounded-xl p-1 w-fit">
                    <button type="button"
                            @click="roiScope = 'entire_group'"
                            :class="roiScope === 'entire_group' ? 'bg-[#8B0000] text-white shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition-all">
                        Entire Group
                    </button>
                    <button type="button"
                            @click="roiScope = 'subsidiary'"
                            :class="roiScope === 'subsidiary' ? 'bg-[#8B0000] text-white shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition-all">
                        By Subsidiary
                    </button>
                    <button type="button"
                            @click="roiScope = 'company'"
                            :class="roiScope === 'company' ? 'bg-[#8B0000] text-white shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                            class="px-4 py-2 rounded-lg text-xs font-bold transition-all">
                        By Company
                    </button>
                </div>
            </div>

            <div x-show="roiScope === 'subsidiary'" x-transition class="flex-1">
                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Select Subsidiary</label>
                <select name="subsidiary_id" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                    <option value="">All Subsidiaries</option>
                    @foreach ($subsidiaries as $sub)
                        <option value="{{ $sub->id }}" {{ request('subsidiary_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                    @endforeach
                </select>
            </div>

            <div x-show="roiScope === 'company'" x-transition class="flex-1">
                <label class="block text-xs font-semibold text-gray-500 mb-1.5">Select Company</label>
                <select name="company_id" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                    <option value="">All Companies</option>
                    @foreach ($companies as $company)
                        <option value="{{ $company->id }}" {{ request('company_id') == $company->id ? 'selected' : '' }}>{{ $company->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L13 13.414V19a1 1 0 01-.553.894l-4 2A1 1 0 017 21v-7.586L3.293 6.707A1 1 0 013 6V4z"/></svg>
                    Apply Filters
                </button>
                @if ($hasDateRange || request()->hasAny(['subsidiary_id','company_id','view']))
                    <a href="{{ route('admin.trainings.index', ['tab' => 'roi']) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                        Clear
                    </a>
                @endif
            </div>
        </div>

        {{-- Active filter banner --}}
        @if ($hasDateRange)
            <div class="flex items-center gap-2 px-4 py-2.5 bg-[#8B0000]/5 border border-[#8B0000]/15 rounded-xl">
                <svg class="w-4 h-4 text-[#8B0000] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <p class="text-xs font-semibold text-[#8B0000]">
                    Showing ROI for
                    <span class="font-black">{{ $fromDate?->format('d M Y') }}</span>
                    →
                    <span class="font-black">{{ $toDate?->format('d M Y') }}</span>
                    &nbsp;·&nbsp;
                    <span class="font-black">{{ $summaryLabel }}</span>
                </p>
            </div>
        @endif
    </form>

    {{-- ── KPI Summary Cards ─────────────────────────────────── --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Training Investment</p>
            <p class="text-xl font-black text-gray-900">GHS {{ number_format($summaryTotalCost, 2) }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $summaryLabel }}</p>
        </div>
        <div class="bg-[#8B0000]/5 border border-[#8B0000]/10 rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-widest text-[#8B0000]/70 mb-1">Revenue Generated</p>
            <p class="text-xl font-black text-[#8B0000]">GHS {{ number_format($summaryTotalRevenue, 2) }}</p>
            <p class="text-xs text-[#8B0000]/50 mt-1">{{ $summaryLabel }}</p>
        </div>
        <div class="{{ ($summaryRoi ?? 0) >= 0 ? 'bg-emerald-50 border-emerald-100' : 'bg-red-50 border-red-100' }} border rounded-2xl p-5">
            <p class="text-xs font-semibold uppercase tracking-widest {{ ($summaryRoi ?? 0) >= 0 ? 'text-emerald-700/70' : 'text-red-700/70' }} mb-1">ROI</p>
            <p class="text-xl font-black {{ ($summaryRoi ?? 0) >= 0 ? 'text-emerald-600' : 'text-red-600' }}">
                {{ $summaryRoi !== null ? number_format($summaryRoi, 2) . '%' : '—' }}
            </p>
            <p class="text-xs {{ ($summaryRoi ?? 0) >= 0 ? 'text-emerald-400' : 'text-red-400' }} mt-1">(Revenue − Cost) ÷ Cost</p>
        </div>
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
            <p class="text-xs font-semibold uppercase tracking-widest text-gray-400 mb-1">Positive Periods</p>
            <p class="text-xl font-black text-gray-900">{{ $summaryPositivePeriods }} / {{ $summaryTotalPeriods }}</p>
            <p class="text-xs text-gray-400 mt-1">Quarters with ROI ≥ 0%</p>
        </div>
    </div>

    {{-- ── Quarterly Tables by active view ──────────────────── --}}
    @if ($activeView === 'entire_group')

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
                <p class="text-xs font-black uppercase tracking-widest text-gray-400">Entire Group — Quarterly ROI</p>
                <span class="text-xs text-gray-400">Revenue vs Training Investment</span>
            </div>
            @if ($roiByQuarter->isEmpty())
                <div class="p-16 text-center"><p class="text-gray-400 text-sm font-semibold">No data for the selected period.</p></div>
            @else
                @include('admin.training-roi._partials.quarterly-table', [
                    'rows'              => $roiByQuarter,
                    'grandTotalCost'    => $grandTotalCost,
                    'grandTotalRevenue' => $grandTotalRevenue,
                    'grandRoi'          => $grandRoi,
                ])
            @endif
        </div>

    @elseif ($activeView === 'subsidiary')

        @if ($subsidiaryTotals->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400">Subsidiary Summary</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Subsidiary</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Investment</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Revenue</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">ROI %</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Trainings</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Active Quarters</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($subsidiaryTotals as $st)
                                @php $pos = ($st->roi_percentage ?? 0) >= 0; @endphp
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 font-semibold text-gray-900 text-sm">{{ $st->subsidiary_name }}</td>
                                    <td class="px-6 py-4 text-right text-xs font-semibold text-gray-700">GHS {{ number_format($st->total_cost, 2) }}</td>
                                    <td class="px-6 py-4 text-right text-xs font-bold text-[#8B0000]">GHS {{ number_format($st->total_revenue, 2) }}</td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($st->roi_percentage !== null)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $pos ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                                {{ number_format($st->roi_percentage, 2) }}%
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right text-xs text-gray-600">{{ $st->training_count }}</td>
                                    <td class="px-6 py-4 text-right text-xs text-gray-600">{{ $st->months_active }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <p class="text-xs font-black uppercase tracking-widest text-gray-400">By Subsidiary — Quarterly ROI</p>
            </div>
            @if ($roiBySubsidiaryQuarter->isEmpty())
                <div class="p-16 text-center"><p class="text-gray-400 text-sm font-semibold">No subsidiary data for the selected period.</p></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Subsidiary</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Fiscal Year</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Quarter</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Months Covered</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Trainings</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Investment</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Revenue</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">ROI %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($roiBySubsidiaryQuarter as $row)
                                @php $pos = ($row->roi_percentage ?? 0) >= 0; @endphp
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 font-semibold text-gray-900 text-xs">{{ $row->subsidiary_name }}</td>
                                    <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $row->fiscal_year }}</span></td>
                                    <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-black bg-[#8B0000]/10 text-[#8B0000]">{{ $row->quarter_label }}</span></td>
                                    <td class="px-6 py-4 text-gray-500 text-xs">{{ $row->months }}</td>
                                    <td class="px-6 py-4 text-gray-600 text-xs">{{ $row->training_count ?: '—' }}</td>
                                    <td class="px-6 py-4 text-right text-gray-700 text-xs font-semibold">GHS {{ number_format($row->total_cost, 2) }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-xs text-[#8B0000]">GHS {{ number_format($row->total_revenue, 2) }}</td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($row->roi_percentage !== null)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $pos ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                                {{ number_format($row->roi_percentage, 2) }}%
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">No cost data</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-gray-200 bg-gray-50">
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-500">Totals</td>
                                <td class="px-6 py-4 text-right text-xs font-black text-gray-900">GHS {{ number_format($summaryTotalCost, 2) }}</td>
                                <td class="px-6 py-4 text-right text-xs font-black text-[#8B0000]">GHS {{ number_format($summaryTotalRevenue, 2) }}</td>
                                <td class="px-6 py-4 text-right">
                                    @if ($summaryRoi !== null)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black {{ $summaryRoi >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                            {{ number_format($summaryRoi, 2) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

    @elseif ($activeView === 'company')

        @if ($companyTotals->isNotEmpty())
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400">Company Summary</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Company</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Investment</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Revenue</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">ROI %</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Trainings</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Active Quarters</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($companyTotals as $ct)
                                @php $pos = ($ct->roi_percentage ?? 0) >= 0; @endphp
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 font-semibold text-gray-900 text-sm">{{ $ct->company_name }}</td>
                                    <td class="px-6 py-4 text-right text-xs font-semibold text-gray-700">GHS {{ number_format($ct->total_cost, 2) }}</td>
                                    <td class="px-6 py-4 text-right text-xs font-bold text-[#8B0000]">GHS {{ number_format($ct->total_revenue, 2) }}</td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($ct->roi_percentage !== null)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $pos ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                                {{ number_format($ct->roi_percentage, 2) }}%
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-right text-xs text-gray-600">{{ $ct->training_count }}</td>
                                    <td class="px-6 py-4 text-right text-xs text-gray-600">{{ $ct->months_active }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100">
                <p class="text-xs font-black uppercase tracking-widest text-gray-400">By Company — Quarterly ROI</p>
            </div>
            @if ($roiByCompanyQuarter->isEmpty())
                <div class="p-16 text-center"><p class="text-gray-400 text-sm font-semibold">No company data for the selected period.</p></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Company</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Fiscal Year</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Quarter</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Months Covered</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Trainings</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Investment</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Revenue</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">ROI %</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($roiByCompanyQuarter as $row)
                                @php $pos = ($row->roi_percentage ?? 0) >= 0; @endphp
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 font-semibold text-gray-900 text-xs">{{ $row->company_name }}</td>
                                    <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $row->fiscal_year }}</span></td>
                                    <td class="px-6 py-4"><span class="inline-flex items-center px-3 py-1 rounded-lg text-xs font-black bg-[#8B0000]/10 text-[#8B0000]">{{ $row->quarter_label }}</span></td>
                                    <td class="px-6 py-4 text-gray-500 text-xs">{{ $row->months }}</td>
                                    <td class="px-6 py-4 text-gray-600 text-xs">{{ $row->training_count ?: '—' }}</td>
                                    <td class="px-6 py-4 text-right text-gray-700 text-xs font-semibold">GHS {{ number_format($row->total_cost, 2) }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-xs text-[#8B0000]">GHS {{ number_format($row->total_revenue, 2) }}</td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($row->roi_percentage !== null)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold {{ $pos ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                                {{ number_format($row->roi_percentage, 2) }}%
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">No cost data</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="border-t-2 border-gray-200 bg-gray-50">
                            <tr>
                                <td colspan="5" class="px-6 py-4 text-xs font-black uppercase tracking-widests text-gray-500">Totals</td>
                                <td class="px-6 py-4 text-right text-xs font-black text-gray-900">GHS {{ number_format($summaryTotalCost, 2) }}</td>
                                <td class="px-6 py-4 text-right text-xs font-black text-[#8B0000]">GHS {{ number_format($summaryTotalRevenue, 2) }}</td>
                                <td class="px-6 py-4 text-right">
                                    @if ($summaryRoi !== null)
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-black {{ $summaryRoi >= 0 ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700' }}">
                                            {{ number_format($summaryRoi, 2) }}%
                                        </span>
                                    @else
                                        <span class="text-gray-400 text-xs">—</span>
                                    @endif
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

    @endif {{-- /activeView --}}

</div>{{-- /roi tab --}}

        </div>
    </main>

</body>
</html>