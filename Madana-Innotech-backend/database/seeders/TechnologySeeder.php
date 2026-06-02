<?php

namespace Database\Seeders;

use App\Models\TechnologyCategory;
use App\Models\Technology;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TechnologySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Frontend',
                'description' => 'Frontend technologies',
                'order' => 1,
                'technologies' => [
                    ['name' => 'React', 'icon' => 'react'],
                    ['name' => 'Next.js', 'icon' => 'next'],
                    ['name' => 'HTML5', 'icon' => 'html5'],
                    ['name' => 'CSS3', 'icon' => 'css3'],
                    ['name' => 'Tailwind', 'icon' => 'tailwind'],
                ]
            ],
            [
                'name' => 'Backend',
                'description' => 'Backend technologies',
                'order' => 2,
                'technologies' => [
                    ['name' => 'Node.js', 'icon' => 'nodejs'],
                    ['name' => 'Laravel', 'icon' => 'laravel'],
                    ['name' => 'REST API', 'icon' => 'api'],
                    ['name' => 'MySQL', 'icon' => 'mysql'],
                    ['name' => 'PostgreSQL', 'icon' => 'postgresql'],
                ]
            ],
            [
                'name' => 'Mobile',
                'description' => 'Mobile technologies',
                'order' => 3,
                'technologies' => [
                    ['name' => 'Flutter', 'icon' => 'flutter'],
                    ['name' => 'Kotlin', 'icon' => 'kotlin'],
                    ['name' => 'Swift', 'icon' => 'swift'],
                    ['name' => 'Firebase', 'icon' => 'firebase'],
                    ['name' => 'React Native', 'icon' => 'react-native'],
                ]
            ],
            [
                'name' => 'Design & Prototype',
                'description' => 'Design and prototyping tools',
                'order' => 4,
                'technologies' => [
                    ['name' => 'Figma', 'icon' => 'figma'],
                    ['name' => 'Framer', 'icon' => 'framer'],
                    ['name' => 'Adobe XD', 'icon' => 'adobe-xd'],
                    ['name' => 'Illustrator', 'icon' => 'illustrator'],
                    ['name' => 'Photoshop', 'icon' => 'photoshop'],
                ]
            ],
            [
                'name' => 'Cloud & DevOps',
                'description' => 'Cloud and DevOps technologies',
                'order' => 5,
                'technologies' => [
                    ['name' => 'Vercel', 'icon' => 'vercel'],
                    ['name' => 'AWS', 'icon' => 'aws'],
                    ['name' => 'Docker', 'icon' => 'docker'],
                    ['name' => 'GitHub', 'icon' => 'github'],
                    ['name' => 'CI/CD', 'icon' => 'cicd'],
                ]
            ],
            [
                'name' => 'Marketing Analytics',
                'description' => 'Marketing and analytics tools',
                'order' => 6,
                'technologies' => [
                    ['name' => 'GA4', 'icon' => 'ga4'],
                    ['name' => 'Search Console', 'icon' => 'search-console'],
                    ['name' => 'Meta Pixel', 'icon' => 'meta-pixel'],
                    ['name' => 'Hotjar', 'icon' => 'hotjar'],
                    ['name' => 'SEO Tools', 'icon' => 'seo-tools'],
                ]
            ],
        ];

        foreach ($categories as $categoryData) {
            $technologies = $categoryData['technologies'];
            unset($categoryData['technologies']);

            $category = TechnologyCategory::create($categoryData);

            foreach ($technologies as $index => $tech) {
                Technology::create([
                    'technology_category_id' => $category->id,
                    'name' => $tech['name'],
                    'icon' => $tech['icon'],
                    'order' => $index + 1,
                ]);
            }
        }
    }
}
