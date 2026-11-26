<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Roti',
                'slug' => 'roti',
                'description' => 'Roti lembut panggang harian dengan isian klasik favorit keluarga Indonesia.',
            ],
            [
                'name' => 'Pastry',
                'slug' => 'pastry',
                'description' => 'Pastry berlapis mentega renyah dan harum yang dipanggang fresh setiap pagi.',
            ],
            [
                'name' => 'Cake',
                'slug' => 'cake',
                'description' => 'Kue dan camilan manis lembut untuk teman minum teh, kopi, atau perayaan hangat.',
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
