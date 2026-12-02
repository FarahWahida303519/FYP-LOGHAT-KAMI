<?php

namespace Database\Seeders;

use App\Models\DialectArea;
use App\Models\District;
use App\Models\VerifiedCorpus;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('geography') as $name => $districts) {
            $area = DialectArea::firstOrCreate(['area_name' => $name]);
            foreach ($districts as $district) {
                District::updateOrCreate(['district_name' => $district], ['area_id' => $area->area_id]);
            }
        }
        VerifiedCorpus::firstOrCreate(['corpus_id' => 1], ['last_updated' => now()]);
    }
}
