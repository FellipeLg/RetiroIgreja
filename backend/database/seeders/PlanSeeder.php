<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'slug' => 'free',
                'price_monthly' => 0,
                'max_events' => 5,
                'max_members' => 50,
                'max_registrations' => 100,
                'features' => [
                    'events' => true,
                    'registrations' => true,
                    'members' => true,
                    'export' => false,
                    'webhooks' => false,
                    'api' => false,
                    'support' => 'email',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'price_monthly' => 2900, // $29
                'max_events' => 50,
                'max_members' => 500,
                'max_registrations' => 5000,
                'features' => [
                    'events' => true,
                    'registrations' => true,
                    'members' => true,
                    'export' => true,
                    'webhooks' => false,
                    'api' => false,
                    'support' => 'email',
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'price_monthly' => 9900, // $99
                'max_events' => null, // unlimited
                'max_members' => null,
                'max_registrations' => null,
                'features' => [
                    'events' => true,
                    'registrations' => true,
                    'members' => true,
                    'export' => true,
                    'webhooks' => true,
                    'api' => true,
                    'support' => 'priority',
                ],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::create($plan);
        }
    }
}
