<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SubsidiaryController;
use App\Http\Controllers\Admin\CompanyController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\CompetencyController;
use App\Http\Controllers\Admin\CompetencyProfileController;
use App\Http\Controllers\Admin\CompetencyAssessmentController;
use App\Http\Controllers\Admin\AboutController;
use App\Http\Controllers\Admin\TrainingCategoryController;
use App\Http\Controllers\Admin\TrainingProviderController;
use App\Http\Controllers\Admin\TrainingDashboardController;
use App\Http\Controllers\Admin\TrainingController;
use App\Http\Controllers\Admin\TrainingParticipantController;
use App\Http\Controllers\Admin\TrainingBudgetController;
use App\Http\Controllers\Admin\TrainingPaymentController;
use App\Http\Controllers\Admin\TrainingRoiController;
use App\Http\Controllers\Admin\RevenueController;
use App\Http\Controllers\Admin\TrainingEvaluationController;
use App\Http\Controllers\Admin\TrainingReportController;
use App\Http\Controllers\Admin\TrainingReminderController;
use App\Http\Controllers\Admin\CriticalityDimensionController;
use App\Http\Controllers\Admin\CriticalRoleController;
use App\Http\Controllers\Admin\SuccessorIdentificationController;
use App\Http\Controllers\Admin\SuccessorController;
use App\Http\Controllers\Admin\DevelopmentPlanController;
use App\Http\Controllers\Admin\PerformanceCycleController;
use App\Http\Controllers\Admin\PerformanceCyclePhaseController;
use App\Http\Controllers\Admin\PerformanceEndYearCalibrationController;
use App\Http\Controllers\Admin\PerformanceImprovementPlanController as AdminPerformanceImprovementPlanController;
use App\Http\Controllers\Admin\PerformancePlanController as AdminPerformancePlanController;
use App\Http\Controllers\Admin\ProbationController as AdminProbationController;
use App\Http\Controllers\Employee\EndYearReviewController as EmployeeEndYearReviewController;
use App\Http\Controllers\Employee\PerformanceHistoryController as EmployeePerformanceHistoryController;
use App\Http\Controllers\Employee\PerformanceImprovementPlanController as EmployeePerformanceImprovementPlanController;
use App\Http\Controllers\Employee\ProbationController as EmployeeProbationController;
use App\Http\Controllers\Manager\EndYearReviewController as ManagerEndYearReviewController;
use App\Http\Controllers\Manager\PerformanceImprovementPlanController as ManagerPerformanceImprovementPlanController;
use App\Http\Controllers\Manager\ProbationController as ManagerProbationController;
use App\Http\Controllers\Admin\CoreValueTemplateController;
use App\Http\Controllers\Employee\PerformancePlanController as EmployeePerformancePlanController;
use App\Http\Controllers\Employee\PlanAttachmentController;
use App\Http\Controllers\Manager\PerformancePlanController as ManagerPerformancePlanController;
use App\Http\Controllers\PerformancePlanAttachmentController;
use App\Http\Controllers\Employee\MidYearReviewController as EmployeeMidYearReviewController;
use App\Http\Controllers\Manager\MidYearReviewController as ManagerMidYearReviewController;

use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Manager\AssessmentController as ManagerAssessmentController;
use App\Http\Controllers\Manager\CourseRecommendationController;
use App\Http\Controllers\Manager\TeamTrainingController;
use App\Http\Controllers\Manager\TrainingReportController as ManagerTrainingReportController;
use App\Http\Controllers\Manager\DevelopmentPlanController as ManagerDevelopmentPlanController;
use App\Http\Controllers\Manager\SuccessorController as ManagerSuccessorController;
use App\Http\Controllers\Manager\SuccessionDevelopmentPlanController as ManagerSuccessionDevelopmentPlanController;
use App\Http\Controllers\Employee\DevelopmentPlanController as EmployeeDevelopmentPlanController;
use App\Http\Controllers\Employee\SuccessionDevelopmentPlanController as EmployeeSuccessionDevelopmentPlanController;

use App\Http\Controllers\Employee\EmployeeDashboardController;
use App\Http\Controllers\Employee\AssessmentController as EmployeeAssessmentController;

use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

// ====================================================================
// Public Pages
// ====================================================================
Route::get('/', function () {
    return view('auth.login');
})->name('home');

Route::get('/home', function () {
    return view('home');
})->middleware(['auth']);

Route::get('/about', [AboutController::class, 'index'])->name('about');

