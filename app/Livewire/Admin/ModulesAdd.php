<?php

namespace App\Livewire\Admin;

use App\Models\Faculty;
use App\Models\Module;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ModulesAdd extends Component
{
    public string $title = "";
    public $faculty;

    protected function rules()
    {
        return [
            'title' => [
                'required',
                Rule::unique('modules'), 
            ],
            'faculty' => 'required',
        ];
    }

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
