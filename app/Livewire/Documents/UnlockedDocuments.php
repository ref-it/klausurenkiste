<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class UnlockedDocuments extends Component
{
    public function render(): View
    {
        $documents = Document::join('unlocked_documents', 'unlocked_documents.document', '=', 'documents.id')
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->where('unlocked_documents.user', Auth::id())
            ->where('documents.approved', true)
            ->where('documents.rejected', false)
            ->where('documents.hidden', false)
            ->select(
                'documents.id',
                'documents.title',
                'modules.id as module_id',
                'modules.title as module',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en',
            )
            ->paginate(10);

        return view('livewire.documents.unlocked-documents', [
            'documents' => $documents,
        ]);
    }
}
