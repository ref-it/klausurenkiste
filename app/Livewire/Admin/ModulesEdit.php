<?php

namespace App\Livewire\Admin;

use App\Models\Faculty;
use App\Models\Module;
use Flux\Flux;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ModulesEdit extends Component
{
    #[Locked]
    public $id;

    public string $title;

    public $faculty;

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
    {
        $faculties = Faculty::get();
        $module = Module::where('id', $this->id)->first();
        $this->title = $module->title;
        $this->faculty = $module->faculty;

        return view('livewire.admin.modules-edit', [
            'faculties' => $faculties,
        ]);
    }

    public function save()
    {
        Module::where('id', $this->id)->update([
            'title' => $this->title,
            'faculty' => $this->faculty,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/admin/modules', navigate: true);
    }
}
