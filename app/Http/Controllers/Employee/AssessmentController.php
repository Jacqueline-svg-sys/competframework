<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\CompetencyProfile;
use App\Models\CompetencyAssessment;
use App\Models\TrainingReport;
use App\Models\TrainingEvaluation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Notifications\EmployeeSelfAssessmentCompleted;
use App\Models\User;

class AssessmentController extends Controller
{
    // ----------------------------------------------------------------
    // Results: view self + manager scores side by side
    // ----------------------------------------------------------------
    public function results()
    {
        $user = Auth::user();

        $employee = $user->employee()->with([
            'manager',
            'department.company.subsidiary',
        ])->first();

        abort_if(!$employee, 403, 'No employee profile linked to your account.');

        $competencies = Competency::orderBy('competency_type')
            ->orderBy('order')
            ->get();

        $profile = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->pluck('required_score', 'competency_id');

        $assessments = CompetencyAssessment::where('employee_id', $employee->id)
            ->manager()
            ->with('assessor')
            ->get()
            ->keyBy('competency_id');

        $selfAssessments = CompetencyAssessment::where('employee_id', $employee->id)
            ->self()
            ->get()
            ->keyBy('competency_id');

        $gaps = $competencies->map(function ($competency) use ($profile, $assessments, $selfAssessments) {
            $required        = $profile->get($competency->id);
            $assessmentModel = $assessments->get($competency->id);
            $actual          = $assessmentModel?->assessment_score;
            $selfModel       = $selfAssessments->get($competency->id);
            $selfScore       = $selfModel?->assessment_score;
            $gap             = (!is_null($required) && !is_null($actual))
                                 ? ($required - $actual)
                                 : null;

            return [
                'competency'       => $competency,
                'required'         => $required,
                'assessment'       => $assessmentModel,
                'actual'           => $actual,
                'gap'              => $gap,
                'activity'         => $assessmentModel?->recommended_activity,
                'assessed_at'      => $assessmentModel?->assessed_at,
                'self_model'       => $selfModel,
                'self_score'       => $selfScore,
                'sub_competencies' => [],
            ];
        });

        $lastAssessed = $assessments->sortByDesc('assessed_at')->first();

        $managerName = $employee->manager?->name ?? 'Your Manager';

        return view('employee.assessments.results', compact(
            'employee',
            'competencies',
            'profile',
            'assessments',
            'selfAssessments',
            'gaps',
            'lastAssessed',
            'managerName',
        ));
    }

    // ----------------------------------------------------------------
    // Self-Assessment: show form
    // ----------------------------------------------------------------
    public function selfAssessForm()
    {
        $user = Auth::user();

        $employee = $user->employee()->with([
            'manager',
            'department.company.subsidiary',
        ])->first();

        abort_if(!$employee, 403, 'No employee profile linked to your account.');

        $competencies = Competency::orderBy('competency_type')
            ->orderBy('order')
            ->get();

        $profile = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->get()
            ->keyBy('competency_id');

        $existing = CompetencyAssessment::where('employee_id', $employee->id)
            ->self()
            ->get()
            ->keyBy('competency_id');

        return view('employee.assessments.self', compact(
            'employee',
            'competencies',
            'profile',
            'existing',
        ));
    }

    // ----------------------------------------------------------------
    // Self-Assessment: store / update scores
    // Added 'assessment_cycle' to the updateOrCreate match keys, mirroring
    // Manager\AssessmentController::update(), so a new cycle creates a new
    // row instead of overwriting the previous one — this keeps both sides
    // of the timeline (self + manager) populating consistently.
    // ----------------------------------------------------------------
    public function storeSelfAssess(Request $request)
    {
        $user = Auth::user();

        $employee = $user->employee()->with('manager')->first();

        abort_if(!$employee, 403, 'No employee profile linked to your account.');

        $request->validate([
            'scores'   => ['required', 'array'],
            'scores.*' => ['required', 'integer', 'min:0', 'max:5'],
        ]);

        // Same cadence/logic as the manager side — keep these in sync if
        // the cycle definition ever changes (e.g. quarterly -> yearly).
        $cycle = now()->year . '-Q' . (int) ceil(now()->month / 3);

        foreach ($request->scores as $competencyId => $score) {
            CompetencyAssessment::updateOrCreate(
                [
                    'employee_id'      => $employee->id,
                    'competency_id'    => $competencyId,
                    'assessor_type'    => 'self',
                    'assessment_cycle' => $cycle,
                ],
                [
                    'assessment_score' => $score,
                    'assessed_at'      => now(),
                    'assessed_by'      => $user->id,
                ]
            );
        }

        $managerUser = User::find($employee->manager_id);
        if ($managerUser) {
            $managerUser->notify(new EmployeeSelfAssessmentCompleted($employee));
        }

        return redirect()
            ->route('employee.assessments')
            ->with('success', 'Your self-assessment has been saved successfully.');
    }

