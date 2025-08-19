<?php

namespace Database\Seeders;

use App\Models\Menus\Menus;
use App\Models\User\UserMenus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Menus::insert([
            [
                'name' => 'Dashboard',
                'icon' => 'ri-dashboard-line',
                'route_name' => 'home',
                'parent_id' => null,
                'created_by' => 'MRU',
                'updated_by' => 'MRU',
            ],
            [
                'name' => 'Users',
                'icon' => 'ri-user-line',
                'route_name' => 'users',
                'parent_id' => null,
                'created_by' => 'MRU',
                'updated_by' => 'MRU',
            ],
            [
                'name' => 'Add User',
                'icon' => 'ri-user-line',
                'route_name' => 'home',
                'parent_id' => 2,
                'created_by' => 'MRU',
                'updated_by' => 'MRU',
            ],
            [
                'name' => 'Menu Management',
                'icon' => ' ri-menu-add-line',
                'route_name' => 'menu.management',
                'parent_id' => null,
                'created_by' => 'MRU',
                'updated_by' => 'MRU',
            ],
        ]);

        UserMenus::insert([
            [
                'user_id' => 1, // Assuming the admin user has ID 1
                'menu_id' => 1, // Dashboard menu ID
                'created_by' => 'MRU',
                'updated_by' => 'MRU',
            ],
            [
                'user_id' => 1, // Assuming the admin user has ID 1
                'menu_id' => 2, // Users menu ID
                'created_by' => 'MRU',
                'updated_by' => 'MRU',
            ],
            [
                'user_id' => 1, // Assuming the admin user has ID 1
                'menu_id' => 3, // Users menu ID
                'created_by' => 'MRU',
                'updated_by' => 'MRU',
            ],
            [
                'user_id' => 1, // Assuming the admin user has ID 1
                'menu_id' => 4, // Users menu ID
                'created_by' => 'MRU',
                'updated_by' => 'MRU',
            ],
        ]);
    }
}
