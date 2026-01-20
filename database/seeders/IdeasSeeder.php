<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use App\Models\Idea;

class IdeasSeeder extends Seeder
{
    public function run(): void
    {
        $tags = ['work', 'life', 'product', 'learning', 'health', 'finance', 'random', null];

        $ideas = collect(range(1, 20))->map(function ($i) use ($tags) {
            $baseDate = Carbon::today()->subDays(20);

            return [
                'user_id' => 1,
                'title' => "Idea #{$i}: " . fake()->sentence(5),
                'date' => $baseDate->copy()->addDays($i)->toDateString(),
                'tag' => $tags[array_rand($tags)],
                'idea' => fake()->paragraphs(2, true),
                'blockers' => fake()->boolean(35) ? fake()->sentence() : null,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        })->all();

        Idea::insert($ideas);
    }
}
