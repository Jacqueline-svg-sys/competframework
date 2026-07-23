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
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.training-evaluations.index') }}"
                       class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Evaluation Detail</h1>
                        <p class="text-gray-500 mt-1 text-sm font-medium">
                            {{ $trainingEvaluation->training->training_title ?? '—' }}
                        </p>
                    </div>
                </div>
                <a href="{{ route('admin.training-evaluations.edit', $trainingEvaluation) }}"
                   class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit
                </a>
            </section>

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Training Title</p>
                    <p class="text-sm font-bold text-gray-800">{{ $trainingEvaluation->training->training_title ?? '—' }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Training Location</p>
                    <p class="text-sm font-bold text-gray-800">{{ $trainingEvaluation->training_location ?? '—' }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Trainer(s)</p>
                    <p class="text-sm font-bold text-gray-800">{{ $trainingEvaluation->trainingProvider->name ?? '—' }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Evaluator</p>
                    <p class="text-sm font-bold text-gray-800">{{ $trainingEvaluation->evaluator_name ?? '—' }}</p>
                </div>
                <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400 mb-1">Evaluation Date</p>
                    <p class="text-sm font-bold text-gray-800">
                        {{ $trainingEvaluation->evaluation_date?->format('d M Y') ?? '—' }}
                    </p>
                </div>
                <div class="rounded-2xl border shadow-sm p-5
                    {{ $trainingEvaluation->average_score >= 7 ? 'bg-green-50 border-green-200' :
                       ($trainingEvaluation->average_score >= 4 ? 'bg-yellow-50 border-yellow-200' : 'bg-red-50 border-red-200') }}">
                    <p class="text-xs font-black uppercase tracking-widest mb-1
                        {{ $trainingEvaluation->average_score >= 7 ? 'text-green-600' :
                           ($trainingEvaluation->average_score >= 4 ? 'text-yellow-600' : 'text-red-600') }}">
                        Average Score
                    </p>
                    <p class="text-2xl font-bold
                        {{ $trainingEvaluation->average_score >= 7 ? 'text-green-700' :
                           ($trainingEvaluation->average_score >= 4 ? 'text-yellow-700' : 'text-red-700') }}">
                        {{ $trainingEvaluation->average_score ?? '—' }} / 10
                    </p>
                </div>
            </div>

            {{-- Question Scores --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 space-y-6">
                <p class="text-xs font-black uppercase tracking-widest text-gray-400">Scores &amp; Comments</p>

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
                    @php $score = $trainingEvaluation->{$q['field']}; @endphp
                    <div class="border border-gray-100 rounded-2xl p-6 space-y-3">
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-start gap-3">
                                <span class="flex-shrink-0 w-7 h-7 bg-[#8B0000]/10 text-[#8B0000] rounded-lg flex items-center justify-center text-xs font-black">
                                    {{ strtoupper($key) }}
                                </span>
                                <p class="text-sm font-semibold text-gray-800 pt-0.5">{{ $q['label'] }}</p>
                            </div>
                            <span class="flex-shrink-0 inline-flex items-center px-3 py-1 rounded-xl text-sm font-black
                                {{ $score >= 7 ? 'bg-green-100 text-green-700' :
                                   ($score >= 4 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $score ?? '—' }} / 10
                            </span>
                        </div>

                        {{-- Score bar --}}
                        @if($score)
                            <div class="w-full bg-gray-100 rounded-full h-2">
                                <div class="h-2 rounded-full transition-all
                                    {{ $score >= 7 ? 'bg-green-500' : ($score >= 4 ? 'bg-yellow-400' : 'bg-red-500') }}"
                                     style="width: {{ ($score / 10) * 100 }}%">
                                </div>
                            </div>
                        @endif

                        {{-- Comment --}}
                        @if($trainingEvaluation->{$key . '_comment'})
                            <p class="text-sm text-gray-600 italic leading-relaxed border-l-2 border-gray-200 pl-3">
                                "{{ $trainingEvaluation->{$key . '_comment'} }}"
                            </p>
                        @endif
                    </div>
                @endforeach
            </div>

        </div>
    </main>
</body>
</html>