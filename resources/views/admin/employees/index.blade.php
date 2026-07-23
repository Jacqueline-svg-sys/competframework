<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            {{-- Header Action Bar --}}
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Employee Directory</h1>
                    <p class="mt-1 text-sm font-medium text-gray-500">Manage personnel across all subsidiaries and departments.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Dashboard
                    </a>
                    <a href="{{ route('admin.employees.create') }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Employee
                    </a>
                </div>
            </section>

            {{-- Success Notification --}}
            @if(session('success'))
                <div class="glass-panel border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 animate-fade-in shadow-md">
                    <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold uppercase tracking-tight text-emerald-800">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Table Container --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">

                {{-- Search Bar --}}
                <div class="px-8 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <form method="GET" action="{{ route('admin.employees.index') }}" class="flex items-center gap-3 w-full sm:w-auto">
                        <div class="relative flex-1 sm:w-80">
                            <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   placeholder="Search by name, email, title, ID..."
                                   class="w-full pl-9 pr-4 py-2 text-sm rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 placeholder-gray-400 text-gray-700">
                        </div>
                        <button type="submit"
                                class="px-4 py-2 bg-[#8B0000] text-white text-xs font-bold rounded-xl hover:bg-[#5C0000] transition-all shadow-sm whitespace-nowrap">
                            Search
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.employees.index') }}"
                               class="px-4 py-2 bg-white border border-gray-200 text-gray-500 text-xs font-bold rounded-xl hover:bg-gray-50 transition-all whitespace-nowrap">
                                Clear
                            </a>
                        @endif
                    </form>
                    <div class="hidden lg:block text-[10px] font-bold italic uppercase tracking-widest text-gray-400">
                        {{ $employees->count() }} employee{{ $employees->count() !== 1 ? 's' : '' }} found
                        @if(request('search'))
                            <span class="not-italic text-[#8B0000]">for "{{ request('search') }}"</span>
                        @endif
                    </div>
                </div>

                {{-- Table --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold uppercase tracking-widest text-gray-400">Employee Profile</th>
                                <th class="px-6 py-5 text-[10px] font-bold uppercase tracking-widest text-gray-400">Role & Grade</th>
                                <th class="px-6 py-5 text-[10px] font-bold uppercase tracking-widest text-gray-400">Department</th>
                                <th class="px-6 py-5 text-[10px] font-bold uppercase tracking-widest text-gray-400">Org Hierarchy</th>
                                <th class="px-6 py-5 text-[10px] font-bold uppercase tracking-widest text-gray-400 text-center">User Category</th>
                                <th class="px-6 py-5 text-[10px] font-bold uppercase tracking-widest text-gray-400 text-center">Status</th>
                                <th class="px-8 py-5 text-[10px] font-bold uppercase tracking-widest text-gray-400 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($employees as $employee)

                                @php
                                    $statusStyles = [
                                        'active'     => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                        'inactive'   => 'bg-gray-50 text-gray-400 border-gray-100',
                                        'on_leave'   => 'bg-amber-50 text-amber-600 border-amber-100',
                                        'terminated' => 'bg-red-50 text-red-600 border-red-100',
                                    ];
                                    $categoryStyles = [
                                        'L&D Group 1'                    => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                                        'L&D Group 2'                    => 'bg-indigo-50 text-indigo-700 border-indigo-100',
                                        'GIP Group 1'                    => 'bg-purple-50 text-purple-700 border-purple-100',
                                        'GIP Group 2'                    => 'bg-purple-50 text-purple-700 border-purple-100',
                                        'All Users'                      => 'bg-blue-50 text-blue-700 border-blue-100',
                                        'All Users - Without GIPs'       => 'bg-blue-50 text-blue-700 border-blue-100',
                                        'All Udemy Users'                => 'bg-teal-50 text-teal-700 border-teal-100',
                                        'All Udemy Users - Without GIPs' => 'bg-teal-50 text-teal-700 border-teal-100',
                                        'All Non-Udemy Users'            => 'bg-orange-50 text-orange-700 border-orange-100',
                                    ];
                                    $category      = $employee->user_category ?? null;
                                    $categoryStyle = $categoryStyles[$category] ?? 'bg-gray-50 text-gray-400 border-gray-100';
                                    $statusStyle   = $statusStyles[$employee->employment_status] ?? $statusStyles['inactive'];
                                @endphp

                                <tr class="hover:bg-white/60 transition-colors group">

                                    {{-- Employee Profile --}}
                                    <td class="px-8 py-6">
                                        <div class="flex items-center gap-4">
                                            <div class="w-11 h-11 rounded-2xl bg-gradient-to-br from-gray-100 to-gray-200 border border-white flex items-center justify-center text-[#8B0000] font-bold shadow-sm shrink-0">
                                                {{ substr($employee->first_name, 0, 1) }}{{ substr($employee->last_name, 0, 1) }}
                                            </div>
                                            <div class="flex flex-col min-w-0">
                                                <span class="font-bold tracking-tight text-gray-900">{{ $employee->full_name }}</span>
                                                <span class="text-xs font-medium text-gray-400">{{ $employee->email ?? 'no email linked' }}</span>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Role & Grade --}}
                                    <td class="px-6 py-6">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-bold leading-tight text-gray-700">{{ $employee->job_title ?? '—' }}</span>
                                            <span class="mt-0.5 text-[10px] font-bold uppercase tracking-wider text-gray-400">Grade: {{ $employee->job_grade ?? 'N/A' }}</span>
                                        </div>
                                    </td>

                                    {{-- Department --}}
                                    <td class="px-6 py-6">
                                        <span class="text-sm font-semibold text-gray-600">{{ $employee->department->name }}</span>
                                    </td>

                                    {{-- Org Hierarchy --}}
                                    <td class="px-6 py-6">
                                        <div class="flex flex-col gap-0.5">
                                            <span class="text-xs font-bold text-gray-800">{{ $employee->company?->name ?? '—' }}</span>
                                            <span class="text-[10px] font-medium italic text-gray-400">{{ $employee->subsidiary?->name ?? '—' }}</span>
                                        </div>
                                    </td>

                                    {{-- User Category --}}
                                    <td class="px-6 py-6 text-center">
                                        @if($category)
                                            <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full {{ $categoryStyle }}">
                                                {{ $category }}
                                            </span>
                                        @else
                                            <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full bg-gray-50 text-gray-400 border-gray-100">
                                                None
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-6 py-6 text-center">
                                        <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-widest border rounded-full {{ $statusStyle }}">
                                            {{ str_replace('_', ' ', $employee->employment_status) }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="px-8 py-6 text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.employees.edit', $employee) }}"
                                               class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                               title="Edit Profile">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.employees.destroy', $employee) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Archive record for {{ $employee->full_name }}?')"
                                                        class="p-2 text-gray-400 hover:text-red-600 hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                                        title="Delete Record">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="7" class="px-8 py-24 text-center">
                                        <div class="flex flex-col items-center">
                                            <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] flex items-center justify-center mb-4 border-2 border-dashed border-gray-100">
                                                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-bold text-gray-900">No Employees Found</h3>
                                            @if(request('search'))
                                                <p class="mt-1 text-sm text-gray-500">No results for "{{ request('search') }}". Try a different search term.</p>
                                                <a href="{{ route('admin.employees.index') }}"
                                                   class="mt-4 text-sm font-black uppercase tracking-widest text-[#8B0000] hover:text-[#5C0000] transition-all">
                                                    Clear Search
                                                </a>
                                            @else
                                                <p class="mt-1 max-w-xs mx-auto text-sm text-gray-500">Start building your organization by adding your first team member.</p>
                                                <a href="{{ route('admin.employees.create') }}"
                                                   class="mt-6 text-sm font-black uppercase tracking-widest text-[#8B0000] hover:text-[#5C0000] transition-all">
                                                    + Register New Employee
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Summary Footer --}}
            <div class="px-4 py-2 flex items-center justify-between">
                <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-gray-400">
                    Showing {{ $employees->count() }} Headcount
                    @if(request('search'))
                        <span class="normal-case font-semibold text-[#8B0000]"> &mdash; filtered by "{{ request('search') }}"</span>
                    @endif
                </p>
                <div class="flex gap-4">
                    <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span> Active
                    </span>
                    <span class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                        <span class="w-2 h-2 bg-amber-500 rounded-full"></span> Leave
                    </span>
                </div>
            </div>

        </div>
    </main>

</body>
</html>