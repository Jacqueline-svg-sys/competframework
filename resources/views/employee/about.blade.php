@extends('employee.layouts.app')
@section('title', 'About')

@section('content')

<style>
    .about-card { background:#fff; border:1px solid #e8e9eb; border-radius:14px; padding:32px; margin-bottom:16px; }
    .about-title { display:flex; align-items:center; gap:14px; margin-bottom:16px; }
    .about-title h1 { font-size:22px; font-weight:700; color:#1a1d23; margin:0; }
    .about-card p { font-size:14px; color:#4b5563; line-height:1.75; margin-bottom:10px; }
    .accordion-item { background:#fff; border:1px solid #e8e9eb; border-radius:14px; margin-bottom:12px; overflow:hidden; }
    .accordion-header { display:flex; align-items:center; justify-content:space-between; padding:20px 24px; cursor:pointer; user-select:none; gap:14px; }
    .accordion-header:hover { background:#fdf5f5; }
    .accordion-left { display:flex; align-items:center; gap:14px; }
    .accordion-icon-wrap { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .accordion-header h3 { font-size:16px; font-weight:700; color:#1a1d23; margin:0; }
    .accordion-chevron { width:20px; height:20px; color:#9ca3af; transition:transform 0.25s ease; flex-shrink:0; }
    .accordion-chevron.open { transform:rotate(180deg); }
    .accordion-body { display:none; padding:4px 28px 28px 78px; border-top:1px solid #f3f4f6; }
    .accordion-body.open { display:block; }
    .accordion-body p { font-size:14px; color:#4b5563; line-height:1.75; margin-bottom:14px; }
    .accordion-body ul { list-style:none; padding:0; margin:0 0 16px 0; }
    .accordion-body ul li { display:flex; align-items:flex-start; gap:10px; font-size:14px; color:#1a1d23; margin-bottom:12px; line-height:1.6; }
    .accordion-body ul li::before { content:''; width:8px; height:8px; border-radius:50%; flex-shrink:0; margin-top:6px; }
    .bullet-blue li::before { background:#3b82f6; }
    .bullet-green li::before { background:#22c55e; }
    .summary-text { font-size:13px; font-weight:600; line-height:1.6; margin-top:4px; }
    .app-grid { display:grid; grid-template-columns:1fr 1fr; gap:12px; margin-top:16px; }
    .app-grid-card { background:#f5f3ff; border:1px solid #ede9fe; border-radius:10px; padding:18px 20px; }
    .app-grid-card-title { font-size:14px; font-weight:700; color:#7c3aed; margin-bottom:6px; }
    .app-grid-card-text { font-size:13px; color:#4b5563; line-height:1.6; margin:0; }
    .info-box { background:#fdf5f5; border:1px solid #f3c4c4; border-radius:14px; padding:24px 28px; display:flex; align-items:flex-start; gap:18px; margin-top:8px; }
    .info-box-icon { width:48px; height:48px; background:#7a1020; border-radius:12px; display:flex; align-items:center; justify-content:center; flex-shrink:0; }
    .info-box-icon svg { color:#fff; width:24px; height:24px; }
    .info-box-title { font-size:16px; font-weight:700; color:#7a1020; margin-bottom:6px; }
    .info-box-text { font-size:13px; color:#6b7280; line-height:1.7; margin:0; }
    .about-footer { text-align:center; margin-top:32px; font-size:12px; color:#9ca3af; }

    /* Proficiency table */
    .prof-table { width:100%; border-collapse:collapse; border-radius:10px; overflow:hidden; border:1px solid #e5e7eb; margin-top:4px; }
    .prof-table thead tr { background:#8B0000; color:#fff; }
    .prof-table thead th { padding:10px 16px; font-size:11px; font-weight:700; text-transform:uppercase; letter-spacing:0.06em; text-align:left; }
    .prof-table tbody tr { border-bottom:1px solid #f3f4f6; }
    .prof-table tbody tr:last-child { border-bottom:none; }
    .prof-table tbody tr:nth-child(even) { background:#f9fafb; }
    .prof-table tbody tr:nth-child(odd) { background:#fff; }
    .prof-table td { padding:14px 16px; font-size:13px; color:#4b5563; vertical-align:top; line-height:1.65; }
    .prof-score-badge { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; background:#8B0000; color:#fff; border-radius:8px; font-size:13px; font-weight:700; }
    .prof-na-badge { font-size:12px; font-weight:700; color:#9ca3af; }
    .prof-level-name { font-size:13px; font-weight:700; color:#8B0000; }
    .prof-level-sub { font-size:11px; color:#9ca3af; margin-top:2px; }
    .prof-desc-heading { font-weight:700; color:#1a1d23; }
    .prof-footnote { font-size:11px; color:#9ca3af; font-style:italic; margin-top:12px; }
</style>

<div class="about-card">
    <div class="about-title">
        <svg style="width:36px;height:36px;color:#7a1020;flex-shrink:0;" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
            <path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        <h1>About the LMI Competency Framework</h1>
    </div>
    <p>The LMI Competency Framework is a structured and unified approach to defining the knowledge, skills, behaviours, and capabilities required for success across the LMI Group. It provides a clear foundation for how we attract, develop, assess, and retain talent in alignment with our strategic objectives.</p>
    <p>Developed as a core pillar of the Group's Learning and Development Policy, the framework ensures consistency in people management practices while allowing flexibility to address the unique operational needs of our subsidiaries.</p>
</div>

<div class="accordion-item">
    <div class="accordion-header" onclick="toggleAccordion('purpose')">
        <div class="accordion-left">
            <div class="accordion-icon-wrap" style="background:#eff6ff;">
                <svg width="22" height="22" fill="none" stroke="#3b82f6" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="3"/></svg>
            </div>
            <h3>Purpose of the Framework</h3>
        </div>
        <svg class="accordion-chevron" id="chevron-purpose" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
    </div>
    <div class="accordion-body" id="body-purpose">
        <p>The Competency Framework is intended to:</p>
        <ul class="bullet-blue">
            <li>Establish a common language for defining and assessing employee capabilities.</li>
            <li>Support recruitment, selection, and placement by ensuring the right fit between roles and competencies.</li>
            <li>Guide learning and development initiatives to address skill gaps and build future capability.</li>
            <li>Inform performance management by linking individual contributions to defined competency standards.</li>
            <li>Enable career progression and succession planning through clear expectations of growth and development.</li>
        </ul>
        <p class="summary-text" style="color:#3b82f6;">This approach ensures that the Group maintains a competent, high-performance, and future-ready workforce.</p>
    </div>
</div>

<div class="accordion-item">
    <div class="accordion-header" onclick="toggleAccordion('competency-model')">
        <div class="accordion-left">
            <div class="accordion-icon-wrap" style="background:#ecfdf5;">
                <svg width="22" height="22" fill="none" stroke="#059669" stroke-width="2" viewBox="0 0 24 24"><path d="M9 17v-6m6 6V7M4 20h16"/></svg>
            </div>
            <h3>Competency Module</h3>
        </div>
        <svg class="accordion-chevron" id="chevron-competency-model" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
    </div>
    <div class="accordion-body" id="body-competency-model" style="padding-left:28px;">
        <p>The competency model provides a structured framework for defining the knowledge, skills, behaviours, and capabilities required for effective performance across the Group.</p>

        {{-- Core Competencies --}}
        <p style="font-size:12px;font-weight:700;color:#059669;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px;">Core Competencies</p>
        <div style="overflow-x:auto;border-radius:10px;border:1px solid #e5e7eb;margin-bottom:24px;">
            <table style="width:100%;min-width:860px;border-collapse:collapse;">
                <thead>
                    <tr style="background:#059669;color:#fff;">
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-align:left;width:160px;">Competency</th>
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-align:left;width:200px;">Broad Competency</th>
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-align:left;">Definition</th>
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-align:left;width:240px;">Sub-Competencies</th>
                    </tr>
                </thead>
                <tbody>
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
                    @endphp
                    @foreach($coreCompetencies as $i => $item)
                    <tr style="border-top:1px solid #f3f4f6;background:{{ $i % 2 === 0 ? '#fff' : '#f9fafb' }};">
                        <td style="padding:12px 14px;font-size:13px;color:#6b7280;">Core Competency</td>
                        <td style="padding:12px 14px;font-size:13px;font-weight:600;color:#1a1d23;">{{ $item['broad'] }}</td>
                        <td style="padding:12px 14px;font-size:13px;color:#4b5563;line-height:1.6;">{{ $item['definition'] }}</td>
                        <td style="padding:12px 14px;">
                            <ul style="list-style:none;padding:0;margin:0;">
                                @foreach($item['subs'] as $sub)
                                <li style="display:flex;align-items:flex-start;gap:7px;font-size:13px;color:#4b5563;margin-bottom:5px;line-height:1.5;">
                                    <span style="width:6px;height:6px;border-radius:50%;background:#059669;flex-shrink:0;margin-top:5px;"></span>
                                    {{ $sub }}
                                </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Leadership Competencies --}}
        <p style="font-size:12px;font-weight:700;color:#7a1020;text-transform:uppercase;letter-spacing:0.06em;margin-bottom:10px;">Leadership Competencies</p>
        <div style="overflow-x:auto;border-radius:10px;border:1px solid #e5e7eb;">
            <table style="width:100%;min-width:860px;border-collapse:collapse;">
                <thead>
                    <tr style="background:#7a1020;color:#fff;">
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-align:left;width:160px;">Competency</th>
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-align:left;width:200px;">Broad Competency</th>
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-align:left;">Definition</th>
                        <th style="padding:10px 14px;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;text-align:left;width:240px;">Sub-Competencies</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $leadershipCompetencies = [
                            ['broad'=>'Decisive Governance','definition'=>'Makes timely, informed, and accountable decisions; manages risks effectively, ensures compliance, and promotes ethical and transparent governance.','subs'=>['Enterprise Risk & Control Management']],
                            ['broad'=>'People Management','definition'=>'Inspires, motivates, and develops others; fosters a high-performance culture, coaches for growth, and aligns teams to achieve organizational objectives.','subs'=>['Performance Management','Delegation']],
                            ['broad'=>'Strategic Insight','definition'=>'Understands the organization and its environment; anticipates trends, makes informed decisions, and develops strategies that align with business objectives and long-term goals.','subs'=>['Business & Environmental Awareness','Strategic Alignment']],
                            ['broad'=>'Transformational Leadership','definition'=>'Leads organizational change, drives innovation, and promotes digital adoption; mobilizes people and resources to achieve transformative results and strategic objectives.','subs'=>['Leading Change']],
                        ];
                    @endphp
                    @foreach($leadershipCompetencies as $i => $item)
                    <tr style="border-top:1px solid #f3f4f6;background:{{ $i % 2 === 0 ? '#fff' : '#fdf5f5' }};">
                        <td style="padding:12px 14px;font-size:13px;color:#6b7280;">Leadership Competency</td>
                        <td style="padding:12px 14px;font-size:13px;font-weight:600;color:#1a1d23;">{{ $item['broad'] }}</td>
                        <td style="padding:12px 14px;font-size:13px;color:#4b5563;line-height:1.6;">{{ $item['definition'] }}</td>
                        <td style="padding:12px 14px;">
                            <ul style="list-style:none;padding:0;margin:0;">
                                @foreach($item['subs'] as $sub)
                                <li style="display:flex;align-items:flex-start;gap:7px;font-size:13px;color:#4b5563;margin-bottom:5px;line-height:1.5;">
                                    <span style="width:6px;height:6px;border-radius:50%;background:#7a1020;flex-shrink:0;margin-top:5px;"></span>
                                    {{ $sub }}
                                </li>
                                @endforeach
                            </ul>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="accordion-item">
    <div class="accordion-header" onclick="toggleAccordion('governance')">
        <div class="accordion-left">
            <div class="accordion-icon-wrap" style="background:#f0fdf4;">
                <svg width="22" height="22" fill="none" stroke="#22c55e" stroke-width="2" viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3>How the Framework is Governed</h3>
        </div>
        <svg class="accordion-chevron" id="chevron-governance" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
    </div>
    <div class="accordion-body" id="body-governance">
        <p>The Learning & Development (L&D) Unit is the custodian of the LMI Competency Framework. L&D works in close collaboration with HR Business Partners (HRBPs) and Business Heads across the Group to ensure:</p>
        <ul class="bullet-green">
            <li>Relevance to current and future business needs</li>
            <li>Consistent application across subsidiaries</li>
            <li>Periodic review and continuous improvement</li>
            <li>Integration with key people processes</li>
        </ul>
        <p class="summary-text" style="color:#16a34a;">This collaborative governance model ensures the framework remains practical, scalable, and aligned with organizational priorities.</p>
    </div>
</div>

<div class="accordion-item">
    <div class="accordion-header" onclick="toggleAccordion('application')">
        <div class="accordion-left">
            <div class="accordion-icon-wrap" style="background:#fdf4ff;">
                <svg width="22" height="22" fill="none" stroke="#a855f7" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 00-3-3.87"/><path d="M16 3.13a4 4 0 010 7.75"/></svg>
            </div>
            <h3>Application Across the Group</h3>
        </div>
        <svg class="accordion-chevron" id="chevron-application" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
    </div>
    <div class="accordion-body" id="body-application">
        <p>The LMI Competency Framework is designed to be applicable across all subsidiaries and business units within the LMI Holdings group. It provides:</p>
        <div class="app-grid">
            <div class="app-grid-card"><div class="app-grid-card-title">Consistency</div><p class="app-grid-card-text">Standardized approach to competency assessment and development across the group</p></div>
            <div class="app-grid-card"><div class="app-grid-card-title">Flexibility</div><p class="app-grid-card-text">Adaptable to specific subsidiary needs and operational contexts</p></div>
            <div class="app-grid-card"><div class="app-grid-card-title">Alignment</div><p class="app-grid-card-text">Links individual capabilities with organizational strategy and business objectives</p></div>
            <div class="app-grid-card"><div class="app-grid-card-title">Development</div><p class="app-grid-card-text">Clear pathways for employee growth and career progression</p></div>
        </div>
    </div>
</div>

{{-- Proficiency Levels accordion --}}
<div class="accordion-item">
    <div class="accordion-header" onclick="toggleAccordion('proficiency')">
        <div class="accordion-left">
            <div class="accordion-icon-wrap" style="background:#fdf5f5;">
                <svg width="22" height="22" fill="none" stroke="#8B0000" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
            </div>
            <h3>Proficiency Levels</h3>
        </div>
        <svg class="accordion-chevron" id="chevron-proficiency" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
    </div>
    <div class="accordion-body" id="body-proficiency">
        <p>Each competency is assessed against a five-point proficiency scale. The table below defines each level and its expected standard of performance.</p>
        <table class="prof-table">
            <thead>
                <tr>
                    <th style="width:60px;">Score</th>
                    <th style="width:190px;">Proficiency Level</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="prof-na-badge">N/A</span></td>
                    <td><div class="prof-level-name">Not Applicable</div></td>
                    <td>Not required to apply or demonstrate this competency. This competency is not applicable to this role/position.</td>
                </tr>
                <tr>
                    <td><span class="prof-score-badge">1</span></td>
                    <td>
                        <div class="prof-level-name">Awareness</div>
                        <div class="prof-level-sub">(Basic Knowledge)</div>
                    </td>
                    <td><span class="prof-desc-heading">{1} AWARENESS</span> — Demonstrates foundational knowledge and awareness of the competency, understands basic concepts and terminology, and can perform simple, routine tasks under close supervision while still developing practical application skills.</td>
                </tr>
                <tr>
                    <td><span class="prof-score-badge">2</span></td>
                    <td>
                        <div class="prof-level-name">Knowledge</div>
                        <div class="prof-level-sub">(Supported Competence)</div>
                    </td>
                    <td><span class="prof-desc-heading">{2} KNOWLEDGE</span> — Applies the competency to routine tasks with some supervision, follows established procedures and guidelines, handles standard situations effectively, and seeks guidance when faced with non-routine or more complex challenges.</td>
                </tr>
                <tr>
                    <td><span class="prof-score-badge">3</span></td>
                    <td>
                        <div class="prof-level-name">Skill</div>
                        <div class="prof-level-sub">(Independent Competence)</div>
                    </td>
                    <td><span class="prof-desc-heading">{3} SKILL</span> — Independently and consistently applies the competency across most work situations, exercises sound judgment based on experience, adapts approaches as needed, and delivers reliable, quality outcomes with minimal supervision.</td>
                </tr>
                <tr>
                    <td><span class="prof-score-badge">4</span></td>
                    <td>
                        <div class="prof-level-name">Advanced</div>
                        <div class="prof-level-sub">(Recognized Strength)</div>
                    </td>
                    <td><span class="prof-desc-heading">{4} ADVANCED</span> — Applies the competency in complex, ambiguous, or high-impact situations, provides guidance and coaching to others, improves or optimizes related processes and practices, and proactively identifies and mitigates risks.</td>
                </tr>
                <tr>
                    <td><span class="prof-score-badge">5</span></td>
                    <td>
                        <div class="prof-level-name">Expert</div>
                        <div class="prof-level-sub">(Master)</div>
                    </td>
                    <td><span class="prof-desc-heading">{5} EXPERT</span> — Is a recognized authority in the competency, shapes strategy, policy, and best practices, resolves highly complex or unprecedented issues, influences organization-wide outcomes, and develops others through mentoring and thought leadership.</td>
                </tr>
            </tbody>
        </table>
        <p class="prof-footnote">Scores are assigned by the manager during the competency assessment process and reflect the employee's current demonstrated proficiency.</p>
    </div>
</div>

<div class="info-box">
    <div class="info-box-icon">
        <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
    </div>
    <div>
        <div class="info-box-title">Need More Information?</div>
        <p class="info-box-text">For detailed guidance on using the framework, specific competency definitions, or assessment procedures, please contact the Learning &amp; Development Unit or your HR Business Partner.</p>
    </div>
</div>

<div class="about-footer">© {{ date('Y') }} LMI Holdings. All rights reserved.</div>

<script>
    function toggleAccordion(id) {
        document.getElementById('body-' + id).classList.toggle('open');
        document.getElementById('chevron-' + id).classList.toggle('open');
    }
</script>

@endsection