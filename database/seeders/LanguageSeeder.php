<?php

namespace Database\Seeders;

use App\Models\Language;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LanguageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $names = ['English', 'Spanish', 'French', 'German'];
        foreach ($names as $name) {
            Language::create([
                'language_name' => $name,
            ]);
        }
    }
}
