<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CompetenciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $competencies = [
            // ─── Adaptive Learning ───────────────────────────────────────────
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Adaptive Learning',
                'sub_competency'     => 'Learning Agility',
                'definition'         => 'Ability to continuously assess personal capability gaps, acquire, apply, and refine knowledge to improve performance and career growth.',
                'awareness_lmi_1_4'  => 'Recognizes personal strengths and development gaps; notices learning opportunities.',
                'knowledge_lmi_5_6'  => 'Understands development methods; Understands importance of applying lessons learned; seeks interventions.',
                'skill_lmi_7_9'      => 'Applies new knowledge to tasks; adapts approaches based on experience; seeks feedback.',
                'advanced_lmi_10_11' => 'Coaches peers in learning agility; implements lessons from past experiences.',
                'expert_lmi_12_15'   => 'Designs organizational learning strategies; promotes rapid learning culture enterprise-wide.',
                'order'              => 1,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Adaptive Learning',
                'sub_competency'     => 'Adaptability',
                'definition'         => 'Ability to adjust behaviours and sustain effectiveness in dynamic, uncertain, or high-pressure environments.',
                'awareness_lmi_1_4'  => 'Recognizes impact of change and stressors; notices personal reactions to challenges.',
                'knowledge_lmi_5_6'  => 'Understands and applies strategies to adapt to change and builds resilience techniques.',
                'skill_lmi_7_9'      => 'Adjusts behaviour and plans to changing priorities; maintains composure under pressure.',
                'advanced_lmi_10_11' => 'Leads teams through change; anticipates shifts; mentors others in adaptability.',
                'expert_lmi_12_15'   => 'Designs enterprise systems to embed adaptability and resilience; drives cultural change.',
                'order'              => 2,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Adaptive Learning',
                'sub_competency'     => 'Knowledge Sharing',
                'definition'         => 'Ability to transfer expertise and institutionalize learning to strengthen collective capability.',
                'awareness_lmi_1_4'  => 'Recognizes importance of sharing knowledge; identifies opportunities to provide insights.',
                'knowledge_lmi_5_6'  => 'Understands knowledge transfer tools and collaborative learning methods.',
                'skill_lmi_7_9'      => 'Shares best practices; contributes to team learning repositories; documents lessons learned.',
                'advanced_lmi_10_11' => 'Facilitates workshops, mentoring, and knowledge sharing; improves team learning processes.',
                'expert_lmi_12_15'   => 'Designs enterprise knowledge management systems; promotes learning culture organization-wide.',
                'order'              => 3,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Adaptive Learning',
                'sub_competency'     => 'Continuous Improvement',
                'definition'         => 'Ability to systematically identify inefficiencies and implement measurable enhancements to processes and outcomes.',
                'awareness_lmi_1_4'  => 'Identifies inefficiencies and recurring issues; notices improvement opportunities.',
                'knowledge_lmi_5_6'  => 'Understands structured improvement methodologies (e.g., PDCA, Lean, Kaizen).',
                'skill_lmi_7_9'      => 'Applies improvement actions; monitors outcomes; implements process changes.',
                'advanced_lmi_10_11' => 'Leads cross-functional improvement initiatives; evaluates results; mentors others.',
                'expert_lmi_12_15'   => 'Designs organization-wide continuous improvement frameworks; embeds CI culture enterprise-wide.',
                'order'              => 4,
            ],

            // ─── Collaborative Communication ─────────────────────────────────
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Collaborative Communication',
                'sub_competency'     => 'Effective Communication',
                'definition'         => 'Ability to convey information clearly and persuasively to diverse audiences to drive understanding and action.',
                'awareness_lmi_1_4'  => 'Recognizes key communication channels and audience needs; identifies communication barriers.',
                'knowledge_lmi_5_6'  => 'Understands and applies principles of effective communication and message structuring.',
                'skill_lmi_7_9'      => 'Delivers clear, structured, audience-appropriate messages; confirms understanding.',
                'advanced_lmi_10_11' => 'Evaluates communication effectiveness, resolves miscommunication; adjusts messaging; mentors peers.',
                'expert_lmi_12_15'   => 'Designs enterprise communication strategies, framework and governance standards.',
                'order'              => 5,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Collaborative Communication',
                'sub_competency'     => 'Constructive Feedback',
                'definition'         => 'Ability to provide and integrate feedback to enhance performance and development.',
                'awareness_lmi_1_4'  => 'Recognizes characteristics of effective feedback; differentiates positive, negative, constructive.',
                'knowledge_lmi_5_6'  => 'Understands feedback models, timing, and method considerations.',
                'skill_lmi_7_9'      => 'Gives/receives behavior-based feedback; encourages improvement; tracks responses.',
                'advanced_lmi_10_11' => 'Facilitates feedback processes across teams; resolves performance gaps; mentors others.',
                'expert_lmi_12_15'   => 'Designs enterprise feedback systems; promotes continuous improvement culture.',
                'order'              => 6,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Collaborative Communication',
                'sub_competency'     => 'Collaboration & Transparency',
                'definition'         => 'Ability to work cooperatively while sharing relevant information to build trust and accountability.',
                'awareness_lmi_1_4'  => 'Recognizes team roles and importance of openness; identifies collaboration opportunities.',
                'knowledge_lmi_5_6'  => 'Understands and applies collaboration principles, transparency expectations, and confidentiality.',
                'skill_lmi_7_9'      => 'Applies teamwork behaviours; communicates proactively; shares information appropriately.',
                'advanced_lmi_10_11' => 'Evaluates collaboration effectiveness; resolves conflicts; promotes team cohesion.',
                'expert_lmi_12_15'   => 'Designs enterprise collaboration and transparency frameworks; sets standards for trust and openness.',
                'order'              => 7,
            ],

            // ─── Digital Fluency ─────────────────────────────────────────────
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Digital Fluency',
                'sub_competency'     => 'Digital Literacy & Collaboration',
                'definition'         => 'Ability to leverage and utilize digital tools and platforms effectively to improve productivity and service delivery.',
                'awareness_lmi_1_4'  => 'Recognizes commonly used digital and collaborative tools, identifies potential use and basic functions.',
                'knowledge_lmi_5_6'  => 'Understands and applies system features, digital workflows and tool capabilities; online collaboration protocols and etiquette.',
                'skill_lmi_7_9'      => 'Applies and collaborate use of digital tools to automate and improve work; troubleshoots common issues and communicates effectively online.',
                'advanced_lmi_10_11' => 'Designs and manages, evaluates system effectiveness; optimizes digital workflows for teams, mentors others in digital teamwork.',
                'expert_lmi_12_15'   => 'Designs and establishes enterprise digital capability strategy; drives digital transformation.',
                'order'              => 8,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Digital Fluency',
                'sub_competency'     => 'Data Literacy & Analytics',
                'definition'         => 'Ability to interpret, analyze, and apply data insights for informed decision-making.',
                'awareness_lmi_1_4'  => 'Recognizes data sources, types, and basic metrics.',
                'knowledge_lmi_5_6'  => 'Understands and applies analytical concepts, key performance indicators, and visualization methods.',
                'skill_lmi_7_9'      => 'Applies data insights to guide decisions and improvements.',
                'advanced_lmi_10_11' => 'Evaluates trends, validates data integrity; coaches teams in analytics use.',
                'expert_lmi_12_15'   => 'Designs enterprise analytics and data governance strategies; mentors data-driven decision-making.',
                'order'              => 9,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Digital Fluency',
                'sub_competency'     => 'Cybersecurity',
                'definition'         => 'Ability to recognize digital security risks and follow protocols to protect organizational assets.',
                'awareness_lmi_1_4'  => 'Recognizes basic cybersecurity risks; identifies unsafe practices.',
                'knowledge_lmi_5_6'  => 'Understands and applies security best practices, threats, and reporting procedures.',
                'skill_lmi_7_9'      => 'Applies security protocols consistently; reports incidents; protects data integrity.',
                'advanced_lmi_10_11' => 'Monitors risks; investigates incidents; trains colleagues on cybersecurity.',
                'expert_lmi_12_15'   => 'Establishes enterprise-level cybersecurity policies; ensures compliance and security culture organization-wide.',
                'order'              => 10,
            ],

            // ─── Ethical Excellence ───────────────────────────────────────────
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Ethical Excellence',
                'sub_competency'     => 'Confidentiality & Data Protection',
                'definition'         => 'Ability to protect sensitive information and comply strictly with data protection requirements.',
                'awareness_lmi_1_4'  => 'Recognizes confidential information types; avoids inappropriate disclosure.',
                'knowledge_lmi_5_6'  => 'Understands and applies data protection rules, risks, and reporting mechanisms.',
                'skill_lmi_7_9'      => 'Applies confidentiality protocols; securely handles sensitive data.',
                'advanced_lmi_10_11' => 'Identifies risk exposures; mitigates incidents; trains colleagues.',
                'expert_lmi_12_15'   => 'Develops organization-wide data protection policies; leads governance systems.',
                'order'              => 11,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Ethical Excellence',
                'sub_competency'     => 'Integrity & Ethical Judgment',
                'definition'         => 'Ability to make principled decisions aligned with ethical standards and organizational values.',
                'awareness_lmi_1_4'  => 'Recognizes ethical expectations and organizational values; identifies honest vs dishonest behaviors, reports conflicts of interest.',
                'knowledge_lmi_5_6'  => 'Understands and applies ethical frameworks, organizational values, and consequences of misconduct, reports conflicts of interest.',
                'skill_lmi_7_9'      => 'Applies ethical principles in operational decisions; reports conflicts of interest.',
                'advanced_lmi_10_11' => 'Analyzes complex ethical dilemmas; advises stakeholders; mentors peers, reports conflicts of interest.',
                'expert_lmi_12_15'   => 'Shapes enterprise ethical culture; designs governance frameworks; final ethical decision authority, reports conflicts of interest.',
                'order'              => 12,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Ethical Excellence',
                'sub_competency'     => 'Policy Compliance & Governance',
                'definition'         => 'Ability to interpret and adhere to regulatory and policy requirements.',
                'awareness_lmi_1_4'  => 'Identifies relevant policies and standards; recognizes non-compliance.',
                'knowledge_lmi_5_6'  => 'Understands and applies policy requirements, reporting lines, and compliance processes.',
                'skill_lmi_7_9'      => 'Applies policies consistently; monitors adherence; reports exceptions.',
                'advanced_lmi_10_11' => 'Evaluates compliance gaps; implements corrective measures; advises teams.',
                'expert_lmi_12_15'   => 'Designs policy governance, monitoring, and enterprise compliance frameworks.',
                'order'              => 13,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Ethical Excellence',
                'sub_competency'     => 'Professionalism',
                'definition'         => 'Ability to demonstrate respectful, credible, and accountable behavior.',
                'awareness_lmi_1_4'  => 'Recognizes professional conduct expectations; identifies decorum.',
                'knowledge_lmi_5_6'  => 'Understands and applies standards of etiquette, responsibility, and organizational expectations.',
                'skill_lmi_7_9'      => 'Applies professional behavior consistently; communicates respectfully.',
                'advanced_lmi_10_11' => 'Coaches others on professionalism; resolves conduct issues; reinforces culture.',
                'expert_lmi_12_15'   => 'Establishes organization-wide conduct standards; sets tone for enterprise professionalism.',
                'order'              => 14,
            ],

            // ─── Execution Excellence ─────────────────────────────────────────
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Execution Excellence',
                'sub_competency'     => 'Planning & Resource Management',
                'definition'         => 'Ability to structure tasks, allocate resources effectively, and optimize outcomes.',
                'awareness_lmi_1_4'  => 'Identifies tasks, dependencies, timelines, and priorities.',
                'knowledge_lmi_5_6'  => 'Understands and applies planning, prioritization models, and resource allocation principles.',
                'skill_lmi_7_9'      => 'Applies structured planning tools; balances workload; allocates resources effectively.',
                'advanced_lmi_10_11' => 'Evaluates trade-offs and constraints; mentors teams on planning and prioritization.',
                'expert_lmi_12_15'   => 'Designs enterprise planning, capacity, and resource management frameworks, guides high-impact operational choices.',
                'order'              => 15,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Execution Excellence',
                'sub_competency'     => 'Accountability & Quality Focus',
                'definition'         => 'Ability to deliver accurate, dependable outputs with ownership and attention to quality.',
                'awareness_lmi_1_4'  => 'Recognizes expectations for accuracy, reliability, and quality.',
                'knowledge_lmi_5_6'  => 'Understands and applies quality assurance principles, accountability mechanisms, and reporting.',
                'skill_lmi_7_9'      => 'Delivers outputs on time; applies quality checks; owns outcomes.',
                'advanced_lmi_10_11' => 'Monitors team performance; ensures accountability; evaluates quality trends.',
                'expert_lmi_12_15'   => 'Designs enterprise quality assurance and accountability systems; sets precision standards.',
                'order'              => 16,
            ],

            // ─── Innovative Problem-Solving ───────────────────────────────────
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Innovative Problem-Solving',
                'sub_competency'     => 'Problem Identification & Analysis',
                'definition'         => 'Ability to diagnose issues systematically to determine underlying causes.',
                'awareness_lmi_1_4'  => 'Identifies recurring issues and anomalies; notices patterns.',
                'knowledge_lmi_5_6'  => 'Understands and applies problem analysis tools and frameworks; differentiates symptoms vs causes.',
                'skill_lmi_7_9'      => 'Applies analytical tools; determines root causes; recommends solutions.',
                'advanced_lmi_10_11' => 'Facilitates root cause workshops; validates findings; mentors teams in problem-solving.',
                'expert_lmi_12_15'   => 'Establishes enterprise problem-solving frameworks; drives preventive strategies organization-wide.',
                'order'              => 17,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Innovative Problem-Solving',
                'sub_competency'     => 'Creative Problem Solving & Innovation',
                'definition'         => 'Ability to generate and implement innovative solutions that create value.',
                'awareness_lmi_1_4'  => 'Identifies improvement opportunities; recognizes need for creativity.',
                'knowledge_lmi_5_6'  => 'Understands and applies ideation, brainstorming, and innovation methods.',
                'skill_lmi_7_9'      => 'Applies creative approaches to solve work challenges; implements improvements.',
                'advanced_lmi_10_11' => 'Evaluates feasibility and impact; leads innovation projects; fosters creative thinking.',
                'expert_lmi_12_15'   => 'Designs innovation governance and capability systems; drives culture of creativity enterprise-wide.',
                'order'              => 18,
            ],

            // ─── Stakeholder Centricity ───────────────────────────────────────
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Stakeholder Centricity',
                'sub_competency'     => 'Stakeholder Management',
                'definition'         => 'Ability to identify and strategically engage stakeholders to achieve objectives.',
                'awareness_lmi_1_4'  => 'Identifies stakeholders and basic interests; observes influence.',
                'knowledge_lmi_5_6'  => 'Understands stakeholder types, applies influence dynamics, and engagement methods.',
                'skill_lmi_7_9'      => 'Applies relationship-building techniques; communicates proactively; manages expectations.',
                'advanced_lmi_10_11' => 'Evaluates stakeholder alignment; resolves conflicts; advises teams.',
                'expert_lmi_12_15'   => 'Designs enterprise stakeholder engagement strategy; establishes long-term engagement policies.',
                'order'              => 19,
            ],
            [
                'competency_type'    => 'Core Competency',
                'broad_competency'   => 'Stakeholder Centricity',
                'sub_competency'     => 'Client Service Responsiveness',
                'definition'         => 'Ability to anticipate and respond to customers needs in a timely and value-driven manner.',
                'awareness_lmi_1_4'  => 'Recognizes service expectations and client needs.',
                'knowledge_lmi_5_6'  => 'Understands and applies service principles, response protocols, and metrics.',
                'skill_lmi_7_9'      => 'Provides proactive, high-quality service; addresses requests promptly.',
                'advanced_lmi_10_11' => 'Anticipates client needs; resolves escalations; coaches team in service excellence.',
                'expert_lmi_12_15'   => 'Designs enterprise client service frameworks; drives culture of responsiveness and excellence.',
                'order'              => 20,
            ],

            // ─── Decisive Governance ─────────────────────────────────────────
            [
                'competency_type'    => 'Leadership Competency',
                'broad_competency'   => 'Decisive Governance',
                'sub_competency'     => 'Enterprise Risk & Control Management',
                'definition'         => 'Ability to establish risk appetite and embed control mechanisms.',
                'awareness_lmi_1_4'  => 'Identifies enterprise-level risks and potential controls.',
                'knowledge_lmi_5_6'  => 'Understands and applies risk models, control systems, and mitigation frameworks.',
                'skill_lmi_7_9'      => 'Applies risk controls and monitors effectiveness.',
                'advanced_lmi_10_11' => 'Evaluates trends; ensures effective controls; mentors teams in risk management.',
                'expert_lmi_12_15'   => 'Designs enterprise risk governance architecture; integrates controls into strategy.',
                'order'              => 21,
            ],

            // ─── People Management ────────────────────────────────────────────
            [
                'competency_type'    => 'Leadership Competency',
                'broad_competency'   => 'People Management',
                'sub_competency'     => 'Performance Management',
                'definition'         => 'Drives sustained high performance through structured guidance, and performance oversight.',
                'awareness_lmi_1_4'  => 'Recognizes performance expectation and identifies personal performance gaps.',
                'knowledge_lmi_5_6'  => 'Understands and applies KPI alignment, and principles for performance growth.',
                'skill_lmi_7_9'      => 'Monitors team performances; develops succession plans.',
                'advanced_lmi_10_11' => 'Evaluates performance pipelines; fosters high-performance culture; implement succession plans.',
                'expert_lmi_12_15'   => 'Designs enterprise-wide performance and succession management systems; drives organizational growth culture.',
                'order'              => 22,
            ],
            [
                'competency_type'    => 'Leadership Competency',
                'broad_competency'   => 'People Management',
                'sub_competency'     => 'Delegation',
                'definition'         => 'Ability to assign responsibilities effectively and provide necessary resources to enable team success.',
                'awareness_lmi_1_4'  => 'Recognizes tasks that can be delegated; identifies basic support needs.',
                'knowledge_lmi_5_6'  => 'Understands and applies delegation principles and support strategies; understands capacity and skill levels.',
                'skill_lmi_7_9'      => 'Delegates tasks appropriately; provides guidance and resources; monitors progress.',
                'advanced_lmi_10_11' => 'Optimizes delegation across complex projects; balances workload; mentors others in delegation skills.',
                'expert_lmi_12_15'   => 'Sets organization-wide delegation practices; ensures leaders effectively empower teams; drives resource alignment.',
                'order'              => 23,
            ],

            // ─── Strategic Insight ────────────────────────────────────────────
            [
                'competency_type'    => 'Leadership Competency',
                'broad_competency'   => 'Strategic Insight',
                'sub_competency'     => 'Strategic Alignment',
                'definition'         => 'Ability to ensure actions, resources, and initiatives support organizational goals and long-term objectives.',
                'awareness_lmi_1_4'  => 'Recognizes organizational mission, vision, values and organizational priorities.',
                'knowledge_lmi_5_6'  => 'Understands and applies how strategic objectives relate to business goals; the need for alignment between goals and actions.',
                'skill_lmi_7_9'      => 'Aligns team goals and initiatives with organizational strategy; communicates priorities.',
                'advanced_lmi_10_11' => 'Evaluates alignment across multiple functions; adjusts plans to ensure strategic coherence; guides teams.',
                'expert_lmi_12_15'   => 'Designs enterprise-level strategic plans; ensures organization-wide alignment; sets strategic direction.',
                'order'              => 24,
            ],
            [
                'competency_type'    => 'Leadership Competency',
                'broad_competency'   => 'Strategic Insight',
                'sub_competency'     => 'Business & Environmental Awareness',
                'definition'         => 'Ability to understand internal and external organizational contexts to make informed decisions.',
                'awareness_lmi_1_4'  => 'Recognizes internal and external factors affecting the organization; identifies trends.',
                'knowledge_lmi_5_6'  => 'Understands and applies organizational structure, market dynamics, and industry trends; Understands and applies competitors and regulatory environment.',
                'skill_lmi_7_9'      => 'Applies awareness to routine decisions; monitors environment and responds to changes.',
                'advanced_lmi_10_11' => 'Analyzes complex trends; anticipates opportunities and threats; advises teams on implications.',
                'expert_lmi_12_15'   => 'Leads organization-wide environmental scanning; develops insights to inform long-term strategy; mentors others on strategic awareness.',
                'order'              => 25,
            ],

            // ─── Transformational Leadership ──────────────────────────────────
            [
                'competency_type'    => 'Leadership Competency',
                'broad_competency'   => 'Transformational Leadership',
                'sub_competency'     => 'Leading Change',
                'definition'         => 'Ability to guide teams and the organization through transformation to achieve strategic objectives.',
                'awareness_lmi_1_4'  => 'Recognizes the need for change; identifies basic change drivers and impacts.',
                'knowledge_lmi_5_6'  => 'Understands and applies change management principles; understands organizational readiness and resistance.',
                'skill_lmi_7_9'      => 'Leads change initiatives within teams; communicates vision; addresses minor resistance.',
                'advanced_lmi_10_11' => 'Guides complex, cross-functional change initiatives; engages stakeholders; mentors others in change leadership.',
                'expert_lmi_12_15'   => 'Designs enterprise-wide change strategy; drives transformation culture; sets standards for organizational adaptability.',
                'order'              => 26,
            ],
        ];

        $this->command->info('Starting seed: competencies table...');

        DB::beginTransaction();

        try {
            foreach ($competencies as $competency) {
                DB::table('competencies')->updateOrInsert(
                    ['sub_competency' => $competency['sub_competency']],
                    array_merge($competency, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ])
                );
            }

            DB::commit();
            $this->command->info('Seeding completed! ' . count($competencies) . ' competencies processed.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error('Seeding failed: ' . $e->getMessage());
        }
    }
}