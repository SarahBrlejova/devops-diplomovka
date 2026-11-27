<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class CategorySeeder extends Seeder
{
    /**
     * Stiahne kategórie z Open Trivia DB a uloží ich do tabuľky categories.
     * ID kategórie je rovnaké ako v Open Trivia DB, aby sa podľa neho dali stiahnuť otázky.
     */
    public function run(): void
    {
        $response = Http::get('https://opentdb.com/api_category.php');

        foreach ($response->json('trivia_categories') as $c) {
            Category::updateOrCreate(['id' => $c['id']], ['name' => $c['name']]);
        }
    }
}
