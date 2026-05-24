<?php

namespace Modules\Category\Database\Seeders;

use App\Tableforge;
use Illuminate\Database\Seeder;

class CategoryDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Tableforge::seedDemoData()) {
            $this->call([
                CategorySeeder::class,
            ]);
        }
    }
}
