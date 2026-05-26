<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrador Punto Saludable',
            'email' => 'admin@puntosaludable.test',
            'role' => 'admin',
            'password' => 'password',
        ]);

        User::create([
            'name' => 'Vendedora Punto Saludable',
            'email' => 'vendedor@puntosaludable.test',
            'role' => 'vendedor',
            'password' => 'password',
        ]);

        User::create([
            'name' => 'Comprador Demo',
            'email' => 'comprador@puntosaludable.test',
            'role' => 'comprador',
            'password' => 'password',
        ]);

        $products = [
            [
                'name' => 'Ensalada de frutas',
                'category' => 'Fruta',
                'description' => 'Porcion fresca con banano, fresa, papaya y granola.',
                'price' => 6500,
                'stock' => 24,
                'image_url' => 'https://images.unsplash.com/photo-1490474418585-ba9bad8fd0ea?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Jugo natural',
                'category' => 'Bebida',
                'description' => 'Jugo del dia preparado sin conservantes.',
                'price' => 4000,
                'stock' => 36,
                'image_url' => 'https://images.unsplash.com/photo-1622597467836-f3285f2131b8?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Parfait con yogurt',
                'category' => 'Desayuno',
                'description' => 'Yogurt, fruta picada, cereal y miel.',
                'price' => 7200,
                'stock' => 18,
                'image_url' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Wrap integral',
                'category' => 'Desayuno',
                'description' => 'Tortilla integral con pollo, vegetales y salsa suave.',
                'price' => 8500,
                'stock' => 15,
                'image_url' => 'https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Cereal con leche',
                'category' => 'Cereal',
                'description' => 'Cereal crocante servido con leche fria.',
                'price' => 5000,
                'stock' => 20,
                'image_url' => 'https://images.unsplash.com/photo-1521483451569-e33803c0330c?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'name' => 'Botella de agua',
                'category' => 'Bebida',
                'description' => 'Agua fria para acompanhar el descanso.',
                'price' => 2500,
                'stock' => 50,
                'image_url' => 'https://images.unsplash.com/photo-1616118132534-381148898bb4?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
