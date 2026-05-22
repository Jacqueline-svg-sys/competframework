<?php
// app/Http/Controllers/Manager/CourseRecommendationController.php
namespace App\Http\Controllers\Manager;
use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\CompetencyAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class CourseRecommendationController extends Controller
{
    /**
     * Show the recommendation form with list of employees
     * under this manager.
     */
    public function index()
    {
        $manager   = auth()->user()->employee;
        $employees = Employee::where('manager_id', $manager->id)->get();
        return view('manager.course-recommendations', compact('employees'));
    }

    /**
     * Generate course recommendations for a selected employee.
     */
    public function recommend(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'notes'       => 'nullable|string|max:500',
        ]);

        $employee = Employee::with(['department', 'subsidiary'])
            ->findOrFail($request->employee_id);

        // Pull competency gap data for this employee
        $managerAssessments = CompetencyAssessment::where('employee_id', $employee->id)
            ->manager()
            ->with('competency')
            ->get();

        // Build a readable gap summary to send to OpenAI
        $gapSummary = $managerAssessments->map(function ($a) {
            $line = '- ' . ($a->competency?->name ?? 'Unknown') . ': Score ' . $a->assessment_score;
            if ($a->recommended_activity) {
                $line .= ' | Recommended: ' . $a->recommended_activity;
            }
            return $line;
        })->implode("\n");

        if ($gapSummary === '') {
            $gapSummary = 'No assessment data available yet.';
        }

        // Build prompt variables safely outside the string
        $fullName   = $employee->full_name;
        $jobTitle   = $employee->job_title   ?? 'N/A';
        $jobGrade   = $employee->job_grade   ?? 'N/A';
        $department = $employee->department?->name ?? 'N/A';
        $notes      = $request->notes ?? 'None provided';

        $userPrompt = <<<EOT
Employee: {$fullName}
Job Title: {$jobTitle}
Job Grade: {$jobGrade}
Department: {$department}
Competency Assessment Summary:
{$gapSummary}
Manager Additional Notes: {$notes}
EOT;

        $apiKey = config('openai.api_key');

        $response = Http::withOptions([
                'verify' => false, // Disable SSL verification for local development
            ])
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type'  => 'application/json',
            ])
            ->post('https://api.openai.com/v1/chat/completions', [
                'model'    => 'gpt-4o',
                'messages' => [
                    [
                        'role'    => 'system',
                        'content' => 'You are a course recommendation assistant for a Competency Framework system. '
                                   . 'A manager will provide details about an employee\'s competency level and gaps. '
                                   . 'Recommend 3-5 relevant courses to help the employee improve. '
                                   . 'Return ONLY a valid JSON array with no extra text or markdown. '
                                   . 'Each item must have: title, description, difficulty, duration, reason.',
                    ],
                    [
                        'role'    => 'user',
                        'content' => $userPrompt,
                    ],
                ],
            ]);

        $body    = $response->json();
        $content = $body['choices'][0]['message']['content'] ?? '[]';

        // Strip any accidental markdown fences
        $content = preg_replace('/json|/', '', $content);
        $courses  = json_decode(trim($content), true);

        return response()->json([
            'employee' => $employee->full_name,
            'courses'  => $courses ?? [],
        ]);
    }
}