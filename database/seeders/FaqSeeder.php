<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $faqs = [
            ['question' => 'How do I care for my new plant?', 'answer' => 'Each plant comes with a care card. Generally, water when the top inch of soil is dry, place in appropriate light, and fertilize monthly during growing season.', 'sort_order' => 1],
            ['question' => 'Do you deliver across Egypt?', 'answer' => 'Yes! We deliver to all major cities in Egypt. Delivery typically takes 2–5 business days depending on your location.', 'sort_order' => 2],
            ['question' => 'What is your return policy?', 'answer' => 'We offer a 7-day return policy for damaged or incorrect items. Live plants are non-returnable but we guarantee healthy delivery. Contact us within 24 hours of receipt if there is an issue.', 'sort_order' => 3],
            ['question' => 'Are your plants pet-safe?', 'answer' => 'We label all pet-safe plants on their product page. Some plants like Peace Lily and Pothos can be toxic to pets — please check before purchasing or contact our team for recommendations.', 'sort_order' => 4],
            ['question' => 'Can I get advice on which plant suits my space?', 'answer' => 'Absolutely! Use our "Design Your Space" consultation form and our plant experts will recommend the perfect plants based on your light conditions, space size, and lifestyle.', 'sort_order' => 5],
            ['question' => 'How is my order packaged?', 'answer' => 'All plants are carefully packaged with protective materials to prevent damage during transport. Pots are wrapped securely and soil is sealed to prevent spills.', 'sort_order' => 6],
        ];

        foreach ($faqs as $faq) {
            DB::table('faqs')->updateOrInsert(
                ['question' => $faq['question']],
                array_merge($faq, ['created_at' => now(), 'updated_at' => now()])
            );
        }

        $this->command->info('✅ FAQs seeded successfully.');
    }
}