    // ----------------------------------------------------------------
    // Journey: employee-facing competency history/timeline view.
    // Mirrors Manager\AssessmentController::journey(), but authorizes
    // against the logged-in user's own employee record instead of a
    // manager-employee relationship.
    // ----------------------------------------------------------------
    public function journey()
    {
        $employee = $this->employeeOrFail();

        return $this->buildJourneyView($employee);
    }

    // Duplicated from Manager\AssessmentController::buildJourneyView().
    // If this logic drifts between the two controllers, consider
    // extracting it into a shared trait/service consumed by both.
    private function buildJourneyView($employee)
    {
        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        $required = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->pluck('required_score', 'competency_id');

        $history = CompetencyAssessment::where('employee_id', $employee->id)
            ->whereIn('assessor_type', ['self', 'manager'])
            ->whereNotNull('assessment_cycle')
            ->orderBy('assessment_cycle')
            ->get()
            ->groupBy('competency_id');

        // All cycles that appear anywhere in this employee's history, sorted.
        $allCycles = $history->flatten()
            ->pluck('assessment_cycle')
            ->unique()
            ->sort()
            ->values();

        // Per-competency data: current snapshot + full timeline series.
        $journey = $competencies->map(function ($competency) use ($history, $required, $allCycles) {
            $rows = $history->get($competency->id, collect())->groupBy('assessment_cycle');

            $selfSeries    = [];
            $managerSeries = [];
            foreach ($allCycles as $cycle) {
                $cycleRows = $rows->get($cycle, collect());
                $selfSeries[]    = $cycleRows->firstWhere('assessor_type', 'self')?->assessment_score;
                $managerSeries[] = $cycleRows->firstWhere('assessor_type', 'manager')?->assessment_score;
            }

            // Latest manager score = current standing, for the snapshot chart.
            $latestManagerScore = collect($managerSeries)->filter(fn($v) => !is_null($v))->last();

            return [
                'id'             => $competency->id,
                'name'           => $competency->sub_competency ?? $competency->name,
                'type'           => $competency->competency_type,
                'required'       => $required->get($competency->id),
                'latest_manager' => $latestManagerScore,
                'self_series'    => $selfSeries,
                'manager_series' => $managerSeries,
            ];
        });

        // Group snapshot data by competency_type for the radar/grouped bar view.
        $snapshotByType = $journey->groupBy('type');

        return view('employee.assessments.journey', compact(
            'employee', 'journey', 'snapshotByType', 'allCycles'
        ));
    }

    // ----------------------------------------------------------------
    // Reports: list all training reports for this employee (read-only)
    // ----------------------------------------------------------------
    public function reports()
    {
        $employee = Auth::user()->employee()->with('department.company.subsidiary')->first();

        abort_if(!$employee, 403, 'No employee profile linked to your account.');

        $fullName = trim($employee->first_name . ' ' . $employee->last_name);

        $reports = TrainingReport::with(['training', 'lessons', 'actions', 'supportRequests', 'signature', 'evaluation'])
            ->where('participant_name', $fullName)
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('employee.reports.index', compact('reports', 'employee'));
    }

    // ----------------------------------------------------------------
    // Reports: show a single training report (read-only)
    // ----------------------------------------------------------------
    public function reportShow(TrainingReport $trainingReport)
    {
        $employee = $this->employeeOrFail();

        $this->authorizeReportOwnership($trainingReport, $employee);

        $trainingReport->load(['training', 'lessons', 'actions', 'supportRequests', 'signature', 'evaluation']);

        return view('employee.reports.show', compact('trainingReport', 'employee'));
    }

    // ----------------------------------------------------------------
    // Reports: show the fill-in form (lessons / actions / support /
    // signature — one form, one submit). Evaluation is now handled
    // separately via evaluationFill() / evaluationFillStore() below.
    // ----------------------------------------------------------------
    public function reportFill(TrainingReport $trainingReport)
    {
        $employee = $this->employeeOrFail();

        $this->authorizeReportOwnership($trainingReport, $employee);

        $trainingReport->load(['training.provider', 'lessons', 'actions', 'supportRequests', 'signature', 'evaluation']);

        return view('employee.reports.fill', compact('trainingReport', 'employee'));
    }

