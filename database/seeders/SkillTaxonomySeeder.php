<?php

namespace Database\Seeders;

use App\Enums\PublishStatus;
use App\Enums\Visibility;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\SkillCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SkillTaxonomySeeder extends Seeder
{
    /**
     * Seed the starting taxonomy from docs/09-skills-evidence.md strictly as DRAFT and PRIVATE
     * with NO assumed proficiency levels.
     */
    public function run(): void
    {
        $profile = Profile::query()->first();

        if (! $profile) {
            return;
        }

        $taxonomy = [
            [
                'name' => 'Software & Technology',
                'is_lead' => true,
                'skills' => [
                    'Full-Stack Web',
                    'Backend',
                    'Frontend',
                    'Mobile Apps',
                    'Databases',
                    'API Development & Integration',
                    'System Architecture',
                    'Deployment & Hosting',
                ],
            ],
            [
                'name' => 'Creative & Media',
                'is_lead' => false,
                'skills' => [
                    'Graphic Design',
                    'Brand Identity',
                    'Social Media Design',
                    'UI/UX',
                    'Video Editing',
                    'Visual Content',
                    'Script Writing',
                ],
            ],
            [
                'name' => 'AI & Automation',
                'is_lead' => false,
                'skills' => [
                    'AI Tools',
                    'Prompt Engineering',
                    'AI-assisted Development',
                    'Workflow Automation',
                    'AI Integration',
                    'Research & Experimentation',
                ],
            ],
            [
                'name' => 'Data & Analytics',
                'is_lead' => false,
                'skills' => [
                    'Data Analysis',
                    'Performance Analytics',
                    'Reporting',
                    'Data Visualization',
                    'Decision Support',
                    'Web and Search Analytics',
                ],
            ],
            [
                'name' => 'Business & Operations',
                'is_lead' => false,
                'skills' => [
                    'Digital Marketing',
                    'Sales & Communication',
                    'Team Collaboration',
                    'Project Coordination',
                    'Documentation',
                    'Process Management',
                    'Problem Solving',
                ],
            ],
        ];

        foreach ($taxonomy as $categoryOrder => $entry) {
            $category = SkillCategory::query()->firstOrCreate(
                ['slug' => Str::slug($entry['name'])],
                [
                    'profile_id' => $profile->id,
                    'name' => $entry['name'],
                    'is_lead' => $entry['is_lead'],
                    'sort_order' => $categoryOrder,
                    'visibility' => Visibility::Private->value,
                ]
            );

            foreach ($entry['skills'] as $skillOrder => $skillName) {
                Skill::query()->firstOrCreate(
                    ['slug' => Str::slug($skillName)],
                    [
                        'skill_category_id' => $category->id,
                        'name' => $skillName,
                        'level' => null,
                        'is_featured' => false,
                        'status' => PublishStatus::Draft->value,
                        'visibility' => Visibility::Private->value,
                        'sort_order' => $skillOrder,
                    ]
                );
            }
        }
    }
}
