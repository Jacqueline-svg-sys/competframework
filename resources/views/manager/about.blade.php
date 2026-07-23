<!DOCTYPE html>
<html lang="en">
@include('components.head')
<body class="bg-[#f5f5f7] min-h-screen flex overflow-hidden" x-data="{ mobileMenu: false, profileMenu: false, sidebarOpen: true }">

    @include('manager.components.sidebar')

    <main class="flex-1 flex flex-col min-w-0 relative h-screen overflow-y-auto">
        <div class="p-4 lg:p-8 space-y-4">

            {{-- Header --}}
            <div class="glass-panel rounded-2xl p-8 border border-white/50 shadow-xl">
                <div class="flex items-center gap-4 mb-4">
                    <svg class="w-8 h-8 text-[#7a1020]" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    <h1 class="text-xl font-bold text-gray-900">About the LMI Competency Framework</h1>
                </div>
                <p class="text-sm text-gray-600 leading-relaxed mb-3">The LMI Competency Framework is a structured and unified approach to defining the knowledge, skills, behaviours, and capabilities required for success across the LMI Group.</p>
                <p class="text-sm text-gray-600 leading-relaxed">Developed as a core pillar of the Group's Learning and Development Policy, the framework ensures consistency in people management practices while allowing flexibility to address the unique operational needs of our subsidiaries.</p>
            </div>

            {{-- Accordion 1 --}}
            <div class="glass-panel rounded-2xl border border-white/50 shadow-xl overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex items-center justify-between px-8 py-5 hover:bg-white/60 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
                        </div>
                        <h3 class="font-bold text-gray-900">Purpose of the Framework</h3>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 border-t border-gray-100">
                    <p class="text-sm text-gray-600 leading-relaxed mt-4 mb-3">The Competency Framework is intended to:</p>
                    <ul class="space-y-2 mb-4">
                        @foreach(['Establish a common language for defining and assessing employee capabilities.','Support recruitment, selection, and placement by ensuring the right fit between roles and competencies.','Guide learning and development initiatives to address skill gaps and build future capability.','Inform performance management by linking individual contributions to defined competency standards.','Enable career progression and succession planning through clear expectations of growth and development.'] as $item)
                        <li class="flex items-start gap-3 text-sm text-gray-700"><span class="mt-1.5 w-2 h-2 rounded-full bg-blue-400 shrink-0"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <p class="text-sm font-semibold text-blue-500">This approach ensures that the Group maintains a competent, high-performance, and future-ready workforce.</p>
                </div>
            </div>

            {{-- Accordion 2: Competency Model --}}
            <div class="glass-panel rounded-2xl border border-white/50 shadow-xl overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex items-center justify-between px-8 py-5 hover:bg-white/60 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 17v-6m6 6V7M4 20h16"/></svg>
                        </div>
                        <h3 class="font-bold text-gray-900">Competency Module</h3>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 border-t border-gray-100">
                    <p class="text-sm text-gray-600 leading-relaxed mt-4 mb-5">The competency model provides a structured framework for defining the knowledge, skills, behaviours, and capabilities required for effective performance across the Group.</p>

                    @php
                        $coreCompetencies = [
                            ['broad'=>'Adaptive Learning','definition'=>'Embraces change, seeks new knowledge, and learns from experiences; demonstrates flexibility, resilience, and continuous personal and professional growth.','subs'=>['Learning Agility','Adaptability','Knowledge Sharing','Continuous Improvement']],
                            ['broad'=>'Collaborative Communication','definition'=>'Effectively shares information, actively listens, and works cooperatively with others; builds strong relationships across teams and functions to achieve shared objectives.','subs'=>['Effective Communication','Constructive Feedback','Collaboration & Transparency']],
                            ['broad'=>'Digital Fluency','definition'=>'Demonstrates proficiency in digital tools, technologies, and data analysis; adapts to evolving digital environments and leverages technology to enhance work effectiveness.','subs'=>['Digital Literacy & Collaboration','Data Literacy & Analytics','Cybersecurity']],
                            ['broad'=>'Ethical Excellence','definition'=>'Demonstrates integrity, honesty, accountability, and professionalism in all actions; consistently adheres to organizational values, standards, and ethical principles.','subs'=>['Integrity & Ethical Judgment','Professionalism','Confidentiality & Data Protection','Policy Compliance & Governance']],
                            ['broad'=>'Execution Excellence','definition'=>'Delivers results consistently by setting clear goals, prioritizing tasks, following through with discipline, and achieving high-quality outcomes on time.','subs'=>['Planning & Resource Management','Accountability & Quality Focus']],
                            ['broad'=>'Innovative Problem-Solving','definition'=>'Approaches challenges analytically and creatively; generates practical, high-impact solutions, and applies strategic thinking to improve processes, products, or services.','subs'=>['Problem Identification & Analysis','Creative Problem Solving & Innovation']],
                            ['broad'=>'Stakeholder Centricity','definition'=>'Understands and anticipates the needs of customers, partners, regulators, and internal clients; takes proactive steps to create value and maintain positive relationships.','subs'=>['Stakeholder Management','Client Service Responsiveness']],
                        ];
                        $leadershipCompetencies = [
                            ['broad'=>'Decisive Governance','definition'=>'Makes timely, informed, and accountable decisions; manages risks effectively, ensures compliance, and promotes ethical and transparent governance.','subs'=>['Enterprise Risk & Control Management']],
                            ['broad'=>'People Management','definition'=>'Inspires, motivates, and develops others; fosters a high-performance culture, coaches for growth, and aligns teams to achieve organizational objectives.','subs'=>['Performance Management','Delegation']],
                            ['broad'=>'Strategic Insight','definition'=>'Understands the organization and its environment; anticipates trends, makes informed decisions, and develops strategies that align with business objectives and long-term goals.','subs'=>['Business & Environmental Awareness','Strategic Alignment']],
                            ['broad'=>'Transformational Leadership','definition'=>'Leads organizational change, drives innovation, and promotes digital adoption; mobilizes people and resources to achieve transformative results and strategic objectives.','subs'=>['Leading Change']],
                        ];
                    @endphp

                    {{-- Core Competencies --}}
                    <div class="mb-8">
                        <h4 class="text-xs font-bold text-emerald-700 uppercase tracking-widest mb-3">Core Competencies</h4>
                        <div class="overflow-x-auto rounded-xl border border-gray-200">
                            <div class="min-w-[860px]">
                                <div class="grid grid-cols-[160px_200px_1fr_240px] bg-emerald-700 text-white text-xs font-bold uppercase tracking-wider">
                                    <div class="px-4 py-3">Competency</div>
                                    <div class="px-4 py-3">Broad Competency</div>
                                    <div class="px-4 py-3">Definition</div>
                                    <div class="px-4 py-3">Sub-Competencies</div>
                                </div>
                                @foreach($coreCompetencies as $i => $item)
                                <div class="grid grid-cols-[160px_200px_1fr_240px] border-t border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-gray-50/60' }}">
                                    <div class="px-4 py-4 text-sm text-gray-500">Core Competency</div>
                                    <div class="px-4 py-4 text-sm font-semibold text-gray-900">{{ $item['broad'] }}</div>
                                    <div class="px-4 py-4 text-sm text-gray-600 leading-relaxed">{{ $item['definition'] }}</div>
                                    <div class="px-4 py-4">
                                        <ul class="space-y-1.5">
                                            @foreach($item['subs'] as $sub)
                                            <li class="flex items-start gap-2 text-sm text-gray-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 shrink-0 mt-1.5"></span>{{ $sub }}
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Leadership Competencies --}}
                    <div>
                        <h4 class="text-xs font-bold text-[#7a1020] uppercase tracking-widest mb-3">Leadership Competencies</h4>
                        <div class="overflow-x-auto rounded-xl border border-gray-200">
                            <div class="min-w-[860px]">
                                <div class="grid grid-cols-[160px_200px_1fr_240px] bg-[#7a1020] text-white text-xs font-bold uppercase tracking-wider">
                                    <div class="px-4 py-3">Competency</div>
                                    <div class="px-4 py-3">Broad Competency</div>
                                    <div class="px-4 py-3">Definition</div>
                                    <div class="px-4 py-3">Sub-Competencies</div>
                                </div>
                                @foreach($leadershipCompetencies as $i => $item)
                                <div class="grid grid-cols-[160px_200px_1fr_240px] border-t border-gray-100 {{ $i % 2 === 0 ? 'bg-white' : 'bg-[#fdf5f5]' }}">
                                    <div class="px-4 py-4 text-sm text-gray-500">Leadership Competency</div>
                                    <div class="px-4 py-4 text-sm font-semibold text-gray-900">{{ $item['broad'] }}</div>
                                    <div class="px-4 py-4 text-sm text-gray-600 leading-relaxed">{{ $item['definition'] }}</div>
                                    <div class="px-4 py-4">
                                        <ul class="space-y-1.5">
                                            @foreach($item['subs'] as $sub)
                                            <li class="flex items-start gap-2 text-sm text-gray-600">
                                                <span class="w-1.5 h-1.5 rounded-full bg-[#7a1020] shrink-0 mt-1.5"></span>{{ $sub }}
                                            </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Accordion 3: Governance --}}
            <div class="glass-panel rounded-2xl border border-white/50 shadow-xl overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex items-center justify-between px-8 py-5 hover:bg-white/60 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-green-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        </div>
                        <h3 class="font-bold text-gray-900">How the Framework is Governed</h3>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 border-t border-gray-100">
                    <p class="text-sm text-gray-600 leading-relaxed mt-4 mb-3">The Learning & Development (L&D) Unit is the custodian of the LMI Competency Framework, working with HR Business Partners and Business Heads to ensure:</p>
                    <ul class="space-y-2 mb-4">
                        @foreach(['Relevance to current and future business needs','Consistent application across subsidiaries','Periodic review and continuous improvement','Integration with key people processes'] as $item)
                        <li class="flex items-start gap-3 text-sm text-gray-700"><span class="mt-1.5 w-2 h-2 rounded-full bg-green-400 shrink-0"></span>{{ $item }}</li>
                        @endforeach
                    </ul>
                    <p class="text-sm font-semibold text-green-600">This collaborative governance model ensures the framework remains practical, scalable, and aligned with organizational priorities.</p>
                </div>
            </div>

            {{-- Accordion 3 --}}
            <div class="glass-panel rounded-2xl border border-white/50 shadow-xl overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex items-center justify-between px-8 py-5 hover:bg-white/60 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-purple-50 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
                        </div>
                        <h3 class="font-bold text-gray-900">Application Across the Group</h3>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 border-t border-gray-100">
                    <p class="text-sm text-gray-600 leading-relaxed mt-4 mb-4">The framework is applicable across all subsidiaries and business units within LMI Holdings, providing:</p>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach(['Consistency' => 'Standardized approach to competency assessment and development across the group', 'Flexibility' => 'Adaptable to specific subsidiary needs and operational contexts', 'Alignment' => 'Links individual capabilities with organizational strategy and business objectives', 'Development' => 'Clear pathways for employee growth and career progression'] as $title => $desc)
                        <div class="bg-purple-50 border border-purple-100 rounded-xl p-4">
                            <p class="text-sm font-bold text-purple-700 mb-1">{{ $title }}</p>
                            <p class="text-xs text-gray-500 leading-relaxed">{{ $desc }}</p>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Accordion 4: Proficiency Levels --}}
            <div class="glass-panel rounded-2xl border border-white/50 shadow-xl overflow-hidden" x-data="{ open: false }">
                <button @click="open = !open" class="w-full flex items-center justify-between px-8 py-5 hover:bg-white/60 transition-colors">
                    <div class="flex items-center gap-4">
                        <div class="w-10 h-10 bg-[#7a1020]/10 rounded-xl flex items-center justify-center">
                            <svg class="w-5 h-5 text-[#7a1020]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                        </div>
                        <h3 class="font-bold text-gray-900">Proficiency Levels</h3>
                    </div>
                    <svg class="w-5 h-5 text-gray-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open" x-transition class="px-8 pb-6 border-t border-gray-100">
                    <p class="text-sm text-gray-600 leading-relaxed mt-4 mb-5">Each competency is assessed against a five-point proficiency scale. The table below defines each level and its expected standard of performance.</p>

                    <div class="rounded-xl overflow-hidden border border-gray-200">

                        {{-- Table header --}}
                        <div class="grid grid-cols-[64px_200px_1fr] bg-[#8B0000] text-white text-xs font-bold uppercase tracking-widest">
                            <div class="px-4 py-3">Score</div>
                            <div class="px-4 py-3">Proficiency Level</div>
                            <div class="px-4 py-3">Description</div>
                        </div>

                        {{-- N/A row --}}
                        <div class="grid grid-cols-[64px_200px_1fr] border-b border-gray-100 bg-gray-50/60">
                            <div class="px-4 py-4 flex items-center">
                                <span class="text-xs font-bold text-gray-400">N/A</span>
                            </div>
                            <div class="px-4 py-4 flex items-center">
                                <span class="text-sm font-semibold text-[#8B0000]">Not Applicable</span>
                            </div>
                            <div class="px-4 py-4 flex items-center">
                                <p class="text-xs text-gray-600 leading-relaxed">Not required to apply or demonstrate this competency. This competency is not applicable to this role/position.</p>
                            </div>
                        </div>

                        @php
                            $levels = [
                                [
                                    'score'       => '1',
                                    'label'       => 'Awareness',
                                    'sublabel'    => 'Basic Knowledge',
                                    'heading'     => 'AWARENESS',
                                    'description' => 'Demonstrates foundational knowledge and awareness of the competency, understands basic concepts and terminology, and can perform simple, routine tasks under close supervision while still developing practical application skills.',
                                    'bg'          => 'bg-white',
                                ],
                                [
                                    'score'       => '2',
                                    'label'       => 'Knowledge',
                                    'sublabel'    => 'Supported Competence',
                                    'heading'     => 'KNOWLEDGE',
                                    'description' => 'Applies the competency to routine tasks with some supervision, follows established procedures and guidelines, handles standard situations effectively, and seeks guidance when faced with non-routine or more complex challenges.',
                                    'bg'          => 'bg-gray-50/60',
                                ],
                                [
                                    'score'       => '3',
                                    'label'       => 'Skill',
                                    'sublabel'    => 'Independent Competence',
                                    'heading'     => 'SKILL',
                                    'description' => 'Independently and consistently applies the competency across most work situations, exercises sound judgment based on experience, adapts approaches as needed, and delivers reliable, quality outcomes with minimal supervision.',
                                    'bg'          => 'bg-white',
                                ],
                                [
                                    'score'       => '4',
                                    'label'       => 'Advanced',
                                    'sublabel'    => 'Recognized Strength',
                                    'heading'     => 'ADVANCED',
                                    'description' => 'Applies the competency in complex, ambiguous, or high-impact situations, provides guidance and coaching to others, improves or optimizes related processes and practices, and proactively identifies and mitigates risks.',
                                    'bg'          => 'bg-gray-50/60',
                                ],
                                [
                                    'score'       => '5',
                                    'label'       => 'Expert',
                                    'sublabel'    => 'Master',
                                    'heading'     => 'EXPERT',
                                    'description' => 'Is a recognized authority in the competency, shapes strategy, policy, and best practices, resolves highly complex or unprecedented issues, influences organization-wide outcomes, and develops others through mentoring and thought leadership.',
                                    'bg'          => 'bg-white',
                                ],
                            ];
                        @endphp

                        @foreach($levels as $level)
                        <div class="grid grid-cols-[64px_200px_1fr] border-b border-gray-100 last:border-b-0 {{ $level['bg'] }}">
                            <div class="px-4 py-5 flex items-start">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-[#8B0000] text-white text-sm font-bold shrink-0">
                                    {{ $level['score'] }}
                                </span>
                            </div>
                            <div class="px-4 py-5 flex flex-col justify-center">
                                <span class="text-sm font-bold text-[#8B0000]">{{ $level['label'] }}</span>
                                <span class="text-xs text-gray-400 mt-0.5">({{ $level['sublabel'] }})</span>
                            </div>
                            <div class="px-4 py-5">
                                <p class="text-xs text-gray-600 leading-relaxed">
                                    <span class="font-bold text-gray-800">{!! '{' . $level['score'] . '} ' . $level['heading'] !!}</span> — {{ $level['description'] }}
                                </p>
                            </div>
                        </div>
                        @endforeach

                    </div>

                    <p class="text-xs text-gray-400 mt-4 italic">Scores are assigned by the manager during the competency assessment process and reflect the employee's current demonstrated proficiency.</p>
                </div>
            </div>

            {{-- Info Box --}}
            <div class="bg-[#fdf5f5] border border-[#f3c4c4] rounded-2xl p-6 flex items-start gap-5">
                <div class="w-12 h-12 bg-[#7a1020] rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <div>
                    <p class="text-base font-bold text-[#7a1020] mb-1">Need More Information?</p>
                    <p class="text-sm text-gray-500 leading-relaxed">For detailed guidance on using the framework, specific competency definitions, or assessment procedures, please contact the Learning & Development Unit or your HR Business Partner.</p>
                </div>
            </div>

            <p class="text-center text-xs text-gray-400 pb-4">© {{ date('Y') }} LMI Holdings. All rights reserved.</p>

        </div>
    </main>
</body>
</html>