    // ----------------------------------------------------------------
    // Reports: store the employee's entries for blank fields only.
    //
    // The first 3 entries in each of lessons / actions / support are
    // required when that slot is still blank; entries 4-5 stay
    // optional. Slots that are already filled render read-only in the
    // view and are skipped here even if resubmitted.
    //
    // Signature (name + date) is part of the same form/submit and is
    // write-once for the name: if a signature already exists for this
    // report, the name field renders read-only in the view and is
    // left untouched here.
    //
    // NOTE: Training evaluation (Q1-Q10) is intentionally NOT handled
    // here anymore. It has its own dedicated form/route/controller
    // methods (evaluationFill / evaluationFillStore) so that a report
    // can be filled and an evaluation can be submitted independently,
    // without either form fighting over the same TrainingEvaluation
    // record.
    //
    // Route: POST /employee/reports/{trainingReport}/fill
    // Name:  employee.reports.fill.store
    // ----------------------------------------------------------------
    public function reportFillStore(Request $request, TrainingReport $trainingReport)
    {
        $employee = $this->employeeOrFail();

        $this->authorizeReportOwnership($trainingReport, $employee);

        $trainingReport->loadMissing(['lessons', 'actions', 'supportRequests', 'signature']);

        $existingLessons = $trainingReport->lessons->keyBy('sort_order');
        $existingActions = $trainingReport->actions->keyBy('sort_order');
        $existingSupport = $trainingReport->supportRequests->keyBy('sort_order');
        $hasSignature    = (bool) $trainingReport->signature;

        $rules = [
            'lessons' => ['nullable', 'array'],
            'actions' => ['nullable', 'array'],
            'support' => ['nullable', 'array'],

            'signature_name' => [$hasSignature ? 'nullable' : 'required', 'string', 'max:255'],
            'signed_date'    => ['required', 'date'],
        ];

        foreach (range(1, 5) as $i) {
            // Only enforce "required" on the first 3 entries, and only when
            // that slot doesn't already have a saved value (those slots
            // render read-only in the view, so nothing is submitted for them).
            $lessonRequired  = $i <= 3 && !$existingLessons->has($i);
            $actionRequired  = $i <= 3 && !$existingActions->has($i);
            $supportRequired = $i <= 3 && !$existingSupport->has($i);

            $rules["lessons.{$i}"] = [$lessonRequired ? 'required' : 'nullable', 'string', 'max:2000'];
            $rules["actions.{$i}"] = [$actionRequired ? 'required' : 'nullable', 'string', 'max:2000'];
            $rules["support.{$i}"] = [$supportRequired ? 'required' : 'nullable', 'string', 'max:2000'];
        }

        $validated = $request->validate($rules, [
            'lessons.*.required' => 'The first 3 lessons learnt are required.',
            'actions.*.required' => 'The first 3 actions to undertake are required.',
            'support.*.required' => 'The first 3 support items are required.',
            'signature_name.required' => 'Please enter your name to sign this report.',
            'signed_date.required'    => 'Please enter the date signed.',
        ]);

        foreach ($validated['lessons'] ?? [] as $order => $value) {
            if ($value === null || $value === '' || $existingLessons->has($order)) {
                continue;
            }
            $trainingReport->lessons()->create([
                'sort_order' => $order,
                'lesson'     => $value,
            ]);
        }

        foreach ($validated['actions'] ?? [] as $order => $value) {
            if ($value === null || $value === '' || $existingActions->has($order)) {
                continue;
            }
            $trainingReport->actions()->create([
                'sort_order' => $order,
                'action'     => $value,
            ]);
        }

        foreach ($validated['support'] ?? [] as $order => $value) {
            if ($value === null || $value === '' || $existingSupport->has($order)) {
                continue;
            }
            $trainingReport->supportRequests()->create([
                'sort_order'     => $order,
                'support_needed' => $value,
            ]);
        }

        // Signature: name is write-once, date is always resubmitted/updateable.
        $trainingReport->signature()->updateOrCreate(
            [],
            array_filter([
                'signature_name' => $hasSignature ? null : $validated['signature_name'],
                'signed_date'    => $validated['signed_date'],
            ], fn ($v) => $v !== null)
        );

        return redirect()
            ->route('employee.reports.show', $trainingReport)
            ->with('success', 'Your entries have been saved successfully.');
    }

