<?php

namespace Database\Seeders;

use App\Models\Checklist;
use App\Models\Item;
use App\Models\Section;
use Illuminate\Database\Seeder;

class ChecklistSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $checklist = Checklist::create([
            'title' => 'Website Readiness Assessment',
            'description' => 'Evaluate whether your business is ready to launch or improve a professional website.',
        ]);

        $businessInfo = Section::create([
            'checklist_id' => $checklist->id,
            'title' => 'Business Information',
            'sort_order' => 1,
        ]);

        Item::create([
            'section_id' => $businessInfo->id,
            'title' => 'Clear Business Description',
            'description' => 'You clearly describe what your business does and who it serves.',
            'example' => 'A one-paragraph explanation of your services, target audience, and value proposition.',
            'sort_order' => 1,
        ]);

        Item::create([
            'section_id' => $businessInfo->id,
            'title' => 'Defined Target Audience',
            'description' => 'You know who your ideal customers are.',
            'example' => 'Small business owners in the retail sector looking to improve online sales.',
            'sort_order' => 2,
        ]);

        Item::create([
            'section_id' => $businessInfo->id,
            'title' => 'Unique Value Proposition',
            'description' => 'You can explain what makes your business different from competitors.',
            'example' => 'We deliver custom solutions within 48 hours.',
            'sort_order' => 3,
        ]);

        $contentReadiness = Section::create([
            'checklist_id' => $checklist->id,
            'title' => 'Content Readiness',
            'sort_order' => 2,
        ]);

        Item::create([
            'section_id' => $contentReadiness->id,
            'title' => 'Service or Product Descriptions',
            'description' => 'You have written descriptions of your services or products.',
            'example' => 'Detailed descriptions for each service tier with pricing and deliverables.',
            'sort_order' => 1,
        ]);

        Item::create([
            'section_id' => $contentReadiness->id,
            'title' => 'Images or Visual Assets',
            'description' => 'You have relevant images for your business.',
            'example' => 'Professional photos of your team, office, products, or portfolio work.',
            'sort_order' => 2,
        ]);

        Item::create([
            'section_id' => $contentReadiness->id,
            'title' => 'Contact Information',
            'description' => 'Your contact details are ready to publish.',
            'example' => 'Business email, phone number, physical address, and social media links.',
            'sort_order' => 3,
        ]);

        $trustCredibility = Section::create([
            'checklist_id' => $checklist->id,
            'title' => 'Trust & Credibility',
            'sort_order' => 3,
        ]);

        Item::create([
            'section_id' => $trustCredibility->id,
            'title' => 'Customer Testimonials',
            'description' => 'You have testimonials from previous clients.',
            'example' => '3–5 short quotes with client names and company affiliations.',
            'sort_order' => 1,
        ]);

        Item::create([
            'section_id' => $trustCredibility->id,
            'title' => 'Legal Pages',
            'description' => 'Privacy policy and terms of service are prepared.',
            'example' => 'Drafted privacy policy covering data collection, cookies, and user rights.',
            'sort_order' => 2,
        ]);

        Item::create([
            'section_id' => $trustCredibility->id,
            'title' => 'Social Proof',
            'description' => 'Links to social profiles, portfolio, or case studies.',
            'example' => 'Active LinkedIn, Instagram profiles, and 2–3 downloadable case studies.',
            'sort_order' => 3,
        ]);
    }
}
