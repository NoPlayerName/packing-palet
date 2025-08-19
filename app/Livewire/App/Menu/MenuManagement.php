<?php

namespace App\Livewire\App\Menu;

use App\Actions\Menu\MenuManagement as MenuMenuManagement;
use Livewire\Component;

class MenuManagement extends Component
{
    public $menu;

    public function mount()
    {
        $this->menu = MenuMenuManagement::run();
    }

    public function render()
    {
        return view('livewire.app.menu.menu-management');
    }
}
