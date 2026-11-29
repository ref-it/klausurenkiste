<?php

namespace App\Livewire\Admin;

use App\Models\DocumentType;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class DocumentTypesEdit extends Component
{
    #[Locked]
    public int $id;

    public string $titleDE;

    public string $titleEN;

    public float $defaultCredits;

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function render(): View
    {
        $doctype = DocumentType::findOrFail($this->id);
        $this->titleDE = $doctype->title_de;
        $this->titleEN = $doctype->title_en;
        $this->defaultCredits = $doctype->default_credits;

        return view('livewire.admin.document-types-edit');
    }

    public function save(): void
    {
        DocumentType::where('id', $this->id)->update([
            'title_de' => $this->titleDE,
            'title_en' => $this->titleEN,
            'default_credits' => $this->defaultCredits,
        ]);

        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/admin/document-types', navigate: true);
    }
}
