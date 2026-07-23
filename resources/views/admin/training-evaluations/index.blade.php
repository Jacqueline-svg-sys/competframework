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
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Training Evaluations</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Track participant satisfaction scores across all trainings.</p>
                </div>
                <a href="{{ route('admin.training-evaluations.create') }}"
                   class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-5 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Evaluation
                </a>
            </section>

            {{-- Flash --}}
            @if(session('success'))
                <div class="p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700 font-medium">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Filter --}}
            <form method="GET" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Filter by Training</label>
                    <select name="training_id"
                            class="px-3 py-2.5 bg-white border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        <option value="">All Trainings</option>
                        @foreach($trainings as $training)
                            <option value="{{ $training->id }}" {{ request('training_id') == $training->id ? 'selected' : '' }}>
                                {{ $training->training_title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit"
                        class="px-4 py-2.5 bg-gray-800 text-white rounded-xl text-sm font-semibold hover:bg-gray-900 transition-all">
                    Filter
                </button>
                @if(request('training_id'))
                    <a href="{{ route('admin.training-evaluations.index') }}"
                       class="px-4 py-2.5 bg-gray-100 text-gray-600 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">
                        Clear
                    </a>
                @endif
            </form>

            {{-- Table --}}
            <div class="bg-white rounded-2xl border border-gray-100 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-gray-100 bg-gray-50">
                                <th class="text-left px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-400">#</th>
                                <th class="text-left px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-400">Training Title</th>
                                <th class="text-left px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-400">Evaluator</th>
                                <th class="text-left px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-400">Trainer(s)</th>
                                <th class="text-left px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-400">Location</th>
                                <th class="text-left px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-400">Date</th>
                                <th class="text-left px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-400">Avg Score</th>
                                <th class="text-left px-6 py-4 text-xs font-black uppercase tracking-widest text-gray-400">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @forelse($evaluations as $eval)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 text-gray-400 font-medium">{{ $evaluations->firstItem() + $loop->index }}</td>
                                    <td class="px-6 py-4 font-semibold text-gray-800">
                                        {{ $eval->training->training_title ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4 text-gray-600">{{ $eval->evaluator_name ?? '—' }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $eval->trainingProvider->name ?? '—' }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $eval->training_location ?? '—' }}</td>
                                    <td class="px-6 py-4 text-gray-600">
                                        {{ $eval->evaluation_date?->format('d M Y') ?? '—' }}
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($eval->average_score)
                                            <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-bold
                                                {{ $eval->average_score >= 7 ? 'bg-green-100 text-green-700' :
                                                   ($eval->average_score >= 4 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                                {{ $eval->average_score }} / 10
                                            </span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ route('admin.training-evaluations.show', $eval) }}"
                                               class="p-1.5 text-gray-400 hover:text-gray-700 hover:bg-gray-100 rounded-lg transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                    <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                    <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                </svg>
                                            </a>
                                            <a href="{{ route('admin.training-evaluations.edit', $eval) }}"
                                               class="p-1.5 text-gray-400 hover:text-[#8B0000] hover:bg-red-50 rounded-lg transition-all">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                                    <path d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </a>
                                            <form action="{{ route('admin.training-evaluations.destroy', $eval) }}" method="POST"
                                                  onsubmit="return confirm('Delete this evaluation?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="p-1.5 text-gray-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all">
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
                                    <td colspan="8" class="px-6 py-16 text-center text-gray-400 text-sm">
                                        No evaluations found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if($evaluations->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100">
                        {{ $evaluations->links() }}
                    </div>
                @endif
            </div>

        </div>
    </main>
</body>
</html>