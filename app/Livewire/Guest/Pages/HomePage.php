<?php

namespace App\Livewire\Guest\Pages;

use App\Models\Document;
use Livewire\Component;

class HomePage extends Component
{
    public function render()
    {
        return view('livewire.guest.pages.home-page')->layout('layouts.guest');
    }
}
