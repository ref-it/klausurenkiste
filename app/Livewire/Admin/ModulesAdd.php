<?php

namespace App\Livewire\Admin;

use App\Models\Faculty;
use App\Models\Module;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Validation\Rule;
use Livewire\Component;

class ModulesAdd extends Component
{
    public string $title = '';

    public int|string|null $faculty = null;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'title' => [
                'required',
                Rule::unique('modules'),
            ],
            'faculty' => 'required',
        ];
    }

    public function render(): View
    {
        $faculties = Faculty::get();

        return view('livewire.admin.modules-add', [
            'faculties' => $faculties,
        ]);
    }

    public function save(): void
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
