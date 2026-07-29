<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Probation Record — {{ $probation->employee?->full_name }}</title>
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
            color: #ffffff;
            background: #8B0000;
            text-transform: uppercase;
            letter-spacing: .06em;
            padding: 6px 10px;
            margin-bottom: 8px;
            margin-top: 18px;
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
        .stat-cols { width: 100%; }
        .stat-col { display: inline-block; width: 32%; vertical-align: top; margin-right: 1%; margin-bottom: 6px; }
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
            padding: 6px 8px;
            border-bottom: 2px solid #e5e7eb;
        }
        table.data td {
            padding: 6px 8px;
            border-bottom: 1px solid #f1f1f1;
            vertical-align: top;
            font-size: 9px;
        }
        table.data td.num { text-align: center; width: 12%; }
        table.data tr.total td { font-weight: 700; background: #fafafa; }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 8.5px;
            font-weight: 700;
        }
        .badge-yes { background: #d1fae5; color: #065f46; }
        .badge-no { background: #fee2e2; color: #991b1b; }
        .badge-neutral { background: #f3f4f6; color: #6b7280; }

        .comment { font-size: 8.5px; color: #6b7280; margin-top: 2px; }
        .empty { font-size: 9.5px; color: #9ca3af; padding: 8px 0; }

        .decision {
            font-size: 13px;
            font-weight: 700;
            padding: 8px 12px;
            border-radius: 6px;
            margin-bottom: 8px;
        }
        .decision-confirmed { background: #d1fae5; color: #065f46; }
        .decision-extended { background: #fef3c7; color: #92400e; }
        .decision-terminated { background: #fee2e2; color: #991b1b; }
        .decision-pending { background: #f3f4f6; color: #6b7280; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Probation Record</h1>
        <p>
            {{ $probation->employee?->full_name ?? 'Employee deleted' }} ({{ $probation->employee?->employee_id ?? '—' }})
            &middot; {{ $probation->employee?->job_title ?? 'No job title' }}
            &middot; Generated {{ now()->format('F j, Y \a\t g:i A') }}
        </p>
    </div>

    <div class="body">
        {{-- ── Section A ── --}}
        <div class="section-title">Section A — Personal Details</div>
        <div class="summary-box">
            <div class="stat-cols">
                <div class="stat-col">
                    <p class="stat-title">Line Manager</p>
                    <p>{{ $probation->employee?->manager?->name ?? '—' }}</p>
                </div>
                <div class="stat-col">
                    <p class="stat-title">Subsidiary</p>
                    <p>{{ $probation->employee?->subsidiary?->name ?? '—' }}</p>
                </div>
                <div class="stat-col">
                    <p class="stat-title">Department</p>
                    <p>{{ $probation->employee?->department?->name ?? '—' }}</p>
                </div>
                <div class="stat-col">
                    <p class="stat-title">Join / Start Date</p>
                    <p>{{ optional($probation->start_date)->format('d M Y') ?? '—' }}</p>
                </div>
                <div class="stat-col">
                    <p class="stat-title">Review Due Date</p>
                    <p>{{ optional($probation->end_date)->format('d M Y') ?? '—' }}</p>
                </div>
                <div class="stat-col">
                    <p class="stat-title">Status</p>
                    <p>{{ $probation->statusLabel() }}</p>
                </div>
            </div>
        </div>

        {{-- ── Section B ── --}}
        <div class="section-title">Section B — Evaluator Ratings (Self vs. Manager)</div>
        <table class="data">
            <thead>
                <tr>
                    <th>Factor</th>
                    <th class="num">Max</th>
                    <th class="num">Self</th>
                    <th>Self Comment</th>
                    <th class="num">Manager</th>
                    <th>Manager Comment</th>
                </tr>
            </thead>
            <tbody>
                @foreach (\App\Models\Probation::FACTORS as $code => $factor)
                    <tr>
                        <td>{{ $factor['label'] }}</td>
                        <td class="num">{{ $factor['max'] }}</td>
                        <td class="num">{{ $probation->self_factor_scores[$code] ?? '—' }}</td>
                        <td>{{ $probation->self_factor_comments[$code] ?? '—' }}</td>
                        <td class="num">{{ $probation->factor_scores[$code] ?? '—' }}</td>
                        <td>{{ $probation->factor_comments[$code] ?? '—' }}</td>
                    </tr>
                @endforeach
                <tr class="total">
                    <td>Total</td>
                    <td class="num">{{ \App\Models\Probation::MAX_TOTAL_SCORE }}</td>
                    <td class="num">{{ $probation->self_total_score ?? '—' }}</td>
                    <td></td>
                    <td class="num">{{ $probation->total_score ?? '—' }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>

        {{-- ── Section C ── --}}
        <div class="section-title">Section C — Employee Development (Employee vs. Manager)</div>
        <table class="data">
            <thead>
                <tr>
                    <th style="width:34%">Question</th>
                    <th style="width:33%">Employee</th>
                    <th style="width:33%">Manager</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $sectionCPairs = [
                        ['question' => 'Demonstrates expertise/skill level expected?', 'manager' => 'meets_expectations', 'self' => 'self_meets_expectations'],
                        ['question' => 'Additional training/mentorship/coaching planned?', 'manager' => 'training_planned', 'self' => 'self_training_planned'],
                        ['question' => 'Concerns discussed outside this review?', 'manager' => 'concerns_discussed', 'self' => 'self_concerns_discussed'],
                        ['question' => 'Identified areas of improvement?', 'manager' => 'improvement_areas_identified', 'self' => 'self_improvement_areas_identified'],
                    ];
                @endphp
                @foreach ($sectionCPairs as $pair)
                    <tr>
                        <td>{{ $pair['question'] }}</td>
                        <td>{{ $probation->{$pair['self'] . '_comment'} ?? '—' }}</td>
                        <td>{{ $probation->{$pair['manager'] . '_comment'} ?? '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- ── Section D ── --}}
        <div class="section-title">Section D — Employee Feedback</div>
        <table class="data">
            <tbody>
                <tr><td style="width:30%"><strong>HR Orientation</strong></td><td>{{ $probation->hr_orientation_comment ?? '—' }}</td></tr>
                <tr><td><strong>Departmental Orientation</strong></td><td>{{ $probation->dept_orientation_comment ?? '—' }}</td></tr>
                <tr><td><strong>Job Description</strong></td><td>{{ $probation->job_description_differs_comment ?? '—' }}</td></tr>
                <tr><td><strong>Proficiency</strong></td><td>{{ $probation->additional_support_comment ?? '—' }}</td></tr>
            </tbody>
        </table>

        {{-- ── Section E ── --}}
        <div class="section-title">Section E — Final Decision</div>
        @php
            $decisionClass = match ($probation->decision) {
                'confirmed' => 'decision-confirmed',
                'extended' => 'decision-extended',
                'terminated' => 'decision-terminated',
                default => 'decision-pending',
            };
        @endphp
        <div class="decision {{ $decisionClass }}">{{ $probation->decisionLabel() ?? 'Pending Decision' }}</div>
        <div class="summary-box">
            <div class="stat-cols">
                <div class="stat-col">
                    <p class="stat-title">Business Head</p>
                    <p>{{ $probation->business_head_name ?? '—' }}</p>
                </div>
                <div class="stat-col">
                    <p class="stat-title">HR</p>
                    <p>{{ $probation->hr_name ?? '—' }}</p>
                </div>
                <div class="stat-col">
                    <p class="stat-title">Approved By</p>
                    <p>{{ $probation->approved_by_name ?? '—' }}</p>
                </div>
            </div>
            @if ($probation->group_hr_comment)
                <p class="comment"><strong>Group HR comment:</strong> {{ $probation->group_hr_comment }}</p>
            @endif
            @if ($probation->decision_notes)
                <p class="comment"><strong>Decision notes:</strong> {{ $probation->decision_notes }}</p>
            @endif
        </div>
    </div>
</body>
</html>
