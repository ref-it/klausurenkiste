<?php

namespace App\Livewire\Admin;

use App\Models\Faculty;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class FacultiesAdd extends Component
{
    #[Validate('required')]
    public string $titleDE = '';

    #[Validate('required')]
    public string $titleEN = '';

    public function render(): View
    {
        return view('livewire.admin.faculties-add');
    }

    public function save(): void
    {
        $this->validate();

        Faculty::create([
            'title_de' => $this->titleDE,
            'title_en' => $this->titleEN,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.facultyAdded'));
        $this->redirect('/admin/faculties', navigate: true);
    }
}
