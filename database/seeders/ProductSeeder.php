<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $roti = Category::where('slug', 'roti')->first();
        $pastry = Category::where('slug', 'pastry')->first();
        $cake = Category::where('slug', 'cake')->first();

        $products = [
            [
                'category_id' => $roti?->id,
                'name' => 'Roti Coklat',
                'slug' => 'roti-coklat',
                'price' => 8000,
                'badge' => 'Best Seller',
                'description' => 'Roti manis bertekstur super lembut dengan isian cokelat lumer melimpah yang dibuat dari kakao pilihan. Cocok dinikmati hangat untuk sarapan atau teman minum kopi di sore hari.',
                'image' => 'images/products/roti-coklat.svg',
                'is_active' => true,
            ],
            [
                'category_id' => $pastry?->id,
                'name' => 'Croissant',
                'slug' => 'croissant',
                'price' => 12000,
                'badge' => 'Fresh Today',
                'description' => 'Croissant artisan berlapis-lapis dengan kulit luar renyah keemasan dan bagian dalam lembut beraroma mentega murni. Dipanggang setiap pagi agar selalu segar saat sampai di tangan Anda.',
                'image' => 'images/products/croissant.svg',
                'is_active' => true,
            ],
            [
                'category_id' => $roti?->id,
                'name' => 'Roti Keju',
                'slug' => 'roti-keju',
                'price' => 10000,
                'badge' => 'Favorit',
                'description' => 'Perpaduan roti susu yang empuk dengan taburan dan isian keju cheddar gurih melimpah. Gurih, lembut, dan selalu menjadi incaran pelanggan dari berbagai usia.',
                'image' => 'images/products/roti-keju.svg',
                'is_active' => true,
            ],
            [
                'category_id' => $pastry?->id,
                'name' => 'Cinnamon Roll',
                'slug' => 'cinnamon-roll',
                'price' => 13000,
                'badge' => 'Best Seller',
                'description' => 'Gulungan roti lembut dengan aroma kayu manis hangat dan gula palem, disempurnakan dengan glaze manis lembut di atasnya. Memberikan sensasi manis yang nyaman dan menenangkan.',
                'image' => 'images/products/cinnamon-roll.svg',
                'is_active' => true,
            ],
            [
                'category_id' => $cake?->id,
                'name' => 'Donat Coklat',
                'slug' => 'donat-coklat',
                'price' => 9000,
                'badge' => 'Fresh Today',
                'description' => 'Donat klasik empuk dan ringan dengan balutan cokelat glossy yang manis pas dan taburan meses renyah. Camilan manis favorit keluarga yang selalu fresh setiap hari.',
                'image' => 'images/products/donat-coklat.svg',
                'is_active' => true,
            ],
            [
                'category_id' => $roti?->id,
                'name' => 'Roti Gandum Madu',
                'slug' => 'roti-gandum-madu',
                'price' => 14000,
                'badge' => null,
                'description' => 'Roti tawar artisan berbahan tepung gandum utuh dan madu hutan alami. Kaya serat, bertekstur lembut, dan harum gandum panggang untuk gaya hidup sehat sehari-hari.',
                'image' => 'images/products/roti-gandum.svg',
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            if (!$product['category_id']) {
                continue;
            }

            Product::updateOrCreate(
                ['slug' => $product['slug']],
                $product
            );
        }
    }
}
