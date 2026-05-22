<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        <div class="p-4 lg:p-8 space-y-8 max-w-4xl mx-auto w-full">

            {{-- Page Header --}}
            <section>
                <h1 class="text-2xl lg:text-3xl font-bold text-gray-900">AI Course Recommendations</h1>
                <p class="text-gray-500 mt-1">Select an employee and describe their competency gaps to get personalised course suggestions.</p>
            </section>

            {{-- Form Card --}}
            <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl space-y-5">

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Select Employee</label>
                    <select id="employee_id"
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all">
                        <option value="">— Select an employee —</option>
                        @foreach($employees as $employee)
                            <option value="{{ $employee->id }}">
                                {{ $employee->full_name }} — {{ $employee->job_title ?? 'No Title' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2">Competency Gaps / Notes <span class="text-gray-300 font-normal normal-case">(optional)</span></label>
                    <textarea id="notes"
                              rows="4"
                              placeholder="e.g. Struggles with leadership communication and project planning. Needs improvement in data analysis."
                              class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all resize-none"></textarea>
                </div>

                <button id="recommendBtn"
                        onclick="getCourses()"
                        class="inline-flex items-center gap-2 bg-[#8B0000] hover:bg-[#5C0000] text-white text-sm font-semibold px-6 py-3 rounded-xl shadow-lg shadow-[#8B0000]/20 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    <span id="btnText">Generate Recommendations</span>
                </button>
            </div>

            {{-- Loading State --}}
            <div id="loadingState" class="hidden text-center py-12">
                <div class="inline-flex flex-col items-center gap-4">
                    <div class="w-12 h-12 border-4 border-[#8B0000]/20 border-t-[#8B0000] rounded-full animate-spin"></div>
                    <p class="text-sm text-gray-500 font-medium">Generating course recommendations with AI...</p>
                </div>
            </div>

            {{-- Error State --}}
            <div id="errorState" class="hidden glass-panel border-l-4 border-red-500 px-6 py-4 rounded-2xl">
                <p class="text-sm font-semibold text-red-700" id="errorMessage">Something went wrong. Please try again.</p>
            </div>

            {{-- Results --}}
            <div id="resultsSection" class="hidden space-y-4">

                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Recommended Courses</h2>
                        <p class="text-sm text-gray-400 mt-0.5">for <span id="employeeName" class="font-semibold text-[#8B0000]"></span></p>
                    </div>
                    <button onclick="clearResults()"
                            class="text-xs text-gray-400 hover:text-gray-600 transition-colors font-medium">
                        ✕ Clear
                    </button>
                </div>

                <div id="coursesList" class="space-y-4"></div>

            </div>

        </div>
    </main>

    <script>
        const difficultyColors = {
            beginner:     'bg-green-100 text-green-700',
            intermediate: 'bg-yellow-100 text-yellow-700',
            advanced:     'bg-red-100 text-red-700',
        };

        async function getCourses() {
            const employeeId = document.getElementById('employee_id').value;
            const notes      = document.getElementById('notes').value;
            const btn        = document.getElementById('recommendBtn');
            const btnText    = document.getElementById('btnText');

            if (!employeeId) {
                showError('Please select an employee first.');
                return;
            }

            // UI: loading
            btn.disabled = true;
            btnText.textContent = 'Generating...';
            document.getElementById('loadingState').classList.remove('hidden');
            document.getElementById('resultsSection').classList.add('hidden');
            document.getElementById('errorState').classList.add('hidden');

            try {
                const res = await fetch('{{ route('manager.course-recommendations.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept':       'application/json',
                    },
                    body: JSON.stringify({ employee_id: employeeId, notes }),
                });

                if (!res.ok) {
                    const err = await res.json();
                    throw new Error(err.message ?? 'Server error. Please try again.');
                }

                const data = await res.json();
                renderCourses(data);

            } catch (e) {
                showError(e.message);
            } finally {
                btn.disabled = false;
                btnText.textContent = 'Generate Recommendations';
                document.getElementById('loadingState').classList.add('hidden');
            }
        }

        function renderCourses(data) {
            document.getElementById('employeeName').textContent = data.employee;

            const list    = document.getElementById('coursesList');
            list.innerHTML = '';

            if (!data.courses || data.courses.length === 0) {
                list.innerHTML = '<p class="text-sm text-gray-400 text-center py-6">No courses returned. Try adding more specific notes.</p>';
            } else {
                data.courses.forEach((course, i) => {
                    const difficulty = (course.difficulty ?? '').toLowerCase();
                    const badgeClass = difficultyColors[difficulty] ?? 'bg-gray-100 text-gray-600';

                    list.innerHTML += `
                        <div class="glass-panel rounded-2xl p-5 border border-white/50 shadow-md space-y-3 animate-fade-in">
                            <div class="flex items-start justify-between gap-3 flex-wrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-xl bg-[#8B0000]/10 text-[#8B0000] flex items-center justify-center font-bold text-sm shrink-0">
                                        ${i + 1}
                                    </div>
                                    <h3 class="font-bold text-gray-900 text-base">${course.title ?? '—'}</h3>
                                </div>
                                <div class="flex items-center gap-2 shrink-0">
                                    ${difficulty ? `<span class="text-xs font-semibold px-2.5 py-1 rounded-full ${badgeClass}">${course.difficulty}</span>` : ''}
                                    ${course.duration ? `<span class="text-xs text-gray-400 font-medium">⏱ ${course.duration}</span>` : ''}
                                </div>
                            </div>

                            ${course.description ? `
                                <p class="text-sm text-gray-600 leading-relaxed">${course.description}</p>
                            ` : ''}

                            ${course.reason ? `
                                <div class="flex items-start gap-2 bg-amber-50 border border-amber-200 rounded-xl px-4 py-2.5 text-sm text-amber-800">
                                    <span class="shrink-0">📌</span>
                                    <span><span class="font-semibold">Why this course:</span> ${course.reason}</span>
                                </div>
                            ` : ''}
                        </div>
                    `;
                });
            }

            document.getElementById('resultsSection').classList.remove('hidden');
            document.getElementById('resultsSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function showError(message) {
            document.getElementById('errorMessage').textContent = message;
            document.getElementById('errorState').classList.remove('hidden');
            document.getElementById('loadingState').classList.add('hidden');
        }

        function clearResults() {
            document.getElementById('resultsSection').classList.add('hidden');
            document.getElementById('coursesList').innerHTML = '';
            document.getElementById('errorState').classList.add('hidden');
        }
    </script>

    <style>
        @keyframes fade-in {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-in { animation: fade-in 0.3s ease both; }
    </style>

</body>
</html>