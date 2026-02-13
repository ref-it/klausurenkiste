<?php

namespace App\Livewire\Admin;

use App\Models\Faculty;
use App\Models\Module;
use Flux\Flux;
use Livewire\Attributes\Validate;
use Livewire\Component;

class ModulesAdd extends Component
{
    #[Validate('required')]
    public string $title = "";

    #[Validate('required')]
    public $faculty;

    public function render()
    {
        $faculties = Faculty::get();
        return view('livewire.admin.modules-add', [
            'faculties' => $faculties,
        ]);
    }

    public function save()
    {
        $this->validate();
        
        Module::create([
            'title' => $this->title,
            'faculty' => $this->faculty,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.moduleAdded'));
        $this->redirect('/admin/modules', navigate: true); 
    }
}
