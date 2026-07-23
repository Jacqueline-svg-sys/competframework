<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 max-w-4xl mx-auto w-full space-y-8"
             x-data="{
                rows: [0, 1],
                nextId: 2,
                addRow() { if (this.rows.length < 5) { this.rows.push(this.nextId++); } },
                removeRow(id) { this.rows = this.rows.filter(r => r !== id); }
             }">

            {{-- Header Section --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Create Multiple Users</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Register up to 5 accounts at once, each with its own role.</p>
                </div>
                <a href="{{ route('admin.users.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#8B0000] transition-colors bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to Users
                </a>
            </section>

            {{-- Validation Summary --}}
            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-2xl p-4">
                    <p class="text-red-700 text-sm font-bold mb-2">Please fix the following:</p>
                    <ul class="text-red-600 text-xs list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.users.bulk.store') }}" method="POST" class="space-y-6">
                @csrf

                <template x-for="(row, index) in rows" :key="row">
                    <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 bg-white/40 backdrop-blur-md space-y-6">

                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-[#8B0000]/10 rounded-lg flex items-center justify-center text-[#8B0000]">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                </div>
                                <h4 class="text-lg font-bold text-gray-900">
                                    User <span x-text="index + 1"></span>
                                </h4>
                            </div>
                            <button type="button" x-show="rows.length > 1" @click="removeRow(row)"
                                    class="text-xs font-bold text-gray-400 hover:text-red-600 transition-colors uppercase tracking-widest">
                                Remove
                            </button>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Full Name</label>
                                <input type="text" :name="`users[${row}][name]`" :value="old(`users.${row}.name`)"
                                       required placeholder="e.g. John Doe"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                                <input type="email" :name="`users[${row}][email]`"
                                       required placeholder="john.doe@company.com"
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                            </div>
                        </div>

                        <div class="relative group">
                            <label class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Assigned Role</label>
                            <select :name="`users[${row}][role]`" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none cursor-pointer group-hover:bg-white">
                                <option value="">-- Select Role --</option>
                                <option value="admin">Administrator (Full System Access)</option>
                                <option value="manager">Manager (Departmental Management)</option>
                                <option value="employee">Employee (Standard Access)</option>
                            </select>
                            <div class="absolute right-4 top-[38px] pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- Add Row --}}
                <button type="button" @click="addRow()" x-show="rows.length < 5"
                        class="w-full border-2 border-dashed border-gray-300 rounded-[2rem] py-4 text-sm font-bold text-gray-400 hover:text-[#8B0000] hover:border-[#8B0000]/40 transition-all">
                    + Add Another User (<span x-text="rows.length"></span>/5)
                </button>

                {{-- Form Actions --}}
                <div class="flex items-center justify-between pt-2">
                    <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-800 transition-all">
                        Discard
                    </a>
                    <button type="submit"
                            class="bg-[#8B0000] text-white font-bold px-12 py-4 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-95 transition-all">
                        Create Accounts
                    </button>
                </div>
            </form>

            {{-- Security Note --}}
            <div class="flex items-center gap-3 justify-center text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-[10px] font-bold uppercase tracking-widest italic">New users will be prompted to set their password upon first login.</p>
            </div>
        </div>
    </main>
</body>
</html>