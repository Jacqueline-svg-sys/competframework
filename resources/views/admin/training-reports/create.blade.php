<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <div class="max-w-4xl mx-auto w-full"
                 x-data="trainingReportForm()"
                 x-init="init()">

                @php
                    // TODO: adjust this to match your app's real admin/role check
                    $isAdmin = auth()->user()?->isAdmin() ?? false;
                @endphp

                <h1 class="text-2xl font-bold text-center uppercase tracking-widest mb-6"
                    style="color:#8B0000;">
                    Post-Training Report
                </h1>

                @if ($errors->any())
                    <div class="bg-red-50 border border-red-300 text-red-700 rounded-xl p-4 mb-6">
                        <ul class="list-disc list-inside text-sm space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('admin.training-reports.store') }}"
                      class="space-y-8">
                    @csrf

                    {{-- ══════════════════════════════════════════════════════
                         PARTICIPANTS — select one or more employees.
                         One TrainingReport row will be created per employee,
                         each sharing the lessons/actions/support/signature
                         entered below.
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest flex items-center justify-between"
                             style="background:#8B0000;">
                            <span>Participants</span>
                            <span class="text-xs font-normal opacity-75">
                                Select one or more — a report is created for each
                            </span>
                        </div>

                        <div class="p-3 bg-white">
                            <input type="text"
                                   x-model="employeeFilter"
                                   placeholder="Filter employees…"
                                   class="w-full mb-3 px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]" />

                            <div class="border border-gray-200 rounded-xl max-h-64 overflow-y-auto p-2 space-y-1">
                                @foreach ($employees as $employee)
                                    <label class="flex items-center gap-2 px-2 py-1.5 rounded-lg hover:bg-gray-50 text-sm cursor-pointer"
                                           x-show="matchesFilter(@js($employee->last_name . ' ' . $employee->first_name . ' ' . ($employee->department?->name ?? '')))">
                                        <input type="checkbox"
                                               name="employee_ids[]"
                                               value="{{ $employee->id }}"
                                               {{ in_array($employee->id, old('employee_ids', [])) ? 'checked' : '' }}
                                               class="rounded border-gray-300 text-[#8B0000] focus:ring-[#8B0000]/30">
                                        <span>
                                            {{ $employee->last_name }}, {{ $employee->first_name }}
                                            <span class="text-gray-400 text-xs">
                                                — {{ $employee->department?->name ?? '—' }}
                                            </span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            @error('employee_ids')
                                <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                            @enderror
                            @error('employee_ids.*')
                                <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 1 — HEADER (auto-fill)
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                                 style="background:#8B0000;">Description</div>
                            <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                                 style="background:#8B0000;">Details</div>
                        </div>

                        {{-- Training selector --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Select Training:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <select name="training_id"
                                        class="w-full border-0 focus:ring-0 text-sm bg-transparent"
                                        @change="fetchTraining($event.target.value)"
                                        @if(!$isAdmin) required @endif>
                                    <option value="">— Select Training —</option>
                                    @foreach ($trainings as $t)
                                        <option value="{{ $t->id }}"
                                            {{ old('training_id') == $t->id ? 'selected' : '' }}>
                                            {{ $t->training_title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Training Program (read-only, auto-filled) --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Training Program:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <input type="text"
                                       x-model="form.training_program"
                                       class="w-full border-0 focus:ring-0 text-sm bg-gray-50"
                                       placeholder="Auto-filled on training select"
                                       readonly />
                            </div>
                        </div>

                        {{-- Facilitator (read-only, auto-filled) --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Facilitator:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <input type="text"
                                       x-model="form.facilitator"
                                       class="w-full border-0 focus:ring-0 text-sm bg-gray-50"
                                       placeholder="Auto-filled on training select"
                                       readonly />
                            </div>
                        </div>

                        {{-- Date & Place (read-only, auto-filled) --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Date &amp; Place:
                            </div>
                            <div class="px-4 py-2 bg-white grid grid-cols-2 gap-2">
                                <input type="text"
                                       x-model="form.training_date"
                                       class="w-full border-0 border-r border-gray-200 focus:ring-0 text-sm bg-gray-50"
                                       placeholder="Date"
                                       readonly />
                                <input type="text"
                                       x-model="form.training_place"
                                       class="w-full border-0 focus:ring-0 text-sm bg-gray-50"
                                       placeholder="Place"
                                       readonly />
                            </div>
                        </div>
                    </div>{{-- end Table 1 --}}

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 2 — KEY LESSONS LEARNT
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Key Lessons Learnt
                            <span class="text-xs font-normal opacity-75 ml-2">
                                {{ $isAdmin ? '(optional for admins)' : '(first 3 entries required)' }}
                            </span>
                        </div>
                        @foreach(range(0, 4) as $i)
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $i + 1 }}.
                            </div>
                            <div class="col-span-11 px-4 py-2 bg-white">
                                <textarea name="lessons[{{ $i }}]"
                                          rows="2"
                                          class="w-full border-0 focus:ring-0 text-sm resize-none"
                                          placeholder="Enter lesson {{ $i + 1 }}...{{ (!$isAdmin && $i < 3) ? ' (required)' : ' (optional)' }}"
                                          @if(!$isAdmin && $i < 3) required @endif>{{ old("lessons.{$i}") }}</textarea>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 3 — ACTIONS TO UNDERTAKE
                    ═══════════════════════════════════════════════════════ --}}
                    @php $romanLabels = ['i', 'ii', 'iii', 'iv', 'v']; @endphp
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Actions to Undertake
                            <span class="text-xs font-normal opacity-75 ml-2">
                                {{ $isAdmin ? '(optional for admins)' : '(first 3 entries required)' }}
                            </span>
                        </div>
                        @foreach(range(0, 4) as $i)
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $romanLabels[$i] }}.
                            </div>
                            <div class="col-span-11 px-4 py-2 bg-white">
                                <textarea name="actions[{{ $i }}]"
                                          rows="2"
                                          class="w-full border-0 focus:ring-0 text-sm resize-none"
                                          placeholder="Enter action {{ $romanLabels[$i] }}...{{ (!$isAdmin && $i < 3) ? ' (required)' : ' (optional)' }}"
                                          @if(!$isAdmin && $i < 3) required @endif>{{ old("actions.{$i}") }}</textarea>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 4 — SUPPORT REQUIRED FROM LINE MANAGER
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Support Required from Line Manager
                            <span class="text-xs font-normal opacity-75 ml-2">
                                {{ $isAdmin ? '(optional for admins)' : '(first 3 entries required)' }}
                            </span>
                        </div>
                        @foreach(range(0, 4) as $i)
                        <div class="grid grid-cols-12 border-t border-gray-200">
                            <div class="col-span-1 px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center justify-center">
                                {{ $romanLabels[$i] }}.
                            </div>
                            <div class="col-span-11 px-4 py-2 bg-white">
                                <textarea name="support[{{ $i }}]"
                                          rows="2"
                                          class="w-full border-0 focus:ring-0 text-sm resize-none"
                                          placeholder="Enter support needed {{ $romanLabels[$i] }}...{{ (!$isAdmin && $i < 3) ? ' (required)' : ' (optional)' }}"
                                          @if(!$isAdmin && $i < 3) required @endif>{{ old("support.{$i}") }}</textarea>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 5 — SIGNATURE
                         Applied the same to every generated report, so it's
                         entered manually rather than auto-filled from a
                         single employee.
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Signature
                        </div>

                        {{-- Name --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Name:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <input type="text"
                                       name="signature_name"
                                       value="{{ old('signature_name') }}"
                                       class="w-full border-0 focus:ring-0 text-sm"
                                       placeholder="Enter signee name" />
                            </div>
                        </div>

                        {{-- Date Signed --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Date Signed:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <input type="date"
                                       name="signed_date"
                                       value="{{ old('signed_date', now()->format('Y-m-d')) }}"
                                       class="w-full border-0 focus:ring-0 text-sm" />
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="flex justify-end gap-3 pt-2">
                        <a href="{{ route('admin.training-reports.index') }}"
                           class="px-6 py-2 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit"
                                class="px-8 py-2 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                style="background:#8B0000;">
                            Submit Report
                        </button>
                    </div>

                </form>
            </div>

        </div>
    </main>

    <script>
    function trainingReportForm() {
        return {
            form: {
                training_program: '',
                facilitator:      '',
                training_date:    '',
                training_place:   '',
            },

            employeeFilter: '',

            init() {
                // Nothing to restore for training fields on validation failure —
                // they're re-fetched once the person re-picks the training.
            },

            matchesFilter(haystack) {
                if (!this.employeeFilter) return true;
                return haystack.toLowerCase().includes(this.employeeFilter.toLowerCase());
            },

            fetchTraining(id) {
                if (!id) {
                    this.form.training_program = '';
                    this.form.facilitator      = '';
                    this.form.training_date    = '';
                    this.form.training_place   = '';
                    return;
                }
                fetch(`/admin/training-reports/training/${id}/details`)
                    .then(r => r.json())
                    .then(data => {
                        this.form.training_program = data.training_program;
                        this.form.facilitator      = data.facilitator;
                        this.form.training_date    = data.training_date;
                        this.form.training_place   = data.training_place;
                    });
            },
        }
    }
    </script>

</body>
</html>