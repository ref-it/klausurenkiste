<?php

namespace App\Livewire\Documents;

use App\Models\Document;
use App\Models\DocumentType;
use App\Models\EditedDocument;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

class DocumentsCheckChangesOverview extends Component
{
    use WithPagination;

    #[Url]
    public ?string $documentTitle = null;

    /** @var array<int, string> */
    #[Url]
    public array $documentType = [];

    #[Url]
    public ?string $submissionDate = null;

    #[Url]
    public string $submissionDateRelation = '>=';

    public function render(): View
    {
        $documentsQuery = EditedDocument::query()->pending();

        if ($this->documentTitle) {
            $documentsQuery->where('documents.title', 'like', '%'.$this->documentTitle.'%');
        }

        if ($this->submissionDate) {
            $documentsQuery->where('documents.created_at', $this->submissionDateRelation, $this->submissionDate);
        }

        if (count($this->documentType) > 0) {
            $documentsQuery->where(function (Builder $doctypeQuery) {
                foreach ($this->documentType as $key => $doctype) {
                    if ($key === 0) {
                        $doctypeQuery->where('documents.document_type', $doctype);
                    } else {
                        $doctypeQuery->orWhere('documents.document_type', $doctype);
                    }
                }
            });
        }

        $documentsQuery->join('modules', 'modules.id', '=', 'edited_documents.module')
            ->join('faculties', 'faculties.id', '=', 'modules.faculty')
            ->join('documents', 'documents.id', '=', 'edited_documents.document')
            ->join('files', 'files.document', '=', 'documents.id')
            ->select(
                'edited_documents.id',
                'edited_documents.document',
                'edited_documents.title',
                'edited_documents.updated_at',
                'files.mimetype',
                'modules.title as module',
                'faculties.title_de as faculty_de',
                'faculties.title_en as faculty_en',
            );
        $documents = $documentsQuery->paginate(10);

        $newDocumentsCount = Document::where('approved', false)->where('documents.rejected', false)->count();
        $rejectedDocumentsCount = Document::where('documents.rejected', true)->count();

        $doctypes = DocumentType::orderBy('title_de')->get();

        return view('livewire.documents.documents-check-changes-overview', [
            'documents' => $documents,
            'newDocumentsCount' => $newDocumentsCount,
            'rejectedDocumentsCount' => $rejectedDocumentsCount,
            'doctypes' => $doctypes,
        ]);
    }
}
