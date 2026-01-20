<?php

namespace App\Livewire;

use Livewire\Component;
use WireElements\Modal\ModalComponent;

class IdeaCreation extends ModalComponent
{
    public function render()
    {
        return view('livewire.idea-creation');
    }
}
