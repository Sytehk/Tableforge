<?php

namespace Modules\Option\Database\Seeders;

use App\Tableforge;
use Illuminate\Database\Seeder;

class OptionDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Tableforge::seedDemoData()) {
            $this->call([
                OptionSeeder::class,
            ]);
        }
    }
}
