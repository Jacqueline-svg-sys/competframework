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

use App\Http\Controllers\Manager\ManagerDashboardController;
use App\Http\Controllers\Manager\AssessmentController as ManagerAssessmentController;
use App\Http\Controllers\Manager\CourseRecommendationController; // ← NEW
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
// Smart redirect — sends each role to their own dashboard
// ====================================================================
Route::get('/dashboard', RedirectController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/redirect', RedirectController::class)
    ->middleware(['auth', 'verified'])
    ->name('redirect');

// Profile routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ====================================================================
// Notification Routes
// ====================================================================
Route::middleware('auth')->group(function () {
    Route::get('notifications',                [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::get('notifications/{id}/read',      [NotificationController::class, 'markRead'])->name('notifications.markRead');
});

// ====================================================================
// AJAX Endpoints
// ====================================================================
Route::middleware('auth')->prefix('ajax')->name('ajax.')->group(function () {
    Route::get('companies-by-subsidiary', [EmployeeController::class, 'getCompaniesBySubsidiary'])
         ->name('companies.by-subsidiary');
    Route::get('departments-by-company', [EmployeeController::class, 'getDepartmentsByCompany'])
         ->name('departments.by-company');
});

// ====================================================================
// Admin Routes
// ====================================================================
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard',            [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/export',     [AdminDashboardController::class, 'export'])->name('dashboard.export');
        Route::get('/dashboard/export-pdf', [AdminDashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');

        // Users
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        // Subsidiaries
        Route::get('subsidiaries', [SubsidiaryController::class, 'index'])->name('subsidiaries.index');
        Route::get('subsidiaries/create', [SubsidiaryController::class, 'create'])->name('subsidiaries.create');
        Route::post('subsidiaries', [SubsidiaryController::class, 'store'])->name('subsidiaries.store');
        Route::get('subsidiaries/{subsidiary}/edit', [SubsidiaryController::class, 'edit'])->name('subsidiaries.edit');
        Route::put('subsidiaries/{subsidiary}', [SubsidiaryController::class, 'update'])->name('subsidiaries.update');
        Route::delete('subsidiaries/{subsidiary}', [SubsidiaryController::class, 'destroy'])->name('subsidiaries.destroy');

        // Companies
        Route::get('companies', [CompanyController::class, 'index'])->name('companies.index');
        Route::get('companies/create', [CompanyController::class, 'create'])->name('companies.create');
        Route::post('companies', [CompanyController::class, 'store'])->name('companies.store');
        Route::get('companies/{company}/edit', [CompanyController::class, 'edit'])->name('companies.edit');
        Route::put('companies/{company}', [CompanyController::class, 'update'])->name('companies.update');
        Route::delete('companies/{company}', [CompanyController::class, 'destroy'])->name('companies.destroy');

        // Departments
        Route::get('departments', [DepartmentController::class, 'index'])->name('departments.index');
        Route::get('departments/create', [DepartmentController::class, 'create'])->name('departments.create');
        Route::post('departments', [DepartmentController::class, 'store'])->name('departments.store');
        Route::get('departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit');
        Route::put('departments/{department}', [DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy');

        // Employees
        Route::get('employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::delete('employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy');

        // Competencies
        Route::get('competencies', [CompetencyController::class, 'index'])->name('competencies.index');
        Route::get('competencies/create', [CompetencyController::class, 'create'])->name('competencies.create');
        Route::post('competencies', [CompetencyController::class, 'store'])->name('competencies.store');
        Route::get('competencies/{competency}/edit', [CompetencyController::class, 'edit'])->name('competencies.edit');
        Route::put('competencies/{competency}', [CompetencyController::class, 'update'])->name('competencies.update');
        Route::delete('competencies/{competency}', [CompetencyController::class, 'destroy'])->name('competencies.destroy');

        // Competency Profiles
        Route::get('competency-profiles', [CompetencyProfileController::class, 'index'])
             ->name('competency-profiles.index');
        Route::get('competency-profiles/{jobGrade}/edit', [CompetencyProfileController::class, 'edit'])
             ->name('competency-profiles.edit');
        Route::put('competency-profiles/{jobGrade}', [CompetencyProfileController::class, 'update'])
             ->name('competency-profiles.update');

        // Assessments
        Route::get('assessments/export', [CompetencyAssessmentController::class, 'export'])
             ->name('assessments.export');
        Route::get('assessments', [CompetencyAssessmentController::class, 'index'])
             ->name('assessments.index');
        Route::get('assessments/{employee}/edit', [CompetencyAssessmentController::class, 'edit'])
             ->name('assessments.edit');
        Route::put('assessments/{employee}', [CompetencyAssessmentController::class, 'update'])
             ->name('assessments.update');
        Route::post('assessments/{employee}/ai-suggest', [CompetencyAssessmentController::class, 'aiSuggest'])
     ->name('assessments.ai-suggest');

        // Reports
        Route::get('reports', [CompetencyAssessmentController::class, 'index'])
             ->name('reports.index');
        Route::get('reports/{employee}', [CompetencyAssessmentController::class, 'report'])
             ->name('reports.show');
    });

// ====================================================================
// Manager Routes
// ====================================================================
Route::middleware(['auth', 'role:manager'])
    ->prefix('manager')
    ->name('manager.')
    ->group(function () {

        Route::get('/dashboard',            [ManagerDashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/export-pdf', [ManagerDashboardController::class, 'exportPdf'])->name('dashboard.export-pdf');
        Route::get('/home',                 [ManagerDashboardController::class, 'home'])->name('home');
        Route::get('/about',                [ManagerDashboardController::class, 'about'])->name('about');

        Route::get('assessments',                   [ManagerAssessmentController::class, 'index'])->name('assessments.index');
        Route::get('assessments/export',            [ManagerAssessmentController::class, 'export'])->name('assessments.export');
        Route::get('assessments/export/{employee}', [ManagerAssessmentController::class, 'export'])->name('assessments.export.single');
        Route::get('assessments/{employee}/edit',   [ManagerAssessmentController::class, 'edit'])->name('assessments.edit');
        Route::put('assessments/{employee}',        [ManagerAssessmentController::class, 'update'])->name('assessments.update');

        Route::get('reports/{employee}', [ManagerAssessmentController::class, 'report'])->name('reports.show');
        Route::post('assessments/{employee}/ai-suggest', [ManagerAssessmentController::class, 'aiSuggest'])->name('assessments.ai-suggest');

        // ── Course Recommendations (NEW) ──────────────────────
        Route::get('course-recommendations',  [CourseRecommendationController::class, 'index'])->name('course-recommendations.index');
        Route::post('course-recommendations', [CourseRecommendationController::class, 'recommend'])->name('course-recommendations.store');
    });

// ====================================================================
// Employee Routes
// ====================================================================
Route::middleware(['auth', 'role:employee'])
    ->prefix('employee')
    ->name('employee.')
    ->group(function () {

        Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])->name('dashboard');
        Route::get('/home',      [EmployeeDashboardController::class, 'home'])->name('home');
        Route::get('/about',     [EmployeeDashboardController::class, 'about'])->name('about');

        // Results: view self + manager scores side by side
        Route::get('/assessments', [EmployeeAssessmentController::class, 'results'])->name('assessments');

        // ── Self-Assessment ────────────────────────────────────
        Route::get('/assessments/self',  [EmployeeAssessmentController::class, 'selfAssessForm'])->name('assessments.self');
        Route::post('/assessments/self', [EmployeeAssessmentController::class, 'storeSelfAssess'])->name('assessments.self.store');
    });

require __DIR__.'/auth.php';

Route::middleware('auth')->post('switch-view', \App\Http\Controllers\SwitchViewController::class)->name('switch.view');