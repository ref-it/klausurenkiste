<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\EditedDocument;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class DocumentsCheckChanges extends Component
{
    public int $id;

    public function mount(int $id): void
    {
        $this->id = $id;
    }

    public function render(): View
    {
        $oldDocument = Document::where('documents.id', $this->id)
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('document_types', 'document_types.id', '=', 'documents.document_type')
            ->select(
                'documents.title',
                'documents.description',
                'modules.id as module_id',
                'modules.title as module',
                'document_types.id as doctype_id',
                'document_types.title_de as doctype_de',
                'document_types.title_en as doctype_en',
            )
            ->first();
        $newDocument = EditedDocument::where('document', $this->id)
            ->join('modules', 'modules.id', '=', 'edited_documents.module')
            ->join('document_types', 'document_types.id', '=', 'edited_documents.document_type')
            ->select(
                'edited_documents.title',
                'edited_documents.description',
                'modules.id as module_id',
                'modules.title as module',
                'document_types.id as doctype_id',
                'document_types.title_de as doctype_de',
                'document_types.title_en as doctype_en',
            )
            ->first();

        return view('livewire.documents.documents-check-changes', [
            'oldDocument' => $oldDocument,
            'newDocument' => $newDocument,
        ]);
    }

    public function approve(): void
    {
        EditedDocument::where('document', $this->id)->delete();
    }

    public function reject(): void {}
}