// ====================================================================
// Smart redirect
// ====================================================================
Route::get('/dashboard', RedirectController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/redirect', RedirectController::class)
    ->middleware(['auth', 'verified'])
    ->name('redirect');

// ====================================================================
// Profile
// ====================================================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ====================================================================
// Notifications
// ====================================================================
Route::middleware('auth')->group(function () {
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::get('notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.markRead');
});

// ====================================================================
// AJAX
// ====================================================================
Route::middleware('auth')->prefix('ajax')->name('ajax.')->group(function () {
    Route::get('companies-by-subsidiary', [EmployeeController::class, 'getCompaniesBySubsidiary'])
        ->name('companies.by-subsidiary');

    Route::get('departments-by-company', [EmployeeController::class, 'getDepartmentsByCompany'])
        ->name('departments.by-company');

    Route::get('employees-by-filters', [EmployeeController::class, 'getEmployeesByFilters'])
        ->name('employees.by-filters');

    Route::get('job-titles-by-filters', [EmployeeController::class, 'getJobTitlesByFilters'])
        ->name('job-titles.by-filters');

    Route::get('job-grades-by-filters', [EmployeeController::class, 'getJobGradesByFilters'])
        ->name('job-grades.by-filters');

    Route::post('notifications/{id}/read', function ($id) {
        auth()->user()->notifications()->findOrFail($id)->markAsRead();
        return response()->noContent();
    })->name('notifications.markRead');

    Route::post('notifications/mark-all-read', function () {
        auth()->user()->unreadNotifications->markAsRead();
        return back();
    })->name('notifications.markAllRead');
});

// ====================================================================
// ADMIN ROUTES
// ====================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // ── Dashboard ─────────────────────────────────────────────────
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/export', [AdminDashboardController::class, 'export'])->name('dashboard.export');
        Route::get('/dashboard/export-pdf', [AdminDashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');

        // ── Training Dashboard ────────────────────────────────────────
        Route::get('/training-dashboard', [TrainingDashboardController::class, 'index'])->name('training-dashboard');
        Route::get('/training-dashboard/export', [TrainingDashboardController::class, 'export'])->name('training-dashboard.export');
        Route::get('/training-dashboard/export-pdf', [TrainingDashboardController::class, 'exportPdf'])->name('training-dashboard.export-pdf');

        // ── Organization ──────────────────────────────────────────────
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('users-bulk/create', [UserController::class, 'createBulk'])->name('users.bulk.create');
        Route::post('users-bulk', [UserController::class, 'storeBulk'])->name('users.bulk.store');
        Route::resource('subsidiaries', SubsidiaryController::class)->except(['show']);
        Route::resource('companies', CompanyController::class)->except(['show']);
        Route::resource('departments', DepartmentController::class)->except(['show']);

        // ── Human Capital / Competency Model ──────────────────────────
        Route::resource('employees', EmployeeController::class)->except(['show']);
        Route::resource('competencies', CompetencyController::class)->except(['show']);

        Route::get('competency-profiles', [CompetencyProfileController::class, 'index'])->name('competency-profiles.index');
        Route::get('competency-profiles/{jobGrade}/edit', [CompetencyProfileController::class, 'edit'])->name('competency-profiles.edit');
        Route::put('competency-profiles/{jobGrade}', [CompetencyProfileController::class, 'update'])->name('competency-profiles.update');

        Route::get('assessments', [CompetencyAssessmentController::class, 'index'])->name('assessments.index');
        Route::get('assessments/export', [CompetencyAssessmentController::class, 'export'])->name('assessments.export');
        Route::get('assessments/{employee}/edit', [CompetencyAssessmentController::class, 'edit'])->name('assessments.edit');
        Route::put('assessments/{employee}', [CompetencyAssessmentController::class, 'update'])->name('assessments.update');
        Route::post('assessments/{employee}/ai-suggest', [CompetencyAssessmentController::class, 'aiSuggest'])->name('assessments.ai-suggest');
        Route::get('assessments/{employee}/journey', [CompetencyAssessmentController::class, 'journey'])->name('assessments.journey');

        Route::get('reports', [CompetencyAssessmentController::class, 'index'])->name('reports.index');
        Route::get('reports/{employee}', [CompetencyAssessmentController::class, 'report'])->name('reports.show');

        // ── Training Tracker ──────────────────────────────────────────
        Route::resource('training-categories', TrainingCategoryController::class)->except(['show']);

        Route::get('training-providers/export', [TrainingProviderController::class, 'export'])
            ->name('training-providers.export');

        Route::resource('training-providers', TrainingProviderController::class);

        Route::get('trainings/export', [TrainingController::class, 'export'])
            ->name('trainings.export');

        Route::get('trainings/{training}/export', [TrainingController::class, 'exportSingle'])
            ->name('trainings.export-single');

        Route::resource('trainings', TrainingController::class);

// ── Training Reminders ──────────────────────────────────────
Route::post('trainings/{training}/send-reminder', [TrainingReminderController::class, 'send'])
    ->name('trainings.reminders.send');

        // ── Training Participants ────────────────────────────────────
        Route::prefix('trainings/{training}/participants')
            ->name('trainings.participants.')
            ->group(function () {

                Route::get('/', fn ($training) => redirect()->route('admin.trainings.show', $training))
                    ->name('index');

                Route::post('/', [TrainingParticipantController::class, 'store'])
                    ->name('store');

                Route::post('/add-subsidiary', [TrainingParticipantController::class, 'addAllFromSubsidiary'])
                    ->name('add-subsidiary');

                Route::post('/add-by-group', [TrainingParticipantController::class, 'addAllFromUdemyGroup'])
                    ->name('add-by-group');

                // ── Static DELETE routes MUST come before {participant} wildcard ──
                Route::delete('/bulk-destroy', [TrainingParticipantController::class, 'bulkDestroy'])
                    ->name('bulk-destroy');

                Route::delete('/destroy-all', [TrainingParticipantController::class, 'destroyAll'])
                    ->name('destroy-all');

                // ── Wildcard routes last ───────────────────────────────
                Route::put('{participant}', [TrainingParticipantController::class, 'update'])
                    ->name('update');

                Route::delete('{participant}', [TrainingParticipantController::class, 'destroy'])
                    ->name('destroy');
            });

        // ── Training Finances ─────────────────────────────────────────
        Route::resource('training-budgets', TrainingBudgetController::class);
        Route::resource('training-payments', TrainingPaymentController::class);

        Route::get('training-roi/analytics', [TrainingRoiController::class, 'analytics'])
            ->name('training-roi.analytics');
        Route::get('training-roi/trainings-for-period', [TrainingRoiController::class, 'trainingsForPeriod'])
            ->name('training-roi.trainings-for-period');

        Route::resource('training-roi', TrainingRoiController::class);

        Route::resource('revenues', RevenueController::class);

        // ── Training Evaluation & Reports ─────────────────────────────
        Route::get('training-evaluations/training/{training}/details',
            [TrainingEvaluationController::class, 'trainingDetails'])
            ->name('training-evaluations.training.details');

        Route::resource('training-evaluations', TrainingEvaluationController::class);

        Route::get('training-reports/training/{training}/details',
            [TrainingReportController::class, 'trainingDetails'])
            ->name('training-reports.training.details');

        Route::get('training-reports/employee/{employee}/details',
            [TrainingReportController::class, 'employeeDetails'])
            ->name('training-reports.employee.details');

        // Static route must come before the resource registration
        Route::get('training-reports/export', [TrainingReportController::class, 'export'])
            ->name('training-reports.export');

        Route::resource('training-reports', TrainingReportController::class);

        // ── Career Development & Succession Planning ───────────────────
        Route::resource('criticality-dimensions', CriticalityDimensionController::class)->except(['show']);

        // Static routes must come before the resource registration
        Route::get('critical-roles/report/export', [CriticalRoleController::class, 'exportReport'])
            ->name('critical-roles.report.export');
        Route::get('critical-roles/report/export-excel', [CriticalRoleController::class, 'exportReportExcel'])
            ->name('critical-roles.report.export-excel');

        Route::resource('critical-roles', CriticalRoleController::class)->except(['show']);
        Route::resource('successor-identification', SuccessorIdentificationController::class);
        Route::resource('successors', SuccessorController::class);
        Route::get('successors/{successor}/assess', [SuccessorController::class, 'assess'])
            ->name('successors.assess');
        Route::post('successors/{successor}/assess', [SuccessorController::class, 'storeAssessment'])
            ->name('successors.assess.store');
        Route::post('successors/{successor}/ai-suggest', [SuccessorController::class, 'aiSuggestIntervention'])
            ->name('successors.ai-suggest');
        // Static routes must come before the resource registration
        Route::get('development-plans/export', [DevelopmentPlanController::class, 'exportExcel'])
            ->name('development-plans.export');
        Route::get('development-plans/employees/{employee}/export/excel', [DevelopmentPlanController::class, 'exportEmployeeExcel'])
            ->name('development-plans.employees.export.excel');
        Route::get('development-plans/employees/{employee}/export/pdf', [DevelopmentPlanController::class, 'exportEmployeePdf'])
            ->name('development-plans.employees.export.pdf');
        Route::put('development-plans/interventions/{score}', [DevelopmentPlanController::class, 'updateIntervention'])
            ->name('development-plans.interventions.update');
        Route::post('development-plans/employees/{employee}/submit-for-approval', [DevelopmentPlanController::class, 'submitForApproval'])
            ->name('development-plans.employees.submit-for-approval');

        Route::resource('development-plans', DevelopmentPlanController::class)->except(['show']);

        // ── Performance Management: Cycle Administration ────────────────
        Route::get('performance-plans', [AdminPerformancePlanController::class, 'index'])
            ->name('performance-plans.index');
        Route::get('performance-plans/{plan}', [AdminPerformancePlanController::class, 'show'])
            ->name('performance-plans.show');
        Route::delete('performance-plans/{plan}', [AdminPerformancePlanController::class, 'destroy'])
            ->name('performance-plans.destroy');
        Route::post('performance-plans/{plan}/targets', [AdminPerformancePlanController::class, 'storeTarget'])
            ->name('performance-plans.targets.store');
        Route::put('performance-plans/{plan}/targets/{target}', [AdminPerformancePlanController::class, 'updateTarget'])
            ->name('performance-plans.targets.update');
        Route::delete('performance-plans/{plan}/targets/{target}', [AdminPerformancePlanController::class, 'destroyTarget'])
            ->name('performance-plans.targets.destroy');
        Route::post('performance-plans/{plan}/ld', [AdminPerformancePlanController::class, 'storeLd'])
            ->name('performance-plans.ld.store');
        Route::put('performance-plans/{plan}/ld/{ld}', [AdminPerformancePlanController::class, 'updateLd'])
            ->name('performance-plans.ld.update');
        Route::delete('performance-plans/{plan}/ld/{ld}', [AdminPerformancePlanController::class, 'destroyLd'])
            ->name('performance-plans.ld.destroy');
        Route::get('performance-plans/employee/{employee}/export', [AdminPerformancePlanController::class, 'exportEmployeeForm'])
            ->name('performance-plans.employee.export');
        Route::get('performance-plans/employee/{employee}/export.xlsx', [AdminPerformancePlanController::class, 'exportEmployeeExcel'])
            ->name('performance-plans.employee.export.excel');
        Route::get('performance-plans/employee/{employee}/export.pdf', [AdminPerformancePlanController::class, 'exportEmployeePdf'])
            ->name('performance-plans.employee.export.pdf');

        // ── Performance Improvement Plans — auto-generated, view/note/close only ──
        Route::prefix('performance-improvement-plans')->name('performance-improvement-plans.')->group(function () {
            Route::get('/', [AdminPerformanceImprovementPlanController::class, 'index'])->name('index');
            Route::get('{performance_improvement_plan}', [AdminPerformanceImprovementPlanController::class, 'show'])->name('show');
            Route::put('{performance_improvement_plan}/dates', [AdminPerformanceImprovementPlanController::class, 'updateDates'])->name('dates.update');
            Route::post('{performance_improvement_plan}/close', [AdminPerformanceImprovementPlanController::class, 'close'])->name('close');
            Route::post('{performance_improvement_plan}/reopen', [AdminPerformanceImprovementPlanController::class, 'reopen'])->name('reopen');
            Route::delete('{performance_improvement_plan}', [AdminPerformanceImprovementPlanController::class, 'destroy'])->name('destroy');
        });

        // ── Probation ────────────────────────────────────────────────
        Route::prefix('probations')->name('probations.')->group(function () {
            Route::get('/', [AdminProbationController::class, 'index'])->name('index');
            Route::get('create', [AdminProbationController::class, 'create'])->name('create');
            Route::post('/', [AdminProbationController::class, 'store'])->name('store');
            Route::get('{probation}', [AdminProbationController::class, 'show'])->name('show');
            Route::post('{probation}/finalize', [AdminProbationController::class, 'finalize'])->name('finalize');
            Route::get('{probation}/export.xlsx', [AdminProbationController::class, 'exportExcel'])->name('export.excel');
            Route::get('{probation}/export.pdf', [AdminProbationController::class, 'exportPdf'])->name('export.pdf');
            Route::delete('{probation}', [AdminProbationController::class, 'destroy'])->name('destroy');
        });

        Route::resource('performance-cycles', PerformanceCycleController::class)->except(['show']);
        Route::put('performance-cycles/{performance_cycle}/activate', [PerformanceCycleController::class, 'activate'])
            ->name('performance-cycles.activate');
        Route::put('performance-cycles/{performance_cycle}/archive', [PerformanceCycleController::class, 'archive'])
            ->name('performance-cycles.archive');
        Route::put('performance-cycles/{performance_cycle}/rating-bands', [PerformanceCycleController::class, 'updateRatingBands'])
            ->name('performance-cycles.rating-bands.update');

        Route::prefix('performance-cycles/{performance_cycle}/phases/{phase}')
            ->name('performance-cycles.phases.')
            ->group(function () {
                Route::put('/', [PerformanceCyclePhaseController::class, 'update'])->name('update');
                Route::post('open', [PerformanceCyclePhaseController::class, 'open'])->name('open');
                Route::post('close', [PerformanceCyclePhaseController::class, 'close'])->name('close');
                Route::get('reopenings/create', [PerformanceCyclePhaseController::class, 'createReopening'])
                    ->name('reopenings.create');
                Route::post('reopenings', [PerformanceCyclePhaseController::class, 'storeReopening'])
                    ->name('reopenings.store');
                Route::delete('reopenings/{reopening}', [PerformanceCyclePhaseController::class, 'destroyReopening'])
                    ->name('reopenings.destroy');
            });

        Route::get('performance-cycles/{performance_cycle}/completion', [PerformanceCycleController::class, 'completion'])
            ->name('performance-cycles.completion');

        Route::prefix('performance-cycles/{performance_cycle}/end-year-calibration')
            ->name('performance-cycles.end-year-calibration.')
            ->group(function () {
                Route::get('/', [PerformanceEndYearCalibrationController::class, 'index'])->name('index');
                Route::get('{plan}', [PerformanceEndYearCalibrationController::class, 'show'])->name('show');
                Route::put('{plan}', [PerformanceEndYearCalibrationController::class, 'update'])->name('update');
                Route::put('{plan}/core-values', [PerformanceEndYearCalibrationController::class, 'updateCoreValues'])->name('core-values.update');
                Route::put('{plan}/targets', [PerformanceEndYearCalibrationController::class, 'updateTargets'])->name('targets.update');
                Route::put('{plan}/ld', [PerformanceEndYearCalibrationController::class, 'updateLd'])->name('ld.update');
            });

        Route::get('performance-core-values', [CoreValueTemplateController::class, 'edit'])
            ->name('performance-core-values.edit');
        Route::put('performance-core-values', [CoreValueTemplateController::class, 'update'])
            ->name('performance-core-values.update');
    });

// ====================================================================
// MANAGER ROUTES
// ====================================================================
Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/export-pdf', [ManagerDashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');
        Route::get('/home', [ManagerDashboardController::class, 'home'])->name('home');
        Route::get('/about', [ManagerDashboardController::class, 'about'])->name('about');

        Route::get('assessments', [ManagerAssessmentController::class, 'index'])->name('assessments.index');
        Route::get('assessments/export', [ManagerAssessmentController::class, 'export'])->name('assessments.export');
        Route::get('assessments/{employee}/edit', [ManagerAssessmentController::class, 'edit'])->name('assessments.edit');
        Route::put('assessments/{employee}', [ManagerAssessmentController::class, 'update'])->name('assessments.update');
        Route::post('assessments/{employee}/ai-suggest', [ManagerAssessmentController::class, 'aiSuggest'])
            ->name('assessments.ai-suggest');
       Route::get('assessments/{employee}/journey', [ManagerAssessmentController::class, 'journey'])
    ->name('assessments.journey');   

        // ── Gap Reports ────────────────────────────────────────────
        // Sidebar links to manager.reports.index for the listing page,
        // and manager.reports.show for an individual employee's report.
        Route::get('reports', [ManagerAssessmentController::class, 'index'])->name('reports.index');
        Route::get('assessments/{employee}/report', [ManagerAssessmentController::class, 'report'])
    ->name('assessments.report');

        Route::get('course-recommendations', [CourseRecommendationController::class, 'index'])
            ->name('course-recommendations.index');
        Route::post('course-recommendations', [CourseRecommendationController::class, 'recommend'])
            ->name('course-recommendations.store');

        // ── Development Plans (competency recommendations + target dates) ──
        Route::get('development-plans', [ManagerDevelopmentPlanController::class, 'index'])
            ->name('development-plans.index');
        Route::get('development-plans/export', [ManagerDevelopmentPlanController::class, 'exportExcel'])
            ->name('development-plans.export');

        // ── Succession Planning, team-scoped ──────────────
        Route::get('successors', [ManagerSuccessorController::class, 'index'])
            ->name('successors.index');
        Route::get('successors/{successor}', [ManagerSuccessorController::class, 'show'])
            ->name('successors.show');
        Route::post('successors/{successor}/assess', [ManagerSuccessorController::class, 'storeAssessment'])
            ->name('successors.assess.store');
        Route::post('successors/{successor}/reopen', [ManagerSuccessorController::class, 'reopen'])
            ->name('successors.reopen');

        Route::get('succession-development-plan', [ManagerSuccessionDevelopmentPlanController::class, 'index'])
            ->name('succession-development-plan.index');
        Route::get('succession-development-plan/employees/{employee}/export/excel', [ManagerSuccessionDevelopmentPlanController::class, 'exportEmployeeExcel'])
            ->name('succession-development-plan.employees.export.excel');
        Route::get('succession-development-plan/employees/{employee}/export/pdf', [ManagerSuccessionDevelopmentPlanController::class, 'exportEmployeePdf'])
            ->name('succession-development-plan.employees.export.pdf');
        Route::put('succession-development-plan/interventions/{score}', [ManagerSuccessionDevelopmentPlanController::class, 'updateIntervention'])
            ->name('succession-development-plan.interventions.update');
        Route::post('succession-development-plan/employees/{employee}/approve', [ManagerSuccessionDevelopmentPlanController::class, 'approve'])
            ->name('succession-development-plan.employees.approve');
        Route::post('succession-development-plan/employees/{employee}/reopen', [ManagerSuccessionDevelopmentPlanController::class, 'reopen'])
            ->name('succession-development-plan.employees.reopen');

        Route::get('/my-team/trainings', [TeamTrainingController::class, 'index'])
            ->name('team-trainings.index');

        Route::get('/my-team/trainings/{participant}', [TeamTrainingController::class, 'show'])
            ->name('team-trainings.show');    

                // ── Training Reports (view-only) ──────────────────────────
        Route::get('training-reports', [ManagerTrainingReportController::class, 'index'])
            ->name('training-reports.index');
        Route::get('training-reports/{trainingReport}', [ManagerTrainingReportController::class, 'show'])
            ->name('training-reports.show');

        // ── Performance Management: Target Setting review ────────────
        Route::prefix('performance')->name('performance.')->group(function () {
            Route::get('plans', [ManagerPerformancePlanController::class, 'index'])->name('plans.index');
            Route::get('plans/{plan}', [ManagerPerformancePlanController::class, 'review'])->name('plans.review');
            Route::post('plans/{plan}/approve', [ManagerPerformancePlanController::class, 'approve'])->name('plans.approve');
            Route::post('plans/{plan}/return', [ManagerPerformancePlanController::class, 'returnPlan'])->name('plans.return');

            Route::post('plans/{plan}/targets', [ManagerPerformancePlanController::class, 'storeTarget'])->name('plans.targets.store');
            Route::put('plans/{plan}/targets/{target}', [ManagerPerformancePlanController::class, 'updateTarget'])->name('plans.targets.update');
            Route::delete('plans/{plan}/targets/{target}', [ManagerPerformancePlanController::class, 'destroyTarget'])->name('plans.targets.destroy');
            Route::post('plans/{plan}/ld', [ManagerPerformancePlanController::class, 'storeLd'])->name('plans.ld.store');
            Route::put('plans/{plan}/ld/{ld}', [ManagerPerformancePlanController::class, 'updateLd'])->name('plans.ld.update');
            Route::delete('plans/{plan}/ld/{ld}', [ManagerPerformancePlanController::class, 'destroyLd'])->name('plans.ld.destroy');

            Route::get('plans/{plan}/mid-year', [ManagerMidYearReviewController::class, 'review'])->name('plans.mid-year');
            Route::post('plans/{plan}/mid-year/assessment/draft', [ManagerMidYearReviewController::class, 'assessmentDraft'])->name('plans.mid-year.assessment.draft');
            Route::post('plans/{plan}/mid-year/assessment/submit', [ManagerMidYearReviewController::class, 'assessmentSubmit'])->name('plans.mid-year.assessment.submit');

            Route::get('plans/{plan}/end-year', [ManagerEndYearReviewController::class, 'review'])->name('plans.end-year');
            Route::post('plans/{plan}/end-year/assessment/draft', [ManagerEndYearReviewController::class, 'assessmentDraft'])->name('plans.end-year.assessment.draft');
            Route::post('plans/{plan}/end-year/assessment/submit', [ManagerEndYearReviewController::class, 'assessmentSubmit'])->name('plans.end-year.assessment.submit');
        });

        // ── Performance Improvement Plans — auto-generated, own team only ──
        Route::prefix('performance-improvement-plans')->name('performance-improvement-plans.')->group(function () {
            Route::get('/', [ManagerPerformanceImprovementPlanController::class, 'index'])->name('index');
            Route::get('{performance_improvement_plan}', [ManagerPerformanceImprovementPlanController::class, 'show'])->name('show');
            Route::post('{performance_improvement_plan}/submit-for-approval', [ManagerPerformanceImprovementPlanController::class, 'submitForApproval'])->name('submit-for-approval');
        });

        // ── Probation — own team only ────────────────────────────────
        Route::prefix('probations')->name('probations.')->group(function () {
            Route::get('/', [ManagerProbationController::class, 'index'])->name('index');
            Route::get('{probation}', [ManagerProbationController::class, 'show'])->name('show');
            Route::post('{probation}/submit-evaluation', [ManagerProbationController::class, 'submitEvaluation'])->name('submit-evaluation');
            Route::get('{probation}/export.xlsx', [ManagerProbationController::class, 'exportExcel'])->name('export.excel');
            Route::get('{probation}/export.pdf', [ManagerProbationController::class, 'exportPdf'])->name('export.pdf');
        });
    });

