<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $categories = ['Drama', 'Fantastik', 'Komediya', 'Triller', 'Horror', 'Romantik'];
        foreach($categories as $cat) {
            Category::create(['name' => $cat]);
        }
    }
}
