<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'papelaria' => 'Papelaria',
            'presentes' => 'Presentes',
            'festas' => 'Festas',
            'especiais' => 'Especiais',
        ];

        foreach ($categories as $slug => $name) {
            Category::firstOrCreate(
                ['slug' => $slug],
                [
                    'name' => $name,
                    'is_active' => true,
                ]
            );
        }

        $products = [
            [
                'category' => 'presentes',
                'name' => 'Caneca personalizada',
                'slug' => 'caneca-personalizada',
                'sku' => 'ATC-001',
                'description' => 'Do jeitinho que você imaginar.',
                'image' => 'images/products/caneca.svg',
            ],
            [
                'category' => 'papelaria',
                'name' => 'Caderno personalizado',
                'slug' => 'caderno-personalizado',
                'sku' => 'ATC-002',
                'description' => 'Criado especialmente para você.',
                'image' => 'images/products/caderno.svg',
            ],
            [
                'category' => 'festas',
                'name' => 'Lembrancinhas personalizadas',
                'slug' => 'lembrancinhas-personalizadas',
                'sku' => 'ATC-003',
                'description' => 'Para celebrar momentos únicos.',
                'image' => 'images/products/lembrancinhas.svg',
            ],
            [
                'category' => 'especiais',
                'name' => 'Kit personalizado',
                'slug' => 'kit-personalizado',
                'sku' => 'ATC-004',
                'description' => 'Uma surpresa cheia de carinho.',
                'image' => 'images/products/kit.svg',
            ],
        ];

        foreach ($products as $product) {
            $category = Category::where(
                'slug',
                $product['category']
            )->firstOrFail();

            unset($product['category']);

            Product::firstOrCreate(
                ['slug' => $product['slug']],
                array_merge($product, [
                    'category_id' => $category->id,
                    'price' => null,
                    'stock' => 0,
                    'made_to_order' => true,
                    'is_featured' => true,
                    'is_active' => true,
                ])
            );
        }
    }
}
