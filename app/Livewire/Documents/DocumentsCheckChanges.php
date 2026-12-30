<?php

namespace App\Livewire\Documents;

use App\Enums\ReviewStatus;
use App\Models\Document;
use App\Models\EditedDocument;
use Flux\Flux;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Locked;
use Livewire\Component;

class DocumentsCheckChanges extends Component
{
    #[Locked]
    public int $id;

    /** The change being reviewed, there may be several per document */
    #[Locked]
    public int $editId;

    public function mount(int $id): void
    {
        $this->id = $id;
        $this->editId = EditedDocument::query()->pending()->where('document', $id)->oldest('id')->firstOrFail()->id;
    }

    public function render(): View
    {
        $oldDocument = Document::where('documents.id', $this->id)
            ->join('modules', 'modules.id', '=', 'documents.module')
            ->join('document_types', 'document_types.id', '=', 'documents.document_type')
            ->join('semesters', 'semesters.id', '=', 'documents.semester')
            ->select(
                'documents.title',
                'documents.description',
                'modules.id as module_id',
                'modules.title as module',
                'document_types.id as doctype_id',
                'document_types.title_de as doctype_de',
                'document_types.title_en as doctype_en',
                'semesters.id as semester_id',
                'semesters.title_de as semester_de',
                'semesters.title_en as semester_en',
            )
            ->firstOrFail();
        $newDocument = EditedDocument::where('edited_documents.id', $this->editId)
            ->join('modules', 'modules.id', '=', 'edited_documents.module')
            ->join('document_types', 'document_types.id', '=', 'edited_documents.document_type')
            ->join('semesters', 'semesters.id', '=', 'edited_documents.semester')
            ->select(
                'edited_documents.title',
                'edited_documents.description',
                'modules.id as module_id',
                'modules.title as module',
                'document_types.id as doctype_id',
                'document_types.title_de as doctype_de',
                'document_types.title_en as doctype_en',
                'semesters.id as semester_id',
                'semesters.title_de as semester_de',
                'semesters.title_en as semester_en',
            )
            ->firstOrFail();

        return view('livewire.documents.documents-check-changes', [
            'oldDocument' => $oldDocument,
            'newDocument' => $newDocument,
        ]);
    }

    public function approve(): void
    {
        DB::transaction(function (): void {
            $edit = EditedDocument::query()->pending()->lockForUpdate()->findOrFail($this->editId);

            Document::findOrFail($edit->document)->update([
                'title' => $edit->title,
                'description' => $edit->description,
                'module' => $edit->module,
                'semester' => $edit->semester,
                'document_type' => $edit->document_type,
            ]);

            // Kept so that the author sees the result
            $edit->update(['status' => ReviewStatus::Approved]);
        });

        $this->finish();
    }

    public function reject(): void
    {
        DB::transaction(function (): void {
            EditedDocument::query()->pending()->lockForUpdate()->findOrFail($this->editId)
                ->update(['status' => ReviewStatus::Rejected]);
        });

        $this->finish();
    }

    private function finish(): void
    {
        Flux::toast(variant: 'success', text: trans('admin.changesSaved'));
        $this->redirect('/review/edited', navigate: true);
    }
}
