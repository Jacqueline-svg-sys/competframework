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

                {{-- Page Title --}}
                <div class="flex items-center justify-between mb-6">
                    <h1 class="text-2xl font-bold uppercase tracking-widest" style="color:#8B0000;">
                        Edit Post-Training Report
                    </h1>
                    <a href="{{ route('admin.training-reports.show', $trainingReport) }}"
                       class="px-5 py-2 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">
                        Cancel
                    </a>
                </div>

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
                      action="{{ route('admin.training-reports.update', $trainingReport) }}"
                      class="space-y-8">
                    @csrf
                    @method('PUT')

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 1 — HEADER (auto-fill)
                         This form edits a single existing report, so it keeps
                         one employee selector (used only to re-fill the name /
                         subsidiary / department fields below — e.g. if the
                         report was logged under the wrong person).
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="grid grid-cols-2">
                            <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                                 style="background:#8B0000;">Description</div>
                            <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                                 style="background:#8B0000;">Details</div>
                        </div>

                        {{-- Employee selector --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Select Employee:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <select class="w-full border-0 focus:ring-0 text-sm bg-transparent"
                                        @change="fetchEmployee($event.target.value)">
                                    <option value="">— Select to auto-fill —</option>
                                    @foreach ($employees as $emp)
                                        <option value="{{ $emp->id }}">
                                            {{ $emp->last_name }}, {{ $emp->first_name }}
                                            @if($emp->department) — {{ $emp->department->name }} @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Name --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Name:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <input type="text"
                                       name="participant_name"
                                       x-model="form.participant_name"
                                       class="w-full border-0 focus:ring-0 text-sm"
                                       required />
                            </div>
                        </div>

                        {{-- Subsidiary & Department --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Subsidiary &amp; Department:
                            </div>
                            <div class="px-4 py-2 bg-white grid grid-cols-2 gap-2">
                                <input type="text"
                                       name="subsidiary"
                                       x-model="form.subsidiary"
                                       placeholder="Subsidiary"
                                       class="w-full border-0 border-r border-gray-200 focus:ring-0 text-sm" />
                                <input type="text"
                                       name="department"
                                       x-model="form.department"
                                       placeholder="Department"
                                       class="w-full border-0 focus:ring-0 text-sm" />
                            </div>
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
                                        required>
                                    <option value="">— Select Training —</option>
                                    @foreach ($trainings as $t)
                                        <option value="{{ $t->id }}"
                                            {{ old('training_id', $trainingReport->training_id) == $t->id ? 'selected' : '' }}>
                                            {{ $t->training_title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Training Program (read-only auto-fill) --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Training Program:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <input type="text"
                                       x-model="form.training_program"
                                       class="w-full border-0 focus:ring-0 text-sm bg-gray-50"
                                       readonly />
                            </div>
                        </div>

                        {{-- Facilitator --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Facilitator:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <input type="text"
                                       x-model="form.facilitator"
                                       class="w-full border-0 focus:ring-0 text-sm bg-gray-50"
                                       readonly />
                            </div>
                        </div>

                        {{-- Date & Place --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Date &amp; Place:
                            </div>
                            <div class="px-4 py-2 bg-white grid grid-cols-2 gap-2">
                                <input type="text"
                                       x-model="form.training_date"
                                       class="w-full border-0 border-r border-gray-200 focus:ring-0 text-sm bg-gray-50"
                                       readonly />
                                <input type="text"
                                       x-model="form.training_place"
                                       class="w-full border-0 focus:ring-0 text-sm bg-gray-50"
                                       readonly />
                            </div>
                        </div>
                    </div>{{-- end Table 1 --}}

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 2 — KEY LESSONS LEARNT (5 entries, first 3 required)
                    ═══════════════════════════════════════════════════════ --}}
                    @php
                        $existingLessons = $trainingReport->lessons->keyBy(fn($l) => $l->sort_order - 1);
                    @endphp
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Key Lessons Learnt
                            <span class="text-xs font-normal opacity-75 ml-2">(first 3 entries required)</span>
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
                                          placeholder="Enter lesson {{ $i + 1 }}...{{ $i < 3 ? ' (required)' : ' (optional)' }}"
                                          {{ $i < 3 ? 'required' : '' }}>{{ old("lessons.{$i}", $existingLessons[$i]->lesson ?? '') }}</textarea>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 3 — ACTIONS TO UNDERTAKE (5 entries, first 3 required)
                    ═══════════════════════════════════════════════════════ --}}
                    @php
                        $existingActions = $trainingReport->actions->keyBy(fn($a) => $a->sort_order - 1);
                        $romanLabels = ['i', 'ii', 'iii', 'iv', 'v'];
                    @endphp
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Actions to Undertake
                            <span class="text-xs font-normal opacity-75 ml-2">(first 3 entries required)</span>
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
                                          placeholder="Enter action {{ $romanLabels[$i] }}...{{ $i < 3 ? ' (required)' : ' (optional)' }}"
                                          {{ $i < 3 ? 'required' : '' }}>{{ old("actions.{$i}", $existingActions[$i]->action ?? '') }}</textarea>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 4 — SUPPORT REQUIRED FROM LINE MANAGER (5 entries, first 3 required)
                    ═══════════════════════════════════════════════════════ --}}
                    @php
                        $existingSupport = $trainingReport->supportRequests->keyBy(fn($s) => $s->sort_order - 1);
                    @endphp
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Support Required from Line Manager
                            <span class="text-xs font-normal opacity-75 ml-2">(first 3 entries required)</span>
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
                                          placeholder="Enter support needed {{ $romanLabels[$i] }}...{{ $i < 3 ? ' (required)' : ' (optional)' }}"
                                          {{ $i < 3 ? 'required' : '' }}>{{ old("support.{$i}", $existingSupport[$i]->support_needed ?? '') }}</textarea>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    {{-- ══════════════════════════════════════════════════════
                         TABLE 5 — SIGNATURE
                    ═══════════════════════════════════════════════════════ --}}
                    <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                        <div class="px-4 py-3 font-bold text-white text-sm uppercase tracking-widest"
                             style="background:#8B0000;">
                            Signature
                        </div>

                        {{-- Employee selector to auto-fill signature name --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Select Employee:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <select class="w-full border-0 focus:ring-0 text-sm bg-transparent"
                                        @change="fetchSignatureName($event.target.value)">
                                    <option value="">— Select to auto-fill —</option>
                                    @foreach ($employees as $emp)
                                        <option value="{{ $emp->id }}">
                                            {{ $emp->last_name }}, {{ $emp->first_name }}
                                            @if($emp->department) — {{ $emp->department->name }} @endif
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        {{-- Name --}}
                        <div class="grid grid-cols-2 border-t border-gray-200">
                            <div class="px-4 py-3 font-semibold text-sm bg-gray-500 text-white flex items-center">
                                Name:
                            </div>
                            <div class="px-4 py-2 bg-white">
                                <input type="text"
                                       name="signature_name"
                                       x-model="form.signature_name"
                                       class="w-full border-0 focus:ring-0 text-sm"
                                       placeholder="Full name" />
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
                                       value="{{ old('signed_date', $trainingReport->signature?->signed_date?->format('Y-m-d')) }}"
                                       class="w-full border-0 focus:ring-0 text-sm" />
                            </div>
                        </div>
                    </div>

                    {{-- Submit --}}
                    <div class="flex justify-between pt-2">
                        <form method="POST"
                              action="{{ route('admin.training-reports.destroy', $trainingReport) }}"
                              onsubmit="return confirm('Delete this report? This cannot be undone.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-6 py-2 rounded-xl border border-red-300 text-red-600 text-sm hover:bg-red-50 transition">
                                Delete Report
                            </button>
                        </form>
                        <div class="flex gap-3">
                            <a href="{{ route('admin.training-reports.show', $trainingReport) }}"
                               class="px-6 py-2 rounded-xl border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">
                                Cancel
                            </a>
                            <button type="submit"
                                    class="px-8 py-2 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition"
                                    style="background:#8B0000;">
                                Save Changes
                            </button>
                        </div>
                    </div>

                </form>
            </div>

        </div>
    </main>

    <script>
    function trainingReportForm() {
        return {
            form: {
                participant_name: @json(old('participant_name', $trainingReport->participant_name)),
                subsidiary:       @json(old('subsidiary',       $trainingReport->subsidiary ?? '')),
                department:       @json(old('department',       $trainingReport->department ?? '')),
                training_program: @json($trainingReport->training?->training_title ?? ''),
                facilitator:      @json($trainingReport->training?->provider?->name ?? ''),
                training_date:    @json($trainingReport->training?->training_date?->format('Y-m-d') ?? ''),
                training_place:   @json($trainingReport->training?->training_place ?? ''),
                signature_name:   @json(old('signature_name', $trainingReport->signature?->signature_name ?? '')),
            },

            init() {
                // Data is already seeded above — nothing extra needed on load.
            },

            fetchEmployee(id) {
                if (!id) return;
                fetch(`/admin/training-reports/employee/${id}/details`)
                    .then(r => r.json())
                    .then(data => {
                        this.form.participant_name = data.participant_name;
                        this.form.subsidiary       = data.subsidiary;
                        this.form.department       = data.department;
                    });
            },

            fetchTraining(id) {
                if (!id) return;
                fetch(`/admin/training-reports/training/${id}/details`)
                    .then(r => r.json())
                    .then(data => {
                        this.form.training_program = data.training_program;
                        this.form.facilitator      = data.facilitator;
                        this.form.training_date    = data.training_date;
                        this.form.training_place   = data.training_place;
                    });
            },

            fetchSignatureName(id) {
                if (!id) return;
                fetch(`/admin/training-reports/employee/${id}/details`)
                    .then(r => r.json())
                    .then(data => {
                        this.form.signature_name = data.participant_name;
                    });
            },
        }
    }
    </script>

</body>
</html>