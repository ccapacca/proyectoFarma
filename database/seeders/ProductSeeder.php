<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $med = 'products/medicamentos';
        $vit = 'products/vitaminas';
        $beb = 'products/bebes';
        $cp  = 'products/cuidado-personal';

        $products = [
            // Analgésicos
            ['name' => 'Paracetamol 500mg GF', 'sku' => 'PAR-500', 'cat' => 'Analgésicos y Antipiréticos', 'image_url' => "$med/paracetamol.png", 'composition' => 'Paracetamol 500mg', 'price' => 5.50, 'stock_quantity' => 200, 'requires_prescription' => false, 'dosage' => '1-2 tabletas cada 6-8 horas', 'description' => 'Tabletas de Paracetamol 500mg utilizadas para aliviar dolores leves y moderados, además de reducir la fiebre.'],
            ['name' => 'Ibuprofeno 400mg', 'sku' => 'IBU-400', 'cat' => 'Antiinflamatorios', 'image_url' => "$med/ibuprofeno.png", 'composition' => 'Ibuprofeno 400mg', 'price' => 6.00, 'stock_quantity' => 180, 'requires_prescription' => false, 'dosage' => '1 tableta cada 8 horas con alimentos', 'description' => 'Antiinflamatorio y analgésico para dolores musculares, inflamaciones y fiebre.'],
            ['name' => 'Naproxeno 550mg', 'sku' => 'NAP-550', 'cat' => 'Antiinflamatorios', 'image_url' => "$med/naproxeno.png", 'composition' => 'Naproxeno 550mg', 'price' => 7.00, 'stock_quantity' => 120, 'requires_prescription' => false, 'dosage' => '1 tableta cada 12 horas', 'description' => 'Reduce inflamaciones y alivia dolores articulares, musculares y menstruales.'],
            ['name' => 'Antigripal Forte', 'sku' => 'AGRI-F', 'cat' => 'Analgésicos y Antipiréticos', 'image_url' => "$med/antigripal-forte.png", 'composition' => 'Paracetamol + Fenilefrina + Clorfenamina', 'price' => 4.00, 'stock_quantity' => 300, 'requires_prescription' => false, 'dosage' => '1 tableta cada 6-8 horas', 'description' => 'Alivia síntomas de gripe y resfriado: congestión, fiebre y malestar general.'],

            // Antibióticos
            ['name' => 'Amoxicilina 500mg', 'sku' => 'AMO-500', 'cat' => 'Antibióticos', 'image_url' => "$med/antigripal-forte.png", 'composition' => 'Amoxicilina 500mg', 'price' => 18.50, 'stock_quantity' => 80, 'requires_prescription' => true, 'dosage' => '1 cápsula cada 8 horas por 7-10 días', 'description' => 'Antibiótico penicilínico de amplio espectro.'],
            ['name' => 'Ciprofloxacino 500mg', 'sku' => 'CIP-500', 'cat' => 'Antibióticos', 'image_url' => "$med/paracetamol.png", 'composition' => 'Ciprofloxacino 500mg', 'price' => 22.00, 'stock_quantity' => 60, 'requires_prescription' => true, 'dosage' => '1 tableta cada 12 horas', 'description' => 'Antibiótico fluoroquinolonas de amplio espectro.'],
            ['name' => 'Azitromicina 500mg', 'sku' => 'AZI-500', 'cat' => 'Antibióticos', 'image_url' => "$med/paracetamol.png", 'composition' => 'Azitromicina 500mg', 'price' => 35.00, 'stock_quantity' => 45, 'requires_prescription' => true, 'dosage' => '1 tableta al día por 3 días', 'description' => 'Macrólido de toma única diaria.'],

            // Antihistamínicos
            ['name' => 'Loratadina 10mg', 'sku' => 'LOR-10', 'cat' => 'Antihistamínicos', 'image_url' => "$med/antialergico.png", 'composition' => 'Loratadina 10mg', 'price' => 8.00, 'stock_quantity' => 200, 'requires_prescription' => false, 'dosage' => '1 tableta al día', 'description' => 'Antihistamínico de segunda generación, no sedante. Para alergias y urticaria.'],
            ['name' => 'Cetirizina 10mg', 'sku' => 'CET-10', 'cat' => 'Antihistamínicos', 'image_url' => "$med/antialergico.png", 'composition' => 'Cetirizina 10mg', 'price' => 12.00, 'stock_quantity' => 160, 'requires_prescription' => false, 'dosage' => '1 tableta al día', 'description' => 'Antihistamínico para alergias estacionales y urticaria crónica.'],

            // Gastroenterología
            ['name' => 'Omeprazol 20mg', 'sku' => 'OME-20', 'cat' => 'Gastroenterología', 'image_url' => "$med/antiacido.png", 'composition' => 'Omeprazol 20mg', 'price' => 3.00, 'stock_quantity' => 250, 'requires_prescription' => false, 'dosage' => '1 cápsula en ayunas', 'description' => 'Antiácido que reduce la acidez estomacal, reflujo y sensación de ardor.'],
            ['name' => 'Ranitidina 150mg', 'sku' => 'RAN-150', 'cat' => 'Gastroenterología', 'image_url' => "$med/antiacido.png", 'composition' => 'Ranitidina 150mg', 'price' => 9.50, 'stock_quantity' => 180, 'requires_prescription' => false, 'dosage' => '1 tableta cada 12 horas', 'description' => 'Antiácido bloqueador H2 para gastritis y úlceras.'],
            ['name' => 'Sales de Rehidratación Oral', 'sku' => 'REH-SAL', 'cat' => 'Gastroenterología', 'image_url' => "$med/rehidral.png", 'composition' => 'Cloruro de sodio, glucosa, cloruro de potasio', 'price' => 2.00, 'stock_quantity' => 350, 'requires_prescription' => false, 'dosage' => 'Disolver 1 sobre en 1L de agua', 'description' => 'Solución para prevenir y tratar la deshidratación por diarrea o vómitos.'],

            // Jarabes
            ['name' => 'Jarabe para la Tos', 'sku' => 'JAR-TOS', 'cat' => 'Respiratorio', 'image_url' => "$med/jarabe.png", 'composition' => 'Ambroxol 15mg/5mL', 'price' => 18.00, 'stock_quantity' => 150, 'requires_prescription' => false, 'dosage' => '10mL 3 veces al día', 'description' => 'Jarabe mucolítico para aliviar la tos seca y con flema.'],
            ['name' => 'Salbutamol 100mcg Inhalador', 'sku' => 'SAL-100', 'cat' => 'Respiratorio', 'image_url' => "$med/jarabe.png", 'composition' => 'Salbutamol 100mcg/dosis', 'price' => 45.00, 'stock_quantity' => 50, 'requires_prescription' => true, 'dosage' => '1-2 inhalaciones cada 4-6 horas', 'description' => 'Broncodilatador de acción rápida para el asma.'],

            // Pomadas
            ['name' => 'Pomada Antiinflamatoria', 'sku' => 'POM-AI', 'cat' => 'Dermatología', 'image_url' => "$med/pomada.png", 'composition' => 'Diclofenaco sódico 1%', 'price' => 10.00, 'stock_quantity' => 100, 'requires_prescription' => false, 'dosage' => 'Aplicar 2-3 veces al día', 'description' => 'Pomada tópica para aliviar dolores musculares, golpes e inflamaciones.'],
            ['name' => 'Clotrimazol 1% Crema', 'sku' => 'CLO-1', 'cat' => 'Dermatología', 'image_url' => "$med/pomada.png", 'composition' => 'Clotrimazol 1%', 'price' => 15.50, 'stock_quantity' => 120, 'requires_prescription' => false, 'dosage' => 'Aplicar 2-3 veces al día', 'description' => 'Antifúngico tópico para infecciones por hongos.'],

            // Vitaminas
            ['name' => 'Vitamina C 1000mg', 'sku' => 'VIT-C1000', 'cat' => 'Vitaminas y Suplementos', 'image_url' => "$vit/vitamina-c.png", 'composition' => 'Ácido ascórbico 1000mg', 'price' => 12.00, 'stock_quantity' => 300, 'requires_prescription' => false, 'dosage' => '1 tableta al día', 'description' => 'Vitamina C para fortalecer el sistema inmunológico y prevenir resfriados.'],
            ['name' => 'Multivitamínico Completo', 'sku' => 'VIT-MULTI', 'cat' => 'Vitaminas y Suplementos', 'image_url' => "$vit/multivitaminico.png", 'composition' => 'Vitaminas A, B, C, D, E y minerales', 'price' => 25.00, 'stock_quantity' => 200, 'requires_prescription' => false, 'dosage' => '1 tableta al día', 'description' => 'Multivitamínico completo para mejorar la energía y el bienestar general.'],
            ['name' => 'Omega 3 1000mg', 'sku' => 'OMG-3', 'cat' => 'Vitaminas y Suplementos', 'image_url' => "$vit/omega-3.png", 'composition' => 'Aceite de pescado 1000mg (EPA+DHA)', 'price' => 30.00, 'stock_quantity' => 180, 'requires_prescription' => false, 'dosage' => '1 cápsula al día con comida', 'description' => 'Contribuye al cuidado del corazón, memoria y salud cardiovascular.'],
            ['name' => 'Zinc 25mg', 'sku' => 'ZIN-25', 'cat' => 'Vitaminas y Suplementos', 'image_url' => "$vit/zinc.png", 'composition' => 'Gluconato de zinc 25mg', 'price' => 18.00, 'stock_quantity' => 220, 'requires_prescription' => false, 'dosage' => '1 tableta al día', 'description' => 'Suplemento de zinc para el sistema inmune y la salud celular.'],
            ['name' => 'Hierro + Ácido Fólico', 'sku' => 'HIE-FOL', 'cat' => 'Vitaminas y Suplementos', 'image_url' => "$vit/hierro.png", 'composition' => 'Sulfato ferroso 300mg + Ácido fólico 400mcg', 'price' => 15.00, 'stock_quantity' => 200, 'requires_prescription' => false, 'dosage' => '1 tableta al día', 'description' => 'Previene y trata la anemia ferropénica. Esencial en el embarazo.'],
            ['name' => 'Magnesio 400mg', 'sku' => 'MAG-400', 'cat' => 'Vitaminas y Suplementos', 'image_url' => "$vit/magnecio.png", 'composition' => 'Óxido de magnesio 400mg', 'price' => 22.00, 'stock_quantity' => 150, 'requires_prescription' => false, 'dosage' => '1 tableta al día', 'description' => 'Contribuye al funcionamiento muscular y nervioso normal.'],
            ['name' => 'Proteína Whey 1kg', 'sku' => 'PRO-WHEY', 'cat' => 'Vitaminas y Suplementos', 'image_url' => "$vit/proteina.png", 'composition' => 'Proteína de suero de leche', 'price' => 120.00, 'stock_quantity' => 60, 'requires_prescription' => false, 'dosage' => '1 scoop (30g) después del ejercicio', 'description' => 'Proteína de alta calidad para el desarrollo y recuperación muscular.'],
            ['name' => 'Colágeno Hidrolizado', 'sku' => 'COL-HID', 'cat' => 'Vitaminas y Suplementos', 'image_url' => "$vit/colageno.png", 'composition' => 'Colágeno hidrolizado 10g', 'price' => 45.00, 'stock_quantity' => 100, 'requires_prescription' => false, 'dosage' => '1 sobre al día disuelto en agua', 'description' => 'Mejora la piel, articulaciones y huesos.'],

            // Antihipertensivos
            ['name' => 'Enalapril 10mg', 'sku' => 'ENA-10', 'cat' => 'Antihipertensivos', 'image_url' => "$med/paracetamol.png", 'composition' => 'Enalapril maleato 10mg', 'price' => 12.00, 'stock_quantity' => 100, 'requires_prescription' => true, 'dosage' => '1 tableta al día en ayunas', 'description' => 'IECA para hipertensión arterial e insuficiencia cardíaca.'],
            ['name' => 'Losartán 50mg', 'sku' => 'LOS-50', 'cat' => 'Antihipertensivos', 'image_url' => "$med/ibuprofeno.png", 'composition' => 'Losartán potásico 50mg', 'price' => 18.50, 'stock_quantity' => 80, 'requires_prescription' => true, 'dosage' => '1 tableta al día', 'description' => 'ARA II para hipertensión y protección renal.'],

            // Antidiabéticos
            ['name' => 'Metformina 850mg', 'sku' => 'MET-850', 'cat' => 'Antidiabéticos', 'image_url' => "$med/ibuprofeno.png", 'composition' => 'Metformina HCl 850mg', 'price' => 14.00, 'stock_quantity' => 120, 'requires_prescription' => true, 'dosage' => '1 tableta con las principales comidas', 'description' => 'Antidiabético oral de primera línea para DM2.'],

            // Cuidado Personal
            ['name' => 'Shampoo Uso Diario', 'sku' => 'SHAM-01', 'cat' => 'Cuidado Personal', 'image_url' => "$cp/shampoo.jpg", 'composition' => 'Lauril sulfato de sodio, extractos naturales', 'price' => 15.00, 'stock_quantity' => 200, 'requires_prescription' => false, 'dosage' => 'Aplicar sobre cabello húmedo, masajear y enjuagar', 'description' => 'Shampoo para limpiar y cuidar el cabello, manteniéndolo fresco y saludable.'],
            ['name' => 'Acondicionador Capilar', 'sku' => 'ACON-01', 'cat' => 'Cuidado Personal', 'image_url' => "$cp/acondicionador.jpg", 'composition' => 'Aceite de argán, queratina', 'price' => 16.00, 'stock_quantity' => 180, 'requires_prescription' => false, 'dosage' => 'Aplicar después del shampoo, dejar actuar 3 min y enjuagar', 'description' => 'Hidrata y suaviza el cabello, facilita el peinado y reduce el frizz.'],
            ['name' => 'Jabón Corporal', 'sku' => 'JAB-01', 'cat' => 'Cuidado Personal', 'image_url' => "$cp/jabon-corporal.jpg", 'composition' => 'Glicerina, extracto de sábila', 'price' => 4.00, 'stock_quantity' => 300, 'requires_prescription' => false, 'dosage' => 'Usar en la ducha con agua tibia', 'description' => 'Jabón de uso diario que limpia la piel brindando frescura y suavidad.'],
            ['name' => 'Desodorante 48h', 'sku' => 'DES-01', 'cat' => 'Cuidado Personal', 'image_url' => "$cp/desodorante.jpg", 'composition' => 'Triclosán, sales de aluminio', 'price' => 12.00, 'stock_quantity' => 250, 'requires_prescription' => false, 'dosage' => 'Aplicar en axilas limpias y secas', 'description' => 'Controla el mal olor y mantiene frescura durante 48 horas.'],
            ['name' => 'Pasta Dental Flúor', 'sku' => 'PAS-01', 'cat' => 'Cuidado Personal', 'image_url' => "$cp/pasta-dental.jpg", 'composition' => 'Fluoruro de sodio 1450ppm', 'price' => 8.00, 'stock_quantity' => 400, 'requires_prescription' => false, 'dosage' => 'Cepillar 2-3 veces al día durante 2 minutos', 'description' => 'Limpia los dientes, protege contra caries y mantiene el aliento fresco.'],
            ['name' => 'Enjuague Bucal Antiséptico', 'sku' => 'ENJ-01', 'cat' => 'Cuidado Personal', 'image_url' => "$cp/enjuague-bucal.jpg", 'composition' => 'Clorhexidina 0.12%', 'price' => 14.00, 'stock_quantity' => 200, 'requires_prescription' => false, 'dosage' => 'Usar 15mL durante 30 segundos, sin tragar', 'description' => 'Combate bacterias, refresca el aliento y protege las encías.'],
            ['name' => 'Crema Hidratante Corporal', 'sku' => 'CRHI-01', 'cat' => 'Cuidado Personal', 'image_url' => "$cp/crema-hidratante.jpg", 'composition' => 'Manteca de karité, vitamina E', 'price' => 18.00, 'stock_quantity' => 160, 'requires_prescription' => false, 'dosage' => 'Aplicar sobre piel limpia y seca', 'description' => 'Hidrata y protege la piel, manteniéndola suave y saludable.'],
            ['name' => 'Cepillo Dental Suave', 'sku' => 'CEP-01', 'cat' => 'Cuidado Personal', 'image_url' => "$cp/cepillo-dental.jpg", 'composition' => 'Plástico ABS, cerdas de nylon', 'price' => 5.00, 'stock_quantity' => 500, 'requires_prescription' => false, 'dosage' => 'Cambiar cada 3 meses', 'description' => 'Cepillo de cerdas suaves para limpieza efectiva de dientes y encías.'],

            // Bebés
            ['name' => 'Pañales Talla M (x20)', 'sku' => 'PAN-M20', 'cat' => 'Bebés y Maternidad', 'image_url' => "$beb/panal.webp", 'composition' => 'Polímero absorbente, cobertura exterior suave', 'price' => 60.00, 'stock_quantity' => 120, 'requires_prescription' => false, 'dosage' => 'Cambiar cada 4-6 horas', 'description' => 'Pañales con alta absorción para comodidad y protección del bebé durante el día y la noche.'],
            ['name' => 'Toallitas Húmedas Bebé (x80)', 'sku' => 'TOA-80', 'cat' => 'Bebés y Maternidad', 'image_url' => "$beb/toallitas-humedas.jpg", 'composition' => 'Agua purificada, aloe vera', 'price' => 9.00, 'stock_quantity' => 200, 'requires_prescription' => false, 'dosage' => 'Usar para limpiar delicadamente la piel del bebé', 'description' => 'Toallitas suaves e hipoalergénicas para la piel sensible del bebé.'],
            ['name' => 'Fórmula Infantil Etapa 1', 'sku' => 'FOR-E1', 'cat' => 'Bebés y Maternidad', 'image_url' => "$beb/formula.jpg", 'composition' => 'Leche en polvo, DHA, ARA, hierro, vitaminas', 'price' => 45.00, 'stock_quantity' => 80, 'requires_prescription' => false, 'dosage' => '1 medida por cada 30mL de agua', 'description' => 'Fórmula nutricional para complementar el desarrollo del bebé de 0-6 meses.'],
            ['name' => 'Talco para Bebé', 'sku' => 'TAL-BB', 'cat' => 'Bebés y Maternidad', 'image_url' => "$beb/talco.jpg", 'composition' => 'Talco, óxido de zinc', 'price' => 10.00, 'stock_quantity' => 150, 'requires_prescription' => false, 'dosage' => 'Aplicar sobre piel limpia y seca del bebé', 'description' => 'Mantiene la piel del bebé seca y protegida contra irritaciones.'],
            ['name' => 'Biberón 250mL Anticólico', 'sku' => 'BIB-AC', 'cat' => 'Bebés y Maternidad', 'image_url' => "$beb/biberones.jpg", 'composition' => 'Polipropileno libre de BPA', 'price' => 20.00, 'stock_quantity' => 100, 'requires_prescription' => false, 'dosage' => 'Limpiar y esterilizar antes de cada uso', 'description' => 'Biberón con sistema anticólico para alimentación cómoda y segura del bebé.'],
            ['name' => 'Shampoo Bebé Suave', 'sku' => 'SHAM-BB', 'cat' => 'Bebés y Maternidad', 'image_url' => "$beb/shampoo-para-bebe.jpg", 'composition' => 'Agentes limpiadores suaves, sin lágrimas', 'price' => 14.00, 'stock_quantity' => 130, 'requires_prescription' => false, 'dosage' => 'Aplicar suavemente, evitar contacto con ojos', 'description' => 'Shampoo hipoalergénico formulado para el cabello y cuero cabelludo sensible del bebé.'],
            ['name' => 'Crema Antipañalitis Desitin', 'sku' => 'DES-BB', 'cat' => 'Bebés y Maternidad', 'image_url' => "$beb/crema-desitin.jpg", 'composition' => 'Óxido de zinc 40%, vaselina', 'price' => 16.00, 'stock_quantity' => 120, 'requires_prescription' => false, 'dosage' => 'Aplicar en cada cambio de pañal', 'description' => 'Previene y alivia las irritaciones causadas por el uso del pañal.'],
        ];

        $categoryMap = Category::pluck('id', 'name');

        foreach ($products as $productData) {
            $catName = $productData['cat'];
            unset($productData['cat']);

            Product::create([
                ...$productData,
                'category_id' => $categoryMap[$catName],
                'rating'      => round(mt_rand(35, 50) / 10, 1),
            ]);
        }

        $this->command->info('✅ ' . count($products) . ' productos de prueba creados.');
    }
}
