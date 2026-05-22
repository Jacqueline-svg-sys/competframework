<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competency;
use App\Models\CompetencyProfile;
use App\Models\Employee;
use Illuminate\Http\Request;

class CompetencyProfileController extends Controller
{
    /**
     * List all job grades 1–15 so admin can profile any grade,
     * even if no employee currently holds that grade.
     */
    public function index()
    {
        // Always show the full 1–15 range, descending
        $jobGrades = collect(range(15, 1));

        // Mark which grades already have at least one profile set
        $profiledGrades = CompetencyProfile::distinct()->pluck('job_grade')->flip();

        // Mark which grades have employees assigned
        $activeGrades = Employee::whereNotNull('job_grade')->distinct()->pluck('job_grade')->flip();

        return view('admin.competency-profiles.index', compact('jobGrades', 'profiledGrades', 'activeGrades'));
    }

    /**
     * Show the profiling form for a specific job grade.
     */
    public function edit(string $jobGrade)
    {
        $competencies = Competency::orderBy('competency_type')
            ->orderBy('broad_competency')
            ->orderBy('order')
            ->get();

        $existing = CompetencyProfile::where('job_grade', $jobGrade)
            ->pluck('required_score', 'competency_id');

        return view('admin.competency-profiles.edit', compact('jobGrade', 'competencies', 'existing'));
    }

    /**
     * Save/update all profile scores for a job grade (bulk upsert).
     */
    public function update(Request $request, string $jobGrade)
    {
        $scores = $request->input('scores', []);

        foreach ($scores as $competencyId => $score) {
            if ($score === null || $score === '') continue;

            CompetencyProfile::updateOrCreate(
                ['job_grade' => $jobGrade, 'competency_id' => $competencyId],
                ['required_score' => $score]
            );
        }

        return redirect()->route('admin.competency-profiles.index')
            ->with('success', "Profile for grade {$jobGrade} saved successfully.");
    }
}