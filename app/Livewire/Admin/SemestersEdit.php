<?php

namespace App\Livewire\Admin;

use App\Models\Semester;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class SemestersEdit extends Component
{
    #[Locked]
    public int $id;

    public string $titleDE = '';

    public string $titleEN = '';

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function render(): View
    {
        $semester = Semester::findOrFail($this->id);
        $this->titleDE = $semester->title_de;
        $this->titleEN = $semester->title_en;

        return view('livewire.admin.semesters-edit');
    }

    public function save(): void
    {
        Semester::where('id', $this->id)->update([
            'title_de' => $this->titleDE,
            'title_en' => $this->titleEN,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/admin/semesters', navigate: true);
    }
}
