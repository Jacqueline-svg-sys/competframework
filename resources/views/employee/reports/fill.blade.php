@extends('employee.layouts.app')

@section('content')
    <div class="p-4 lg:p-8 space-y-6 max-w-4xl mx-auto">

        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold" style="color:#8B0000;">Fill Training Report</h1>
            <a href="{{ route('employee.reports.show', $trainingReport) }}" class="text-sm text-gray-500 hover:text-gray-700">
                &larr; Back to report
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-700 rounded-xl p-4">
                <ul class="list-disc list-inside text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-50 border border-green-300 text-green-700 rounded-xl p-4 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- ================================================
             HEADER - read-only, already filled
        ================================================= --}}
        <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
            <div class="grid grid-cols-2">
                <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">Description</div>
                <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">Details</div>
            </div>

            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Name:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->participant_name }}</div>
            </div>
            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Subsidiary &amp; Department:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->subsidiary }} - {{ $trainingReport->department }}</div>
            </div>
            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Training Program:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->training?->training_title }}</div>
            </div>
            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Facilitator:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">{{ $trainingReport->training?->provider?->name ?? '-' }}</div>
            </div>
            <div class="grid grid-cols-2 border-t border-gray-200">
                <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white">Date &amp; Place:</div>
                <div class="px-4 py-3 bg-gray-50 text-sm">
                    {{ $trainingReport->training?->training_date?->format('d M Y') ?? '-' }}
                    @if($trainingReport->training?->training_place) - {{ $trainingReport->training->training_place }} @endif
                </div>
            </div>
        </div>

        @php
            $lessons     = $trainingReport->lessons->keyBy('sort_order');
            $actions     = $trainingReport->actions->keyBy('sort_order');
            $supports    = $trainingReport->supportRequests->keyBy('sort_order');
            $romanLabels = ['', 'i', 'ii', 'iii', 'iv', 'v'];
        @endphp

        <form method="POST"
              id="reportFillForm"
              action="{{ route('employee.reports.fill.store', $trainingReport) }}">
            @csrf

            <div class="space-y-8">

                {{-- ================================================
                     LESSONS - editable if blank
                ================================================= --}}
                <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                    <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest flex items-center gap-2" style="background:#8B0000;">
                        <span>Key Lessons Learnt</span>
                        <span class="text-xs font-semibold tracking-wide normal-case opacity-80">(First 3 entries required)</span>
                    </div>
                    @foreach(range(1, 5) as $i)
                        @php $existing = $lessons->get($i); $isRequired = $i <= 3; @endphp
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $i }}.
                            </div>
                            <div class="col-span-11 px-4 py-2 bg-white">
                                @if($existing)
                                    <p class="text-sm py-1 text-gray-700">{{ $existing->lesson }}</p>
                                @else
                                    <textarea name="lessons[{{ $i }}]"
                                              rows="2"
                                              @if($isRequired) required @endif
                                              class="w-full border-0 focus:ring-0 text-sm resize-none placeholder:text-gray-400"
                                              placeholder="Enter lesson {{ $i }}...{{ $isRequired ? ' (required)' : ' (optional)' }}">{{ old("lessons.{$i}") }}</textarea>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ================================================
                     ACTIONS - editable if blank
                ================================================= --}}
                <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                    <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest flex items-center gap-2" style="background:#8B0000;">
                        <span>Actions to Undertake</span>
                        <span class="text-xs font-semibold tracking-wide normal-case opacity-80">(First 3 entries required)</span>
                    </div>
                    @foreach(range(1, 5) as $i)
                        @php $existing = $actions->get($i); $isRequired = $i <= 3; @endphp
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $romanLabels[$i] }}.
                            </div>
                            <div class="col-span-11 px-4 py-2 bg-white">
                                @if($existing)
                                    <p class="text-sm py-1 text-gray-700">{{ $existing->action }}</p>
                                @else
                                    <textarea name="actions[{{ $i }}]"
                                              rows="2"
                                              @if($isRequired) required @endif
                                              class="w-full border-0 focus:ring-0 text-sm resize-none placeholder:text-gray-400"
                                              placeholder="Enter action {{ $romanLabels[$i] }}...{{ $isRequired ? ' (required)' : ' (optional)' }}">{{ old("actions.{$i}") }}</textarea>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ================================================
                     SUPPORT REQUIRED - editable if blank
                ================================================= --}}
                <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                    <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest flex items-center gap-2" style="background:#8B0000;">
                        <span>Support Required from Line Manager</span>
                        <span class="text-xs font-semibold tracking-wide normal-case opacity-80">(First 3 entries required)</span>
                    </div>
                    @foreach(range(1, 5) as $i)
                        @php $existing = $supports->get($i); $isRequired = $i <= 3; @endphp
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $romanLabels[$i] }}.
                            </div>
                            <div class="col-span-11 px-4 py-2 bg-white">
                                @if($existing)
                                    <p class="text-sm py-1 text-gray-700">{{ $existing->support_needed }}</p>
                                @else
                                    <textarea name="support[{{ $i }}]"
                                              rows="2"
                                              @if($isRequired) required @endif
                                              class="w-full border-0 focus:ring-0 text-sm resize-none placeholder:text-gray-400"
                                              placeholder="Enter support needed {{ $romanLabels[$i] }}...{{ $isRequired ? ' (required)' : ' (optional)' }}">{{ old("support.{$i}") }}</textarea>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- ================================================
                     SIGNATURE - name locked, date always editable
                ================================================= --}}
                <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                    <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest" style="background:#8B0000;">
                        Signature
                    </div>

                    {{-- Name --}}
                    <div class="grid grid-cols-2 border-t border-gray-200">
                        <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">Name:</div>
                        <div class="px-4 py-2 bg-white flex items-center">
                            @if($trainingReport->signature?->signature_name)
                                <p class="text-sm py-1 text-gray-700">{{ $trainingReport->signature->signature_name }}</p>
                            @else
                                <input type="text"
                                       name="signature_name"
                                       value="{{ old('signature_name', $trainingReport->participant_name) }}"
                                       required
                                       class="w-full border-0 focus:ring-0 text-sm text-gray-800 bg-transparent outline-none placeholder:text-gray-400"
                                       placeholder="Enter your full name" />
                            @endif
                        </div>
                    </div>

                    {{-- Date Signed - always editable --}}
                    <div class="grid grid-cols-2 border-t border-gray-200">
                        <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">Date Signed:</div>
                        <div class="px-4 py-2 bg-white flex items-center">
                            <input type="date"
                                   name="signed_date"
                                   value="{{ old('signed_date', $trainingReport->signature?->signed_date?->format('Y-m-d')) }}"
                                   required
                                   class="block w-full border-0 focus:ring-0 text-sm text-gray-800 bg-transparent outline-none appearance-none" />
                        </div>
                    </div>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="px-8 py-2 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                            style="background:#8B0000;">
                        Save My Entries
                    </button>
                </div>

            </div>
        </form>

    </div>
@endsection