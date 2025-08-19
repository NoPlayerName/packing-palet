<?php

namespace App\Actions\Menu;

use Lorisleiva\Actions\Concerns\AsAction;
use function Pest\Laravel\get;

class Menu
{
    use AsAction;

    public function handle()
    {
        return $this->getMenu();
    }

    private function getMenu()
    {

        $menus = auth()->user()->menus()
            ->whereNull('parent_id')
            ->with('children')
            ->get();

        return $menus;
    }
}
