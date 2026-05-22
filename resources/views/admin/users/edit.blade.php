<!DOCTYPE html>
<html lang="en">

@include('components.head')

<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false }">

    @include('components.nav')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="fixed top-[-10%] right-[-5%] w-[500px] h-[500px] bg-[#C41E1E]/5 rounded-full blur-[120px] pointer-events-none"></div>

        @include('components.header')

        <div class="p-4 lg:p-8 max-w-3xl mx-auto w-full space-y-8">
            {{-- Header Section --}}
            <section class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-gray-900 tracking-tight">Edit System User</h1>
                    <p class="text-gray-500 mt-1 text-sm font-medium">Modifying account: <span class="text-[#8B0000] font-bold">{{ $user->email }}</span></p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.dashboard') }}" class="hidden md:block text-xs font-bold text-gray-400 hover:text-[#8B0000] uppercase tracking-widest transition-colors">Dashboard</a>
                    <a href="{{ route('admin.users.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-gray-500 hover:text-[#8B0000] transition-colors bg-white px-4 py-2 rounded-xl border border-gray-100 shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                        Back to Users
                    </a>
                </div>
            </section>

            {{-- Main Form Panel --}}
            <div class="glass-panel p-8 rounded-[2.5rem] shadow-xl border border-white/50 bg-white/40 backdrop-blur-md">
                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-8">
                    @csrf
                    @method('PUT')

                    {{-- Identity Section --}}
                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-10 h-10 bg-[#8B0000]/10 rounded-xl flex items-center justify-center text-[#8B0000]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">Account Details</h4>
                        </div>

                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="name" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Full Name</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                                @error('name')
                                    <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase tracking-tight">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">Email Address</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                       class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none">
                                @error('email')
                                    <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase tracking-tight">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Access Control Section --}}

                    <div class="pt-8 border-t border-gray-100 space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="w-8 h-8 bg-[#8B0000]/10 rounded-lg flex items-center justify-center text-[#8B0000]">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                            </div>
                            <h4 class="text-lg font-bold text-gray-900">Security Privileges</h4>
                        </div>

                        <div class="relative group">
                            <label for="role" class="block text-xs font-bold text-gray-400 uppercase tracking-widest mb-2 ml-1">System Role</label>
                            <select name="role" id="role" required
                                    class="w-full bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3 text-sm font-semibold focus:ring-2 focus:ring-[#8B0000]/20 focus:border-[#8B0000] transition-all outline-none appearance-none cursor-pointer group-hover:bg-white">
                                <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>Manager (Departmental Access)</option>
                                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin (Full System Access)</option>
                                <option value="employee" {{ old('role', $user->role) === 'employee' ? 'selected' : '' }}>Employee (Standard View)</option>
                            </select>
                            <div class="absolute right-4 top-[38px] pointer-events-none text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path></svg>
                            </div>
                            @error('role')
                                <p class="text-red-500 text-[10px] font-bold mt-2 ml-1 uppercase tracking-tight">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Form Actions --}}
                    <div class="flex items-center justify-between pt-6">
                        <a href="{{ route('admin.users.index') }}" class="text-sm font-bold text-gray-400 hover:text-gray-800 transition-all underline decoration-transparent hover:decoration-gray-300 underline-offset-4">
                            Cancel Changes
                        </a>
                        <button type="submit"
                                class="bg-[#8B0000] text-white font-bold px-12 py-4 rounded-3xl shadow-lg shadow-[#8B0000]/20 hover:bg-[#5C0000] active:scale-95 transition-all">
                            Update Account
                        </button>
                    </div>
                </form>
            </div>

            {{-- Audit Note --}}
            <div class="flex items-center gap-3 justify-center text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                <p class="text-[10px] font-bold uppercase tracking-widest italic">Last updated: {{ $user->updated_at->diffForHumans() }}</p>
            </div>
        </div>
    </main>
</body>
</html>
