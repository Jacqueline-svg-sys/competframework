{{--
    Group-level quarterly ROI table.

    Expects:
        $rows             Collection of objects with:
                               fiscal_year, quarter, quarter_label, months,
                               total_cost, total_revenue, roi_percentage,
                               training_count
        $grandTotalCost    float
        $grandTotalRevenue float
        $grandRoi          float|null

    Note: a quarter row is a live aggregate over trainings + revenues,
    not a single TrainingRoi record. "View Records" filters the real
    ROI entries (training_rois table) down to this fiscal_year/quarter
    so you can see, edit, or delete the actual underlying records.
--}}
<div class="overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 bg-gray-50/50">
                <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Fiscal Year</th>
                <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Quarter</th>
                <th class="px-6 py-3 text-left text-xs font-black uppercase tracking-widest text-gray-400">Months</th>
                <th class="px-6 py-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Trainings</th>
                <th class="px-6 py-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Training Cost</th>
                <th class="px-6 py-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Revenue</th>
                <th class="px-6 py-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">ROI</th>
                <th class="px-6 py-3 text-right text-xs font-black uppercase tracking-widest text-gray-400">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            @foreach ($rows as $row)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-6 py-3 text-gray-700">{{ $row->fiscal_year }}</td>
                    <td class="px-6 py-3 font-semibold text-gray-900">{{ $row->quarter_label }}</td>
                    <td class="px-6 py-3 text-gray-500">{{ $row->months }}</td>
                    <td class="px-6 py-3 text-right text-gray-700">{{ number_format($row->training_count) }}</td>
                    <td class="px-6 py-3 text-right text-gray-700">₵{{ number_format($row->total_cost, 2) }}</td>
                    <td class="px-6 py-3 text-right text-gray-700">₵{{ number_format($row->total_revenue, 2) }}</td>
                    <td class="px-6 py-3 text-right">
                        @if (is_null($row->roi_percentage))
                            <span class="text-gray-400">—</span>
                        @else
                            <span class="font-bold {{ $row->roi_percentage >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($row->roi_percentage, 2) }}%
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-3 text-right">
                        <a href="{{ route('admin.trainings.index', [
                                'tab'         => 'roi',
                                'fiscal_year' => $row->fiscal_year,
                                'roi_quarter' => $row->quarter,
                            ]) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-[#8B0000] hover:bg-red-50 transition-all"
                           title="View ROI records for {{ $row->quarter_label }} {{ $row->fiscal_year }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            View Records
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="border-t-2 border-gray-100 bg-gray-50/70">
                <td colspan="3" class="px-6 py-3 text-xs font-black uppercase tracking-widest text-gray-500">Grand Total</td>
                <td class="px-6 py-3 text-right font-bold text-gray-700">{{ number_format($rows->sum('training_count')) }}</td>
                <td class="px-6 py-3 text-right font-bold text-gray-900">₵{{ number_format($grandTotalCost, 2) }}</td>
                <td class="px-6 py-3 text-right font-bold text-gray-900">₵{{ number_format($grandTotalRevenue, 2) }}</td>
                <td class="px-6 py-3 text-right">
                    @if (is_null($grandRoi))
                        <span class="text-gray-400">—</span>
                    @else
                        <span class="font-black {{ $grandRoi >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($grandRoi, 2) }}%
                        </span>
                    @endif
                </td>
                <td class="px-6 py-3"></td>
            </tr>
        </tfoot>
    </table>
</div>