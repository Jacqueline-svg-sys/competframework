<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\CompetencyProfile;
use App\Models\CompetencyAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
                'sub_competencies' => [], // populate if you have sub-competency data
            ];
        });

        $lastAssessed = $assessments->sortByDesc('assessed_at')->first();

        // Manager info from employee relationship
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

        // keyed so blade can use $profile[$competency->id]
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

        foreach ($request->scores as $competencyId => $score) {
            CompetencyAssessment::updateOrCreate(
                [
                    'employee_id'   => $employee->id,
                    'competency_id' => $competencyId,
                    'assessor_type' => 'self',
                ],
                [
                    'assessment_score' => $score,
                    'assessed_at'      => now(),
                    'assessor_id'      => $user->id,
                ]
            );
        }

        return redirect()
            ->route('employee.assessments')
            ->with('success', 'Your self-assessment has been saved successfully.');
    }
}