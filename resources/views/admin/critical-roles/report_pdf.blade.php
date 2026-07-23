<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Critical Roles Report</title>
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

        table.roles { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
        table.roles th {
            background: #f5f5f7;
            color: #6b7280;
            font-size: 8px;
            text-transform: uppercase;
            letter-spacing: .06em;
            text-align: left;
            padding: 7px 8px;
            border-bottom: 2px solid #e5e7eb;
        }
        table.roles td {
            padding: 7px 8px;
            border-bottom: 1px solid #f1f1f1;
            vertical-align: top;
        }
        table.roles tr.critical td { background: #fdf2f2; }

        .badge {
            display: inline-block;
            padding: 2px 7px;
            border-radius: 9px;
            font-size: 8px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-critical { background: #8B0000; color: #fff; }
        .badge-not-critical { background: #ecfdf5; color: #047857; }
        .badge-not-scored { background: #f3f4f6; color: #9ca3af; }
        .badge-scarce { background: #fffbeb; color: #b45309; }
        .badge-not-scarce { background: #eef2ff; color: #4338ca; }

        .note { font-size: 9px; color: #6b7280; margin-bottom: 22px; }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            color: #8B0000;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Critical Roles Report</h1>
        <p>
            Generated {{ now()->format('F j, Y \a\t g:i A') }} &middot; {{ $roles->count() }} {{ \Illuminate\Support\Str::plural('role', $roles->count()) }}
            @if(!empty($search))
                &middot; filtered by "{{ $search }}"
            @endif
        </p>
    </div>

    <div class="body">
        <p class="section-title">Role Ranking</p>
        <table class="roles">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Subsidiary</th>
                    <th>Company</th>
                    <th>Department</th>
                    <th>Weighted Score</th>
                    <th>Criticality</th>
                    <th>Talent Scarcity</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($roles as $role)
                    @php $scarcity = $role->scarcityLabel($scarcityDimensionId ?? null); @endphp
                    <tr class="{{ $role->is_critical ? 'critical' : '' }}">
                        <td>{{ $role->job_title }}</td>
                        <td>{{ $role->subsidiary?->name ?? '—' }}</td>
                        <td>{{ $role->company?->name ?? '—' }}</td>
                        <td>{{ $role->department?->name ?? '—' }}</td>
                        <td>{{ number_format($role->criticality_score, 2) }} / 5</td>
                        <td>
                            <span class="badge badge-{{ \Illuminate\Support\Str::slug($role->risk_label) }}">
                                {{ $role->risk_label }}
                            </span>
                        </td>
                        <td>
                            @if($scarcity)
                                <span class="badge badge-{{ \Illuminate\Support\Str::slug($scarcity) }}">{{ $scarcity }}</span>
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">No critical roles recorded.</td></tr>
                @endforelse
            </tbody>
        </table>

        <p class="note">
            <strong>Criticality</strong> — weighted average across all scored dimensions; "Critical" at {{ \App\Models\CriticalRole::CRITICAL_THRESHOLD }} or higher, "Not Critical" below.
            <strong>Talent Scarcity</strong> — score on the dimension flagged as the scarcity indicator; "Scarce" at {{ \App\Models\CriticalRole::CRITICAL_THRESHOLD }} or higher, "Not Scarce" below.
        </p>
    </div>
</body>
</html>
