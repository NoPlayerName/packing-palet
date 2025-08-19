<?php

namespace App\Actions\Menu;

use App\Models\Menus\Menus;
use Lorisleiva\Actions\Concerns\AsAction;

class MenuManagement
{
    use AsAction;

    public function handle()
    {
        return $this->getMenuItems();
    }
    private function getMenuItems()
    {
        $menu = Menus::with('children')->get();
        return $menu;
    }
}
