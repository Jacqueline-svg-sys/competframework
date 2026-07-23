<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fill Test — No Layout</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f4f5f7; padding: 30px; }
        .card { background: #fff; border: 1px solid #ddd; border-radius: 12px; padding: 20px; margin-bottom: 20px; }
        .card h3 { color: #8B0000; margin-bottom: 12px; font-size: 16px; }
        .row { display: flex; align-items: center; justify-content: space-between; padding: 10px 0; border-top: 1px solid #eee; }
        .row:first-of-type { border-top: none; }
        .q-label { font-size: 14px; color: #333; flex: 1; padding-right: 12px; }
        .score-options { display: flex; gap: 6px; flex-wrap: wrap; }
        .score-box {
            width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;
            border: 2px solid #ccc; border-radius: 8px; font-size: 13px; font-weight: bold;
            cursor: pointer; color: #666; user-select: none;
        }
        .score-box.selected { background: #8B0000; border-color: #8B0000; color: #fff; }
        textarea { width: 100%; margin-top: 10px; padding: 8px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; resize: vertical; }
        .warning { display: none; color: #b00020; font-size: 12px; margin-top: 6px; font-weight: bold; }
        .card.error { border-color: #b00020; }
        button { background: #8B0000; color: #fff; border: none; padding: 12px 24px; border-radius: 8px; font-size: 14px; cursor: pointer; font-weight: bold; }
        #summary { display: none; background: #fdecea; border: 1px solid #b00020; color: #b00020; padding: 12px; border-radius: 8px; margin-bottom: 16px; font-size: 13px; font-weight: bold; }
    </style>
</head>
<body>

    <h1 style="margin-bottom:20px;">Raw Test — Training Evaluation Scores</h1>
    <p style="margin-bottom:20px; font-size:13px; color:#666;">
        Report ID: {{ $trainingReport->id }} — Participant: {{ $trainingReport->participant_name }}
    </p>

    <form method="POST" action="{{ route('employee.reports.fill.store', $trainingReport) }}" id="testForm">
        @csrf

        <div id="summary">
            Please score all 10 questions before saving. <span id="missingCount">0</span> remaining.
        </div>

        @php
            $scoreFields = [
                'q1'  => ['field' => 'q1_objective_clarity',      'label' => 'The Objective of the Training was clearly defined'],
                'q2'  => ['field' => 'q2_topic_relevance',        'label' => 'The topics covered were very relevant to me'],
                'q3'  => ['field' => 'q3_content_organization',   'label' => 'The contents were organized and easy to follow'],
                'q4'  => ['field' => 'q4_usefulness',             'label' => 'The training experience will be useful for my work'],
                'q5'  => ['field' => 'q5_trainer_knowledge',      'label' => 'The trainer was very knowledgeable about the training topics'],
                'q6'  => ['field' => 'q6_trainer_preparation',    'label' => 'The trainer was very well prepared'],
                'q7'  => ['field' => 'q7_time_sufficiency',       'label' => 'The time allocated for the training was sufficient'],
                'q8'  => ['field' => 'q8_room_comfort',           'label' => 'The training room was well organized and comfortable'],
                'q9'  => ['field' => 'q9_recommendation',         'label' => 'I will recommend such training for every staff of LMI'],
                'q10' => ['field' => 'q10_implementation_pledge', 'label' => 'I pledge to implement the knowledge gained from this training to improve my day to day work'],
            ];
        @endphp

        <input type="hidden" name="training_id" value="{{ $trainingReport->training_id }}">
        <input type="hidden" name="evaluation_date" value="{{ now()->format('Y-m-d') }}">
        <input type="hidden" name="signature_name" value="{{ $trainingReport->participant_name }}">
        <input type="hidden" name="signed_date" value="{{ now()->format('Y-m-d') }}">
        <input type="hidden" name="lessons[1]" value="Test lesson 1">
        <input type="hidden" name="lessons[2]" value="Test lesson 2">
        <input type="hidden" name="lessons[3]" value="Test lesson 3">
        <input type="hidden" name="actions[1]" value="Test action 1">
        <input type="hidden" name="actions[2]" value="Test action 2">
        <input type="hidden" name="actions[3]" value="Test action 3">
        <input type="hidden" name="support[1]" value="Test support 1">
        <input type="hidden" name="support[2]" value="Test support 2">
        <input type="hidden" name="support[3]" value="Test support 3">

        @foreach($scoreFields as $key => $q)
            <div class="card" data-card="{{ $key }}">
                <h3>{{ strtoupper($key) }}: {{ $q['label'] }}</h3>
                <div class="score-options">
                    @for($i = 1; $i <= 10; $i++)
                        <div class="score-box" data-key="{{ $key }}" data-value="{{ $i }}">{{ $i }}</div>
                    @endfor
                </div>
                <input type="hidden" name="{{ $q['field'] }}" id="input_{{ $key }}" value="">
                <p class="warning">Please select a score.</p>
                <textarea name="{{ $key }}_comment" rows="2" placeholder="Comment (optional)"></textarea>
            </div>
        @endforeach

        <button type="submit">Save Test Entries</button>
    </form>

    <script>
        console.log('TEST PAGE SCRIPT LOADED — if you see this, JS is running fine.');

        const scores = {};

        document.querySelectorAll('.score-box').forEach(function (box) {
            box.addEventListener('click', function () {
                const key = box.dataset.key;
                const value = box.dataset.value;

                console.log('Clicked score box:', key, value);

                scores[key] = value;
                document.getElementById('input_' + key).value = value;

                // Reset all boxes in this question, then highlight the clicked one
                document.querySelectorAll('.score-box[data-key="' + key + '"]').forEach(function (b) {
                    b.classList.remove('selected');
                });
                box.classList.add('selected');

                // Clear warning state
                const card = box.closest('.card');
                card.classList.remove('error');
                card.querySelector('.warning').style.display = 'none';
            });
        });

        document.getElementById('testForm').addEventListener('submit', function (e) {
            const scoreFields = ['q1','q2','q3','q4','q5','q6','q7','q8','q9','q10'];
            const missing = scoreFields.filter(function (k) { return !scores[k]; });

            console.log('Submit attempted. Missing:', missing);

            if (missing.length > 0) {
                e.preventDefault();
                document.getElementById('summary').style.display = 'block';
                document.getElementById('missingCount').textContent = missing.length;

                missing.forEach(function (key) {
                    const card = document.querySelector('.card[data-card="' + key + '"]');
                    card.classList.add('error');
                    card.querySelector('.warning').style.display = 'block';
                });

                document.querySelector('.card[data-card="' + missing[0] + '"]').scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    </script>

</body>
</html>