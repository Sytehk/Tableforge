<?php

namespace Modules\GiftCard\Database\Seeders;

use App\Tableforge;
use Illuminate\Database\Seeder;

class GiftCardDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Tableforge::seedDemoData()) {
            $this->call([
                GiftCardBatchSeeder::class,
                GiftCardSeeder::class,
                GiftCardTransactionSeeder::class,
            ]);
        }
    }
}
