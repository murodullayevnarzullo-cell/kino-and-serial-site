<?php


namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Language;

class LanguageSeeder extends Seeder
{
    public function run()
    {
        $languages = ['O‘zbek', 'Rus', 'Ingliz', 'Koreys', 'Yapon', 'Fransuz'];
        foreach ($languages as $lang) {
            Language::create(['name' => $lang]);
        }
    }
}
