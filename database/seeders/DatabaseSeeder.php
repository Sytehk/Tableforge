<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Nwidart\Modules\Facades\Module;

class DatabaseSeeder extends Seeder
{
    /**
     * Run each enabled module's seeder in module priority order, so settings,
     * currency and branch data exist before the modules that depend on them.
     */
    public function run(): void
    {
        foreach (Module::getOrdered() as $module) {
            $class = 'Modules\\'.$module->getName().'\\Database\\Seeders\\'.$module->getName().'DatabaseSeeder';

            if (class_exists($class)) {
                $this->call($class);
            }
        }
    }
}
