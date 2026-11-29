<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\EditedDocument;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class MyPendingChanges extends Component
{
    use WithPagination;

    public function render(): View
    {
        $documents = EditedDocument::where('user', auth()->id())
            ->join('files', 'files.document', '=', 'edited_documents.document')
            ->join('modules', 'modules.id', '=', 'edited_documents.module')
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->select(
                'edited_documents.id',
                'edited_documents.title',
                'modules.title as module',
                'modules.id as module_id',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en',
            )
            ->paginate(10);
        $allDocumentsCount = Document::where('user', auth()->id())->count();

        return view('livewire.documents.my-pending-changes', [
            'documents' => $documents,
            'allDocumentsCount' => $allDocumentsCount,
        ]);
    }
}
