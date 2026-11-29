<?php

namespace App\Livewire\Admin;

use App\Models\Module;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class Modules extends Component
{
    use WithPagination;

    public function render(): View
    {
        $modules = Module::orderBy('modules.title')
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->select(
                'modules.id',
                'modules.title',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en'
            )
            ->paginate(10);

        return view('livewire.admin.modules', [
            'modules' => $modules,
        ]);
    }
}
