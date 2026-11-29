<?php

namespace App\Livewire\Admin;

use App\Models\Semester;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Semesters extends Component
{
    use WithPagination;

    public function render(): View
    {
        $semesters = Semester::orderBy('id', 'desc')->paginate(10);

        return view('livewire.admin.semesters', [
            'semesters' => $semesters,
        ]);
    }
}
