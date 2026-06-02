<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortofolioSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('portofolio')->insert([
            [
                'id' => 1,
                'title' => 'Aether Platform',
                'description' => 'SaaS dashboard redesign improving retention',
                'category' => 'UI/UX Design',
                'conversion_improvement' => '+28%',
                'checkout_time_reduction' => '-35%',
                'project_duration_metric' => '8 weeks',
                'client_name' => 'Aether Inc',
                'year' => '2025',
                'scope' => 'Dashboard, Analytics, Mobile',
                'industry' => 'SaaS',
                'duration' => '8 Weeks',
                'overview' => 'Aether Platform needed a complete dashboard redesign to improve user retention and engagement. We restructured the UI/UX to be more intuitive, implemented real-time analytics, and optimized the mobile experience. The result was a 28% increase in conversion rates and 35% reduction in user onboarding time.',
                'deliverables' => json_encode([
                    ['title' => 'UX Research', 'description' => 'Comprehensive user research and competitive analysis'],
                    ['title' => 'Interface Design', 'description' => 'Complete UI redesign with responsive components'],
                    ['title' => 'Frontend Development', 'description' => 'React-based implementation with optimized performance'],
                    ['title' => 'Analytics Integration', 'description' => 'Real-time data visualization and reporting'],
                ]),
                'portfolio_image' => null,
            ],
            [
                'id' => 2,
                'title' => 'Nova Commerce',
                'description' => 'Luxury fashion ecommerce platform designed to simplify product discovery, speed up checkout, and strengthen brand trust across devices.',
                'category' => 'Web Development',
                'conversion_improvement' => '+31%',
                'checkout_time_reduction' => '-42%',
                'project_duration_metric' => '3 mo',
                'client_name' => 'Nova Commerce',
                'year' => '2026',
                'scope' => 'Website, UI/UX, Analytics',
                'industry' => 'Fashion Retail',
                'duration' => '12 Weeks',
                'overview' => 'Nova Commerce needed a digital storefront that reflected their luxury brand while maintaining exceptional performance. We created a responsive ecommerce experience, implemented built-in analytics for post-launch optimization, and designed a connected product discovery flow. The platform achieved 31% conversion improvement and reduced checkout time by 42%.',
                'deliverables' => json_encode([
                    ['title' => 'UX Research', 'description' => 'User flow mapping, competitor review, and purchase-friction analysis'],
                    ['title' => 'Interface Design', 'description' => 'Responsive ecommerce UI with consistent components system'],
                    ['title' => 'Web Development', 'description' => 'Clean frontend build, CMS-less architecture, optimized checkout flow'],
                    ['title' => 'Analytics Setup', 'description' => 'Tracking plan to monitor catalog views, add-to-cart, checkout conversion'],
                ]),
                'portfolio_image' => null,
            ],
            [
                'id' => 3,
                'title' => 'PulseHealth App',
                'description' => 'Health tracking mobile application',
                'category' => 'Mobile App',
                'conversion_improvement' => '+45%',
                'checkout_time_reduction' => '-28%',
                'project_duration_metric' => '16 weeks',
                'client_name' => 'PulseHealth',
                'year' => '2025',
                'scope' => 'iOS, Android, Backend API',
                'industry' => 'Healthcare',
                'duration' => '16 Weeks',
                'overview' => 'PulseHealth required a comprehensive mobile health tracking application that seamlessly integrates with wearable devices. We designed an intuitive interface for tracking daily health metrics and implemented a robust backend to handle real-time data synchronization across devices.',
                'deliverables' => json_encode([
                    ['title' => 'Mobile App Design', 'description' => 'iOS and Android UI design with health tracking features'],
                    ['title' => 'Cross-Platform Development', 'description' => 'React Native implementation for iOS and Android'],
                    ['title' => 'Backend Integration', 'description' => 'API development for health data synchronization'],
                    ['title' => 'Wearable Integration', 'description' => 'Connection to popular fitness and health wearables'],
                ]),
                'portfolio_image' => null,
            ],
            [
                'id' => 4,
                'title' => 'Forma Branding',
                'description' => 'Complete brand overhaul',
                'category' => 'Brand Identity',
                'conversion_improvement' => '+22%',
                'checkout_time_reduction' => null,
                'project_duration_metric' => '10 weeks',
                'client_name' => 'Forma Industries',
                'year' => '2025',
                'scope' => 'Brand Identity, Guidelines, Visual System',
                'industry' => 'Manufacturing',
                'duration' => '10 Weeks',
                'overview' => 'Forma Industries underwent a significant brand transformation. We developed a modern visual identity that reflects their innovation while maintaining brand heritage. The new branding increased brand recognition and helped attract new enterprise clients.',
                'deliverables' => json_encode([
                    ['title' => 'Brand Strategy', 'description' => 'Brand positioning, messaging framework, target audience analysis'],
                    ['title' => 'Visual Identity', 'description' => 'Logo design, color palette, typography system'],
                    ['title' => 'Brand Guidelines', 'description' => 'Comprehensive brand standards and usage guidelines'],
                    ['title' => 'Application Design', 'description' => 'Collateral design, website mockups, and marketing materials'],
                ]),
                'portfolio_image' => null,
            ],
            [
                'id' => 5,
                'title' => 'Orbit Analytics',
                'description' => 'Real-time analytics dashboard',
                'category' => 'Web Development',
                'conversion_improvement' => '+19%',
                'checkout_time_reduction' => '-15%',
                'project_duration_metric' => '12 weeks',
                'client_name' => 'Orbit Systems',
                'year' => '2025',
                'scope' => 'Dashboard, Real-time Data, Reporting',
                'industry' => 'Technology',
                'duration' => '12 Weeks',
                'overview' => 'Orbit Systems needed a powerful analytics dashboard to help clients visualize their data. We built a real-time data visualization platform with interactive charts, custom reporting, and API integrations to connect multiple data sources.',
                'deliverables' => json_encode([
                    ['title' => 'Dashboard Design', 'description' => 'Interactive data visualization and chart design'],
                    ['title' => 'Frontend Development', 'description' => 'React dashboard with real-time data updates'],
                    ['title' => 'Backend Development', 'description' => 'Data aggregation, processing, and API endpoints'],
                    ['title' => 'Reporting Engine', 'description' => 'Custom report generation and export functionality'],
                ]),
                'portfolio_image' => null,
            ],
            [
                'id' => 7,
                'title' => 'ASSETS 2026',
                'description' => 'Lorem ipsum dolor sit amet.',
                'category' => 'Web Development',
                'conversion_improvement' => null,
                'checkout_time_reduction' => null,
                'project_duration_metric' => null,
                'client_name' => null,
                'year' => '2026',
                'scope' => null,
                'industry' => null,
                'duration' => null,
                'overview' => null,
                'deliverables' => null,
                'portfolio_image' => null,
            ],
        ]);
    }
}
