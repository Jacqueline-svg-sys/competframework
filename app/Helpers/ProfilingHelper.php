<?php
namespace App\Helpers;
class ProfilingHelper
{
    public static function levels(): array
    {
        return [
            'N/A' => [
                'label'       => 'Not Applicable',
                'description' => 'Not required to apply or demonstrate this competency. This competency is not applicable to this role/position.',
            ],
            1 => [
                'label'       => 'Awareness (Basic Knowledge)',
                'description' => 'Demonstrates foundational knowledge and awareness of the competency, understands basic concepts and terminology, and can perform simple, routine tasks under close supervision while still developing practical application skills.',
            ],
            2 => [
                'label'       => 'Knowledge (Supported Competence)',
                'description' => 'Applies the competency to routine tasks with some supervision, follows established procedures and guidelines, handles standard situations effectively, and seeks guidance when faced with non-routine or more complex challenges.',
            ],
            3 => [
                'label'       => 'Skill (Independent Competence)',
                'description' => 'Independently and consistently applies the competency across most work situations, exercises sound judgment based on experience, adapts approaches as needed, and delivers reliable, quality outcomes with minimal supervision.',
            ],
            4 => [
                'label'       => 'Advanced (Recognized Strength)',
                'description' => 'Applies the competency in complex, ambiguous, or high-impact situations, provides guidance and coaching to others, improves or optimizes related processes and practices, and proactively identifies and mitigates risks.',
            ],
            5 => [
                'label'       => 'Expert (Master)',
                'description' => 'Is a recognized authority in the competency, shapes strategy, policy, and best practices, resolves highly complex or unprecedented issues, influences organization-wide outcomes, and develops others through mentoring and thought leadership.',
            ],
        ];
    }
    public static function get(int|string $score): array
    {
        return static::levels()[$score] ?? ['label' => '—', 'description' => '—'];
    }
    public static function label(int|string $score): string
    {
        return static::get($score)['label'];
    }
    public static function description(int|string $score): string
    {
        return static::get($score)['description'];
    }
}