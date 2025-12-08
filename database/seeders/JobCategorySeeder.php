<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\JobCategory;

class JobCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Electricista', 'description' => 'Trabajos de electricidad y mantenimiento eléctrico'],
            ['name' => 'Plomería', 'description' => 'Reparaciones e instalaciones de agua'],
            ['name' => 'Carpintería', 'description' => 'Fabricación y reparación de muebles'],
            ['name' => 'Jardinería', 'description' => 'Corte de pasto, podas y mantenimiento exterior'],
            ['name' => 'Construcción', 'description' => 'Obras, albañilería y remodelaciones'],
            ['name' => 'Limpieza', 'description' => 'Servicios de limpieza de hogares y oficinas'],
            ['name' => 'Cuidado de Personas', 'description' => 'Niñeras, cuidadores de adultos, acompañantes'],
            ['name' => 'Reparación de PC', 'description' => 'Servicio técnico informático'],
        ];

        foreach ($categories as $cat) {
            JobCategory::create($cat);
        }
    }
}
