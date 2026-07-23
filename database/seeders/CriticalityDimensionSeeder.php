<?php

namespace Database\Seeders;

use App\Models\CriticalityDimension;
use Illuminate\Database\Seeder;

class CriticalityDimensionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dimensions = [
            [
                'name' => 'Strategic Impact',
                'code' => 'STRATEGIC_IMPACT',
                'definition' => "Does this role shape, drive, or directly influence the organization's long-term vision, goals, or major business decisions? The degree to which the role contributes to defining or executing the organization's strategic direction, as opposed to performing operational or task-level work.",
                'weight' => 20,
                'rating_scale_max' => 5,
                'levels' => [
                    ['score' => 5, 'name' => 'Strategic Architect', 'definition' => 'Directly defines, leads, or is accountable for company strategy or business model; decisions materially affect long-term company success.'],
                    ['score' => 4, 'name' => 'Strategic Advisor', 'definition' => 'Actively shapes strategic planning and major initiatives; provides significant input that influences business direction.'],
                    ['score' => 3, 'name' => 'Strategic Contributor', 'definition' => "Implements defined components of strategy; exercises limited independent decision-making within a strategic initiative."],
                    ['score' => 2, 'name' => 'Tactical Support', 'definition' => "Supports tactical or departmental goals aligned to strategy; has minimal ability to influence broader direction."],
                    ['score' => 1, 'name' => 'Operational/Task-Based', 'definition' => 'Performs routine, task-oriented work with no direct link to strategic outcomes.'],
                ],
            ],
            [
                'name' => 'Decision-Making Complexity',
                'code' => 'DECISION_COMPLEXITY',
                'definition' => 'How complex, ambiguous, or high-stakes are the decisions this role is expected to make independently? The degree of judgment, analysis, and independent decision-making the role requires, especially under ambiguity or incomplete information.',
                'weight' => 15,
                'rating_scale_max' => 5,
                'levels' => [
                    ['score' => 5, 'name' => 'Autonomous Strategic Decision-Maker', 'definition' => 'Makes complex, high-stakes decisions independently with far-reaching consequences and no established precedent.'],
                    ['score' => 4, 'name' => 'Advanced Independent Judgment', 'definition' => 'Regularly resolves ambiguous, non-routine problems with significant latitude and minimal oversight.'],
                    ['score' => 3, 'name' => 'Guided Problem-Solver', 'definition' => 'Exercises judgment within established frameworks; escalates only the most complex or novel issues.'],
                    ['score' => 2, 'name' => 'Structured Decision-Maker', 'definition' => 'Makes decisions within clearly defined procedures and limited discretion.'],
                    ['score' => 1, 'name' => 'Rule-Based Execution', 'definition' => 'Follows established rules and procedures with little to no independent judgment required.'],
                ],
            ],
            [
                'name' => 'Scarcity & Replacement Difficulty',
                'code' => 'SCARCITY_REPLACEMENT',
                'definition' => 'How difficult would it be to find, hire, or develop a qualified replacement for this role? The availability of qualified talent in the internal and external labor market, and the time/cost required to backfill the role.',
                'weight' => 20,
                'rating_scale_max' => 5,
                'levels' => [
                    ['score' => 5, 'name' => 'Irreplaceable / Unique Expertise', 'definition' => 'Requires rare specialized expertise or institutional knowledge; no viable internal successor and a very limited external market.'],
                    ['score' => 4, 'name' => 'Highly Scarce', 'definition' => 'Long lead time (12+ months) to recruit or develop; small qualified talent pool.'],
                    ['score' => 3, 'name' => 'Moderately Scarce', 'definition' => 'Recruitable within 6-12 months; some internal succession candidates exist but need development.'],
                    ['score' => 2, 'name' => 'Readily Available with Ramp-Up', 'definition' => 'Fillable within 3-6 months; reasonable pool of qualified candidates.'],
                    ['score' => 1, 'name' => 'Easily Replaceable', 'definition' => 'Can be filled quickly (under 3 months) from a deep internal or external talent pool.'],
                ],
            ],
            [
                'name' => 'Business Continuity Risk',
                'code' => 'BUSINESS_CONTINUITY_RISK',
                'definition' => 'What would be the impact on operations, service delivery, or revenue if this role were vacant for an extended period? The severity of operational, financial, or reputational disruption caused by an unplanned vacancy in this role.',
                'weight' => 20,
                'rating_scale_max' => 5,
                'levels' => [
                    ['score' => 5, 'name' => 'Critical Single Point of Failure', 'definition' => 'Immediate, severe disruption to core operations, compliance, or revenue; no backup capability exists.'],
                    ['score' => 4, 'name' => 'Major Disruption', 'definition' => 'Significant operational or service impact within days to weeks; limited backup coverage.'],
                    ['score' => 3, 'name' => 'Moderate Disruption', 'definition' => 'Noticeable impact on team output or timelines; partial backup or workaround coverage exists.'],
                    ['score' => 2, 'name' => 'Minor Disruption', 'definition' => 'Limited impact, manageable through existing team redundancy or cross-training.'],
                    ['score' => 1, 'name' => 'Negligible Impact', 'definition' => 'Operations continue largely unaffected; fully covered by existing redundancy.'],
                ],
            ],
            [
                'name' => 'Stakeholder & Relationship Impact',
                'code' => 'STAKEHOLDER_IMPACT',
                'definition' => 'How significant are the relationships this role maintains with key internal or external stakeholders (clients, regulators, partners, executives)? The scope and criticality of relationship capital the role holds that would be difficult to transfer to a successor.',
                'weight' => 10,
                'rating_scale_max' => 5,
                'levels' => [
                    ['score' => 5, 'name' => 'Sole Custodian of Key Relationships', 'definition' => 'Holds primary, irreplaceable relationships with top clients, regulators, or executive stakeholders critical to the business.'],
                    ['score' => 4, 'name' => 'Significant Relationship Owner', 'definition' => 'Manages important stakeholder relationships with meaningful institutional trust built over time.'],
                    ['score' => 3, 'name' => 'Established Relationship Contributor', 'definition' => "Maintains solid working relationships that support but don't solely drive outcomes."],
                    ['score' => 2, 'name' => 'Limited Relationship Scope', 'definition' => 'Interacts with stakeholders in a supporting or transactional capacity.'],
                    ['score' => 1, 'name' => 'Minimal External Interaction', 'definition' => 'Relationships are easily transferable with little to no relationship-specific risk.'],
                ],
            ],
            [
                'name' => 'Financial Impact',
                'code' => 'FINANCIAL_IMPACT',
                'definition' => "What is the scale of budget, revenue, or cost this role directly influences or controls? The magnitude of financial outcomes (revenue generation, cost control, budget authority) attributable to the role's decisions and performance.",
                'weight' => 15,
                'rating_scale_max' => 5,
                'levels' => [
                    ['score' => 5, 'name' => 'Enterprise-Level Financial Impact', 'definition' => 'Directly controls or influences outcomes affecting a major share of company revenue, budget, or cost base.'],
                    ['score' => 4, 'name' => 'Major Financial Impact', 'definition' => 'Manages substantial budgets or revenue streams with material impact on business unit performance.'],
                    ['score' => 3, 'name' => 'Moderate Financial Impact', 'definition' => 'Oversees departmental budgets or contributes measurably to revenue/cost outcomes.'],
                    ['score' => 2, 'name' => 'Limited Financial Impact', 'definition' => 'Financial influence is modest and localized to a small team or project.'],
                    ['score' => 1, 'name' => 'Minimal Financial Impact', 'definition' => 'Role has little to no direct influence on financial outcomes.'],
                ],
            ],
        ];

        foreach ($dimensions as $data) {
            $levels = $data['levels'];
            unset($data['levels']);

            $dimension = CriticalityDimension::updateOrCreate(
                ['code' => $data['code']],
                $data
            );

            foreach ($levels as $level) {
                $dimension->levels()->updateOrCreate(
                    ['score' => $level['score']],
                    $level
                );
            }
        }
    }
}
