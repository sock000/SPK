<?php

namespace App\Livewire;

use Livewire\Component;

class Formkriteria extends Component
{
    public $showAddKriteria = false;

    public function openAddKriteria()
    {
        $this->showAddKriteria = true;
    }

    public function closeAddKriteria()
    {
        $this->showAddKriteria = false;
    }

    public function render()
    {
        return view('livewire.spk');
    }
}
