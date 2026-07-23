<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Development Plan — {{ $employee->full_name }}</title>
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

        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #8B0000;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 8px;
            margin-top: 20px;
        }
        .section-title:first-child { margin-top: 0; }

        .classification-box {
            background: #fdf2f2;
            border: 1px solid #f3d6d6;
            border-radius: 6px;
            padding: 12px 16px;
            margin-bottom: 6px;
        }
        .classification-box .rating { font-size: 9px; color: #6b7280; margin-bottom: 2px; }
        .classification-box .title { font-size: 14px; font-weight: 700; color: #8B0000; margin-bottom: 6px; }
        .classification-box .desc { font-size: 9.5px; color: #374151; margin-bottom: 8px; }
        .classification-box .action-label { font-size: 8px; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: .06em; margin-bottom: 2px; }
        .classification-box .action { font-size: 9.5px; color: #374151; }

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

        .notes-box {
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 12px 16px;
            font-size: 9.5px;
            color: #374151;
            white-space: pre-wrap;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Development Plan</h1>
        <p>
            {{ $employee->full_name }} &middot; {{ $employee->job_title ?? 'No job title' }}
            &middot; Generated {{ now()->format('F j, Y \a\t g:i A') }}
        </p>
    </div>

    <div class="body">
        <p class="section-title">9-Box Position / Talent Classification</p>
        @if ($box)
            <div class="classification-box">
                <p class="rating">{{ $identification->potential_rating }} / {{ $identification->performance_rating }}</p>
                <p class="title">{{ $box['classification'] }}</p>
                <p class="desc">{{ $box['description'] }}</p>
                <p class="action-label">Recommended Development Action</p>
                <p class="action">{{ $box['action'] }}</p>
            </div>
        @else
            <p class="desc">This employee hasn't been classified on the 9-Box grid yet.</p>
        @endif

        <p class="section-title">Successor Identification</p>
        @if ($identification)
            <table class="data">
                <thead>
                    <tr>
                        <th>Status</th>
                        <th>Job Title / Grade</th>
                        <th>Performance</th>
                        <th>Potential</th>
                        <th>9-Box Classification</th>
                        <th>Readiness</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>{{ $identification->isFinalized() ? 'Finalized' : 'Draft' }}</td>
                        <td>{{ $employee->job_title }} @if($employee->job_grade) (Grade {{ $employee->job_grade }}) @endif</td>
                        <td>{{ $identification->performance_rating ?? 'Not Assessed' }}</td>
                        <td>{{ $identification->potential_rating ?? 'Not Assessed' }}</td>
                        <td>{{ $box['classification'] ?? 'Pending' }}</td>
                        <td>{{ $identification->readiness_label }}</td>
                    </tr>
                </tbody>
            </table>
        @else
            <p class="desc">No successor identification profile recorded for this employee.</p>
        @endif

        <p class="section-title">Successor Nominations</p>
        <table class="data">
            <thead>
                <tr>
                    <th>Critical Role</th>
                    <th>Target Job Title</th>
                    <th>Target Job Grade</th>
                    <th>Readiness</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($successors as $successor)
                    <tr>
                        <td>{{ $successor->criticalRole?->job_title ?? '—' }}</td>
                        <td>{{ $successor->target_job_title ?? '—' }}</td>
                        <td>{{ $successor->target_job_grade ?? '—' }}</td>
                        <td>{{ $successor->readiness_label }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No successor nominations recorded.</td></tr>
                @endforelse
            </tbody>
        </table>

        <p class="section-title">Competency Assessment Recommendations</p>
        <table class="data">
            <thead>
                <tr>
                    <th>Competency</th>
                    <th>Recommended Activity</th>
                    <th>Target Date</th>
                    <th>Assessed</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recommendations as $recommendation)
                    <tr>
                        <td>{{ $recommendation->competency?->sub_competency ?? '—' }}</td>
                        <td>{{ $recommendation->recommended_activity }}</td>
                        <td>{{ $recommendation->target_date_label ?? '—' }}</td>
                        <td>{{ $recommendation->assessed_at?->format('M j, Y') ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No competency assessment recommendations recorded.</td></tr>
                @endforelse
            </tbody>
        </table>

        <p class="section-title">Succession Pipeline L&amp;D Interventions</p>
        <table class="data">
            <thead>
                <tr>
                    <th>Target Role</th>
                    <th>Competency</th>
                    <th>Intervention</th>
                    <th>Target Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($interventions as $intervention)
                    <tr>
                        <td>{{ $intervention->successor->target_job_title ?? $intervention->successor->criticalRole?->job_title ?? '—' }}</td>
                        <td>{{ $intervention->competency?->sub_competency ?? '—' }}</td>
                        <td>{{ $intervention->intervention }}</td>
                        <td>{{ $intervention->target_date_label ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4">No succession pipeline interventions recorded.</td></tr>
                @endforelse
            </tbody>
        </table>

        <p class="section-title">Additional Notes</p>
        <div class="notes-box">{{ $employee->development_plan_notes ?: 'No additional notes recorded.' }}</div>
    </div>
</body>
</html>
