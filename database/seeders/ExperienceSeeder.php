<?php

namespace Database\Seeders;

use App\Models\Experience;
use Illuminate\Database\Seeder;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $entries = [
            [
                'organization' => 'WebX Infotech · New Delhi, India',
                'role' => 'Senior Full-Stack Developer | Technical Lead',
                'engagement_type' => 'Full-time',
                'start_date' => '2019-03-01',
                'end_date' => null,
                'is_current' => true,
                'summary' => 'Leading end-to-end engineering across custom web applications, SaaS platforms, CRM/ERP systems, mobile applications, and AI-enabled business workflows while coordinating teams of 5–10 developers.',
                'responsibilities' => [
                    'Lead and contribute to end-to-end development of custom web applications, SaaS platforms, CRM/ERP solutions, mobile applications, and enterprise software.',
                    'Develop backend functionality and RESTful APIs using PHP/Laravel and related technologies; contribute to frontend implementation using JavaScript frameworks.',
                    'Analyse client requirements and convert business needs into technical plans, application workflows, features, and delivery priorities.',
                    'Build AI-enabled application functionality using APIs, including OpenAI integrations and AI-assisted workflows.',
                    'Manage and coordinate development teams of 5–10 people, supporting task allocation, technical decisions, and delivery coordination.',
                    'Support deployment and server operations, contributing to application quality, security, maintainability, and performance.',
                ],
                'technologies' => ['PHP', 'Laravel', 'REST APIs', 'Vue.js', 'React.js', 'Next.js', 'MySQL', 'Docker', 'AWS', 'OpenAI API'],
                'achievements' => [],
                'public_disclosure_approved' => true,
                'sort_order' => 1,
            ],
            [
                'organization' => 'Freelance · New Delhi, India',
                'role' => 'Full-Stack Developer',
                'engagement_type' => 'Freelance',
                'start_date' => '2017-01-01',
                'end_date' => '2019-02-28',
                'is_current' => false,
                'summary' => 'Delivered custom business websites, web applications, and mobile software directly for clients across the full software development lifecycle.',
                'responsibilities' => [
                    'Developed custom business websites and web applications with responsive, user-focused interfaces.',
                    'Worked directly with clients to understand requirements, plan solutions, and manage project execution.',
                    'Delivered web and mobile application work and supported projects through the software development lifecycle.',
                ],
                'technologies' => ['PHP', 'Laravel', 'CodeIgniter', 'JavaScript', 'MySQL', 'HTML5', 'CSS3', 'Bootstrap'],
                'achievements' => [],
                'public_disclosure_approved' => true,
                'sort_order' => 2,
            ],
            [
                'organization' => 'Roboextreme India Pvt. Ltd. · New Delhi, India',
                'role' => 'Robotics Trainer & Embedded Systems Developer',
                'engagement_type' => 'Full-time',
                'start_date' => '2014-04-01',
                'end_date' => '2016-11-30',
                'is_current' => false,
                'summary' => 'Delivered hands-on robotics and embedded-systems training while developing IoT and electronics learning projects.',
                'responsibilities' => [
                    'Delivered robotics and embedded-systems training, workshops, and technical sessions.',
                    'Developed embedded and IoT-based learning projects and guided students in electronics and robotics.',
                ],
                'technologies' => ['Embedded Systems', 'IoT', 'Electronics', 'Robotics'],
                'achievements' => [],
                'public_disclosure_approved' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($entries as $entry) {
            Experience::query()->updateOrCreate(
                [
                    'organization' => $entry['organization'],
                    'role' => $entry['role'],
                ],
                $entry,
            );
        }
    }
}
