<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\EditedDocument;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;

class MyDocuments extends Component
{
    use WithPagination;

    public function render(): View
    {
        $documents = Document::where('documents.user', Auth::id())
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->select(
                'documents.id',
                'documents.title',
                'documents.approved',
                'documents.rejected',
                'modules.id as module_id',
                'modules.title as module',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en',
            )
            ->paginate(10);

        return view('livewire.documents.my-documents', [
            'documents' => $documents,
            'pendingChangesCount' => EditedDocument::query()->pending()->where('user', Auth::id())->count(),
        ]);
    }
}
