<?php

namespace Modules\User\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\User\Enums\DefaultRole;
use Modules\User\Enums\GenderType;
use Modules\User\Models\User;
use RuntimeException;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = config('user.admin');

        throw_if(
            blank($admin['email']) || blank($admin['password']),
            RuntimeException::class,
            'Set ADMIN_EMAIL and ADMIN_PASSWORD in .env before seeding.'
        );

        User::query()
            ->updateOrCreate(
                ['email' => $admin['email'], 'username' => $admin['username']],
                [
                    'name' => $admin['name'],
                    'password' => $admin['password'],
                    'gender' => GenderType::Male,
                    'is_active' => true,
                ])
            ->assignRole(DefaultRole::SuperAdmin);

        //        if (Tableforge::seedDemoData()) {
        //            User::factory()
        //                ->count(5)
        //                ->withRandomRole([
        //                    DefaultRole::SuperAdmin,
        //                    DefaultRole::Admin,
        //                ])
        //                ->create();
        //
        //            User::factory()
        //                ->count(30)
        //                ->withBranch()
        //                ->withRandomRole([
        //                    DefaultRole::AdminBranch,
        //                    DefaultRole::Manager,
        //                    DefaultRole::Cashier,
        //                    DefaultRole::Kitchen,
        //                    DefaultRole::Waiter,
        //                ])
        //                ->create();
        //        }
    }
}
