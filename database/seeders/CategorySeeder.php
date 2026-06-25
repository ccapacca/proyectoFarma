<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Analgésicos y Antipiréticos', 'description' => 'Medicamentos para el dolor y la fiebre'],
            ['name' => 'Antibióticos', 'description' => 'Tratamiento de infecciones bacterianas'],
            ['name' => 'Antiinflamatorios', 'description' => 'Medicamentos para la inflamación'],
            ['name' => 'Antihistamínicos', 'description' => 'Tratamiento de alergias'],
            ['name' => 'Antihipertensivos', 'description' => 'Control de la presión arterial'],
            ['name' => 'Antidiabéticos', 'description' => 'Control de la diabetes'],
            ['name' => 'Vitaminas y Suplementos', 'description' => 'Vitaminas, minerales y suplementos nutricionales'],
            ['name' => 'Dermatología', 'description' => 'Cremas y tratamientos para la piel'],
            ['name' => 'Gastroenterología', 'description' => 'Medicamentos para el sistema digestivo'],
            ['name' => 'Respiratorio', 'description' => 'Medicamentos para problemas respiratorios'],
            ['name' => 'Oftalmología', 'description' => 'Medicamentos para los ojos'],
            ['name' => 'Urología', 'description' => 'Medicamentos del sistema urinario'],
            ['name' => 'Neurología', 'description' => 'Medicamentos del sistema nervioso'],
            ['name' => 'Anticoncepción', 'description' => 'Métodos anticonceptivos'],
            ['name' => 'Primeros Auxilios', 'description' => 'Productos de primeros auxilios'],
            ['name' => 'Cuidado Personal', 'description' => 'Higiene y cuidado personal'],
            ['name' => 'Bebés y Maternidad', 'description' => 'Productos para bebés y madres'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        $this->command->info('✅ ' . count($categories) . ' categorías creadas.');
    }
}
