<?php

namespace App\Livewire\Admin;

use App\Models\Semester;
use Flux\Flux;
use Livewire\Attributes\Locked;
use Livewire\Component;

class SemestersEdit extends Component
{
    #[Locked]
    public $id;

    public string $titleDE = '';

    public string $titleEN = '';

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
    {
        $semester = Semester::where('id', $this->id)->first();
        $this->titleDE = $semester->title_de;
        $this->titleEN = $semester->title_en;

        return view('livewire.admin.semesters-edit');
    }

    public function save()
    {
        Semester::where('id', $this->id)->update([
            'title_de' => $this->titleDE,
            'title_en' => $this->titleEN,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/admin/semesters', navigate: true);
    }
}
