<?php

namespace App\Livewire\Admin;

use App\Models\Faculty;
use App\Models\Module;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class ModulesEdit extends Component
{
    #[Locked]
    public int $id;

    public string $title;

    public int|string|null $faculty = null;

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function render(): View
    {
        $faculties = Faculty::get();
        $module = Module::findOrFail($this->id);
        $this->title = $module->title;
        $this->faculty = $module->faculty;

        return view('livewire.admin.modules-edit', [
            'faculties' => $faculties,
        ]);
    }

    public function save(): void
    {
        Module::where('id', $this->id)->update([
            'title' => $this->title,
            'faculty' => $this->faculty,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/admin/modules', navigate: true);
    }
}
