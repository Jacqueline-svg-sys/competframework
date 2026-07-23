<?php

namespace App\Exports;

use App\Exports\Sheets\EmployeeIdentificationSheet;
use App\Exports\Sheets\EmployeeInterventionsSheet;
use App\Exports\Sheets\EmployeeOverviewSheet;
use App\Exports\Sheets\EmployeeRecommendationsSheet;
use App\Exports\Sheets\EmployeeSuccessorNominationsSheet;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class EmployeeDevelopmentPlanExport implements WithMultipleSheets
{
    public function __construct(private Employee $employee) {}

    public function sheets(): array
    {
        return [
            'Overview' => new EmployeeOverviewSheet($this->employee),
            'Successor Identification' => new EmployeeIdentificationSheet($this->employee),
            'Successor Nominations' => new EmployeeSuccessorNominationsSheet($this->employee->id),
            'Competency Recommendations' => new EmployeeRecommendationsSheet($this->employee->id),
            'Succession Pipeline' => new EmployeeInterventionsSheet($this->employee->id),
        ];
    }
}
