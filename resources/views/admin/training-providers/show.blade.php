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
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.training-providers.index') }}"
                       class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">{{ $trainingProvider->name }}</h1>
                        <p class="text-gray-500 mt-1 text-sm font-medium">Training Provider Details</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.training-providers.edit', $trainingProvider) }}"
                       class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit Provider
                    </a>
                </div>
            </section>

            <div class="max-w-3xl space-y-6">

                {{-- Status + Type Banner --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 px-6 py-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold {{ \App\Models\TrainingProvider::typeBadgeClass($trainingProvider->type) }}">
                            {{ ucfirst(str_replace('_', ' ', $trainingProvider->type)) }}
                        </span>
                        @if($trainingProvider->is_active)
                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-500/15 text-emerald-600 ring-1 ring-emerald-500/30">
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold bg-gray-100 text-gray-400 ring-1 ring-gray-200">
                                Inactive
                            </span>
                        @endif
                    </div>
                    <span class="text-xs text-gray-400 font-medium">Added {{ $trainingProvider->created_at->format('d M Y') }}</span>
                </div>

                {{-- Main Details Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">Provider Information</p>
                    </div>

                    <dl class="divide-y divide-gray-50">

                        <div class="px-6 py-4 flex items-start justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0 pt-0.5">Provider Name</dt>
                            <dd class="text-sm font-semibold text-gray-900 text-right flex-1">{{ $trainingProvider->name }}</dd>
                        </div>

                        <div class="px-6 py-4 flex items-start justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0 pt-0.5">Area of Expertise</dt>
                            <dd class="text-sm text-right flex-1">
                                @if($trainingProvider->area_of_expertise)
                                    <span class="text-gray-700">{{ $trainingProvider->area_of_expertise }}</span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </dd>
                        </div>

                        <div class="px-6 py-4 flex items-start justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0 pt-0.5">Country</dt>
                            <dd class="text-sm text-right flex-1">
                                @if($trainingProvider->country)
                                    <span class="text-gray-700">{{ $trainingProvider->country }}</span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </dd>
                        </div>

                        <div class="px-6 py-4 flex items-start justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0 pt-0.5">Contact Person</dt>
                            <dd class="text-sm text-right flex-1">
                                @if($trainingProvider->contact_person)
                                    <span class="text-gray-700">{{ $trainingProvider->contact_person }}</span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </dd>
                        </div>

                        <div class="px-6 py-4 flex items-start justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0 pt-0.5">Email Address</dt>
                            <dd class="text-sm text-right flex-1">
                                @if($trainingProvider->email)
                                    <a href="mailto:{{ $trainingProvider->email }}"
                                       class="text-[#8B0000] hover:text-[#5C0000] transition-colors">
                                        {{ $trainingProvider->email }}
                                    </a>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </dd>
                        </div>

                        <div class="px-6 py-4 flex items-start justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0 pt-0.5">Phone Number</dt>
                            <dd class="text-sm text-right flex-1">
                                @if($trainingProvider->phone)
                                    <span class="text-gray-700">{{ $trainingProvider->phone }}</span>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </dd>
                        </div>

                        <div class="px-6 py-4 flex items-start justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0 pt-0.5">Website</dt>
                            <dd class="text-sm text-right flex-1">
                                @if($trainingProvider->website)
                                    <a href="{{ $trainingProvider->website }}" target="_blank" rel="noopener"
                                       class="text-[#8B0000] hover:text-[#5C0000] transition-colors">
                                        {{ parse_url($trainingProvider->website, PHP_URL_HOST) }}
                                    </a>
                                @else
                                    <span class="text-gray-300">—</span>
                                @endif
                            </dd>
                        </div>

                    </dl>
                </div>

                {{-- Meta Card --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100">
                        <p class="text-xs font-black uppercase tracking-widest text-gray-400">Record Info</p>
                    </div>
                    <dl class="divide-y divide-gray-50">
                        <div class="px-6 py-4 flex items-center justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0">Created At</dt>
                            <dd class="text-sm text-gray-700 text-right flex-1">{{ $trainingProvider->created_at->format('d M Y, H:i') }}</dd>
                        </div>
                        <div class="px-6 py-4 flex items-center justify-between gap-6">
                            <dt class="text-xs font-black uppercase tracking-widest text-gray-400 w-40 shrink-0">Last Updated</dt>
                            <dd class="text-sm text-gray-700 text-right flex-1">{{ $trainingProvider->updated_at->format('d M Y, H:i') }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Danger Zone --}}
                <div class="bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden">
                    <div class="px-6 py-4 border-b border-red-100">
                        <p class="text-xs font-black uppercase tracking-widest text-red-400">Danger Zone</p>
                    </div>
                    <div class="px-6 py-4 flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-gray-700">Delete this provider</p>
                            <p class="text-xs text-gray-400 mt-0.5">This action cannot be undone.</p>
                        </div>
                        <form action="{{ route('admin.training-providers.destroy', $trainingProvider) }}"
                              method="POST" x-data
                              @submit.prevent="if(confirm('Delete {{ $trainingProvider->name }}? This cannot be undone.')) $el.submit()">
                            @csrf @method('DELETE')
                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-4 py-2.5 bg-red-50 text-red-600 border border-red-200 rounded-xl text-sm font-semibold hover:bg-red-100 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                    <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                Delete Provider
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </main>

</body>
</html>