// ====================================================================
// EMPLOYEE ROUTES
// ====================================================================
Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
        Route::get('/home', [EmployeeDashboardController::class, 'home'])->name('home');
        Route::get('/about', [EmployeeDashboardController::class, 'about'])->name('about');

        Route::get('/assessments', [EmployeeAssessmentController::class, 'results'])->name('assessments');
        Route::get('/assessments/self', [EmployeeAssessmentController::class, 'selfAssessForm'])->name('assessments.self');
        Route::post('/assessments/self', [EmployeeAssessmentController::class, 'storeSelfAssess'])->name('assessments.self.store');
        Route::get('/assessments/results', [EmployeeAssessmentController::class, 'results'])->name('assessments.results');
       Route::get('/assessments/journey', [EmployeeAssessmentController::class, 'journey'])
    ->name('assessments.journey');

// ── Training Reports & Evaluation (submitted together, mandatory) ──
Route::get('/reports', [EmployeeAssessmentController::class, 'reports'])->name('reports');
Route::get('/reports/{trainingReport}', [EmployeeAssessmentController::class, 'reportShow'])->name('reports.show');
Route::get('/reports/{trainingReport}/fill', [EmployeeAssessmentController::class, 'reportFill'])->name('reports.fill');
Route::get('/reports/{trainingReport}/evaluation', [EmployeeAssessmentController::class, 'evaluationFill'])->name('evaluations.fill');
Route::post('/reports/{trainingReport}/evaluation', [EmployeeAssessmentController::class, 'evaluationFillStore'])->name('evaluations.fill.store');

