<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[600px] h-[600px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 space-y-8">

            <section class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit Training Category</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Update category details.</p>
                </div>
                <a href="{{ route('admin.training-categories.index') }}"
                   class="px-4 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all shadow-sm">
                    Back to Categories
                </a>
            </section>

            <div class="glass-panel rounded-[2.5rem] overflow-hidden shadow-xl border border-white/50 bg-white/40 backdrop-blur-md p-8 max-w-2xl">
                <form action="{{ route('admin.training-categories.update', $training_category) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('admin.training-categories.form', ['category' => $training_category])
                    <div class="mt-8 flex items-center gap-3">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Update Category
                        </button>
                        <a href="{{ route('admin.training-categories.index') }}"
                           class="px-5 py-2.5 bg-white border border-gray-200 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-50 transition-all">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </main>

</body>
</html>