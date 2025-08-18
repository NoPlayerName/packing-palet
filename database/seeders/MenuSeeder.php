<?php

namespace Database\Seeders;

use App\Models\Menus\Menus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {

        Menus::insert([[
            'name' => 'Dashboard',
            'icon' => 'ri-dashboard-line',
            'route_name' => 'home',
            'parent_id' => null,
            'created_by' => 'MRU',
            'updated_by' => 'MRU',
        ], [
            'name' => 'Users',
            'icon' => 'ri-user-line',
            'route_name' => 'users',
            'parent_id' => null,
            'created_by' => 'MRU',
            'updated_by' => 'MRU',
        ],] );

    }
}
