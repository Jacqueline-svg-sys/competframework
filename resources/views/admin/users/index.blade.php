<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            {{-- Page Header --}}
            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">System Access Control</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Manage administrative privileges and user credentials.</p>
                </div>

                <a href="{{ route('admin.users.create') }}"
                   class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 4v16m8-8H4"/></svg>
                    Create User
                </a>
            </section>

            {{-- Table Container --}}
            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">

                <div class="px-8 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-center gap-4">

                    {{-- Filters + Search --}}
                    <div class="flex flex-wrap items-center gap-4">
                        <span class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Quick Filters:</span>
                        <div class="flex gap-2 flex-wrap">
                            <a href="{{ route('admin.users.index', array_filter(['search' => request('search')])) }}"
                               class="px-3 py-1 text-[10px] font-bold rounded-full uppercase tracking-widest transition-all flex items-center gap-1.5
                                      {{ !request('role') ? 'bg-[#8B0000] text-white' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#8B0000]/30' }}">
                                All
                                <span class="{{ !request('role') ? 'bg-white/20 text-white' : 'bg-gray-100 text-gray-500' }} text-[9px] px-1.5 py-0.5 rounded-full font-black">
                                    {{ $adminCount + $managerCount + $employeeCount }}
                                </span>
                            </a>
                            <a href="{{ route('admin.users.index', array_filter(['role' => 'admin', 'search' => request('search')])) }}"
                               class="px-3 py-1 text-[10px] font-bold rounded-full uppercase tracking-widest transition-all flex items-center gap-1.5
                                      {{ request('role') === 'admin' ? 'bg-[#8B0000] text-white' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#8B0000]/30' }}">
                                Admins
                                <span class="{{ request('role') === 'admin' ? 'bg-white/20 text-white' : 'bg-purple-50 text-purple-500' }} text-[9px] px-1.5 py-0.5 rounded-full font-black">
                                    {{ $adminCount }}
                                </span>
                            </a>
                            <a href="{{ route('admin.users.index', array_filter(['role' => 'manager', 'search' => request('search')])) }}"
                               class="px-3 py-1 text-[10px] font-bold rounded-full uppercase tracking-widest transition-all flex items-center gap-1.5
                                      {{ request('role') === 'manager' ? 'bg-[#8B0000] text-white' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#8B0000]/30' }}">
                                Managers
                                <span class="{{ request('role') === 'manager' ? 'bg-white/20 text-white' : 'bg-amber-50 text-amber-500' }} text-[9px] px-1.5 py-0.5 rounded-full font-black">
                                    {{ $managerCount }}
                                </span>
                            </a>
                            <a href="{{ route('admin.users.index', array_filter(['role' => 'employee', 'search' => request('search')])) }}"
                               class="px-3 py-1 text-[10px] font-bold rounded-full uppercase tracking-widest transition-all flex items-center gap-1.5
                                      {{ request('role') === 'employee' ? 'bg-[#8B0000] text-white' : 'bg-white text-gray-400 border border-gray-100 hover:border-[#8B0000]/30' }}">
                                Employees
                                <span class="{{ request('role') === 'employee' ? 'bg-white/20 text-white' : 'bg-blue-50 text-blue-500' }} text-[9px] px-1.5 py-0.5 rounded-full font-black">
                                    {{ $employeeCount }}
                                </span>
                            </a>
                        </div>
                    </div>

                    {{-- Search + Status --}}
                    <div class="flex items-center gap-4">
                        <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2">
                            @if(request('role'))
                                <input type="hidden" name="role" value="{{ request('role') }}">
                            @endif
                            <div class="relative">
                                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 1 1 5 11a6 6 0 0 1 12 0z"/>
                                </svg>
                                <input type="text" name="search" value="{{ request('search') }}"
                                       placeholder="Search users..."
                                       class="pl-8 pr-4 py-1.5 text-xs rounded-xl border border-gray-200 bg-white/70 focus:outline-none focus:border-[#8B0000]/40 w-48 placeholder-gray-400 text-gray-700">
                            </div>
                            @if(request('search'))
                                <a href="{{ route('admin.users.index', array_filter(['role' => request('role')])) }}"
                                   class="text-xs text-gray-400 hover:text-[#8B0000] transition-colors whitespace-nowrap">
                                    Clear
                                </a>
                            @endif
                        </form>
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest italic hidden lg:block">
                            Real-time status tracking enabled
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50">
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Identity</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">System Role</th>
                                <th class="px-6 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest">Enrollment</th>
                                <th class="px-8 py-5 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($users as $user)
                            <tr class="hover:bg-white/60 transition-colors group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-gray-50 to-gray-100 border border-white flex items-center justify-center text-[#8B0000] font-black shadow-sm group-hover:shadow-md transition-all">
                                            {{ substr($user->name ?? 'U', 0, 1) }}
                                        </div>
                                        <div class="flex flex-col">
                                            <span class="font-bold text-gray-900 tracking-tight">{{ $user->name ?? 'Unnamed' }}</span>
                                            <span class="text-xs text-gray-400 font-medium lowercase tracking-tight">{{ $user->email }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    @php
                                        $roleStyles = match($user->role ?? 'user') {
                                            'admin'    => 'bg-purple-50 text-purple-600 border-purple-100',
                                            'manager'  => 'bg-amber-50 text-amber-600 border-amber-100',
                                            'editor'   => 'bg-emerald-50 text-emerald-600 border-emerald-100',
                                            default    => 'bg-blue-50 text-blue-600 border-blue-100'
                                        };
                                    @endphp
                                    <span class="inline-flex px-3 py-1 text-[10px] font-black uppercase tracking-[0.15em] border rounded-full {{ $roleStyles }}">
                                        {{ $user->role ?? 'User' }}
                                    </span>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex flex-col">
                                        <span class="text-sm font-bold text-gray-700">{{ $user->created_at?->format('M d, Y') ?? '—' }}</span>
                                        <span class="text-[10px] font-bold text-gray-400 uppercase mt-0.5 tracking-wider">Registered Date</span>
                                    </div>
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="p-2 text-gray-400 hover:text-[#8B0000] hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100"
                                           title="Manage Permissions">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/></svg>
                                        </a>

                                        <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    onclick="return confirm('Revoke system access for {{ $user->name }}? This cannot be undone.')"
                                                    class="p-2 text-gray-400 hover:text-red-600 hover:bg-white rounded-xl transition-all shadow-sm border border-transparent hover:border-gray-100">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a1 1 0 00-1 1v1h6V4a1 1 0 00-1-1m-4 0h4"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-8 py-24 text-center">
                                    <div class="flex flex-col items-center">
                                        <div class="w-20 h-20 bg-gray-50 text-gray-200 rounded-[2rem] flex items-center justify-center mb-4 border-2 border-dashed border-gray-100">
                                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                        </div>
                                        <h3 class="text-gray-900 font-bold text-lg">No Users Found</h3>
                                        <p class="text-gray-500 text-sm mt-1">No users match the selected filter.</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($users->hasPages())
                    <div class="px-8 py-5 border-t border-gray-100 bg-gray-50/30 flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">
                            Showing {{ $users->firstItem() }} to {{ $users->lastItem() }} of {{ $users->total() }} entries
                        </div>
                        <div class="custom-pagination">
                            {{ $users->links() }}
                        </div>
                    </div>
                @endif
            </div>

            {{-- Footer Summary --}}
            <div class="flex items-center justify-center gap-6 text-gray-400">
                <span class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest">
                    <span class="w-2 h-2 bg-purple-500 rounded-full"></span> Admin Authority
                </span>
                <span class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest">
                    <span class="w-2 h-2 bg-amber-500 rounded-full"></span> Dept. Manager
                </span>
                <span class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-widest">
                    <span class="w-2 h-2 bg-blue-500 rounded-full"></span> Employee
                </span>
            </div>
        </div>
    </main>

    @include('components.dashboard_scripts')

</body>
</html>