<?php

namespace App\Exports;

use App\Exports\Sheets\PerformanceEndYearSheet;
use App\Exports\Sheets\PerformanceMidYearSheet;
use App\Exports\Sheets\PerformanceTargetSettingSheet;
use App\Models\Employee;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

/**
 * One employee's Performance Management record — Target Setting, Mid-Year
 * Review, and End-Year Review — optionally narrowed to a single cycle
 * (year) and/or a single section; defaults to every cycle and all three
 * sections.
 */
class PerformancePlansExport implements WithMultipleSheets
{
    public const SECTIONS = ['target-setting', 'mid-year', 'end-year'];

    public function __construct(
        private Employee $employee,
        private ?int $cycleId = null,
        private string $section = 'all',
        private bool $showComments = false
    ) {}

    public function sheets(): array
    {
        $sheets = [];

        if ($this->includes('target-setting')) {
            $sheets['Target Setting'] = new PerformanceTargetSettingSheet($this->employee, $this->cycleId);
        }

        if ($this->includes('mid-year')) {
            $sheets['Mid-Year Review'] = new PerformanceMidYearSheet($this->employee, $this->cycleId, $this->showComments);
        }

        if ($this->includes('end-year')) {
            $sheets['End-Year Review'] = new PerformanceEndYearSheet($this->employee, $this->cycleId, $this->showComments);
        }

        return $sheets;
    }

    private function includes(string $section): bool
    {
        return $this->section === 'all' || $this->section === $section;
    }
}
