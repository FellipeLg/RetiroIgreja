<?php

namespace Database\Seeders;

use App\Models\Church;
use App\Models\User;
use App\Models\Plan;
use App\Models\Subscription;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ChurchSeeder extends Seeder
{
    public function run(): void
    {
        $freePlan = Plan::where('slug', 'free')->first();
        $basicPlan = Plan::where('slug', 'basic')->first();

        // Church 1
        $church1 = Church::create([
            'name' => 'Igreja da Salvação',
            'slug' => 'igreja-salvacao',
            'email' => 'contato@igrejasalvacao.com',
            'phone' => '(11) 98765-4321',
            'address' => 'Av. Paulista, 1000, São Paulo, SP',
            'plan_id' => $freePlan->id,
            'status' => 'trial',
        ]);

        // Create admin user for Church 1
        User::create([
            'church_id' => $church1->id,
            'name' => 'Pastor João',
            'email' => 'joao@igrejasalvacao.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create subscription for Church 1
        Subscription::create([
            'church_id' => $church1->id,
            'plan_id' => $freePlan->id,
            'status' => 'active',
            'current_period_start' => now()->toDateString(),
            'current_period_end' => now()->addDays(14)->toDateString(),
        ]);

        // Church 2
        $church2 = Church::create([
            'name' => 'Comunidade Cristo Vive',
            'slug' => 'comunidade-cristo-vive',
            'email' => 'admin@cristovive.com',
            'phone' => '(21) 99876-5432',
            'address' => 'Rua das Flores, 500, Rio de Janeiro, RJ',
            'plan_id' => $basicPlan->id,
            'status' => 'active',
        ]);

        // Create admin user for Church 2
        User::create([
            'church_id' => $church2->id,
            'name' => 'Maria Silva',
            'email' => 'maria@cristovive.com',
            'password' => bcrypt('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create staff user for Church 2
        User::create([
            'church_id' => $church2->id,
            'name' => 'Carlos Santos',
            'email' => 'carlos@cristovive.com',
            'password' => bcrypt('password123'),
            'role' => 'staff',
            'is_active' => true,
        ]);

        // Create subscription for Church 2
        Subscription::create([
            'church_id' => $church2->id,
            'plan_id' => $basicPlan->id,
            'stripe_subscription_id' => 'sub_test_' . Str::random(12),
            'status' => 'active',
            'current_period_start' => now()->toDateString(),
            'current_period_end' => now()->addDays(30)->toDateString(),
        ]);
    }
}
