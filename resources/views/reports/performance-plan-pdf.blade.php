<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Performance Record — {{ $employee->full_name }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1f2937;
        }

        .header {
            background: #8B0000;
            color: #ffffff;
            text-align: center;
            padding: 24px 20px 18px;
        }
        .header h1 { font-size: 20px; font-weight: 700; letter-spacing: .3px; margin-bottom: 4px; }
        .header p { font-size: 11px; opacity: .88; }

        .body { padding: 20px 24px; }

        .cycle-block { margin-bottom: 10px; }
        .cycle-block.with-break { page-break-after: always; }

        .cycle-title {
            font-size: 14px;
            font-weight: 700;
            color: #8B0000;
            margin-bottom: 2px;
        }
        .cycle-status { font-size: 9px; color: #6b7280; margin-bottom: 14px; }

        .section-title {
            font-size: 10.5px;
            font-weight: 700;
            color: #8B0000;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 8px;
            margin-top: 16px;
        }
        .section-title:first-child { margin-top: 0; }

        .summary-box {
            background: #fdf2f2;
            border: 1px solid #f3d6d6;
            border-radius: 6px;
            padding: 10px 14px;
            margin-bottom: 6px;
            font-size: 9.5px;
        }
        .summary-box .row { margin-bottom: 3px; }
        .summary-box .label { color: #6b7280; font-weight: 700; text-transform: uppercase; font-size: 8px; letter-spacing: .05em; }

        .stat-cols { width: 100%; }
        .stat-col { display: inline-block; width: 32%; vertical-align: top; margin-right: 1%; }
        .stat-col .stat-title { font-weight: 700; text-transform: uppercase; font-size: 8px; letter-spacing: .05em; color: #6b7280; margin-bottom: 3px; }
        .stat-col p { margin-bottom: 1px; }

        table.data { width: 100%; border-collapse: collapse; margin-bottom: 6px; }
        table.data th {
            background: #f5f5f7;
            color: #6b7280;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: .06em;
            text-align: left;
            padding: 7px 8px;
            border-bottom: 2px solid #e5e7eb;
        }
        table.data td {
            padding: 7px 8px;
            border-bottom: 1px solid #f1f1f1;
            vertical-align: top;
        }

        .empty { font-size: 9.5px; color: #9ca3af; padding: 8px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Performance Record</h1>
        <p>
            {{ $employee->full_name }} &middot; {{ $employee->job_title ?? 'No job title' }}
            &middot; Generated {{ now()->format('F j, Y \a\t g:i A') }}
        </p>
    </div>

    <div class="body">
        @php
            $section = $section ?? 'all';
            $showComments = $showComments ?? false;
        @endphp
        @forelse ($plans as $plan)
            @php
                $isCoreValueScore = fn ($score) => \App\Models\PerformancePlanCoreValue::frequencyLabel($score);
                $bandFor = function ($score) use ($plan) {
                    if ($score === null || ! $plan->cycle) {
                        return null;
                    }
                    return \App\Models\PerformanceRatingBand::bandFor($plan->cycle, $score);
                };
                $midYearStarted = $plan->mid_year_self_submitted_at || $plan->mid_year_supervisor_submitted_at;
                $endYearStarted = $plan->end_year_self_submitted_at || $plan->end_year_supervisor_submitted_at;
                $midYearSelfOverall = $plan->midYearSelfOverallScore();
                $midYearSupervisorOverall = $plan->midYearSupervisorOverallScore();
                $midYearFinal = $plan->isCalibrated() ? $plan->calibrationFinalScore() : null;
                $endYearSelfOverall = $plan->endYearSelfOverallScore();
                $endYearSupervisorOverall = $plan->endYearSupervisorOverallScore();
                $endYearFinal = $plan->isEndYearCalibrated() ? $plan->endYearCalibrationFinalScore() : null;
            @endphp

            <div class="cycle-block {{ ! $loop->last ? 'with-break' : '' }}">
                <p class="cycle-title">{{ $plan->cycle->name ?? 'Cycle deleted' }}</p>
                <p class="cycle-status">Target Setting: {{ \App\Models\PerformancePlan::STATUSES[$plan->status] ?? $plan->status }}</p>

                @if (in_array($section, ['all', 'target-setting']))
                    <p class="section-title">Target Setting — Core Values, Targets &amp; L&amp;D</p>
                    <table class="data">
                        <thead>
                            <tr><th>Section</th><th>Title</th><th>Detail</th><th>Weight %</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($plan->coreValues as $cv)
                                <tr><td>Core Value</td><td>{{ $cv->core_value }}</td><td>{{ $cv->target }}</td><td>{{ $cv->weight }}%</td></tr>
                            @empty
                            @endforelse
                            @forelse ($plan->targets as $target)
                                <tr><td>Individual Target</td><td>{{ $target->key_performance_area }}</td><td>{{ $target->objective }}</td><td>{{ $target->weight }}%</td></tr>
                            @empty
                            @endforelse
                            @forelse ($plan->ldObjectives as $ld)
                                <tr><td>Learning &amp; Development</td><td>{{ $ld->learning_need }}</td><td>{{ $ld->development_activity }}</td><td>{{ $ld->weight }}%</td></tr>
                            @empty
                            @endforelse
                            @if ($plan->coreValues->isEmpty() && $plan->targets->isEmpty() && $plan->ldObjectives->isEmpty())
                                <tr><td colspan="4">No items recorded for this cycle.</td></tr>
                            @endif
                        </tbody>
                    </table>
                @endif

                @if (in_array($section, ['all', 'mid-year']))
                <p class="section-title">Mid-Year Review</p>
                @if ($midYearStarted)
                    <div class="summary-box">
                        <p class="row"><span class="label">Overall Score</span></p>
                        <div class="stat-cols">
                            @include('reports.partials.score-stat', ['label' => 'Self', 'score' => $midYearSelfOverall, 'band' => $bandFor($midYearSelfOverall)])
                            @include('reports.partials.score-stat', ['label' => 'Supervisor', 'score' => $midYearSupervisorOverall, 'band' => $bandFor($midYearSupervisorOverall)])
                            @include('reports.partials.score-stat', ['label' => 'Calibrated', 'score' => $midYearFinal, 'band' => $bandFor($midYearFinal), 'notReadyText' => 'Not calibrated'])
                        </div>
                    </div>
                    <table class="data">
                        <thead>
                            <tr>
                                <th>Section</th><th>Title</th><th>Weight %</th><th>Self</th>
                                @if ($showComments)<th>Self Comment</th>@endif
                                <th>Supervisor</th>
                                @if ($showComments)<th>Supervisor Comment</th>@endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($plan->coreValues as $cv)
                                <tr>
                                    <td>Core Value</td><td>{{ $cv->core_value }}</td><td>{{ $cv->weight }}%</td>
                                    <td>{{ $isCoreValueScore($cv->mid_year_self_score) ?? '—' }}</td>
                                    @if ($showComments)<td>{{ $cv->mid_year_self_comment ?: '—' }}</td>@endif
                                    <td>{{ $isCoreValueScore($cv->mid_year_supervisor_score) ?? '—' }}</td>
                                    @if ($showComments)<td>{{ $cv->mid_year_supervisor_comment ?: '—' }}</td>@endif
                                </tr>
                            @endforeach
                            @foreach ($plan->targets as $target)
                                <tr>
                                    <td>Individual Target</td><td>{{ $target->key_performance_area }}</td><td>{{ $target->weight }}%</td>
                                    <td>{{ $target->mid_year_self_score !== null ? $target->mid_year_self_score . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $target->mid_year_self_comment ?: '—' }}</td>@endif
                                    <td>{{ $target->mid_year_supervisor_score !== null ? $target->mid_year_supervisor_score . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $target->mid_year_supervisor_comment ?: '—' }}</td>@endif
                                </tr>
                            @endforeach
                            @foreach ($plan->ldObjectives as $ld)
                                <tr>
                                    <td>Learning &amp; Development</td><td>{{ $ld->learning_need }}</td><td>{{ $ld->weight }}%</td>
                                    <td>{{ $ld->mid_year_self_score !== null ? $ld->mid_year_self_score . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $ld->mid_year_self_comment ?: '—' }}</td>@endif
                                    <td>{{ $ld->mid_year_supervisor_score !== null ? $ld->mid_year_supervisor_score . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $ld->mid_year_supervisor_comment ?: '—' }}</td>@endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty">No Mid-Year Review recorded for this cycle.</p>
                @endif
                @endif

                @if (in_array($section, ['all', 'end-year']))
                <p class="section-title">End-Year Review</p>
                @if ($endYearStarted)
                    <div class="summary-box">
                        <p class="row"><span class="label">Overall Score</span></p>
                        <div class="stat-cols">
                            @include('reports.partials.score-stat', ['label' => 'Self', 'score' => $endYearSelfOverall, 'band' => $bandFor($endYearSelfOverall)])
                            @include('reports.partials.score-stat', ['label' => 'Supervisor', 'score' => $endYearSupervisorOverall, 'band' => $bandFor($endYearSupervisorOverall)])
                            @include('reports.partials.score-stat', ['label' => 'Final Calibration', 'score' => $endYearFinal, 'band' => $bandFor($endYearFinal), 'notReadyText' => 'Not calibrated'])
                        </div>
                        @if ($plan->isEndYearCalibrated())
                            <div class="row"><span class="label">Approved By:</span> {{ $plan->end_year_calibrated_by_name ?? $plan->endYearCalibratedBy?->name ?? 'Unknown' }} on {{ $plan->end_year_calibrated_at->format('d M Y') }}</div>
                        @endif
                    </div>
                    <table class="data">
                        <thead>
                            <tr>
                                <th>Section</th><th>Title</th><th>Weight %</th><th>Self</th>
                                @if ($showComments)<th>Self Comment</th>@endif
                                <th>Supervisor</th>
                                @if ($showComments)<th>Supervisor Comment</th>@endif
                                <th>Calibration</th>
                                @if ($showComments)<th>Calibration Comment</th>@endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($plan->coreValues as $cv)
                                <tr>
                                    <td>Core Value</td><td>{{ $cv->core_value }}</td><td>{{ $cv->weight }}%</td>
                                    <td>{{ $isCoreValueScore($cv->end_year_self_score) ?? '—' }}</td>
                                    @if ($showComments)<td>{{ $cv->end_year_self_comment ?: '—' }}</td>@endif
                                    <td>{{ $isCoreValueScore($cv->end_year_supervisor_score) ?? '—' }}</td>
                                    @if ($showComments)<td>{{ $cv->end_year_supervisor_comment ?: '—' }}</td>@endif
                                    <td>{{ $isCoreValueScore($cv->end_year_calibration_score ?? $cv->end_year_supervisor_score) ?? '—' }}</td>
                                    @if ($showComments)<td>{{ $cv->end_year_calibration_comment ?: '—' }}</td>@endif
                                </tr>
                            @endforeach
                            @foreach ($plan->targets as $target)
                                <tr>
                                    <td>Individual Target</td><td>{{ $target->key_performance_area }}</td><td>{{ $target->weight }}%</td>
                                    <td>{{ $target->end_year_self_score !== null ? $target->end_year_self_score . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $target->end_year_self_comment ?: '—' }}</td>@endif
                                    <td>{{ $target->end_year_supervisor_score !== null ? $target->end_year_supervisor_score . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $target->end_year_supervisor_comment ?: '—' }}</td>@endif
                                    <td>{{ ($target->end_year_calibration_score ?? $target->end_year_supervisor_score) !== null ? ($target->end_year_calibration_score ?? $target->end_year_supervisor_score) . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $target->end_year_calibration_comment ?: '—' }}</td>@endif
                                </tr>
                            @endforeach
                            @foreach ($plan->ldObjectives as $ld)
                                <tr>
                                    <td>Learning &amp; Development</td><td>{{ $ld->learning_need }}</td><td>{{ $ld->weight }}%</td>
                                    <td>{{ $ld->end_year_self_score !== null ? $ld->end_year_self_score . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $ld->end_year_self_comment ?: '—' }}</td>@endif
                                    <td>{{ $ld->end_year_supervisor_score !== null ? $ld->end_year_supervisor_score . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $ld->end_year_supervisor_comment ?: '—' }}</td>@endif
                                    <td>{{ ($ld->end_year_calibration_score ?? $ld->end_year_supervisor_score) !== null ? ($ld->end_year_calibration_score ?? $ld->end_year_supervisor_score) . '%' : '—' }}</td>
                                    @if ($showComments)<td>{{ $ld->end_year_calibration_comment ?: '—' }}</td>@endif
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="empty">No End-Year Review recorded for this cycle.</p>
                @endif
                @endif
            </div>
        @empty
            <p class="empty">No performance plans recorded for this employee.</p>
        @endforelse
    </div>
</body>
</html>
