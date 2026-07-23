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
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Add Training Provider</h1>
                        <p class="text-gray-500 mt-1 text-sm font-medium">Register a new internal, external, or online training provider.</p>
                    </div>
                </div>
            </section>

            {{-- Form Card --}}
            <div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">
                @include('admin.training-providers._form', [
                    'provider' => new \App\Models\TrainingProvider(),
                    'types'    => $types,
                    'action'   => route('admin.training-providers.store'),
                    'method'   => 'POST',
                ])
            </div>

        </div>
    </main>

</body>
</html>