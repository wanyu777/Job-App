<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Tag;
use App\Models\Job;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tags = Tag::factory(3)->create();

        // query to create jobs with associated tags
        // Two queries to ensure that half of them have featured set to false while the others have featured set to true. This could also be achieved with the help of a sequence.

        Job::factory(10)->hasAttached($tags)->create(['featured' => false, 'schedule' => 'Full Time']);
        Job::factory(10)->hasAttached($tags)->create(['featured' => true, 'schedule' => 'Part Time']);
    }
}
