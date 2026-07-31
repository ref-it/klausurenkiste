<?php

namespace App\Livewire\Admin;

use App\Models\DocumentType;
use Flux\Flux;
use Livewire\Component;

class DocumentTypesEdit extends Component
{
    #[Locked]
    public $id;

    public string $titleDE;

    public string $titleEN;

    public float $defaultCredits;

    public function mount($id)
    {
        $this->id = $id;
    }

    public function render()
    {
        $doctype = DocumentType::where('id', $this->id)->first();
        $this->titleDE = $doctype->title_de;
        $this->titleEN = $doctype->title_en;
        $this->defaultCredits = $doctype->default_credits;

        return view('livewire.admin.document-types-edit');
    }

    public function save()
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
