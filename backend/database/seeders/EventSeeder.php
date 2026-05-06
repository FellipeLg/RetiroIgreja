<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Church;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $church1 = Church::where('slug', 'igreja-salvacao')->first();
        $church2 = Church::where('slug', 'comunidade-cristo-vive')->first();

        if ($church1) {
            Event::create([
                'church_id' => $church1->id,
                'name' => 'Retiro Espiritual 2024',
                'description' => 'Um retiro transformador para renovação espiritual e comunhão com Deus.',
                'date' => now()->addDays(10)->toDateString(),
                'time_start' => '08:00:00',
                'time_end' => '18:00:00',
                'location' => 'Sítio Verde Esperança, Litoral de SP',
                'max_registrations' => 50,
                'status' => 'published',
            ]);

            Event::create([
                'church_id' => $church1->id,
                'name' => 'Culto Especial de Ação de Graças',
                'description' => 'Celebração especial de gratidão com ministração da Palavra.',
                'date' => now()->addDays(5)->toDateString(),
                'time_start' => '19:00:00',
                'time_end' => '21:00:00',
                'location' => 'Templo Principal',
                'max_registrations' => 150,
                'status' => 'published',
            ]);
        }

        if ($church2) {
            Event::create([
                'church_id' => $church2->id,
                'name' => 'Encontro de Jovens',
                'description' => 'Confraternização e estudo bíblico para jovens.',
                'date' => now()->addDays(7)->toDateString(),
                'time_start' => '18:00:00',
                'time_end' => '21:00:00',
                'location' => 'Salão de Eventos da Igreja',
                'max_registrations' => 80,
                'status' => 'published',
            ]);

            Event::create([
                'church_id' => $church2->id,
                'name' => 'Acampamento Familiar',
                'description' => 'Acampamento para toda a família com atividades recreativas e espirituais.',
                'date' => now()->addDays(20)->toDateString(),
                'time_start' => '00:00:00',
                'time_end' => '23:59:59',
                'location' => 'Parque Estadual Serra Geral',
                'max_registrations' => 100,
                'status' => 'draft',
            ]);
        }
    }
}