Route::get('/trainings', [App\Http\Controllers\Employee\TrainingController::class, 'index'])->name('trainings');
Route::patch('/trainings/{participant}/completion-status', [App\Http\Controllers\Employee\TrainingController::class, 'updateCompletionStatus'])
    ->name('trainings.update-completion-status');

// Single form: report fields + evaluation fields, single submit.
Route::post('/reports/{trainingReport}/fill', [EmployeeAssessmentController::class, 'reportFillStore'])->name('reports.fill.store');

// ── Performance Management: Target Setting ──────────────────
Route::prefix('performance')->name('performance.')->group(function () {
    Route::get('/plan', [EmployeePerformancePlanController::class, 'show'])->name('plan');
    Route::post('/plan/submit', [EmployeePerformancePlanController::class, 'submit'])->name('plan.submit');

    Route::post('/plan/targets', [EmployeePerformancePlanController::class, 'storeTarget'])->name('plan.targets.store');
    Route::put('/plan/targets/{target}', [EmployeePerformancePlanController::class, 'updateTarget'])->name('plan.targets.update');
    Route::delete('/plan/targets/{target}', [EmployeePerformancePlanController::class, 'destroyTarget'])->name('plan.targets.destroy');

    Route::post('/plan/ld', [EmployeePerformancePlanController::class, 'storeLd'])->name('plan.ld.store');
    Route::put('/plan/ld/{ld}', [EmployeePerformancePlanController::class, 'updateLd'])->name('plan.ld.update');
    Route::delete('/plan/ld/{ld}', [EmployeePerformancePlanController::class, 'destroyLd'])->name('plan.ld.destroy');

    Route::get('/plan/mid-year', [EmployeeMidYearReviewController::class, 'show'])->name('mid-year');
    Route::post('/plan/mid-year/draft', [EmployeeMidYearReviewController::class, 'saveDraft'])->name('mid-year.draft');
    Route::post('/plan/mid-year/submit', [EmployeeMidYearReviewController::class, 'submit'])->name('mid-year.submit');

    Route::get('/plan/end-year', [EmployeeEndYearReviewController::class, 'show'])->name('end-year');
    Route::post('/plan/end-year/draft', [EmployeeEndYearReviewController::class, 'saveDraft'])->name('end-year.draft');
    Route::post('/plan/end-year/submit', [EmployeeEndYearReviewController::class, 'submit'])->name('end-year.submit');

    Route::post('/plan/{plan}/attachments', [PlanAttachmentController::class, 'store'])->name('plan.attachments.store');
    Route::delete('/plan/attachments/{attachment}', [PlanAttachmentController::class, 'destroy'])->name('plan.attachments.destroy');

    Route::get('/history', [EmployeePerformanceHistoryController::class, 'index'])->name('history');
    Route::get('/history/{plan}', [EmployeePerformanceHistoryController::class, 'show'])->name('history.show');
});

