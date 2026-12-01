<?php

namespace Database\Seeders;

use App\Models\ProcessStage;
use Illuminate\Database\Seeder;

class ProcessStageSeeder extends Seeder
{
    public function run(): void
    {
        $stages = [
            ['name' => 'For Filing', 'sort_order' => 1],
            ['name' => 'For Transmittal', 'sort_order' => 2],
            ['name' => 'For Scanning', 'sort_order' => 3],
            ['name' => 'Transmitted', 'sort_order' => 4],
        ];

        foreach ($stages as $stage) {
            ProcessStage::updateOrCreate(
                ['name' => $stage['name']],
                ['sort_order' => $stage['sort_order']]
            );
        }
    }
}