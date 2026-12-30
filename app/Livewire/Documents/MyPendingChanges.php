<?php

namespace App\Livewire\Documents;

use App\Enums\ReviewStatus;
use App\Models\Document;
use App\Models\EditedDocument;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\WithPagination;

class MyPendingChanges extends Component
{
    use WithPagination;

    public function render(): View
    {
        $documents = EditedDocument::where('edited_documents.user', auth()->id())
            ->join('documents', 'documents.id', '=', 'edited_documents.document')
            ->join('modules', 'modules.id', '=', 'edited_documents.module')
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->select(
                'edited_documents.id',
                'edited_documents.document',
                'edited_documents.status',
                'documents.user as owner',
                'documents.approved',
                'documents.rejected',
                'documents.hidden',
                'edited_documents.title',
                'modules.title as module',
                'modules.id as module_id',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en',
            )
            ->latest('edited_documents.id')
            ->paginate(10);
        $allDocumentsCount = Document::where('user', auth()->id())->count();

        return view('livewire.documents.my-pending-changes', [
            'documents' => $documents,
            'allDocumentsCount' => $allDocumentsCount,
            'pendingChangesCount' => EditedDocument::query()->pending()->where('user', auth()->id())->count(),
        ]);
    }

    /**
     * Withdraw a change that has not been reviewed yet.
     */
    public function withdraw(int $id): void
    {
        $deleted = EditedDocument::query()->pending()->where('user', auth()->id())->where('id', $id)->delete();

        // Otherwise it was reviewed in the meantime, the list shows the result
        if ($deleted > 0) {
            Flux::toast(variant: 'success', text: trans('documents.changeWithdrawn'));
        }
    }

    /**
     * Remove the result of a review from the list.
     */
    public function dismiss(int $id): void
    {
        EditedDocument::where('user', auth()->id())
            ->where('id', $id)
            ->where('status', '!=', ReviewStatus::Pending)
            ->delete();
    }
}
