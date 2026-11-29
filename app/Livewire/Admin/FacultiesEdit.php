<?php

namespace App\Livewire\Admin;

use App\Models\Faculty;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class FacultiesEdit extends Component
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
        $faculty = Faculty::findOrFail($this->id);
        $this->titleDE = $faculty->title_de;
        $this->titleEN = $faculty->title_en;

        return view('livewire.admin.faculties-edit');
    }

    public function save(): void
    {
        Faculty::where('id', $this->id)->update([
            'title_de' => $this->titleDE,
            'title_en' => $this->titleEN,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/admin/faculties', navigate: true);
    }
}
