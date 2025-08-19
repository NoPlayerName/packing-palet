<?php

namespace App\Livewire\Partials;

use App\Actions\Menu\Menu;
use Livewire\Component;

class Sidebar extends Component
{
    public $menus;

    public function mount()
    {
        $this->menus = Menu::run();
    }

    public function render()
    {
        return view('livewire.partials.sidebar');
    }
}
