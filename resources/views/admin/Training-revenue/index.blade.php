{{-- inside the revenue tab, replace the table --}}
<table class="w-full text-sm">
    <thead>
        <tr class="border-b border-gray-100 bg-gray-50">
            <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">#</th>
            <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Company</th>
            <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Subsidiary</th>
            <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Fiscal Year</th>
            <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Month</th>
            <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Revenue</th>
            <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Recorded By</th>
            <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Date Added</th>
            <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Actions</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-50">
        @foreach ($revenues as $i => $revenue)
            <tr class="hover:bg-gray-50 transition-colors duration-150">
                <td class="px-6 py-4 text-gray-400 font-mono text-xs">{{ $revenues->firstItem() + $loop->index }}</td>
                <td class="px-6 py-4 text-gray-700 text-xs font-semibold">{{ $revenue->company?->name ?? '—' }}</td>
                <td class="px-6 py-4 font-semibold text-gray-900 text-xs">{{ $revenue->subsidiary?->name ?? '—' }}</td>
                <td class="px-6 py-4"><span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-indigo-50 text-indigo-700">{{ $revenue->fiscal_year }}</span></td>
                <td class="px-6 py-4 text-gray-600 text-xs">{{ $revenue->month }}</td>
                <td class="px-6 py-4 font-bold text-[#8B0000] text-xs">GHS {{ number_format($revenue->revenue, 2) }}</td>
                <td class="px-6 py-4 text-gray-500 text-xs">{{ $revenue->createdBy?->name ?? '—' }}</td>
                <td class="px-6 py-4 text-gray-500 text-xs">{{ $revenue->created_at?->format('d M Y') ?? '—' }}</td>
                <td class="px-6 py-4">
                    <div class="flex items-center justify-end gap-1">
                        <a href="{{ route('admin.revenues.edit', $revenue) }}" class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </a>
                        <form action="{{ route('admin.revenues.destroy', $revenue) }}" method="POST" x-data @submit.prevent="if (confirm('Delete this revenue record?')) $el.submit()">
                            @csrf @method('DELETE')
                            <button type="submit" class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>