<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body
    class="bg-[#f5f5f7] min-h-screen flex overflow-hidden"
    x-data="{
        mobileMenu: false,
        profileMenu: false,
        sidebarOpen: false,
        activeTab: '{{ session('tab', 'details') }}',
        addModal: false,
        addSubsidiaryModal: false,
        addGroupModal: false,
        editModal: false,
        editData: {},
        filterSubsidiary: '',
        filterDepartment: '',
        filterAttendance: '',
        filterSearch: '',
    }"
>

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">

        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-6">

            {{-- ── Page Header ──────────────────────────────────── --}}
            <section class="flex items-center justify-between gap-4">

                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.trainings.index') }}"
                       class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Training Details</h1>
                        <p class="mt-1 text-sm font-medium text-gray-500">Viewing full record for this training.</p>
                    </div>
                </div>
                

                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.trainings.edit', $training) }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Training
                    </a>

                    <a href="{{ route('admin.trainings.export-single', $training) }}"
   class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
    </svg>
    Export
</a>

                    <form
                        action="{{ route('admin.trainings.destroy', $training) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this training? This action cannot be undone.')"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-white border border-red-200 text-red-600 px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-red-50 transition-all active:scale-95 shadow-sm">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            Delete
                        </button>
                    </form>
                </div>

            </section>

            {{-- ── Status Banner ─────────────────────────────────── --}}
            <div class="max-w-5xl bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                <div class="flex flex-wrap items-start justify-between gap-4">

                    <div class="flex-1 min-w-0">
                        <h2 class="text-xl font-bold text-gray-900 leading-snug">{{ $training->training_title }}</h2>

                        @php
                            $statusColors = [
                                'Upcoming'  => 'bg-blue-50 text-blue-700 border-blue-200',
                                'Ongoing'   => 'bg-amber-50 text-amber-700 border-amber-200',
                                'Completed' => 'bg-green-50 text-green-700 border-green-200',
                            ];
                            $statusDots = [
                                'Upcoming'  => 'bg-blue-500',
                                'Ongoing'   => 'bg-amber-500',
                                'Completed' => 'bg-green-500',
                            ];
                        @endphp

                        <div class="flex flex-wrap items-center gap-2 mt-3">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $statusColors[$training->status] ?? 'bg-gray-50 text-gray-600 border-gray-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $statusDots[$training->status] ?? 'bg-gray-400' }}"></span>
                                {{ $training->status }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                {{ $training->type }}
                            </span>
                            @if($training->sponsorship === 'Sponsored')
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-purple-50 text-purple-700 border border-purple-200">Sponsored</span>
                            @else
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-gray-50 text-gray-600 border border-gray-200">Regular</span>
                            @endif
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                {{ $training->mode_of_training }}
                            </span>
                        </div>
                    </div>

                    @if($training->hours)
                        <div class="flex-shrink-0 text-center bg-[#8B0000]/5 border border-[#8B0000]/10 rounded-2xl px-5 py-3">
                            <p class="text-2xl font-black text-[#8B0000]">{{ $training->hours }}</p>
                            <p class="mt-0.5 text-xs font-semibold uppercase tracking-wide text-gray-500">Hours</p>
                        </div>
                    @endif

                </div>
            </div>

            {{-- ── Tabs ──────────────────────────────────────────── --}}
            <div class="max-w-5xl">
                <div class="flex items-center gap-1 bg-white border border-gray-100 rounded-2xl p-1.5 shadow-sm w-fit">

                    <button
                        @click="activeTab = 'details'"
                        :class="activeTab === 'details'
                            ? 'bg-[#8B0000] text-white shadow-md shadow-[#8B0000]/20'
                            : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                        class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Details
                    </button>

                    <button
                        @click="activeTab = 'participants'"
                        :class="activeTab === 'participants'
                            ? 'bg-[#8B0000] text-white shadow-md shadow-[#8B0000]/20'
                            : 'text-gray-500 hover:text-gray-800 hover:bg-gray-50'"
                        class="flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold transition-all duration-200"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Participants
                        <span
                            class="ml-0.5 px-2 py-0.5 rounded-full text-[11px] font-bold"
                            :class="activeTab === 'participants' ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-600'"
                        >
                            {{ $training->participants->count() }}
                        </span>
                    </button>

                </div>
            </div>


            {{-- ════════════════════════════════════════════════════ --}}
            {{-- TAB: DETAILS                                         --}}
            {{-- ════════════════════════════════════════════════════ --}}
            <div
                x-show="activeTab === 'details'"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="max-w-5xl space-y-6"
            >

                @if(session('success'))
                    <div class="px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Training Information --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="mb-5 text-xs font-black uppercase tracking-widest text-gray-400">Training Information</h3>

                    @php
                        $infoFields = [
                            'Category'            => $training->category?->name ?? '—',
                            'Provider'            => $training->provider?->name ?? '—',
                            'Training Place'      => $training->training_place ?? '—',
                            'Mode of Training'    => $training->mode_of_training ?? '—',
                            'Start Date'          => $training->training_date
                                                        ? \Carbon\Carbon::parse($training->training_date)->format('d M Y')
                                                        : '—',
                            'End Date'            => $training->end_date
                                                        ? \Carbon\Carbon::parse($training->end_date)->format('d M Y')
                                                        : '—',
                            'Month'               => $training->month ?? '—',
                            'Fiscal Year'         => $training->fiscal_year ?? '—',
                            'Duration'            => $training->duration ?? '—',
                            'No. of Participants' => $training->no_of_participants
                                                        ? number_format($training->no_of_participants)
                                                        : '—',
                        ];
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-6">
                        @foreach($infoFields as $label => $value)
                            <div>
                                <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-gray-400">{{ $label }}</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Cost & Budget --}}
                @php
                    $hasDirectCosts   = $training->facilitator_cost || $training->other_direct_cost;
                    $hasIndirectCosts = $training->venue_cost
                                     || $training->travel_cost
                                     || $training->food_water_cost
                                     || $training->other_indirect_cost;
                @endphp

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
                    <h3 class="text-xs font-black uppercase tracking-widest text-gray-400">Cost & Budget</h3>

                    @if($hasDirectCosts)
                        <div>
                            <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-gray-400">Direct Costs</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                @foreach(['Facilitator' => $training->facilitator_cost, 'Other Direct' => $training->other_direct_cost] as $label => $amount)
                                    @if($amount)
                                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                                            <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">{{ $label }}</p>
                                            <p class="text-sm font-bold text-gray-900">GHS {{ number_format($amount, 2) }}</p>
                                        </div>
                                    @endif
                                @endforeach
                                @if($training->total_direct_cost)
                                    <div class="bg-gray-100 rounded-xl p-3 border border-gray-200">
                                        <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-widest text-gray-500">Total Direct</p>
                                        <p class="text-sm font-bold text-gray-900">GHS {{ number_format($training->total_direct_cost, 2) }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($hasIndirectCosts)
                        <div>
                            <p class="mb-3 text-xs font-semibold uppercase tracking-widest text-gray-400">Indirect Costs</p>
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                                @php
                                    $indirectCosts = [
                                        'Venue'          => $training->venue_cost,
                                        'Travel'         => $training->travel_cost,
                                        'Food & Water'   => $training->food_water_cost,
                                        'Other Indirect' => $training->other_indirect_cost,
                                    ];
                                @endphp
                                @foreach($indirectCosts as $label => $amount)
                                    @if($amount)
                                        <div class="bg-gray-50 rounded-xl p-3 border border-gray-100">
                                            <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-widest text-gray-400">{{ $label }}</p>
                                            <p class="text-sm font-bold text-gray-900">GHS {{ number_format($amount, 2) }}</p>
                                        </div>
                                    @endif
                                @endforeach
                                @if($training->total_indirect_cost)
                                    <div class="bg-gray-100 rounded-xl p-3 border border-gray-200">
                                        <p class="mb-0.5 text-[10px] font-semibold uppercase tracking-widest text-gray-500">Total Indirect</p>
                                        <p class="text-sm font-bold text-gray-900">GHS {{ number_format($training->total_indirect_cost, 2) }}</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 pt-2 border-t border-gray-100">
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
                            <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-gray-400">Budget Code</p>
                            <p class="text-lg font-bold text-gray-900 font-mono">{{ $training->budget_code ?? '—' }}</p>
                        </div>
                        <div class="bg-[#8B0000]/5 rounded-xl p-4 border border-[#8B0000]/10">
                            <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-[#8B0000]/70">Total Cost</p>
                            <p class="text-lg font-bold text-[#8B0000]">
                                {{ $training->total_cost !== null ? 'GHS ' . number_format($training->total_cost, 2) : '—' }}
                            </p>
                        </div>
                        <div class="bg-gray-50 rounded-xl p-4 border border-gray-100 border-l-4 border-l-[#8B0000]">
                            <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-gray-400">Cost Per Head</p>
                            <p class="text-lg font-bold text-[#8B0000]">
                                {{ $training->cost_per_head !== null ? 'GHS ' . number_format($training->cost_per_head, 2) : '—' }}
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Purpose & Notes --}}
                @if($training->purpose_objectives || $training->notes)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-5">

                        @if($training->purpose_objectives)
                            <div>
                                <h3 class="mb-2 text-xs font-black uppercase tracking-widest text-gray-400">Purpose / Objectives</h3>
                                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $training->purpose_objectives }}</p>
                            </div>
                        @endif

                        @if($training->notes)
                            <div class="{{ $training->purpose_objectives ? 'pt-4 border-t border-gray-100' : '' }}">
                                <h3 class="mb-2 text-xs font-black uppercase tracking-widest text-gray-400">Notes</h3>
                                <p class="text-sm text-gray-700 leading-relaxed whitespace-pre-line">{{ $training->notes }}</p>
                            </div>
                        @endif

                    </div>
                @endif

                {{-- Record Details --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <h3 class="mb-5 text-xs font-black uppercase tracking-widest text-gray-400">Record Details</h3>

                    @php
                        $recordFields = [
                            'Created By'   => $training->createdBy?->name ?? '—',
                            'Created At'   => $training->created_at?->format('d M Y, h:i A') ?? '—',
                            'Last Updated' => $training->updated_at?->format('d M Y, h:i A') ?? '—',
                        ];
                    @endphp

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-x-8 gap-y-4">
                        @foreach($recordFields as $label => $value)
                            <div>
                                <p class="mb-1 text-xs font-semibold uppercase tracking-widest text-gray-400">{{ $label }}</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $value }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>{{-- /details tab --}}


            {{-- ════════════════════════════════════════════════════ --}}
            {{-- TAB: PARTICIPANTS                                     --}}
            {{-- ════════════════════════════════════════════════════ --}}
            <div
                x-show="activeTab === 'participants'"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 translate-y-1"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="max-w-5xl space-y-6"
            >

                @if(session('success'))
                    <div class="px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm font-medium">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="px-4 py-3 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm font-medium">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Summary Cards --}}
                @php
                    $summary = [
                        'Total'     => $training->participants->count(),
                        'Confirmed' => $training->participants->where('attendance_status', 'Confirmed')->count(),
                        'Attended'  => $training->participants->where('attendance_status', 'Attended')->count(),
                        'Absent'    => $training->participants->where('attendance_status', 'Absent')->count(),
                        'Completed' => $training->participants->where('completion_status', 'Completed')->count(),
                        'Certified' => $training->participants->where('certificate_issued', true)->count(),
                    ];
                    $summaryColors = [
                        'Total'     => 'text-gray-900',
                        'Confirmed' => 'text-blue-600',
                        'Attended'  => 'text-green-600',
                        'Absent'    => 'text-red-600',
                        'Completed' => 'text-purple-600',
                        'Certified' => 'text-amber-600',
                    ];
                @endphp

               <div class="grid grid-cols-3 md:grid-cols-6 gap-4">
                    @foreach($summary as $label => $value)
                        <div class="bg-white rounded-2xl border border-gray-100 p-4 shadow-sm">
                            <p class="mb-1 text-xs font-semibold uppercase tracking-wide text-gray-400">{{ $label }}</p>
                            <p class="text-2xl font-black {{ $summaryColors[$label] }}">{{ $value }}</p>
                        </div>
                    @endforeach
                </div>

                {{-- ── Send Reminder ─────────────────────────────────────────── --}}
                @include('admin.trainings.partials.send-reminder', ['training' => $training])

                {{-- ── Participant List ─────────────────────────────────────── --}}
                <div
                    class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden"
                    x-data="{ selectedIds: [] }"
                >

                    {{-- Card header --}}
                    <div class="p-6 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                        <h2 class="text-xs font-black uppercase tracking-widest text-gray-500">Participant List</h2>

                        <div class="flex items-center gap-2 flex-wrap">

                            {{-- Delete Selected — appears only when ≥1 row is ticked --}}
                            <template x-if="selectedIds.length > 0">
                                <form
                                    action="{{ route('admin.trainings.participants.bulk-destroy', $training) }}"
                                    method="POST"
                                    x-ref="bulkForm"
                                    @submit.prevent="
                                        if (!confirm('Remove ' + selectedIds.length + ' selected participant(s)? This cannot be undone.')) return;
                                        $refs.bulkForm.submit();
                                    "
                                >
                                    @csrf
                                    @method('DELETE')
                                    <template x-for="id in selectedIds" :key="id">
                                        <input type="hidden" name="participant_ids[]" :value="id">
                                    </template>
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 bg-white border border-red-200 text-red-600 px-4 py-2 rounded-xl text-xs font-semibold hover:bg-red-50 transition-all active:scale-95 shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete Selected (<span x-text="selectedIds.length"></span>)
                                    </button>
                                </form>
                            </template>

                            {{-- Delete All — always visible when participants exist --}}
                            @if($training->participants->isNotEmpty())
                                <form
                                    action="{{ route('admin.trainings.participants.destroy-all', $training) }}"
                                    method="POST"
                                    onsubmit="return confirm('This will permanently remove ALL {{ $training->participants->count() }} participant(s) from this training. This cannot be undone. Continue?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex items-center gap-2 bg-white border border-red-300 text-red-700 px-4 py-2 rounded-xl text-xs font-semibold hover:bg-red-50 transition-all active:scale-95 shadow-sm">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        Delete All
                                    </button>
                                </form>
                            @endif

                            {{-- Add by Subsidiary --}}
                            <button
                                @click="addSubsidiaryModal = true"
                                class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-700 px-4 py-2 rounded-xl text-xs font-semibold hover:bg-gray-50 transition-all active:scale-95 shadow-sm"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                Add by Subsidiary
                            </button>

                            {{-- Add by Udemy Group --}}
                            <button
                                @click="addGroupModal = true"
                                class="inline-flex items-center gap-2 bg-white border border-indigo-200 text-indigo-700 px-4 py-2 rounded-xl text-xs font-semibold hover:bg-indigo-50 transition-all active:scale-95 shadow-sm"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Add by Udemy Group
                            </button>

                            {{-- Add Participants --}}
                            <button
                                @click="addModal = true"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-4 py-2 rounded-xl text-xs font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M12 5v14M5 12h14"/>
                                </svg>
                                Add Participants
                            </button>
                        </div>
                    </div>

                    {{-- Filter bar --}}
                    <div class="px-6 py-4 border-b border-gray-100 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                        <div class="relative">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                            </svg>
                            <input type="text" x-model="filterSearch" placeholder="Search name or title…"
                                   class="w-full pl-9 pr-4 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                        <select x-model="filterSubsidiary"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Subsidiaries</option>
                            @foreach($subsidiaries as $sub)
                                <option value="{{ $sub->name }}">{{ $sub->name }}</option>
                            @endforeach
                        </select>

                        <select x-model="filterDepartment"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Departments</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->name }}">{{ $dept->name }}</option>
                            @endforeach
                        </select>

                        <select x-model="filterAttendance"
                                class="w-full px-3 py-2 bg-gray-50 border border-gray-200 rounded-xl text-xs text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <option value="">All Attendance</option>
                            <option value="Nominated">Nominated</option>
                            <option value="Confirmed">Confirmed</option>
                            <option value="Attended">Attended</option>
                            <option value="Absent">Absent</option>
                        </select>
                    </div>

                    @if($training->participants->isEmpty())
                        <div class="p-12 text-center">
                            <svg class="w-12 h-12 mx-auto mb-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            <p class="text-sm font-medium text-gray-400">
                                No participants yet. Click <strong>Add Participants</strong> to get started.
                            </p>
                        </div>

                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead>
                                    <tr class="bg-gray-50 border-b border-gray-100">

                                        {{-- Master checkbox --}}
                                        <th class="px-4 py-3 w-10">
                                            <input
                                                type="checkbox"
                                                class="w-4 h-4 rounded accent-[#8B0000]"
                                                :checked="selectedIds.length === {{ $training->participants->count() }} && {{ $training->participants->count() }} > 0"
                                                :indeterminate="selectedIds.length > 0 && selectedIds.length < {{ $training->participants->count() }}"
                                                @change="
                                                    selectedIds = $event.target.checked
                                                        ? [{{ $training->participants->pluck('id')->join(',') }}]
                                                        : []
                                                "
                                            >
                                        </th>

                                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">#</th>
                                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Employee</th>
                                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Company</th>
                                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Subsidiary</th>
                                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Department</th>
                                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Attendance</th>
                                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Completion</th>
                                        <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Certificate</th>
                                        <th class="px-6 py-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @php
                                        $attendanceColors = [
                                            'Nominated' => 'bg-gray-100 text-gray-600',
                                            'Confirmed' => 'bg-blue-100 text-blue-700',
                                            'Attended'  => 'bg-green-100 text-green-700',
                                            'Absent'    => 'bg-red-100 text-red-600',
                                        ];
                                        $completionColors = [
                                            'Not Started' => 'bg-gray-100 text-gray-600',
                                            'In Progress' => 'bg-amber-100 text-amber-700',
                                            'Completed'   => 'bg-purple-100 text-purple-700',
                                            'Failed'      => 'bg-red-100 text-red-600',
                                        ];
                                    @endphp

                                    @foreach($training->participants as $i => $participant)
                                        <tr
                                            class="transition-colors"
                                            :class="selectedIds.includes({{ $participant->id }})
                                                ? 'bg-red-50/50'
                                                : 'hover:bg-gray-50/50'"
                                            x-show="
                                                (filterSearch === '' || '{{ strtolower($participant->employee->full_name . ' ' . ($participant->employee->job_title ?? '')) }}'.includes(filterSearch.toLowerCase())) &&
                                                (filterSubsidiary === '' || '{{ $participant->subsidiary?->name ?? '' }}' === filterSubsidiary) &&
                                                (filterDepartment === '' || '{{ $participant->department?->name ?? '' }}' === filterDepartment) &&
                                                (filterAttendance === '' || '{{ $participant->attendance_status }}' === filterAttendance)
                                            "
                                        >
                                            {{-- Row checkbox --}}
                                            <td class="px-4 py-4">
                                                <input
                                                    type="checkbox"
                                                    class="w-4 h-4 rounded accent-[#8B0000]"
                                                    :checked="selectedIds.includes({{ $participant->id }})"
                                                    @change="
                                                        selectedIds.includes({{ $participant->id }})
                                                            ? selectedIds = selectedIds.filter(i => i !== {{ $participant->id }})
                                                            : selectedIds.push({{ $participant->id }})
                                                    "
                                                >
                                            </td>

                                            <td class="px-6 py-4 font-medium text-gray-400">{{ $i + 1 }}</td>

                                            <td class="px-6 py-4">
                                                <div class="font-semibold text-gray-900">{{ $participant->employee->full_name }}</div>
                                                <div class="text-xs text-gray-400">{{ $participant->employee->job_title ?? '—' }}</div>
                                            </td>

                                            <td class="px-6 py-4 text-gray-600">{{ $participant->company?->name ?? '—' }}</td>
                                            <td class="px-6 py-4 text-gray-600">{{ $participant->subsidiary?->name ?? '—' }}</td>
                                            <td class="px-6 py-4 text-gray-600">{{ $participant->department?->name ?? '—' }}</td>

                                            <td class="px-6 py-4">
                                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $attendanceColors[$participant->attendance_status] ?? 'bg-gray-100 text-gray-600' }}">
                                                    {{ $participant->attendance_status }}
                                                </span>
                                            </td>

                                            <td class="px-6 py-4">
                                                <span class="px-2.5 py-1 rounded-lg text-xs font-semibold {{ $completionColors[$participant->completion_status] ?? 'bg-gray-100 text-gray-600' }}">
                                                    {{ $participant->completion_status }}
                                                </span>
                                            </td>

                                            <td class="px-6 py-4">
                                                @if($participant->certificate_issued)
                                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-amber-100 text-amber-700">Issued</span>
                                                @else
                                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-500">No</span>
                                                @endif
                                            </td>

                                            <td class="px-6 py-4 text-right">
                                                <div class="flex items-center justify-end gap-2">
                                                    <button
                                                        @click="
                                                            editData = {
                                                                id: {{ $participant->id }},
                                                                name: '{{ addslashes($participant->employee->full_name) }}',
                                                                company_id: '{{ $participant->company_id ?? '' }}',
                                                                subsidiary_id: '{{ $participant->subsidiary_id ?? '' }}',
                                                                department_id: '{{ $participant->department_id ?? '' }}',
                                                                attendance_status: '{{ $participant->attendance_status }}',
                                                                completion_status: '{{ $participant->completion_status }}',
                                                                certificate_issued: {{ $participant->certificate_issued ? 'true' : 'false' }},
                                                            };
                                                            editModal = true;
                                                        "
                                                        class="p-1.5 text-gray-400 hover:text-[#8B0000] hover:bg-[#8B0000]/5 rounded-lg transition-all"
                                                    >
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                        </svg>
                                                    </button>

                                                    <form
                                                        action="{{ route('admin.trainings.participants.destroy', [$training, $participant]) }}"
                                                        method="POST"
                                                        onsubmit="return confirm('Remove this participant?')"
                                                    >
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                                class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                                <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                            </svg>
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

                </div>{{-- /participant list card --}}

            </div>{{-- /participants tab --}}

        </div>{{-- /page content --}}
    </main>


    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: Add Individual Participants                           --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div
        x-show="addModal"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4"
        @keydown.escape.window="addModal = false"
    >
        <div @click.outside="addModal = false"
             class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[80vh] flex flex-col">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Add Participants</h2>
                    <p class="mt-0.5 text-xs text-gray-400">Select individual employees to add to this training.</p>
                </div>
                <button @click="addModal = false" class="p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.trainings.participants.store', $training) }}" method="POST"
                  class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <div class="p-6 overflow-y-auto flex-1 space-y-3" x-data="{ search: '' }">
                    <div class="relative mb-4">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                        </svg>
                        <input type="text" x-model="search" placeholder="Search by name, title, company…"
                               class="w-full pl-9 pr-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                    </div>

                    @if($employees->isEmpty())
                        <p class="py-8 text-sm text-center text-gray-400">All active employees have already been added.</p>
                    @else
                        @foreach($employees as $emp)
                            <label
                                x-show="search === '' || '{{ strtolower($emp->full_name . ' ' . ($emp->job_title ?? '') . ' ' . ($emp->company?->name ?? '') . ' ' . ($emp->subsidiary?->name ?? '') . ' ' . ($emp->department?->name ?? '')) }}'.includes(search.toLowerCase())"
                                class="flex items-center gap-3 p-3 border border-gray-100 rounded-xl hover:bg-gray-50 cursor-pointer transition-all"
                            >
                                <input type="checkbox" name="employee_ids[]" value="{{ $emp->id }}" class="w-4 h-4 rounded accent-[#8B0000]">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-gray-900">{{ $emp->full_name }}</p>
                                    <p class="text-xs text-gray-400 truncate">
                                        {{ $emp->job_title ?? 'No title' }}
                                        @if($emp->department) · {{ $emp->department->name }} @endif
                                        @if($emp->company) · {{ $emp->company->name }} @endif
                                        @if($emp->subsidiary) · {{ $emp->subsidiary->name }} @endif
                                    </p>
                                </div>
                            </label>
                        @endforeach
                    @endif
                </div>

                <div class="p-6 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" @click="addModal = false"
                            class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                        Cancel
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        Add Selected
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: Add All from Subsidiary                               --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div
        x-show="addSubsidiaryModal"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4"
        @keydown.escape.window="addSubsidiaryModal = false"
    >
        <div @click.outside="addSubsidiaryModal = false"
             class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Add All from Subsidiary</h2>
                    <p class="mt-0.5 text-xs text-gray-400">All employees in the selected subsidiary will be added at once.</p>
                </div>
                <button @click="addSubsidiaryModal = false" class="p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.trainings.participants.add-subsidiary', $training) }}" method="POST"
                  class="p-6 space-y-5">
                @csrf
                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">
                        Select Subsidiary <span class="text-red-500">*</span>
                    </label>
                    <select name="subsidiary_id" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                        <option value="">— Choose a subsidiary —</option>
                        <option value="groupwide">Group Wide (All Subsidiaries)</option>
                        @foreach($subsidiaries as $sub)
                            @if(strtolower($sub->name) !== 'groupwide')
                                <option value="{{ $sub->id }}">{{ $sub->name }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center gap-2 px-3 py-2 bg-blue-50 border border-blue-100 rounded-xl">
                        <div class="w-2 h-2 bg-blue-400 rounded-full shrink-0"></div>
                        <p class="text-xs font-medium text-blue-700"><strong>Group Wide</strong> adds every employee across all subsidiaries at once.</p>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-2 bg-amber-50 border border-amber-100 rounded-xl">
                        <div class="w-2 h-2 bg-amber-400 rounded-full shrink-0"></div>
                        <p class="text-xs font-medium text-amber-700">Employees already added to this training will be skipped automatically.</p>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="addSubsidiaryModal = false"
                            class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                        Cancel
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                        Add All Employees
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: Add All from Udemy Group                              --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div
        x-show="addGroupModal"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4"
        @keydown.escape.window="addGroupModal = false"
    >
        <div @click.outside="addGroupModal = false"
             class="bg-white rounded-2xl shadow-2xl w-full max-w-md">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Add All from Udemy Group</h2>
                    <p class="mt-0.5 text-xs text-gray-400">All employees in the selected group will be added at once.</p>
                </div>
                <button @click="addGroupModal = false" class="p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('admin.trainings.participants.add-by-group', $training) }}" method="POST"
                  class="p-6 space-y-5">
                @csrf
                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">
                        Select Udemy Group <span class="text-red-500">*</span>
                    </label>
                    <select name="user_category" required
                            class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-300 focus:border-indigo-400 transition-all">
                        <option value="">— Choose a group —</option>
                        <optgroup label="L&D Groups">
                            <option value="L&D Group 1">L&amp;D Group 1</option>
                            <option value="L&D Group 2">L&amp;D Group 2</option>
                        </optgroup>
                        <optgroup label="GIP Groups">
                            <option value="GIP Group 1">GIP Group 1</option>
                            <option value="GIP Group 2">GIP Group 2</option>
                        </optgroup>
                        <optgroup label="All Users">
                            <option value="All_Users">All Users</option>
                            <option value="All_Users_Without_GIPs">All Users - Without GIPs</option>
                            <option value="All_Udemy_Users">All Udemy Users</option>
                            <option value="All_Udemy_Users_Without_GIPs">All Udemy Users - Without GIPs</option>
                            <option value="All_Non_Udemy_Users">All Non-Udemy Users</option>
                        </optgroup>
                    </select>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center gap-2 px-3 py-2 bg-indigo-50 border border-indigo-100 rounded-xl">
                        <div class="w-2 h-2 bg-indigo-400 rounded-full shrink-0"></div>
                        <p class="text-xs font-medium text-indigo-700">Group 1, 2, 3 and GIP Groups add only employees tagged to that specific group.</p>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-2 bg-indigo-50 border border-indigo-100 rounded-xl">
                        <div class="w-2 h-2 bg-indigo-400 rounded-full shrink-0"></div>
                        <p class="text-xs font-medium text-indigo-700"><strong>All Users</strong> adds everyone. <strong>Without GIPs</strong> excludes GIP group members. <strong>Udemy</strong> options filter by Udemy licence status. N/A employees are always excluded.</p>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-2 bg-amber-50 border border-amber-100 rounded-xl">
                        <div class="w-2 h-2 bg-amber-400 rounded-full shrink-0"></div>
                        <p class="text-xs font-medium text-amber-700">Employees already in this training will be skipped automatically.</p>
                    </div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="addGroupModal = false"
                            class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                        Cancel
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-indigo-600 text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-indigo-600/20 hover:bg-indigo-700 transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>
                        Add Group
                    </button>
                </div>
            </form>
        </div>
    </div>


    {{-- ════════════════════════════════════════════════════════════ --}}
    {{-- MODAL: Edit Participant                                       --}}
    {{-- ════════════════════════════════════════════════════════════ --}}
    <div
        x-show="editModal"
        x-transition.opacity
        class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm p-4"
        @keydown.escape.window="editModal = false"
    >
        <div @click.outside="editModal = false"
             class="bg-white rounded-2xl shadow-2xl w-full max-w-lg max-h-[90vh] flex flex-col">
            <div class="flex items-center justify-between p-6 border-b border-gray-100">
                <div>
                    <h2 class="text-base font-bold text-gray-900">Edit Participant</h2>
                    <p class="mt-0.5 text-xs text-gray-400" x-text="editData.name"></p>
                </div>
                <button @click="editModal = false" class="p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form :action="`{{ url('admin/trainings/' . $training->id . '/participants') }}/${editData.id}`"
                  method="POST"
                  class="p-6 space-y-4 overflow-y-auto flex-1">
                @csrf
                @method('PUT')

                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">Company</label>
                    <select name="company_id" x-model="editData.company_id"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                        <option value="">— None —</option>
                        @foreach($companies as $company)
                            <option value="{{ $company->id }}">{{ $company->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">Subsidiary</label>
                    <select name="subsidiary_id" x-model="editData.subsidiary_id"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                        <option value="">— None —</option>
                        @foreach($subsidiaries as $subsidiary)
                            <option value="{{ $subsidiary->id }}">{{ $subsidiary->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">Department</label>
                    <select name="department_id" x-model="editData.department_id"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                        <option value="">— None —</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">Attendance Status</label>
                    <select name="attendance_status" x-model="editData.attendance_status"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                        @foreach(['Nominated', 'Confirmed', 'Attended', 'Absent'] as $status)
                            <option value="{{ $status }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-2 text-xs font-black uppercase tracking-widest text-gray-500">Completion Status</label>
                    <select name="completion_status" x-model="editData.completion_status"
                            class="w-full px-4 py-3 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all">
                        @foreach(['Not Started', 'In Progress', 'Completed', 'Failed'] as $status)
                            <option value="{{ $status }}">{{ $status }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="certificate_issued" value="0">
                    <input type="checkbox" id="cert_issued_modal" name="certificate_issued" value="1"
                           x-model="editData.certificate_issued"
                           class="w-4 h-4 rounded accent-[#8B0000]">
                    <label for="cert_issued_modal" class="text-sm font-semibold text-gray-700">Certificate Issued</label>
                </div>

                <div class="flex justify-end gap-3 pt-2">
                    <button type="button" @click="editModal = false"
                            class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                        Cancel
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>