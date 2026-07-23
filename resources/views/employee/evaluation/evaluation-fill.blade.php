{{--
    resources/views/employee/training-evaluations/fill.blade.php

    Employee-facing Q1–Q10 training evaluation scoring form.
    Posts to: route('employee.evaluations.fill.store', $trainingReport)

    Expects:
        $trainingReport->load(['training.provider'])
        $trainingEvaluation (nullable) — existing TrainingEvaluation for this
                                         report/training, if one was already
                                         started, so scores/comments prefill.
--}}
@extends('employee.layouts.app')

@section('content')
<div class="p-4 lg:p-8 space-y-6 max-w-3xl mx-auto">

    {{-- Page Header --}}
    <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Training Evaluation</h1>
            <p class="text-gray-500 mt-1 text-sm font-medium">
                {{ $trainingReport->training?->training_title ?? 'Rate your training experience' }}
            </p>
        </div>
        <a href="{{ route('employee.reports.show', $trainingReport) }}"
           class="text-sm font-semibold text-gray-500 hover:text-gray-800 transition-colors">
            &larr; Back to report
        </a>
    </section>

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 font-medium">
            <p class="font-bold mb-1">Please fix the following:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Flash --}}
    @if(session('success'))
        <div class="p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Sticky progress / summary bar --}}
    <div id="progressBar" class="sticky top-0 z-10 bg-white/90 backdrop-blur rounded-2xl border border-gray-100 shadow-sm px-6 py-3 flex items-center justify-between">
        <span class="text-xs font-black uppercase tracking-widest text-gray-400">
            <span id="answeredCount">0</span> of 10 rated
        </span>
        <p id="formSummary" class="hidden text-xs font-semibold text-red-600">
            Please score all 10 questions before saving.
        </p>
    </div>

    <form method="POST" action="{{ route('employee.evaluations.fill.store', $trainingReport) }}" id="evaluationForm" class="space-y-4">
        @csrf

        <input type="hidden" name="training_id" value="{{ $trainingReport->training_id }}">
        <input type="hidden" name="evaluation_date" value="{{ now()->format('Y-m-d') }}">
        <input type="hidden" name="evaluator_name" value="{{ $trainingReport->participant_name }}">
        <input type="hidden" name="training_location" value="{{ $trainingReport->training?->training_place }}">
        <input type="hidden" name="training_provider_id" value="{{ $trainingReport->training?->training_provider_id }}">
        <input type="hidden" name="trainer_name" value="{{ $trainingReport->training?->provider?->name }}">

        @php
            $scoreFields = [
                'q1'  => ['field' => 'q1_objective_clarity',      'label' => 'The objective of the training was clearly defined'],
                'q2'  => ['field' => 'q2_topic_relevance',        'label' => 'The topics covered were very relevant to me'],
                'q3'  => ['field' => 'q3_content_organization',   'label' => 'The contents were organized and easy to follow'],
                'q4'  => ['field' => 'q4_usefulness',             'label' => 'The training will be useful for my work'],
                'q5'  => ['field' => 'q5_trainer_knowledge',      'label' => 'The trainer was very knowledgeable about the topics'],
                'q6'  => ['field' => 'q6_trainer_preparation',    'label' => 'The trainer was very well prepared'],
                'q7'  => ['field' => 'q7_time_sufficiency',       'label' => 'The time allocated for the training was sufficient'],
                'q8'  => ['field' => 'q8_room_comfort',           'label' => 'The training room was well organized and comfortable'],
                'q9'  => ['field' => 'q9_recommendation',         'label' => 'I will recommend this training to other staff'],
                'q10' => ['field' => 'q10_implementation_pledge', 'label' => 'I pledge to apply what I learned in my day-to-day work'],
            ];
        @endphp

        @foreach($scoreFields as $key => $q)
            @php $existingScore = old($q['field'], $trainingEvaluation?->{$q['field']}); @endphp
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5" data-card="{{ $key }}">
                <div class="flex items-start justify-between gap-4 mb-3">
                    <h3 class="text-sm font-bold text-gray-900 leading-snug">
                        <span class="text-[#8B0000]">{{ strtoupper($key) }}.</span> {{ $q['label'] }}
                    </h3>
                </div>

                <div class="flex flex-wrap gap-1.5 score-options" data-key="{{ $key }}">
                    @for($i = 1; $i <= 10; $i++)
                        <button
                            type="button"
                            class="score-box w-9 h-9 flex items-center justify-center rounded-lg border-2 border-gray-200 text-sm font-bold text-gray-500 hover:border-[#8B0000]/40 transition-colors {{ (string) $existingScore === (string) $i ? 'selected' : '' }}"
                            data-key="{{ $key }}"
                            data-value="{{ $i }}"
                        >{{ $i }}</button>
                    @endfor
                </div>

                <input type="hidden" name="{{ $q['field'] }}" id="input_{{ $key }}" value="{{ $existingScore }}">
                <p class="warning hidden text-xs font-semibold text-red-600 mt-2">Please select a score.</p>

                <textarea
                    name="{{ $key }}_comment"
                    rows="2"
                    placeholder="Comment (optional)"
                    class="w-full mt-3 rounded-xl border border-gray-200 px-4 py-2.5 text-sm text-gray-800 placeholder-gray-300 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-colors"
                >{{ old($key . '_comment', $trainingEvaluation?->{$key . '_comment'}) }}</textarea>
            </div>
        @endforeach

        <div class="sticky bottom-4 flex items-center justify-end bg-white rounded-2xl border border-gray-100 shadow-md px-6 py-4">
            <button type="submit"
                class="bg-[#8B0000] hover:bg-[#6f0000] text-white text-sm font-bold px-6 py-3 rounded-xl transition-colors">
                Submit Evaluation
            </button>
        </div>
    </form>
