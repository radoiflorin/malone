<?php

namespace App\Database\Seeds;

use App\Models\ServiceModel;
use CodeIgniter\Database\Seeder;

class ServicesSeeder extends Seeder
{
    public function run()
    {
        $services = [
            ['name' => 'DETAILING INT. TEXTIL COMPLET', 'duration_minutes' => 300],
            ['name' => 'DETAILING INT. PIELE COMPLET', 'duration_minutes' => 300],
            ['name' => 'CURATARE PLAFON', 'duration_minutes' => 120],
            ['name' => 'CURATARE MOCHETA', 'duration_minutes' => 120],
            ['name' => 'CURATARE SCAUNE', 'duration_minutes' => 120],
            ['name' => 'CURATARE PLASTICE', 'duration_minutes' => 90],
            ['name' => 'CHEDERE', 'duration_minutes' => 60],
            ['name' => 'CURATARE USI', 'duration_minutes' => 90],
            ['name' => 'POLISH AUTO ONE STEP 800', 'duration_minutes' => 480],
            ['name' => 'POLISH AUTO TWO STEPS 1200', 'duration_minutes' => 720],
            ['name' => 'POLISH AUTO THREE STEPS 1500', 'duration_minutes' => 900],
            ['name' => 'PROTECTIE CERAMICA', 'duration_minutes' => 360],
            ['name' => 'POLIMERIZARE FARURI', 'duration_minutes' => 90],
            ['name' => 'FOLIE FARURI PPF/PVC', 'duration_minutes' => 120],
            ['name' => 'RETAPITARE PLAFON', 'duration_minutes' => 480],
            ['name' => 'RETAPITARE STALPI', 'duration_minutes' => 240],
            ['name' => 'CURATARE PLASTICE MOTOR', 'duration_minutes' => 60],
            ['name' => 'CURATARE EXTERIOR', 'duration_minutes' => 90],
        ];

        $model = new ServiceModel();

        foreach ($services as $index => $service) {
            $name = trim((string) $service['name']);
            $slug = $this->slugify($name);
            $duration = max(15, (int) $service['duration_minutes']);

            $existing = $model->where('slug', $slug)->first();
            $payload = [
                'name'             => $name,
                'slug'             => $slug,
                'duration_minutes' => $duration,
                'is_active'        => 1,
                'display_order'    => $index + 1,
            ];

            if (is_array($existing)) {
                $model->update((int) $existing['id'], $payload);
                continue;
            }

            $model->insert($payload);
        }
    }

    private function slugify(string $value): string
    {
        $value = strtolower($value);
        $value = preg_replace('/[^a-z0-9]+/', '-', $value) ?? '';
        $value = trim($value, '-');

        return $value !== '' ? $value : 'serviciu';
    }
}
