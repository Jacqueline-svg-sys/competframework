<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">
    @include('components.nav')
    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>
        @include('components.header')
        <div class="p-4 lg:p-8 space-y-8">

            {{-- Page Header --}}
            <section class="flex items-center gap-4">
                <a href="{{ route('admin.training-evaluations.index') }}"
                   class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                </a>
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Evaluation</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">
                        Update evaluation for <span class="font-semibold">{{ $trainingEvaluation->training->training_title ?? 'Standalone Entry' }}</span>
                    </p>
                </div>
            </section>

            <div class="max-w-4xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 space-y-1">
                        @foreach($errors->all() as $error)
                            <p class="flex items-center gap-2">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                </svg>
                                {{ $error }}
                            </p>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('admin.training-evaluations.update', $trainingEvaluation) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    {{-- Header Fields --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">
                                Training <span class="text-gray-400 font-normal normal-case tracking-normal">(Optional)</span>
                            </label>
                            <select name="training_id"
                                    class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">Select Training</option>
                                @foreach($trainings as $training)
                                    <option value="{{ $training->id }}"
                                        {{ old('training_id', $trainingEvaluation->training_id) == $training->id ? 'selected' : '' }}>
                                        {{ $training->training_title }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Evaluation Date</label>
                            <input type="date" name="evaluation_date"
                                   value="{{ old('evaluation_date', $trainingEvaluation->evaluation_date?->format('Y-m-d')) }}"
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Training Location</label>
                            <input type="text" name="training_location"
                                   value="{{ old('training_location', $trainingEvaluation->training_location) }}"
                                   placeholder="e.g. Head Office, Accra"
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Name of Trainer(s)</label>
                            <input type="text" name="trainer_name"
                                   value="{{ old('trainer_name', $trainingEvaluation->trainer_name) }}"
                                   placeholder="e.g. John Doe"
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Your Name <span class="text-gray-400 font-normal normal-case tracking-normal">(Optional)</span></label>
                            <input type="text" name="evaluator_name"
                                   value="{{ old('evaluator_name', $trainingEvaluation->evaluator_name) }}"
                                   placeholder="Leave blank to stay anonymous"
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                    </div>

                    {{-- Questions --}}
                    <div class="space-y-6">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                            Satisfaction Scores <span class="font-normal normal-case tracking-normal text-gray-400">— 1 lowest, 10 highest</span>
                        </p>

                        @php
                            $scoreFields = [
                                'q1'  => ['field' => 'q1_objective_clarity',       'label' => 'The Objective of the Training was clearly defined'],
                                'q2'  => ['field' => 'q2_topic_relevance',         'label' => 'The topics covered were very relevant to me'],
                                'q3'  => ['field' => 'q3_content_organization',    'label' => 'The contents were organized and easy to follow'],
                                'q4'  => ['field' => 'q4_usefulness',              'label' => 'The training experience will be useful for my work'],
                                'q5'  => ['field' => 'q5_trainer_knowledge',       'label' => 'The trainer was very knowledgeable about the training topics'],
                                'q6'  => ['field' => 'q6_trainer_preparation',     'label' => 'The trainer was very well prepared'],
                                'q7'  => ['field' => 'q7_time_sufficiency',        'label' => 'The time allocated for the training was sufficient'],
                                'q8'  => ['field' => 'q8_room_comfort',            'label' => 'The training room was well organized and comfortable'],
                                'q9'  => ['field' => 'q9_recommendation',          'label' => 'I will recommend such training for every staff of LMI'],
                                'q10' => ['field' => 'q10_implementation_pledge',  'label' => 'I pledge to implement the knowledge gained from this training to improve my day to day work'],
                            ];
                        @endphp

                        @foreach($scoreFields as $key => $q)
                            <div class="border border-gray-100 rounded-2xl p-6 space-y-4">
                                <div class="flex items-start gap-3">
                                    <span class="flex-shrink-0 w-7 h-7 bg-[#8B0000]/10 text-[#8B0000] rounded-lg flex items-center justify-center text-xs font-black">
                                        {{ strtoupper($key) }}
                                    </span>
                                    <p class="text-sm font-semibold text-gray-800 pt-0.5">{{ $q['label'] }}</p>
                                </div>

                                @php $currentScore = old($q['field'], $trainingEvaluation->{$q['field']}); @endphp

                                <div class="flex flex-wrap gap-2" x-data="{ score: {{ $currentScore ?? 0 }} }">
                                    @for($i = 1; $i <= 10; $i++)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="{{ $q['field'] }}" value="{{ $i }}"
                                                   class="sr-only"
                                                   {{ $currentScore == $i ? 'checked' : '' }}
                                                   x-on:change="score = {{ $i }}" required>
                                            <span class="w-10 h-10 flex items-center justify-center rounded-xl text-sm font-bold border-2 transition-all cursor-pointer select-none"
                                                  :class="score === {{ $i }} ? 'bg-[#8B0000] border-[#8B0000] text-white' : 'border-gray-200 text-gray-500 hover:border-[#8B0000] hover:text-[#8B0000]'">
                                                {{ $i }}
                                            </span>
                                        </label>
                                    @endfor
                                </div>

                                <textarea name="{{ $key }}_comment" rows="2"
                                          placeholder="Comment (optional)..."
                                          class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">{{ old($key . '_comment', $trainingEvaluation->{$key . '_comment'}) }}</textarea>
                            </div>
                        @endforeach
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                            </svg>
                            Save Changes
                        </button>
                        <a href="{{ route('admin.training-evaluations.index') }}"
                           class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </main>
</body>
</html>