</div>

<script>
    const scores = {};
    const totalQuestions = 10;

    function updateProgress() {
        const answered = Object.keys(scores).length;
        document.getElementById('answeredCount').textContent = answered;
    }

    // Seed `scores` from any prefilled hidden inputs (edit/resume case)
    document.querySelectorAll('.score-options').forEach(function (group) {
        const key = group.dataset.key;
        const input = document.getElementById('input_' + key);
        if (input && input.value) {
            scores[key] = input.value;
        }
    });
    updateProgress();

    document.querySelectorAll('.score-box').forEach(function (box) {
        box.addEventListener('click', function () {
            const key = box.dataset.key;
            const value = box.dataset.value;

            scores[key] = value;
            document.getElementById('input_' + key).value = value;

            document.querySelectorAll('.score-box[data-key="' + key + '"]').forEach(function (b) {
                b.classList.remove('selected');
            });
            box.classList.add('selected');

            const card = box.closest('[data-card]');
            card.classList.remove('error');
            card.querySelector('.warning').classList.add('hidden');

            updateProgress();
        });
    });

    document.getElementById('evaluationForm').addEventListener('submit', function (e) {
        const scoreFields = ['q1','q2','q3','q4','q5','q6','q7','q8','q9','q10'];
        const missing = scoreFields.filter(function (k) { return !scores[k]; });

        if (missing.length > 0) {
            e.preventDefault();
            document.getElementById('formSummary').classList.remove('hidden');

            missing.forEach(function (key) {
                const card = document.querySelector('[data-card="' + key + '"]');
                card.classList.add('error');
                card.querySelector('.warning').classList.remove('hidden');
            });

            document.querySelector('[data-card="' + missing[0] + '"]')
                .scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    });
</script>

<style>
    .score-box.selected {
        background: #8B0000;
        border-color: #8B0000;
        color: #fff;
    }
    [data-card].error {
        border-color: #fca5a5;
    }
</style>
@endsection