    // ----------------------------------------------------------------
    // Evaluation: show the Q1-Q10 training evaluation form for a single
    // training report. Read-only display of the submitted evaluation
    // is handled in the report "show" view; this form is only for
    // filling it in (or resuming a not-yet-submitted one, since scores
    // are seeded from $trainingEvaluation via old()/prefill).
    //
    // Route: GET /employee/reports/{trainingReport}/evaluation
    // Name:  employee.evaluations.fill
    // ----------------------------------------------------------------
    public function evaluationFill(TrainingReport $trainingReport)
    {
        $employee = $this->employeeOrFail();

        $this->authorizeReportOwnership($trainingReport, $employee);

        $trainingReport->load(['training.provider', 'evaluation']);

        $trainingEvaluation = $trainingReport->evaluation;

        return view('employee.evaluation.evaluation-fill', compact('trainingReport', 'trainingEvaluation'));
    }

    // ----------------------------------------------------------------
    // Evaluation: store the Q1-Q10 training evaluation. Write-once —
    // if an evaluation already exists for this report, redirect back
    // without touching it.
    //
    // NOTE: 'training_provider_id' and 'trainer_name' are posted by
    // the form as hidden inputs but are intentionally NOT validated or
    // saved — the training_evaluations table has no such columns
    // (confirmed via Schema::getColumnListing).
    //
    // Route: POST /employee/reports/{trainingReport}/evaluation
    // Name:  employee.evaluations.fill.store
    // ----------------------------------------------------------------
    public function evaluationFillStore(Request $request, TrainingReport $trainingReport)
    {
        $employee = $this->employeeOrFail();

        $this->authorizeReportOwnership($trainingReport, $employee);

        if ($trainingReport->evaluation) {
            return redirect()
                ->route('employee.reports.show', $trainingReport)
                ->with('success', 'Evaluation already submitted.');
        }

        $validated = $request->validate([
            'evaluation_date'   => ['required', 'date'],
            'training_location' => ['nullable', 'string', 'max:255'],
            'evaluator_name'    => ['nullable', 'string', 'max:255'],

            'q1_objective_clarity'      => ['required', 'integer', 'min:1', 'max:10'],
            'q1_comment'                => ['nullable', 'string'],
            'q2_topic_relevance'        => ['required', 'integer', 'min:1', 'max:10'],
            'q2_comment'                => ['nullable', 'string'],
            'q3_content_organization'   => ['required', 'integer', 'min:1', 'max:10'],
            'q3_comment'                => ['nullable', 'string'],
            'q4_usefulness'             => ['required', 'integer', 'min:1', 'max:10'],
            'q4_comment'                => ['nullable', 'string'],
            'q5_trainer_knowledge'      => ['required', 'integer', 'min:1', 'max:10'],
            'q5_comment'                => ['nullable', 'string'],
            'q6_trainer_preparation'    => ['required', 'integer', 'min:1', 'max:10'],
            'q6_comment'                => ['nullable', 'string'],
            'q7_time_sufficiency'       => ['required', 'integer', 'min:1', 'max:10'],
            'q7_comment'                => ['nullable', 'string'],
            'q8_room_comfort'           => ['required', 'integer', 'min:1', 'max:10'],
            'q8_comment'                => ['nullable', 'string'],
            'q9_recommendation'         => ['required', 'integer', 'min:1', 'max:10'],
            'q9_comment'                => ['nullable', 'string'],
            'q10_implementation_pledge' => ['required', 'integer', 'min:1', 'max:10'],
            'q10_comment'               => ['nullable', 'string'],
        ]);

        $validated['training_id']   = $trainingReport->training_id;
        $validated['average_score'] = TrainingEvaluation::computeAverage($validated);

        $trainingReport->evaluation()->create($validated);

        return redirect()
            ->route('employee.reports.show', $trainingReport)
            ->with('success', 'Your evaluation has been saved successfully.');
    }

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    /**
     * Fetch the authenticated user's linked employee record or abort 403.
     */
    protected function employeeOrFail()
    {
        $employee = Auth::user()->employee()->first();

        abort_if(!$employee, 403, 'No employee profile linked to your account.');

        return $employee;
    }

    /**
     * Ensure the given training report belongs to the given employee.
     */
    protected function authorizeReportOwnership(TrainingReport $trainingReport, $employee): void
    {
        $fullName = trim($employee->first_name . ' ' . $employee->last_name);

        abort_if($trainingReport->participant_name !== $fullName, 403, 'This report does not belong to you.');
    }
}