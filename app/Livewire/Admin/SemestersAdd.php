<?php

namespace App\Livewire\Admin;

use App\Models\Semester;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class SemestersAdd extends Component
{
    #[Validate('required')]
    public string $titleDE = '';

    #[Validate('required')]
    public string $titleEN = '';

    public function render(): View
    {
        return view('livewire.admin.semesters-add');
    }

    public function save(): void
    {
        $this->validate();

        Semester::create([
            'title_de' => $this->titleDE,
            'title_en' => $this->titleEN,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.semesterAdded'));
        $this->redirect('/admin/semesters', navigate: true);
    }
}
