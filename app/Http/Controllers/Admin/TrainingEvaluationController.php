<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TrainingEvaluation;
use App\Models\Training\Training;
use App\Models\TrainingProvider;
use Illuminate\Http\Request;

class TrainingEvaluationController extends Controller
{
    public function index(Request $request)
    {
        $evaluations = TrainingEvaluation::with('training', 'trainingProvider')
            ->when($request->training_id, fn($q) => $q->where('training_id', $request->training_id))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $trainings = Training::orderBy('training_title')->get();

        return view('admin.training-evaluations.index', compact('evaluations', 'trainings'));
    }

    public function create()
    {
        $trainings = Training::orderBy('training_title')->get();
        $providers = TrainingProvider::orderBy('name')->get();
        $questions = TrainingEvaluation::$questions;

        return view('admin.training-evaluations.create', compact('trainings', 'providers', 'questions'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'training_id'               => 'required|exists:trainings,id',
            'training_provider_id'      => 'nullable|exists:training_providers,id',
            'evaluation_date'           => 'nullable|date',
            'training_location'         => 'nullable|string|max:255',
            'trainer_name'              => 'nullable|string|max:255',
            'evaluator_name'            => 'nullable|string|max:255',
            'q1_objective_clarity'      => 'required|integer|min:1|max:10',
            'q1_comment'                => 'nullable|string',
            'q2_topic_relevance'        => 'required|integer|min:1|max:10',
            'q2_comment'                => 'nullable|string',
            'q3_content_organization'   => 'required|integer|min:1|max:10',
            'q3_comment'                => 'nullable|string',
            'q4_usefulness'             => 'required|integer|min:1|max:10',
            'q4_comment'                => 'nullable|string',
            'q5_trainer_knowledge'      => 'required|integer|min:1|max:10',
            'q5_comment'                => 'nullable|string',
            'q6_trainer_preparation'    => 'required|integer|min:1|max:10',
            'q6_comment'                => 'nullable|string',
            'q7_time_sufficiency'       => 'required|integer|min:1|max:10',
            'q7_comment'                => 'nullable|string',
            'q8_room_comfort'           => 'required|integer|min:1|max:10',
            'q8_comment'                => 'nullable|string',
            'q9_recommendation'         => 'required|integer|min:1|max:10',
            'q9_comment'                => 'nullable|string',
            'q10_implementation_pledge' => 'required|integer|min:1|max:10',
            'q10_comment'               => 'nullable|string',
        ]);

        $data['average_score'] = TrainingEvaluation::computeAverage($data);

        TrainingEvaluation::create($data);

        return redirect()
            ->route('admin.training-evaluations.index')
            ->with('success', 'Evaluation submitted successfully.');
    }

    public function show(TrainingEvaluation $trainingEvaluation)
    {
        $trainingEvaluation->load('training', 'trainingProvider');
        $questions = TrainingEvaluation::$questions;

        return view('admin.training-evaluations.show', compact('trainingEvaluation', 'questions'));
    }

    public function edit(TrainingEvaluation $trainingEvaluation)
    {
        $trainings = Training::orderBy('training_title')->get();
        $providers = TrainingProvider::orderBy('name')->get();
        $questions = TrainingEvaluation::$questions;

        return view('admin.training-evaluations.edit', compact('trainingEvaluation', 'trainings', 'providers', 'questions'));
    }

    public function update(Request $request, TrainingEvaluation $trainingEvaluation)
    {
        $data = $request->validate([
            'training_id'               => 'required|exists:trainings,id',
            'training_provider_id'      => 'nullable|exists:training_providers,id',
            'evaluation_date'           => 'nullable|date',
            'training_location'         => 'nullable|string|max:255',
            'trainer_name'              => 'nullable|string|max:255',
            'evaluator_name'            => 'nullable|string|max:255',
            'q1_objective_clarity'      => 'required|integer|min:1|max:10',
            'q1_comment'                => 'nullable|string',
            'q2_topic_relevance'        => 'required|integer|min:1|max:10',
            'q2_comment'                => 'nullable|string',
            'q3_content_organization'   => 'required|integer|min:1|max:10',
            'q3_comment'                => 'nullable|string',
            'q4_usefulness'             => 'required|integer|min:1|max:10',
            'q4_comment'                => 'nullable|string',
            'q5_trainer_knowledge'      => 'required|integer|min:1|max:10',
            'q5_comment'                => 'nullable|string',
            'q6_trainer_preparation'    => 'required|integer|min:1|max:10',
            'q6_comment'                => 'nullable|string',
            'q7_time_sufficiency'       => 'required|integer|min:1|max:10',
            'q7_comment'                => 'nullable|string',
            'q8_room_comfort'           => 'required|integer|min:1|max:10',
            'q8_comment'                => 'nullable|string',
            'q9_recommendation'         => 'required|integer|min:1|max:10',
            'q9_comment'                => 'nullable|string',
            'q10_implementation_pledge' => 'required|integer|min:1|max:10',
            'q10_comment'               => 'nullable|string',
        ]);

        $data['average_score'] = TrainingEvaluation::computeAverage($data);

        $trainingEvaluation->update($data);

        return redirect()
            ->route('admin.training-evaluations.index')
            ->with('success', 'Evaluation updated successfully.');
    }

    public function destroy(TrainingEvaluation $trainingEvaluation)
    {
        $trainingEvaluation->delete();

        return redirect()
            ->route('admin.training-evaluations.index')
            ->with('success', 'Evaluation deleted.');
    }

    // ── JSON auto-fill endpoint ────────────────────────────────────────

    public function trainingDetails(Training $training)
    {
        return response()->json([
            'training_location'    => $training->training_place ?? '',
            'training_provider_id' => $training->training_provider_id
                                        ? (string) $training->training_provider_id
                                        : '',
            'evaluation_date'      => $training->training_date
                                        ? $training->training_date->format('Y-m-d')
                                        : '',
        ]);
    }
}