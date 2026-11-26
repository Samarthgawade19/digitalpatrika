<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

/**
 * Initial plans. Prices are in paise and live only in the database;
 * admins can change them from the admin panel without code changes.
 */
class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'code' => 'free', 'name' => 'Free', 'name_mr' => 'मोफत',
                'description' => 'Try a basic invitation with limited features.',
                'description_mr' => 'मर्यादित सुविधांसह साधे निमंत्रण वापरून पहा.',
                'price' => 0, 'validity_days' => 30,
                'max_gallery_images' => 3, 'max_events' => 2,
                'allows_music' => false, 'allows_video' => false, 'allows_background_video' => false,
                'allows_premium_templates' => false, 'removes_branding' => false,
                'is_featured' => false, 'sort_order' => 1,
            ],
            [
                'code' => 'basic', 'name' => 'Basic', 'name_mr' => 'बेसिक',
                'description' => 'Photos, events, venue map and music.',
                'description_mr' => 'फोटो, कार्यक्रम, स्थळ नकाशा आणि संगीत.',
                'price' => 49900, 'validity_days' => 180,
                'max_gallery_images' => 15, 'max_events' => 6,
                'allows_music' => true, 'allows_video' => false, 'allows_background_video' => false,
                'allows_premium_templates' => false, 'removes_branding' => false,
                'is_featured' => false, 'sort_order' => 2,
            ],
            [
                'code' => 'premium', 'name' => 'Premium', 'name_mr' => 'प्रीमियम',
                'description' => 'Everything in Basic plus video and premium templates.',
                'description_mr' => 'बेसिकमधील सर्व सुविधा, व्हिडिओ आणि प्रीमियम टेम्पलेट्स.',
                'price' => 99900, 'validity_days' => 365,
                'max_gallery_images' => 40, 'max_events' => 12,
                'allows_music' => true, 'allows_video' => true, 'allows_background_video' => false,
                'allows_premium_templates' => true, 'removes_branding' => false,
                'is_featured' => true, 'sort_order' => 3,
            ],
            [
                'code' => 'luxury', 'name' => 'Luxury', 'name_mr' => 'लक्झरी',
                'description' => 'Video backgrounds, unlimited events, no branding.',
                'description_mr' => 'व्हिडिओ पार्श्वभूमी, अमर्याद कार्यक्रम आणि ब्रँडिंगशिवाय.',
                'price' => 149900, 'validity_days' => 730,
                'max_gallery_images' => 100, 'max_events' => 30,
                'allows_music' => true, 'allows_video' => true, 'allows_background_video' => true,
                'allows_premium_templates' => true, 'removes_branding' => true,
                'is_featured' => false, 'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['code' => $plan['code']], $plan + ['currency' => 'INR', 'is_active' => true]);
        }
    }
}
