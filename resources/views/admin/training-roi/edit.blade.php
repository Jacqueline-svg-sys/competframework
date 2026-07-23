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
                <div class="flex items-center gap-4">
                    <a href="{{ route('admin.trainings.index') }}" class="p-2 bg-white border border-gray-200 rounded-xl text-gray-500 hover:text-gray-800 hover:bg-gray-50 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </a>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit ROI Entry</h1>
                        <p class="text-gray-500 mt-1 text-sm font-medium">Update this ROI record. ROI % is auto-recalculated.</p>
                    </div>
                </div>
            </section>

            <div class="max-w-3xl bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

                @if ($errors->any())
                    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 space-y-1">
                        @foreach ($errors->all() as $error)<p>• {{ $error }}</p>@endforeach
                    </div>
                @endif

                <form action="{{ route('admin.training-roi.update', $trainingRoi) }}" method="POST" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Training (Optional)</label>
                            <select name="training_id" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">Select Training</option>
                                @foreach ($trainings as $training)
                                    <option value="{{ $training->id }}" {{ old('training_id', $trainingRoi->training_id) == $training->id ? 'selected' : '' }}>{{ $training->training_title }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Subsidiary</label>
                            <select name="subsidiary_id" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">Select Subsidiary</option>
                                @foreach ($subsidiaries as $subsidiary)
                                    <option value="{{ $subsidiary->id }}" {{ old('subsidiary_id', $trainingRoi->subsidiary_id) == $subsidiary->id ? 'selected' : '' }}>{{ $subsidiary->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Benefit Type <span class="text-red-500">*</span></label>
                            <select name="benefit_type" required class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">Select Type</option>
                                @foreach ($benefitTypes as $type)
                                    <option value="{{ $type }}" {{ old('benefit_type', $trainingRoi->benefit_type) == $type ? 'selected' : '' }}>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Total Training Cost <span class="text-red-500">*</span></label>
                            <input type="number" name="total_training_cost" value="{{ old('total_training_cost', $trainingRoi->total_training_cost) }}" min="0" step="0.01" required
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Benefit Value <span class="text-red-500">*</span></label>
                            <input type="number" name="benefit_value" value="{{ old('benefit_value', $trainingRoi->benefit_value) }}" min="0" step="0.01" required
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                            <p class="text-xs text-gray-400 mt-1">Current ROI: <span class="font-semibold text-[#8B0000]">{{ $trainingRoi->roi_percentage }}%</span></p>
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Measurement Date</label>
                            <input type="date" name="measurement_date" value="{{ old('measurement_date', $trainingRoi->measurement_date?->format('Y-m-d')) }}"
                                   class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                        </div>

                        <div>
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Assessed By</label>
                            <select name="assessed_by" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">
                                <option value="">Select Assessor</option>
                                @foreach ($assessors as $assessor)
                                    <option value="{{ $assessor->id }}" {{ old('assessed_by', $trainingRoi->assessed_by) == $assessor->id ? 'selected' : '' }}>{{ $assessor->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Benefit Description</label>
                            <textarea name="benefit_description" rows="3" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">{{ old('benefit_description', $trainingRoi->benefit_description) }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-xs font-black uppercase tracking-widest text-gray-400 mb-1.5">Notes</label>
                            <textarea name="notes" rows="2" class="w-full px-3 py-2.5 bg-gray-50 border border-gray-200 rounded-xl text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000]">{{ old('notes', $trainingRoi->notes) }}</textarea>
                        </div>

                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="submit" class="inline-flex items-center gap-2 bg-[#8B0000] text-white px-6 py-2.5 rounded-xl text-sm font-semibold shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] transition-all active:scale-95">
                            Update ROI Entry
                        </button>
                        <a href="{{ route('admin.trainings.index') }}" class="px-6 py-2.5 bg-gray-100 text-gray-700 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-all">
                            Cancel
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </main>
</body>
</html>
