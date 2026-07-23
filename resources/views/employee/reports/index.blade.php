@extends('employee.layouts.app')

@section('content')
    <div class="p-4 lg:p-8 space-y-6">
        {{-- Page Header --}}
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold" style="color:#8B0000;">My Training Reports</h1>
                <p class="text-sm text-gray-500 mt-1">Post-training reports submitted for {{ $employee->first_name }} {{ $employee->last_name }}</p>
            </div>
        </div>

        {{-- Empty State --}}
        @if ($reports->isEmpty())
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-12 text-center">
                <svg class="mx-auto mb-4 text-gray-300" width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path d="M9 17v-2m3 2v-4m3 4v-6M4 5h16a1 1 0 011 1v12a1 1 0 01-1 1H4a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                </svg>
                <p class="text-gray-500 text-sm">No training reports have been submitted for you yet.</p>
            </div>

        @else
            {{-- Reports Table --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <table class="w-full text-sm">
                    <thead>
                        <tr style="background:#8B0000;">
                            <th class="px-5 py-3 text-left text-white font-semibold text-xs uppercase tracking-wider">#</th>
                            <th class="px-5 py-3 text-left text-white font-semibold text-xs uppercase tracking-wider">Training Program</th>
                            <th class="px-5 py-3 text-left text-white font-semibold text-xs uppercase tracking-wider">Facilitator</th>
                            <th class="px-5 py-3 text-left text-white font-semibold text-xs uppercase tracking-wider">Training Date</th>
                            <th class="px-5 py-3 text-left text-white font-semibold text-xs uppercase tracking-wider">Submitted</th>
                            <th class="px-5 py-3 text-left text-white font-semibold text-xs uppercase tracking-wider">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach ($reports as $report)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-5 py-4 text-gray-400">{{ $loop->iteration }}</td>
                                <td class="px-5 py-4 font-medium text-gray-800">
                                    {{ $report->training?->training_title ?? '—' }}
                                </td>
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $report->training?->provider?->name ?? '—' }}
                                </td>
                                <td class="px-5 py-4 text-gray-600">
                                    {{ $report->training?->training_date?->format('d M Y') ?? '—' }}
                                </td>
                                <td class="px-5 py-4 text-gray-500">
                                    {{ $report->created_at->format('d M Y') }}
                                </td>
                                <td class="px-5 py-4">
                                    <a href="{{ route('employee.reports.show', $report) }}"
                                       class="inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-lg text-white hover:opacity-90 transition"
                                       style="background:#8B0000;">
                                        View
                                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if ($reports->hasPages())
                <div class="flex justify-center">
                    {{ $reports->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection