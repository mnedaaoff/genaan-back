<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PlantSeeder extends Seeder
{
    private array $plants = [
        [
            'name'            => 'Aloe Vera',
            'scientific_name' => 'Aloe barbadensis miller',
            'description'     => 'A succulent plant species that has been used throughout history as a medicinal plant. Known for its soothing gel, air-purifying abilities, and ease of care. Perfect for sunny windowsills.',
            'price'           => 149.00,
            'type'            => 'plant',
            'file'            => 'Aloe Vera.jpg',
            'care'            => ['watering_days' => 14, 'light_level' => 'high', 'humidity_level' => 'low'],
        ],
        [
            'name'            => 'Fiddle Leaf Fig',
            'scientific_name' => 'Ficus lyrata',
            'description'     => 'A stunning tropical plant with large, glossy, violin-shaped leaves. A dramatic statement plant that has become one of the most popular indoor plants for modern interiors.',
            'price'           => 399.00,
            'type'            => 'plant',
            'file'            => 'Fiddle Leaf Fig.jfif',
            'care'            => ['watering_days' => 7, 'light_level' => 'high', 'humidity_level' => 'medium'],
        ],
        [
            'name'            => 'Monstera',
            'scientific_name' => 'Monstera deliciosa',
            'description'     => 'The Swiss Cheese Plant is beloved for its unique perforated leaves. A fast-growing tropical plant that brings a lush, jungle feel to your home. Easy to care for, great for beginners.',
            'price'           => 289.00,
            'type'            => 'plant',
            'file'            => 'Monstera.avif',
            'care'            => ['watering_days' => 7, 'light_level' => 'medium', 'humidity_level' => 'high'],
        ],
        [
            'name'            => 'Peace Lily',
            'scientific_name' => 'Spathiphyllum wallisii',
            'description'     => 'One of the most popular indoor plants, renowned for its elegant white blooms and exceptional air-purifying properties. Thrives in low light conditions — ideal for offices and bedrooms.',
            'price'           => 199.00,
            'type'            => 'plant',
            'file'            => 'Peace Lily.jfif',
            'care'            => ['watering_days' => 5, 'light_level' => 'low', 'humidity_level' => 'high'],
        ],
        [
            'name'            => 'Rubber Plant',
            'scientific_name' => 'Ficus elastica',
            'description'     => 'With its striking, deep burgundy-green leaves, the Rubber Plant is a bold statement piece. One of the easiest large indoor trees to grow — tolerates low light and irregular watering.',
            'price'           => 329.00,
            'type'            => 'plant',
            'file'            => 'Rubber Plant.webp',
            'care'            => ['watering_days' => 10, 'light_level' => 'medium', 'humidity_level' => 'medium'],
        ],
        [
            'name'            => 'Snake Plant',
            'scientific_name' => 'Sansevieria trifasciata',
            'description'     => 'Also known as Mother-in-Law\'s Tongue, the Snake Plant is nearly indestructible. Perfect for beginners, it purifies air at night and thrives in almost any light condition.',
            'price'           => 179.00,
            'type'            => 'plant',
            'file'            => 'Snake Plant.webp',
            'care'            => ['watering_days' => 14, 'light_level' => 'low', 'humidity_level' => 'low'],
        ],
        [
            'name'            => 'Spider Plant',
            'scientific_name' => 'Chlorophytum comosum',
            'description'     => 'One of the most adaptable houseplants and the easiest to grow. Spider Plants produce charming little "spiderettes" and are excellent air purifiers. Safe for pets and kids.',
            'price'           => 129.00,
            'type'            => 'plant',
            'file'            => 'Spider Plant.jfif',
            'care'            => ['watering_days' => 7, 'light_level' => 'medium', 'humidity_level' => 'medium'],
        ],
    ];

    public function run(): void
    {
        // Create plant category if it doesn't exist
        $categoryId = DB::table('categories')->insertGetId([
            'name'      => 'Plants',
            'parent_id' => null,
        ]);

        $plantsFolder = base_path('../../plants');

        foreach ($this->plants as $plantData) {
            $slug = Str::slug($plantData['name']);

            // Skip if already exists
            if (DB::table('products')->where('slug', $slug)->exists()) {
                continue;
            }

            $productId = DB::table('products')->insertGetId([
                'category_id'    => $categoryId,
                'name'           => $plantData['name'],
                'slug'           => $slug,
                'scientific_name'=> $plantData['scientific_name'],
                'description'    => $plantData['description'],
                'price'          => $plantData['price'],
                'type'           => $plantData['type'],
                'is_active'      => true,
                'rating_avg'     => round(mt_rand(38, 50) / 10, 1),
                'created_at'     => now(),
                'updated_at'     => now(),
            ]);

            // Copy image to storage
            $sourceFile = $plantsFolder . DIRECTORY_SEPARATOR . $plantData['file'];
            $imageUrl   = null;

            if (file_exists($sourceFile)) {
                $ext      = pathinfo($plantData['file'], PATHINFO_EXTENSION);
                $destName = 'products/' . $slug . '.' . $ext;
                Storage::disk('public')->put($destName, file_get_contents($sourceFile));
                $imageUrl = Storage::url($destName);
            } else {
                // Fallback: use a placeholder
                $imageUrl = 'https://ui-avatars.com/api/?name=' . urlencode($plantData['name']) . '&size=400&background=17583a&color=fff';
            }

            DB::table('product_images')->insert([
                'product_id'  => $productId,
                'url'         => $imageUrl,
                'is_primary'  => true,
                'sort_order'  => 0,
            ]);

            // Add plant care data
            DB::table('plant_care')->insert([
                'product_id'     => $productId,
                'watering_days'  => $plantData['care']['watering_days'],
                'light_level'    => $plantData['care']['light_level'],
                'humidity_level' => $plantData['care']['humidity_level'],
                'notes'          => null,
            ]);

            // Add inventory
            DB::table('inventory')->insert([
                'product_id' => $productId,
                'variant_id' => null,
                'quantity'   => mt_rand(15, 100),
                'reserved'   => 0,
            ]);
        }

        $this->command->info('✅ Plants seeded successfully.');
    }
}
