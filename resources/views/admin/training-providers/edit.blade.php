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
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Provider</h1>
                        <p class="text-gray-500 mt-1 text-sm font-medium">Editing: <span class="font-semibold text-gray-700">{{ $trainingProvider->name }}</span></p>
                    </div>
                </div>
            </section>

            {{-- Form Card --}}
            <div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                @include('admin.training-providers._form', [
                    'provider' => $trainingProvider,
                    'types'    => $types,
                    'action'   => route('admin.training-providers.update', $trainingProvider),
                    'method'   => 'PUT',
                ])
            </div>

            {{-- Danger Zone --}}
            <div class="max-w-3xl bg-red-50 border border-red-200 rounded-2xl p-6">
                <h3 class="text-sm font-black uppercase tracking-widest text-red-600 mb-1">Danger Zone</h3>
                <p class="text-gray-500 text-xs mb-4">Deleting this provider is permanent and cannot be undone.</p>
                <form action="{{ route('admin.training-providers.destroy', $trainingProvider) }}"
                      method="POST"
                      x-data
                      @submit.prevent="if(confirm('Are you sure you want to delete {{ addslashes($trainingProvider->name) }}? This cannot be undone.')) $el.submit()">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-2 px-5 py-2.5 bg-white hover:bg-red-600 text-red-600 hover:text-white text-sm font-semibold rounded-xl border border-red-300 transition-all duration-200 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        Delete Provider
                    </button>
                </form>
            </div>

        </div>
    </main>

</body>
</html>