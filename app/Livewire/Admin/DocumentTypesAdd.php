<?php

namespace App\Livewire\Admin;

use App\Models\DocumentType;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Validate;
use Livewire\Component;

class DocumentTypesAdd extends Component
{
    #[Validate('required')]
    public string $titleDE = '';

    #[Validate('required')]
    public string $titleEN = '';

    #[Validate('required')]
    public float $defaultCredits = 1;

    public function render(): View
    {
        return view('livewire.admin.document-types-add');
    }

    public function save(): void
    {
        DocumentType::create([
            'title_de' => $this->titleDE,
            'title_en' => $this->titleEN,
            'default_credits' => $this->defaultCredits,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.doctypeAdded'));
        $this->redirect('/admin/document-types', navigate: true);
    }
}
