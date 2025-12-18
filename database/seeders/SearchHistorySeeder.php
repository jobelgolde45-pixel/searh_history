<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SearchHistory;

class SearchHistorySeeder extends Seeder
{
    public function run(): void
    {
        $searches = [
            ['user_id' => 1, 'search_term' => 'my first search', 'context' => 'general'],
            ['user_id' => 1, 'search_term' => 'sample search', 'context' => 'general'],
            ['user_id' => 1, 'search_term' => 'test search data', 'context' => 'testing'],
            ['user_id' => 2, 'search_term' => 'example keyword', 'context' => 'demo'],
            ['user_id' => 2, 'search_term' => 'demo search', 'context' => 'demo'],
            ['user_id' => 3, 'search_term' => 'practice search', 'context' => 'practice'],
            ['user_id' => 3, 'search_term' => 'search history sample', 'context' => 'sample'],
            ['user_id' => 4, 'search_term' => 'basic search term', 'context' => 'general'],
            ['user_id' => 4, 'search_term' => 'testing api search', 'context' => 'testing'],
            ['user_id' => 5, 'search_term' => 'my search keyword', 'context' => 'general'],
        ];

        foreach ($searches as $search) {
            SearchHistory::create($search);
        }
    }
}
