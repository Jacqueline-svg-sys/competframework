<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="p-4 lg:p-8 space-y-6">

            {{-- Hero --}}
            <div class="relative bg-gradient-to-br from-[#5C0000] via-[#8B0000] to-[#A52020] rounded-2xl p-10 overflow-hidden">
                <h1 class="text-3xl font-extrabold text-white mb-3 relative">Welcome to the LMI Competency Framework</h1>
                <p class="text-white/80 text-sm max-w-xl leading-relaxed relative">The Group-wide reference point for defining the skills, knowledge, abilities and behaviours required to succeed at LMI Holdings.</p>
            </div>

            {{-- Intro --}}
            <div class="glass-panel rounded-2xl p-8 border border-white/50 shadow-xl space-y-4">
                <p class="text-sm text-gray-600 leading-relaxed">This framework reflects our commitment to building a high-performing, future-ready workforce by clearly articulating what excellence looks like across roles and levels. It provides a common language for performance, development, and career progression, ensuring consistency while supporting the diverse needs of our businesses.</p>
                <p class="text-sm text-gray-600 leading-relaxed">The LMI Competency Framework guides how we recruit, develop, assess, and grow our people. It aligns individual capability with business strategy and supports informed decisions on learning investments, talent development, and succession planning.</p>
                <p class="text-sm text-gray-600 leading-relaxed">As a living framework, it evolves with our strategy, our people, and the environments in which we operate. We encourage all employees and leaders to actively use the framework as a tool for continuous learning, professional growth, and shared accountability for performance.</p>
                <p class="text-sm font-semibold text-[#8B0000]">Together, this framework helps us develop the capabilities that drive sustainable success for LMI Holdings.</p>
            </div>

            {{-- Four Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl hover:-translate-y-1 transition-transform cursor-pointer">
                    <div class="w-12 h-12 bg-blue-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Competency Model</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Explore core, leadership, and functional competencies that define success</p>
                </div>
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl hover:-translate-y-1 transition-transform cursor-pointer">
                    <div class="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Proficiency Levels</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Understand the five levels from awareness to mastery</p>
                </div>
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl hover:-translate-y-1 transition-transform cursor-pointer">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Assessment</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Conduct competency assessments and track employee progress</p>
                </div>
                <div class="glass-panel rounded-2xl p-6 border border-white/50 shadow-xl hover:-translate-y-1 transition-transform cursor-pointer">
                    <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    </div>
                    <h3 class="font-bold text-gray-900 mb-2">Gap Analysis</h3>
                    <p class="text-sm text-gray-500 leading-relaxed">Identify skill gaps and receive learning recommendations</p>
                </div>
            </div>

            {{-- Footer --}}
            <div class="glass-panel rounded-2xl p-4 border border-white/50 text-center">
                <p class="text-xs text-gray-400"><strong class="text-gray-600">Version:</strong> 1.0.0 &nbsp;|&nbsp; <strong class="text-gray-600">Contact:</strong> L&D Unit (HR Department) - LMI Holdings</p>
                <p class="text-xs text-gray-400 mt-1">For support or feedback, please contact the Learning & Development Unit</p>
            </div>

        </div>
    </main>
</body>
</html>
