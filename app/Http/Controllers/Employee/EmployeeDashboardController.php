<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Competency;
use App\Models\CompetencyProfile;
use App\Models\CompetencyAssessment;
use Illuminate\Support\Facades\Auth;

class EmployeeDashboardController extends Controller
{
    private function getEmployee()
    {
        return Employee::where('user_id', Auth::id())->first();
    }

    public function index()
    {
        $user     = Auth::user();
        $employee = $this->getEmployee();

        $totalCompetencies = Competency::count();
        $totalAssessed     = 0;
        $averageScore      = 0;
        $totalGaps         = 0;
        $meetingReqs       = 0;

        if ($employee) {
            // Use manager assessments as the official score
            $assessments = CompetencyAssessment::where('employee_id', $employee->id)
                ->manager()
                ->get();

            $totalAssessed = $assessments->count();
            $averageScore  = $totalAssessed ? round($assessments->avg('assessment_score'), 1) : 0;

            $profile = CompetencyProfile::where('job_grade', $employee->job_grade)
                ->pluck('required_score', 'competency_id');

            $totalGaps = $assessments->filter(function ($a) use ($profile) {
                $required = $profile->get($a->competency_id, 0);
                return $a->assessment_score < $required;
            })->count();

            $meetingReqs = $assessments->filter(function ($a) use ($profile) {
                $required = $profile->get($a->competency_id, 0);
                return $a->assessment_score >= $required;
            })->count();
        }

        return view('employee.dashboard', compact(
            'user',
            'employee',
            'totalCompetencies',
            'totalAssessed',
            'averageScore',
            'totalGaps',
            'meetingReqs'
        ));
    }

    public function home()
    {
        $user = Auth::user();
        return view('employee.home', compact('user'));
    }

    public function about()
    {
        return view('employee.about');
    }

    public function assessments()
    {
        $user     = Auth::user();
        $employee = $this->getEmployee();

        if (!$employee) {
            return view('employee.assessments', [
                'employee'     => null,
                'competencies' => collect(),
                'gaps'         => collect(),
            ]);
        }

        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        $profile = CompetencyProfile::where('job_grade', $employee->job_grade)
            ->pluck('required_score', 'competency_id');

        // Use manager assessments as the official score
        $assessments = CompetencyAssessment::where('employee_id', $employee->id)
            ->manager()
            ->get()
            ->keyBy('competency_id');

        $gaps = $competencies->map(function ($competency) use ($profile, $assessments) {
            $required   = $profile->get($competency->id, 0);
            $assessment = $assessments->get($competency->id);
            $actual     = $assessment?->assessment_score ?? null;
            $gap        = $actual !== null ? ($required - $actual) : null;

            return [
                'competency' => $competency,
                'required'   => $required,
                'actual'     => $actual,
                'gap'        => $gap,
                'activity'   => $assessment?->recommended_activity,
            ];
        });

        return view('employee.assessments', compact('employee', 'competencies', 'gaps'));
    }
}