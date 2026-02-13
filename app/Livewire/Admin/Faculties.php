<?php

namespace App\Livewire\Admin;

use App\Models\Faculty;
use Livewire\Component;
use Livewire\WithPagination;

class Faculties extends Component
{
    use WithPagination;
    
    public function render()
    {
        $faculties = Faculty::orderBy('title_de')->paginate(10);
        return view('livewire.admin.faculties', [
            'faculties' => $faculties,
        ]);
    }
}