// ── Performance Improvement Plans — auto-generated, own record only ──
Route::prefix('performance-improvement-plans')->name('performance-improvement-plans.')->group(function () {
    Route::get('/', [EmployeePerformanceImprovementPlanController::class, 'index'])->name('index');
    Route::get('{performance_improvement_plan}', [EmployeePerformanceImprovementPlanController::class, 'show'])->name('show');
});

// ── Probation — own record only, view only ──
Route::prefix('probations')->name('probations.')->group(function () {
    Route::get('/', [EmployeeProbationController::class, 'index'])->name('index');
    Route::get('{probation}', [EmployeeProbationController::class, 'show'])->name('show');
    Route::post('{probation}/submit-feedback', [EmployeeProbationController::class, 'submitFeedback'])->name('submit-feedback');
});

// ── Development Plan — own record only, view only ──
Route::get('development-plan', [EmployeeDevelopmentPlanController::class, 'show'])->name('development-plan.show');

// ── Succession Development Plan — own record only, view only ──
Route::get('succession-development-plan', [EmployeeSuccessionDevelopmentPlanController::class, 'show'])->name('succession-development-plan.show');
Route::get('succession-development-plan/export/excel', [EmployeeSuccessionDevelopmentPlanController::class, 'exportExcel'])->name('succession-development-plan.export.excel');
Route::get('succession-development-plan/export/pdf', [EmployeeSuccessionDevelopmentPlanController::class, 'exportPdf'])->name('succession-development-plan.export.pdf');
    });

    Route::get('/employee/reports/{trainingReport}/fill-test', function (\App\Models\TrainingReport $trainingReport) {
    $trainingReport->load(['training.provider', 'lessons', 'actions', 'supportRequests', 'signature', 'evaluation']);
    return view('employee.reports.fill-test', compact('trainingReport'));
})->middleware('auth');

require __DIR__ . '/auth.php';

// Switch view
Route::middleware('auth')
    ->post('switch-view', \App\Http\Controllers\SwitchViewController::class)
    ->name('switch.view');

// Performance plan attachments — shared download reachable by the plan's
// employee, their manager, or Admin (role check lives in the controller).
Route::middleware('auth')
    ->get('performance-plan-attachments/{attachment}/download', [PerformancePlanAttachmentController::class, 'download'])
    ->name('performance-plan-attachments.download');