<?php

namespace Modules\Loyalty\Database\Seeders;

use App\Tableforge;
use Illuminate\Database\Seeder;

class LoyaltyDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        if (Tableforge::seedDemoData()) {
            $this->call([
                //                LoyaltyProgramSeeder::class,
                //                LoyaltyTierSeeder::class,
                //                LoyaltyCustomerSeeder::class,
                //                LoyaltyTransactionSeeder::class,
                //                LoyaltyPromotionSeeder::class
                LoyaltyDemoSeeder::class,
                LoyaltyRewardSeeder::class,
            ]);
        }
    }
}
