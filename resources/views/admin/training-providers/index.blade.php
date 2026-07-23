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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Training Providers</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Manage internal, external, and online training providers.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.training-dashboard') }}"
                       class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Training Dashboard
                    </a>
                    {{-- Export --}}
                   <a href="{{ route('admin.training-providers.export', request()->only('search', 'type')) }}"
                       class="inline-flex items-center gap-2 bg-white border border-gray-200 text-gray-600 px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4"/>
                        </svg>
                        Export
                    </a>
                    <a href="{{ route('admin.training-providers.create') }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 4v16m8-8H4"/>
                        </svg>
                        Add Provider
                    </a>
                </div>
            </section>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="border-l-4 border-emerald-500 px-6 py-4 rounded-2xl flex items-center gap-3 shadow-md bg-white">
                    <div class="w-8 h-8 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <p class="text-sm font-bold text-emerald-800 uppercase tracking-tight">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Search & Filter --}}
            <form method="GET" action="{{ route('admin.training-providers.index') }}"
                  class="flex flex-col sm:flex-row gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search providers..."
                       class="flex-1 px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all shadow-sm">
                <select name="type"
                        class="px-4 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/30 focus:border-[#8B0000] transition-all shadow-sm">
                    <option value="">All Types</option>
                    @foreach(\App\Models\TrainingProvider::TYPES as $label => $value)
                        <option value="{{ $value }}" {{ request('type') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <button type="submit"
                        class="px-5 py-2.5 bg-[#8B0000] text-white rounded-xl text-sm font-semibold hover:bg-[#5C0000] transition-all shadow-sm">
                    Filter
                </button>
                @if(request('search') || request('type'))
                    <a href="{{ route('admin.training-providers.index') }}"
                       class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                        Clear
                    </a>
                @endif
            </form>

            {{-- Table Card --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                {{-- Table Header --}}
                <div class="px-6 py-4 border-b border-gray-100">
                    <p class="text-xs font-black uppercase tracking-widest text-gray-400">
                        {{ $providers->total() }} PROVIDER{{ $providers->total() !== 1 ? 'S' : '' }} TOTAL
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100">
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">#</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Name</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Type</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Area of Expertise</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Contact Person</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Email</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Phone</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Country</th>
                                <th class="text-left px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Status</th>
                                <th class="text-right px-6 py-3 text-[11px] font-black uppercase tracking-widest text-gray-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($providers as $provider)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">
                                    <td class="px-6 py-4 text-gray-400 font-mono text-xs">
                                        {{ $providers->firstItem() + $loop->index }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="font-semibold text-gray-900">{{ $provider->name }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ \App\Models\TrainingProvider::typeBadgeClass($provider->type) }}">
                                            {{ ucfirst(str_replace('_', ' ', $provider->type)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $provider->area_of_expertise ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $provider->contact_person ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($provider->email)
                                            <a href="mailto:{{ $provider->email }}"
                                               class="text-[#8B0000] hover:text-[#5C0000] transition-colors">{{ $provider->email }}</a>
                                        @else
                                            <span class="text-gray-300">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $provider->phone ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $provider->country ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($provider->is_active)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-emerald-500/15 text-emerald-600 ring-1 ring-emerald-500/30">Active</span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold bg-gray-100 text-gray-400 ring-1 ring-gray-200">Inactive</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-end gap-1">
                                            <a href="{{ route('admin.training-providers.show', $provider) }}"
                                               class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="View">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.training-providers.edit', $provider) }}"
                                               class="p-2 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-all" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                    <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.training-providers.destroy', $provider) }}"
                                                  method="POST" x-data
                                                  @submit.prevent="if(confirm('Delete this provider? This action cannot be undone.')) $el.submit()">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        class="p-2 rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-all" title="Delete">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="10" class="px-6 py-20 text-center">
                                        <div class="flex flex-col items-center gap-3">
                                            <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1">
                                                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                            </svg>
                                            <p class="text-gray-400 text-sm font-semibold">No training providers found.</p>
                                            <a href="{{ route('admin.training-providers.create') }}"
                                               class="text-[#8B0000] hover:text-[#5C0000] text-sm font-bold transition-colors uppercase tracking-wide">
                                                + Add Provider
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($providers->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $providers->links() }}
                    </div>
                @endif
            </div>

        </div>
    </main>

</body>
</html>