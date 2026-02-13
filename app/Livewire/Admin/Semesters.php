<?php

namespace App\Livewire\Admin;

use App\Models\Semester;
use Livewire\Component;
use Livewire\WithPagination;

class Semesters extends Component
{
    use WithPagination;
    
    public function render()
    {
        $semesters = Semester::orderBy('id', 'desc')->paginate(10);
        return view('livewire.admin.semesters', [
            'semesters' => $semesters,
        ]);
    }
}
