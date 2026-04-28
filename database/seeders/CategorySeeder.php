<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = ['Travail', 'Personnel', 'Urgent', 'Projet', 'Réunion'];
        
        foreach ($categories as $name) {
            Category::create(['name' => $name]);
        }
    }
}
